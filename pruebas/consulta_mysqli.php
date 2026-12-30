<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $archivo = __DIR__.'/../config/database.php';
    if (!is_file($archivo)) {
        throw new RuntimeException('Falta config/database.php.');
    }
    $c = require $archivo;
    $db = new mysqli($c['host'],$c['user'],$c['password'],$c['database'],$c['port']);
    $db->set_charset('utf8mb4');
    $db->begin_transaction(MYSQLI_TRANS_START_READ_ONLY);
    $codigo = $argv[1] ?? 'E-71';
    $consultas = [
        'Expediente y comprobante' => 'SELECT e.codigo,e.estado,e.version,s.nombre AS sede,c.votantes,c.base_valida,c.rama
             FROM expedientes e JOIN sedes s ON s.id=e.sede_id LEFT JOIN confirmaciones c ON c.expediente_id=e.id WHERE e.codigo=?',
        'Votos confirmados por tipo' => 'SELECT o.tipo,SUM(d.votos) AS total
             FROM votos_confirmados d JOIN opciones o ON o.codigo=d.codigo JOIN expedientes e ON e.id=d.expediente_id
             WHERE e.codigo=? GROUP BY o.tipo ORDER BY o.tipo',
        'Detalle confirmado' => 'SELECT d.codigo,d.votos,d.clasifica
             FROM votos_confirmados d JOIN expedientes e ON e.id=d.expediente_id WHERE e.codigo=? ORDER BY d.codigo',
        'Historial' => 'SELECT h.accion,h.version,u.usuario,h.motivo,h.ocurrido_en FROM historial h
             JOIN expedientes e ON e.id=h.expediente_id JOIN cuentas u ON u.id=h.cuenta_id WHERE e.codigo=? ORDER BY h.id',
    ];
    foreach ($consultas as $nombre=>$sql) {
        $q = $db->prepare($sql);
        $q->bind_param('s',$codigo);
        $q->execute();
        echo $nombre,PHP_EOL,
            json_encode($q->get_result()->fetch_all(MYSQLI_ASSOC),JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),
            PHP_EOL;
        $q->close();
    }
    $db->commit();
    $db->close();
} catch (Throwable $error) {
    fwrite(STDERR,'Error en la consulta: '.$error->getMessage().PHP_EOL);
    exit(1);
}
