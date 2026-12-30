<form method="post" action="index.php">
    <input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>">
    <div class="campos">
        <?php if ($form['codigo'] === null): ?>
            <label>Expediente <input name="codigo" placeholder="E-71" required></label>
            <label>Versión <input name="version" type="number" min="1" value="<?=h($form['version'])?>" required></label>
        <?php else: ?>
            <input type="hidden" name="codigo" value="<?=h($form['codigo'])?>">
            <input type="hidden" name="version" value="<?=h($form['version'])?>">
        <?php endif; ?>
        <label>Votantes <input type="number" name="votantes" min="0" step="1" value="<?=h($form['datos']['votantes'] ?? '')?>" required></label>
        <?php foreach ($nombres as $codigoO=>$rotulo): ?>
            <label><?=h($rotulo)?>
                <input type="number" name="<?=h($codigoO)?>" min="0" step="1"
                       value="<?=h($form['datos']['votos'][$codigoO] ?? '')?>" <?=in_array($codigoO,['BL','NU'],true)?'required':''?>>
            </label>
        <?php endforeach; ?>
    </div>
    <?php if (isset($form['clave'])): ?>
        <p class="clave">Clave de envío <code><?=h($form['clave'])?></code></p>
        <input type="hidden" name="clave" value="<?=h($form['clave'])?>">
    <?php endif; ?>
    <button name="accion" value="<?=h($form['accion'])?>"><?=h($form['boton'])?></button>
</form>
