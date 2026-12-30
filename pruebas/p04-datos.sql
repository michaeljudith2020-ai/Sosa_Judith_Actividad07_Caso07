-- Después de restaurar, ajusta la entrada ficticia de P04.
USE caso07_escrutinio_judith;
UPDATE votos_version SET votos=CASE codigo WHEN 'A' THEN 50 ELSE 25 END
WHERE expediente_id=71 AND numero=1 AND codigo IN ('A','B','C');
