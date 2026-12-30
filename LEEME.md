# Actividad 07 · Caso 07 · Judith Sosa
## Recuento de votos de una asociación

## Instalación

Extrae en `C:\laragon\www\Sosa_Judith_Actividad07_Caso07`. Inicia Apache y MySQL en Laragon. Requiere PHP 8.1 o superior, Composer 2, PDO MySQL y MySQLi. MySQL usa InnoDB y restricciones CHECK. La guía PDF adjunta detalla el procedimiento.

En CMD de Laragon:

```cmd
cd /d C:\laragon\www\Sosa_Judith_Actividad07_Caso07
composer install
copy config\ejemplo.php config\database.php
mysql --default-character-set=utf8mb4 -h 127.0.0.1 -P 3306 -u root -p
```

Adapta `config/database.php` a tu MySQL. En el indicador `mysql>`, ejecuta los SOURCE en orden. Carga 02-datos.sql una vez en una base nueva.

```sql
SOURCE C:/laragon/www/Sosa_Judith_Actividad07_Caso07/sql/01-esquema.sql
SOURCE C:/laragon/www/Sosa_Judith_Actividad07_Caso07/sql/02-datos.sql
SOURCE C:/laragon/www/Sosa_Judith_Actividad07_Caso07/sql/03-resumen.sql
SOURCE C:/laragon/www/Sosa_Judith_Actividad07_Caso07/sql/04-verificar.sql
```

Abre [el sistema local](http://localhost/Sosa_Judith_Actividad07_Caso07/public/index.php). La clave de práctica de las cuentas es `Caso07Demo!`.

| Cuenta | Función |
|---|---|
| `operador_centro` | Autor de E-71. Envía versiones y corrige devoluciones. |
| `supervisor_centro` | Confirma o devuelve E-71. |
| `supervisor_centro2` | Segunda cuenta autorizada, para P08. |
| `supervisor_sur` | Permiso limitado a Sur. |
| `auditoria_centro` / `auditoria_sur` | Resumen y CSV de su sede. |
| `autor_supervisor` | Autor de E-72 con rol actual supervisor, para comprobar autoconfirmación denegada. |

Primero envía el borrador E-71 desde el navegador con A 51, B 30, C 19, blancos 15, nulos 5 y 120 votantes. Para las pruebas independientes, `pruebas/restaurar.sql` repone E-71 y E-72 en V1 en revisión. P07 usa la confirmación de P01. P06 conserva el mismo estado entre el fallo y el reintento.

`sql/04-verificar.sql` consulta expediente, versiones, detalle por tipo, comprobante e historial. En CMD también puedes ejecutar `php pruebas\consulta_mysqli.php E-71`. Ambos leen el mismo esquema. El resumen filtra por fecha real de confirmación en hora de Lima. Usa en los filtros la fecha de la ejecución.

Completa `evidencias.md` con tus resultados, salidas o capturas y el commit probado. Consulta los tres diagramas de `diagramas/` en GitHub. La guía explica cómo reunir la versión final del ZIP y el enlace Git.
