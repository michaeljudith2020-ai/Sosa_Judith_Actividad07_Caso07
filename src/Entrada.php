<?php
declare(strict_types=1);
namespace Escrutinio;

final class Entrada
{
    public static function entero(mixed $v, string $nombre, int $minimo = 0): int
    {
        if ((!is_string($v) && !is_int($v)) || !preg_match('/^[0-9]{1,7}$/D',(string)$v) ||
            (int)$v < $minimo || (int)$v > 1000000) {
            throw new ErrorCaso("$nombre debe ser un entero entre $minimo y 1000000.",400);
        }
        return (int)$v;
    }

    public static function codigo(mixed $dato): string
    {
        $codigo = is_string($dato) ? strtoupper(trim($dato)) : '';
        if (!preg_match('/^E-[0-9]{1,10}$/D',$codigo)) {
            throw new ErrorCaso('Indica un expediente como E-71.',400);
        }
        return $codigo;
    }

    public static function votos(array $post): array
    {
        $votos = [];
        foreach (['A','B','C','BL','NU'] as $codigo) {
            $valor = $post[$codigo] ?? '';
            if ($valor === '' && in_array($codigo,['A','B','C'],true)) {
                continue;
            }
            $votos[$codigo] = self::entero($valor,$codigo);
        }
        return ['votantes'=>self::entero($post['votantes'] ?? null,'Votantes'),'votos'=>$votos];
    }

    public static function clave(mixed $v): string
    {
        if (!is_string($v) || !preg_match('/^[a-f0-9]{32}$/D',$v)) {
            throw new ErrorCaso('Clave de envío inválida. Abre de nuevo el formulario.',400);
        }
        return $v;
    }

    public static function fecha(mixed $v): ?string
    {
        if ($v === '') {
            return null;
        }
        if (!is_string($v) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D',$v,$m) ||
            (int)$m[1]<1000 || !checkdate((int)$m[2],(int)$m[3],(int)$m[1])) {
            throw new ErrorCaso('Formato de fecha inválido.',400);
        }
        return $v;
    }
}
