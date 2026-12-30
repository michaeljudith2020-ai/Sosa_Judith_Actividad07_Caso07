USE caso07_escrutinio_judith;
DROP PROCEDURE IF EXISTS resumen_escrutinio;
DELIMITER //
CREATE PROCEDURE resumen_escrutinio(IN p_cuenta INT, IN p_sede INT, IN p_desde DATE, IN p_hasta DATE)
SQL SECURITY INVOKER
READS SQL DATA
BEGIN
    SELECT s.nombre AS sede, d.codigo AS lista, SUM(d.votos) AS votos,
           COUNT(*) AS confirmaciones
    FROM cuentas a
    JOIN expedientes e ON e.sede_id=a.sede_id
    JOIN sedes s ON s.id=e.sede_id
    JOIN confirmaciones c ON c.expediente_id=e.id
    JOIN votos_confirmados d ON d.expediente_id=c.expediente_id
    JOIN opciones o ON o.codigo=d.codigo AND o.tipo='Lista'
    WHERE a.id=p_cuenta AND a.rol='auditoria'
      AND (p_sede IS NULL OR e.sede_id=p_sede)
      AND (p_desde IS NULL OR c.confirmada_en>=p_desde)
      AND (p_hasta IS NULL OR c.confirmada_en<DATE_ADD(p_hasta,INTERVAL 1 DAY))
    GROUP BY s.id,s.nombre,d.codigo
    ORDER BY s.nombre,d.codigo;
END//
DELIMITER ;
