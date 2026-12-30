-- Falla controlada en la última escritura de CU03, únicamente para E-71.
USE caso07_escrutinio_judith;
DROP TRIGGER IF EXISTS prueba_p06;
DELIMITER //
CREATE TRIGGER prueba_p06 BEFORE INSERT ON historial FOR EACH ROW
BEGIN
    IF NEW.expediente_id=71 AND NEW.accion='Confirmar' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='P06: falla controlada al escribir historial';
    END IF;
END//
DELIMITER ;
