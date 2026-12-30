-- Solo base académica. Borra el resultado anterior y vuelve a V1 en revisión.
USE caso07_escrutinio_judith;
DROP TRIGGER IF EXISTS prueba_p06;
START TRANSACTION;
DELETE FROM votos_confirmados;
DELETE FROM confirmaciones;
DELETE FROM historial;
DELETE FROM votos_version;
DELETE FROM versiones;
UPDATE expedientes SET version=1,estado='Revision' WHERE id IN (71,72);
INSERT INTO versiones VALUES (71,1,120,1,'2026-12-29 09:00:00'),(72,1,120,7,'2026-12-29 09:00:00');
INSERT INTO votos_version VALUES
    (71,1,'A',51),(71,1,'B',30),(71,1,'C',19),(71,1,'BL',15),(71,1,'NU',5),
    (72,1,'A',51),(72,1,'B',30),(72,1,'C',19),(72,1,'BL',15),(72,1,'NU',5);
INSERT INTO historial (expediente_id,version,cuenta_id,accion,ocurrido_en)
VALUES (71,1,1,'Enviar','2026-12-29 09:00:00'),(72,1,7,'Enviar','2026-12-29 09:00:00');
COMMIT;
