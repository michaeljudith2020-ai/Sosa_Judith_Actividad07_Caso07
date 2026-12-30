SET NAMES utf8mb4;
USE caso07_escrutinio_judith;
START TRANSACTION;
INSERT INTO sedes VALUES (1,'Centro'),(2,'Sur');
INSERT INTO cuentas VALUES
(1,'operador_centro','$2y$10$VJ3lFg5lpDgmPZMZEwURD.WQzsG/HKn01rmhf9WFA6doAjYzOYWge','operador',1),
(2,'supervisor_centro','$2y$10$ktfMj4HtM.yl.ZPDY1WE4OqACF2HeGCx4rML.IOV0yI26gw6SaG0q','supervisor',1),
(3,'supervisor_centro2','$2y$10$Xxc3ODKwaEGHPxRWEj0yLe4fKzDCiyAQDkFkIOv3aSPxhdswG4OWq','supervisor',1),
(4,'supervisor_sur','$2y$10$FV0HfChTu7qSC4LVTJKtpul68EJSIf.k3T8kdbQX62lX./V3VFS0G','supervisor',2),
(5,'auditoria_centro','$2y$10$jnzuAGAYxZyRclAEG/oRCOGqcw1TmbM97IpwpgFjnK.uMtg8KiBPG','auditoria',1),
(6,'auditoria_sur','$2y$10$T2KpOHZ56vaZ6xLLDYtpjOnpE3u/RygIGoHkpkEqkq8tO/qfWWIGa','auditoria',2),
(7,'autor_supervisor','$2y$10$gVlCT1s6itX9ZRIj0z9JOOdyS2TjEnpUvhu3dmBGfo2OpZ/kOwN2e','supervisor',1);
INSERT INTO opciones VALUES ('A','Lista'),('B','Lista'),('C','Lista'),('BL','Blanco'),('NU','Nulo');
INSERT INTO expedientes VALUES
    (71,'E-71','Acta de mesa 071 · Centro',1,1,0,'Borrador'),
    (72,'E-72','Acta de mesa 072 · Centro',1,7,0,'Borrador');
COMMIT;
