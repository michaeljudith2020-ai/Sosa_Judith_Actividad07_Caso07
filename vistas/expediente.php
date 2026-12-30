<?php $estado = $e['estado']==='Revision' ? 'En revisión' : $e['estado']; ?>
<section><h2>RF01 · <?=h($e['codigo'])?></h2>
<p><strong><?=h($estado)?></strong> · Versión <?=h($e['version'])?> · Autor <?=h($autor)?> · <?=h($nombreSede)?></p>
<p>Origen <?=h($e['origen'])?></p>
<?php if ($vigente): ?>
<p>Votantes <?=h($vigente['votantes'])?> ·
<?php foreach ($vigente['votos'] as $k=>$v): ?><?=h($nombres[$k])?> <?=h($v)?> · <?php endforeach; ?></p>
<?php endif; ?></section>

<?php if ($conf): ?>
<section class="resultado">
<h2>Comprobante C-<?=h($e['id'])?>-V<?=h($conf['version_final'])?></h2>
<p><strong><?=h($conf['rama']==='Directo'?'Ganador directo':'Segunda vuelta')?></strong> · Versión de origen <?=h($conf['version_origen'])?> · Fecha <?=h($conf['confirmada_en'])?></p>
<p>Base válida <strong><?=h($conf['base_valida'])?></strong> · Votantes <?=h($conf['votantes'])?> · Blancos <?=h($conf['blancos'])?> · Nulos <?=h($conf['nulos'])?></p>
<table><thead><tr><th>Lista</th><th>Votos</th><th>Decisión</th></tr></thead>
<tbody><?php foreach ($detalle as $d): if ($d['tipo']!=='Lista') continue; ?>
<tr><td><?=h($d['codigo'])?></td><td><?=h($d['votos'])?></td><td><?= $d['clasifica'] ? ($conf['rama']==='Directo'?'Ganadora':'Pasa a segunda vuelta') : 'Fuera de la decisión' ?></td></tr>
<?php endforeach; ?></tbody></table>
</section>
<?php if ((int)$conf['cuenta_id']===(int)$cuenta['id'] && $cuenta['rol']==='supervisor'): ?>
<details><summary>Repetir el envío original</summary>
<p>El formulario conserva la versión y la clave originales.</p>
<?php
$form=['codigo'=>$e['codigo'],'version'=>$conf['version_origen'],'datos'=>$vigente,'clave'=>$conf['clave'],
    'accion'=>'confirmar','boton'=>'Repetir confirmación'];
require __DIR__.'/formulario.php';
?>
</details>
<?php endif; ?>
<?php endif; ?>

<?php if (in_array($e['estado'],['Borrador','Devuelto'],true) && $cuenta['rol']==='operador' && (int)$cuenta['id']===(int)$e['autor_id']): ?>
<section><h2>RF02 · Enviar nueva versión</h2>
<p>Registra al menos dos listas. Deja el campo de una lista vacío solo si no participa.</p>
<?php
$form=['codigo'=>$e['codigo'],'version'=>$e['version'],'datos'=>$vigente,'accion'=>'enviar','boton'=>'Enviar a revisión'];
require __DIR__.'/formulario.php';
?>
</section>
<?php elseif ($e['estado']==='Revision' && $cuenta['rol']==='supervisor'): ?>
<section><h2>RF03 · Decidir elección</h2>
<?php
$form=['codigo'=>$e['codigo'],'version'=>$e['version'],'datos'=>$vigente,'clave'=>bin2hex(random_bytes(16)),
    'accion'=>'confirmar','boton'=>'Confirmar elección'];
require __DIR__.'/formulario.php';
?>
<h2 class="sub">RF04 · Devolver al autor</h2>
<form method="post" action="index.php" class="campos">
<input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>">
<input type="hidden" name="codigo" value="<?=h($e['codigo'])?>">
<input type="hidden" name="version" value="<?=h($e['version'])?>">
<label>Motivo <input name="motivo" maxlength="200" required></label>
<button name="accion" value="devolver">Devolver</button></form>
</section>
<?php endif; ?>

<section><h2>Versiones enviadas</h2>
<?php if (!$versiones): ?><p>Sin versiones enviadas.</p><?php else: ?>
<div class="tabla"><table><thead><tr><th>Versión</th><th>Cuenta</th><th>Fecha</th><th>Votantes</th><th>Tipo</th><th>Votos</th></tr></thead>
<tbody><?php foreach ($versiones as $v): ?>
<tr><td>V<?=h($v['numero'])?></td><td><?=h($v['usuario'])?></td><td><?=h($v['enviada_en'])?></td><td><?=h($v['votantes'])?></td>
<td><?=h($nombres[$v['codigo']])?></td><td><?=h($v['votos'])?></td></tr><?php endforeach; ?></tbody></table></div>
<?php endif; ?></section>
<section><h2>Historial</h2>
<?php if (!$historial): ?><p>Sin movimientos.</p><?php endif; ?>
<ul><?php foreach ($historial as $m): ?><li>V<?=h($m['version'])?> · <?=h($m['accion'])?> ·
<?=h($m['usuario'])?> · <?=h($m['ocurrido_en'])?><?php if ($m['motivo']): ?> · <?=h($m['motivo'])?><?php endif; ?></li><?php endforeach; ?></ul>
</section>
