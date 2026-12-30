<div class="tabla"><table>
<thead><tr><?php foreach ($titulos as $t): ?><th><?=h($t)?></th><?php endforeach; ?></tr></thead>
<tbody><?php foreach ($tabla as $fila): ?>
<tr><?php foreach ($fila as $valor): ?><td><?=h($valor)?></td><?php endforeach; ?></tr>
<?php endforeach; ?></tbody></table></div>
