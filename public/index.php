<?php
declare(strict_types=1);

use Escrutinio\{Entrada,ErrorCaso,RepositorioPDO,ServicioEscrutinio,ReporteHTML,ReporteCSV};

function h(mixed $v): string
{
    return htmlspecialchars((string)$v,ENT_QUOTES | ENT_SUBSTITUTE,'UTF-8');
}

function campo(string $nombre): string
{
    return is_string($_POST[$nombre] ?? null) ? trim($_POST[$nombre]) : '';
}

function redirigir(string $url = 'index.php'): never
{
    header('Location: '.$url,true,303);
    exit;
}

session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax']);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$actor = (int)($_SESSION['actor'] ?? 0);
$mensaje = $_SESSION['mensaje'] ?? null;
unset($_SESSION['mensaje']);

$cuenta = $e = $conf = $errorVista = $reintento = $vigente = null;
$lista = $versiones = $historial = $detalle = $filas = [];
$sede = $desde = $hasta = null;
$nombreSede = '';
$vista = $_GET['vista'] ?? '';
$nombres = ['A'=>'Lista A','B'=>'Lista B','C'=>'Lista C','BL'=>'Blancos','NU'=>'Nulos'];
$autoload = __DIR__.'/../vendor/autoload.php';
$config = __DIR__.'/../config/database.php';
if (!is_file($autoload) || !is_file($config)) {
    http_response_code(503);
    $errorVista = 'Completa composer install y crea config/database.php según la guía.';
    require __DIR__.'/../vistas/inicio.php';
    exit;
}
require $autoload;

try {
    $post = $_SERVER['REQUEST_METHOD'] === 'POST';
    $accion = campo('accion');
    if ($post && !$actor && $accion !== 'entrar') {
        redirigir();
    }
    if ($post && !hash_equals($_SESSION['csrf'],campo('csrf'))) {
        throw new ErrorCaso('Formulario vencido. Abre la página nuevamente.',403);
    }
    $repo = new RepositorioPDO(require $config);
    $servicio = new ServicioEscrutinio($repo);
    if ($post && $accion === 'entrar' && !$actor) {
        $registro = $repo->consulta('SELECT id,clave_hash FROM cuentas WHERE usuario=?',[campo('usuario')])->fetch();
        if (!$registro || !password_verify(campo('clave'),$registro['clave_hash'])) {
            throw new ErrorCaso('Usuario o clave incorrectos.',403);
        }
        session_regenerate_id(true);
        $_SESSION = ['actor'=>(int)$registro['id'],'csrf'=>bin2hex(random_bytes(32))];
        redirigir();
    }
    if ($post && $accion === 'salir') {
        $_SESSION = [];
        session_regenerate_id(true);
        redirigir();
    }

    if ($actor) {
        $cuenta = $servicio->cuenta($actor);
        if (!$cuenta) {
            $_SESSION = [];
            redirigir();
        }
        $nombreSede = $repo->consulta('SELECT nombre FROM sedes WHERE id=?',[(int)$cuenta['sede_id']])->fetchColumn();
        if ($post) {
            $codigo = Entrada::codigo(campo('codigo'));
            $version = Entrada::entero($_POST['version'] ?? null,'Versión');
            $datos = match ($accion) {
                'enviar','confirmar' => Entrada::votos($_POST),
                'devolver' => ['motivo'=>campo('motivo')],
                default => throw new ErrorCaso('Operación desconocida.',400),
            };
            if ($accion === 'devolver' && ($datos['motivo']==='' || strlen($datos['motivo'])>200)) {
                throw new ErrorCaso('El motivo es obligatorio y admite hasta 200 bytes.',400);
            }
            if ($accion === 'confirmar') {
                $datos['clave'] = Entrada::clave($_POST['clave'] ?? null);
                $reintento = ['codigo'=>$codigo,'version'=>$version,'datos'=>$datos,'clave'=>$datos['clave']];
            }
            $repetido = $servicio->modificar($actor,$codigo,$accion,$version,$datos);
            $_SESSION['mensaje'] = $repetido ? 'Se recuperó el comprobante original. Envío ya registrado.' :
                match ($accion) {
                    'enviar'=>'Versión enviada a revisión.',
                    'devolver'=>'Expediente devuelto al autor.',
                    'confirmar'=>'Confirmación registrada.',
                };
            redirigir('index.php?exp='.rawurlencode($codigo));
        }

        if ($vista === 'resumen' || $vista === 'csv') {
            $sede = ($_GET['sede'] ?? '') === '' ? null : Entrada::entero($_GET['sede'],'Sede',1);
            $desde = Entrada::fecha($_GET['desde'] ?? '');
            $hasta = Entrada::fecha($_GET['hasta'] ?? '');
            $filas = $servicio->resumen($cuenta,$sede,$desde,$hasta);
            if ($vista === 'csv') {
                (new ReporteCSV())->renderizar($filas);
                exit;
            }
        } elseif (isset($_GET['exp'])) {
            $e = $servicio->recurso(Entrada::codigo($_GET['exp']));
            $servicio->autorizar($cuenta,$e,'ver');
            $id = (int)$e['id'];
            $autor = $repo->consulta('SELECT usuario FROM cuentas WHERE id=?',[(int)$e['autor_id']])->fetchColumn();
            $conf = $repo->consulta('SELECT * FROM confirmaciones WHERE expediente_id=?',[$id])->fetch() ?: null;
            if ($conf) {
                $detalle = $repo->consulta(
                    'SELECT d.*,o.tipo FROM votos_confirmados d JOIN opciones o ON o.codigo=d.codigo
                     WHERE d.expediente_id=? ORDER BY o.tipo,d.votos DESC,d.codigo',[$id])->fetchAll();
            }
            $num = (int)($conf['version_origen'] ?? $e['version']);
            $vigente = $servicio->datosVersion($id,$num);
            $versiones = $repo->consulta(
                "SELECT o.numero,o.votantes,o.enviada_en,c.usuario,v.codigo,v.votos FROM versiones o
                 JOIN cuentas c ON c.id=o.enviada_por JOIN votos_version v
                 ON v.expediente_id=o.expediente_id AND v.numero=o.numero
                 WHERE o.expediente_id=? ORDER BY o.numero DESC,v.codigo",[$id])->fetchAll();
            $historial = $repo->consulta(
                'SELECT h.version,h.accion,u.usuario,h.ocurrido_en,h.motivo
                 FROM historial h JOIN cuentas u ON u.id=h.cuenta_id WHERE h.expediente_id=? ORDER BY h.id',
                [$id])->fetchAll();
        } else {
            $lista = $repo->consulta('SELECT codigo,version,estado,origen FROM expedientes WHERE sede_id=? ORDER BY codigo',
                [(int)$cuenta['sede_id']])->fetchAll();
        }
    }
} catch (ErrorCaso $error) {
    http_response_code($error->getCode());
    $errorVista = $error->getMessage();
} catch (Throwable $error) {
    error_log((string)$error);
    http_response_code(500);
    $errorVista = 'La operación no pudo completarse. Si hubo una escritura, se revirtió la transacción.';
}

require __DIR__.'/../vistas/inicio.php';
