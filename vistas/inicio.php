<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Recuento de votos</title><link rel="stylesheet" href="estilos.css"></head>
<body>
<header><div class="limite"><p>Actividad 07 · Caso 07</p><h1>Recuento de votos de una asociación</h1></div></header>
<main class="limite">
<?php if ($cuenta): ?>
<nav><a href="index.php">Inicio</a>
<?php if ($cuenta['rol'] === 'auditoria'): ?><a href="?vista=resumen">Resumen de Auditoría</a><?php endif; ?>
<span><strong><?=h($cuenta['usuario'])?></strong> · <?=h($cuenta['rol'])?> · <?=h($nombreSede)?></span>
<form method="post" action="index.php">
<input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>">
<button name="accion" value="salir">Cerrar sesión</button></form></nav>
<?php endif; ?>

<?php if ($errorVista): ?>
<p class="error" role="alert"><strong>HTTP <?=h(http_response_code())?>.</strong> <?=h($errorVista)?></p>
<?php if ($reintento && http_response_code() === 500): ?>
<section><h2>Reintentar con la misma clave</h2>
<p>Expediente <?=h($reintento['codigo'])?> · Versión <?=h($reintento['version'])?>. Conserva los datos para repetir el envío.</p>
<?php $form=$reintento+['accion'=>'confirmar','boton'=>'Reintentar confirmación']; require __DIR__.'/formulario.php'; ?></section>
<?php endif; ?>
<a href="index.php">Volver al inicio</a>
<?php elseif (!$cuenta): ?>
<section class="acceso"><h2>Iniciar sesión</h2>
<form method="post" action="index.php">
<input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>">
<label>Cuenta <input name="usuario" autocomplete="username" required></label>
<label>Clave <input name="clave" type="password" autocomplete="current-password" required></label>
<button name="accion" value="entrar">Ingresar</button></form></section>
<?php else: ?>
<?php if ($mensaje): ?><p class="exito" role="status"><?=h($mensaje)?></p><?php endif; ?>
<?php if ($vista === 'resumen'): ?>
<section><h2>RF05 · Votos por lista</h2>
<form method="get" class="campos">
<input type="hidden" name="vista" value="resumen">
<label>Sede <select name="sede"><option value="">Mi sede</option>
<option value="<?=h($cuenta['sede_id'])?>" <?= $sede!==null?'selected':'' ?>><?=h($nombreSede)?></option></select></label>
<label>Desde <input name="desde" type="date" value="<?=h($desde)?>"></label>
<label>Hasta <input name="hasta" type="date" value="<?=h($hasta)?>"></label>
<button>Aplicar filtros</button>
</form>
<p><a href="?<?=h(http_build_query(['vista'=>'csv','sede'=>$sede,'desde'=>$desde,'hasta'=>$hasta]))?>">Descargar CSV con estos filtros</a></p>
<?php (new Escrutinio\ReporteHTML())->renderizar($filas); ?>
</section>
<?php elseif ($e): require __DIR__.'/expediente.php'; else: ?>
<section><h2>Expedientes de mi sede</h2>
<?php if (!$lista): ?><p>Sin expedientes para esta sede.</p><?php endif; ?>
<ul><?php foreach ($lista as $x): ?>
<li><a href="?exp=<?=h($x['codigo'])?>"><?=h($x['codigo'])?></a> · <?=h($x['origen'])?> · <?=h($x['estado'])?> · V<?=h($x['version'])?></li>
<?php endforeach; ?></ul>
</section>
<?php if ($cuenta['rol']==='supervisor'): ?>
<details><summary>Confirmar por código y versión</summary>
<p>Usa el código del expediente y los datos de su versión enviada.</p>
<?php
$form=['codigo'=>null,'version'=>1,'datos'=>[],'clave'=>bin2hex(random_bytes(16)),
    'accion'=>'confirmar','boton'=>'Enviar confirmación'];
require __DIR__.'/formulario.php';
?>
</details>
<?php endif; endif; endif; ?>
</main></body></html>
