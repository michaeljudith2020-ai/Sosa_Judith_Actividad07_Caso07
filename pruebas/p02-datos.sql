-- Después de restaurar, ajusta la entrada ficticia de P02.
USE caso07_escrutinio_judith;
UPDATE votos_version SET votos=CASE codigo WHEN 'A' THEN 50 WHEN 'B' THEN 31 ELSE votos END
WHERE expediente_id=71 AND numero=1 AND codigo IN ('A','B');
