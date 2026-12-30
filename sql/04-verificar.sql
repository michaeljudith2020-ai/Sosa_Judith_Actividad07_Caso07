USE caso07_escrutinio_judith;
SET time_zone='-05:00';
SELECT e.codigo,s.nombre AS sede,e.estado,e.version,u.usuario AS autor
FROM expedientes e JOIN sedes s ON s.id=e.sede_id JOIN cuentas u ON u.id=e.autor_id WHERE e.id=71;
SELECT numero AS version,votantes,enviada_en FROM versiones WHERE expediente_id=71 ORDER BY numero;
SELECT v.numero AS version,v.codigo,o.tipo,v.votos
FROM votos_version v JOIN opciones o ON o.codigo=v.codigo WHERE v.expediente_id=71 ORDER BY v.numero,v.codigo;
SELECT COUNT(*) AS confirmaciones FROM confirmaciones WHERE expediente_id=71;
SELECT CONCAT('C-',expediente_id,'-V',version_final) AS comprobante,version_origen,version_final,
       votantes,base_valida,blancos,nulos,rama,clave,confirmada_en
FROM confirmaciones WHERE expediente_id=71;
SELECT o.tipo,SUM(d.votos) AS votos
FROM votos_confirmados d JOIN opciones o ON o.codigo=d.codigo WHERE d.expediente_id=71
GROUP BY o.tipo ORDER BY o.tipo;
SELECT codigo,votos,clasifica FROM votos_confirmados WHERE expediente_id=71 ORDER BY codigo;
SELECT h.accion,h.version,u.usuario,h.motivo,h.ocurrido_en
FROM historial h JOIN cuentas u ON u.id=h.cuenta_id WHERE h.expediente_id=71 ORDER BY h.id;
