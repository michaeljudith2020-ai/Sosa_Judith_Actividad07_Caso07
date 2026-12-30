<?php
declare(strict_types=1);
namespace Escrutinio;

use PDOException;

final class ServicioEscrutinio
{
    public function __construct(private Repositorio $repo) {}

    public function cuenta(int $actor, bool $bloquear = false): array
    {
        return $this->repo->consulta('SELECT id,usuario,rol,sede_id FROM cuentas WHERE id=?'.
            ($bloquear?' FOR UPDATE':''),[$actor])->fetch() ?: [];
    }

    public function recurso(string $codigo, bool $bloquear = false): array
    {
        return $this->repo->expediente($codigo,$bloquear) ?? throw new ErrorCaso('Expediente no encontrado.',404);
    }

    public function autorizar(array $cuenta, array $e, string $accion): void
    {
        $propio = (int)$e['autor_id'] === (int)($cuenta['id'] ?? 0);
        $rol = $cuenta['rol'] ?? '';
        $permiso = match ($accion) {
            'ver' => in_array($rol,['operador','supervisor','auditoria'],true),
            'enviar' => $rol === 'operador' && $propio,
            'devolver','confirmar' => $rol === 'supervisor' && !$propio,
            default => false,
        };
        if (!$permiso || (int)($cuenta['sede_id'] ?? 0) !== (int)$e['sede_id']) {
            throw new ErrorCaso('Acceso denegado por rol, sede o autoría.',403);
        }
    }

    public function datosVersion(int $id, int $version, bool $bloquear = false): ?array
    {
        $sufijo = $bloquear ? ' FOR UPDATE' : '';
        $fila = $this->repo->consulta('SELECT votantes FROM versiones WHERE expediente_id=? AND numero=?'.$sufijo,
            [$id,$version])->fetch();
        if (!$fila) {
            return null;
        }
        $detalle = $this->repo->consulta(
            'SELECT codigo,votos FROM votos_version WHERE expediente_id=? AND numero=? ORDER BY codigo'.$sufijo,
            [$id,$version]
        )->fetchAll();
        $votos = [];
        foreach ($detalle as $d) {
            $votos[$d['codigo']] = (int)$d['votos'];
        }
        return ['votantes'=>(int)$fila['votantes'],'votos'=>$votos];
    }

    private function huella(int $version, array $datos): string
    {
        ksort($datos['votos'],SORT_STRING);
        return hash('sha256',json_encode([$version,$datos['votantes'],$datos['votos']],JSON_THROW_ON_ERROR));
    }

    private function resolver(array $datos): array
    {
        $blancos = $datos['votos']['BL'];
        $nulos = $datos['votos']['NU'];
        $listas = array_diff_key($datos['votos'],['BL'=>true,'NU'=>true]);
        $base = array_sum($listas);
        if (count($listas)<2 || $base<1 || $base+$blancos+$nulos !== $datos['votantes']) {
            throw new ErrorCaso('Indica al menos dos listas, algún voto de lista y una suma igual al total de votantes.',409);
        }
        $orden = array_keys($listas);
        usort($orden,static fn(string $a,string $b): int => ($listas[$b]<=>$listas[$a]) ?: strcmp($a,$b));
        $directo = 2*$listas[$orden[0]] > $base;
        $clasifican = $directo ? [$orden[0]] :
            array_values(array_filter($orden,static fn(string $l): bool => $listas[$l]>=$listas[$orden[1]]));
        return ['base'=>$base,'rama'=>$directo?'Directo':'Segunda vuelta','clasifican'=>$clasifican];
    }

    public function modificar(int $actor,string $codigo,string $accion,int $version,array $datos): bool
    {
        $this->autorizar($this->cuenta($actor),$this->recurso($codigo),$accion);
        try {
            return $this->repo->atomico(function () use ($actor,$codigo,$accion,$version,$datos): bool {
                $e = $this->recurso($codigo,true);
                $this->autorizar($this->cuenta($actor,true),$e,$accion);
                $id = (int)$e['id'];
                $huella = null;
                if ($accion === 'confirmar') {
                    $huella = $this->huella($version,$datos);
                    $previa = $this->repo->consulta('SELECT * FROM confirmaciones WHERE clave=?',[$datos['clave']])->fetch();
                    if ($previa) {
                        if ((int)$previa['expediente_id']===$id && (int)$previa['cuenta_id']===$actor &&
                            hash_equals($previa['huella'],$huella)) {
                            return true;
                        }
                        throw new ErrorCaso('La clave ya fue usada con otros datos, cuenta o expediente.',409);
                    }
                }

                if ((int)$e['version'] !== $version) {
                    throw new ErrorCaso('Versión antigua. Vuelve al detalle para consultar el estado actual.',409);
                }
                if ($accion === 'enviar') {
                    if (!in_array($e['estado'],['Borrador','Devuelto'],true)) {
                        throw new ErrorCaso('Solo se puede enviar un borrador o expediente devuelto.',409);
                    }
                    $this->resolver($datos);
                    $siguiente = $version+1;
                    $this->repo->consulta('INSERT INTO versiones (expediente_id,numero,votantes,enviada_por)
                        VALUES (?,?,?,?)',[$id,$siguiente,$datos['votantes'],$actor]);
                    foreach ($datos['votos'] as $lista=>$votos) {
                        $this->repo->consulta('INSERT INTO votos_version VALUES (?,?,?,?)',[$id,$siguiente,$lista,$votos]);
                    }
                    $this->registrar($id,$siguiente,'Revision',$actor,'Enviar');
                    return false;
                }

                if ($e['estado'] !== 'Revision') {
                    throw new ErrorCaso('El expediente debe estar en revisión.',409);
                }
                if ($accion === 'devolver') {
                    $this->registrar($id,$version,'Devuelto',$actor,'Devolver',$datos['motivo']);
                    return false;
                }

                $decision = $this->resolver($datos);
                $vigente = $this->datosVersion($id,$version,true);
                if (!$vigente || !hash_equals($this->huella($version,$vigente),$huella)) {
                    throw new ErrorCaso('Los datos no coinciden con la versión enviada. Solicita devolución para corregir.',409);
                }
                $final = $version+1;
                $this->repo->consulta(
                    'INSERT INTO confirmaciones (expediente_id,version_origen,version_final,cuenta_id,clave,huella,
                     votantes,base_valida,blancos,nulos,rama) VALUES (?,?,?,?,?,?,?,?,?,?,?)',
                    [$id,$version,$final,$actor,$datos['clave'],$huella,$vigente['votantes'],$decision['base'],
                    $vigente['votos']['BL'],$vigente['votos']['NU'],$decision['rama']]
                );
                foreach ($vigente['votos'] as $lista=>$votos) {
                    $this->repo->consulta('INSERT INTO votos_confirmados VALUES (?,?,?,?)',
                        [$id,$lista,$votos,(int)in_array($lista,$decision['clasifican'],true)]);
                }
                $this->registrar($id,$final,'Confirmado',$actor,'Confirmar');
                return false;
            });
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? null) === 1062) {
                throw new ErrorCaso('La confirmación o su clave ya existe. Consulta el expediente.',409);
            }
            throw $error;
        }
    }

    private function registrar(int $id,int $version,string $estado,int $actor,string $accion,?string $motivo=null): void
    {
        $this->repo->consulta('UPDATE expedientes SET version=?,estado=? WHERE id=?',[$version,$estado,$id]);
        $this->repo->consulta('INSERT INTO historial (expediente_id,version,cuenta_id,accion,motivo) VALUES (?,?,?,?,?)',
            [$id,$version,$actor,$accion,$motivo]);
    }

    public function resumen(array $cuenta,?int $sede,?string $desde,?string $hasta): array
    {
        if ($cuenta['rol'] !== 'auditoria' || ($sede !== null && $sede !== (int)$cuenta['sede_id'])) {
            throw new ErrorCaso('El resumen requiere Auditoría y la sede asignada.',403);
        }
        if ($desde !== null && $hasta !== null && $desde > $hasta) {
            throw new ErrorCaso('La fecha inicial debe ser anterior o igual a la final.',400);
        }
        $q = $this->repo->consulta('CALL resumen_escrutinio(?,?,?,?)',[(int)$cuenta['id'],$sede,$desde,$hasta]);
        $filas = $q->fetchAll();
        $q->closeCursor();
        return $filas;
    }
}
