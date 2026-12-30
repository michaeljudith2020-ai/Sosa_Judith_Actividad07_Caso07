# Evidencias · Actividad 07 · Caso 07

**Estudiante** Judith Sosa  
**Fecha y entorno de ejecución** 29 de diciembre de 2026, Windows y Laragon.  
**Commit de referencia del código** `cf61f6a` (rama `main` del proyecto adjunto).

La bitácora registra los resultados visibles en las capturas. Cuando una captura muestra otro escenario o una salida parcial, se indica qué evidencia falta.

## P01 · Mayoría estricta

- **Requisito** RF01, RF02 y RF03.
- **Cuenta** operador_centro y supervisor_centro.
- **Datos iniciales** Borrador E-71. A 51, B 30, C 19, blancos 15, nulos 5, votantes 120.
- **Pasos** El operador envía V1. El supervisor confirma V1 desde el navegador. Consultar en MySQL y con el PHP MySQLi.
- **Resultado esperado** V2 Confirmado, comprobante C-71-V2. Base válida 100 y A gana con 51. Un Confirmar.
- **Resultado real** El operador envió E-71 a revisión como V1. El supervisor confirmó V2 y obtuvo **C-71-V2**. La lista A ganó directamente con 51 de 100 votos válidos.
- **Consulta SQL** `SOURCE C:/laragon/www/Sosa_Judith_Actividad07_Caso07/sql/04-verificar.sql`.
- **Estado de MySQL** La consulta muestra una confirmación, 120 votantes, 100 votos de lista, 15 blancos y 5 nulos. El historial muestra un Enviar en V1 y un Confirmar en V2.
- **Commit de referencia** `cf61f6a` (código del ZIP).
- **Evidencia**

![E-71 en revisión como V1](capturas/P01-v1-revision.png)

![Comprobante C-71-V2 y lista A ganadora](capturas/P01-comprobante.png)

![Confirmación, votos por tipo e historial en MySQL](capturas/P01-mysql.png)

![Consulta PHP de solo lectura con MySQLi](capturas/P01-mysqli.png)

## P02 · Mitad exacta

- **Requisito** RF03 y regla de mayoría.
- **Cuenta** supervisor_centro.
- **Datos iniciales** E-71 V1 en revisión, A 50, B 31, C 19, blancos 15, nulos 5, votantes 120.
- **Pasos** Restaurar, cargar p02-datos.sql y confirmar la versión vigente.
- **Resultado esperado** V2 Confirmado. Segunda vuelta con A y B, pues 2 × 50 = 100.
- **Resultado real** El comprobante **C-71-V2** muestra segunda vuelta con A (50 votos) y B (31). C (19) quedó fuera. La base válida fue 100.
- **Consulta SQL** `SOURCE C:/laragon/www/Sosa_Judith_Actividad07_Caso07/sql/04-verificar.sql`.
- **Estado de MySQL** El detalle confirmado visible en `P04-mysql.png` conserva A 50, B 31 y C 19, con A y B clasificados. La parte superior de esa captura muestra un detalle de origen diferente (50/25/25). Falta una consulta completa y coherente tomada al finalizar P02.
- **Commit de referencia** `cf61f6a` (código del ZIP).
- **Evidencia**

![Comprobante de segunda vuelta de P02](capturas/P02-resultado.png)

## P03 · Total inconsistente

- **Requisito** RF03 y validación de suma.
- **Cuenta** supervisor_centro.
- **Datos iniciales** E-71 V1 en revisión, votos suman 120.
- **Pasos** Restaurar. En Decidir elección editar solo Votantes a 121 y confirmar.
- **Resultado esperado** 409. E-71 sigue en V1 y revisión. Cero confirmaciones y conserva su único Enviar.
- **Resultado real** La captura muestra **HTTP 409 por reutilización de clave**. Falta una captura del rechazo por declarar 121 votantes con votos que suman 120.
- **Consulta SQL** `SOURCE C:/laragon/www/Sosa_Judith_Actividad07_Caso07/sql/04-verificar.sql`.
- **Estado de MySQL** Pendiente de verificar para P03. Falta la consulta que muestre V1 en revisión, cero confirmaciones y el historial tras el rechazo por suma.
- **Commit de referencia** `cf61f6a` (código del ZIP).
- **Evidencia**

![Mensaje 409 registrado en el archivo de P03](capturas/P03-rechazo.png)

## P04 · Empate en segunda posición

- **Requisito** RF03 y desempate por código.
- **Cuenta** supervisor_centro.
- **Datos iniciales** E-71 V1 en revisión, A 50, B 25, C 25, blancos 15, nulos 5, votantes 120.
- **Pasos** Restaurar, cargar p04-datos.sql y confirmar la versión vigente.
- **Resultado esperado** Segunda vuelta con A, B y C. B y C empatan con 25 y se muestran en orden de código.
- **Resultado real** Se ven los votos de origen A 50, B 25 y C 25. El comprobante capturado corresponde a A 50, B 31 y C 19, por lo que la clasificación de las tres listas queda pendiente de demostrar.
- **Consulta SQL** `SOURCE C:/laragon/www/Sosa_Judith_Actividad07_Caso07/sql/04-verificar.sql`.
- **Estado de MySQL** La captura SQL muestra 50/25/25 en el detalle de la versión y 50/31/19 en el detalle confirmado. Hace falta repetir P04 desde el estado inicial y registrar el resultado y la consulta del mismo escenario.
- **Commit de referencia** `cf61f6a` (código del ZIP).
- **Evidencia**

![Comprobante con 50/31/19 guardado como P04](capturas/P04-resultado.png)

![Consulta con detalle de origen y confirmación distintos](capturas/P04-mysql.png)

## P05 · Acceso de Sur sobre Centro

- **Requisito** RF01, RF03, RF05 y CU06.
- **Cuenta** supervisor_sur y auditoria_sur.
- **Datos iniciales** E-71 V1 en revisión en Centro. Registrar consulta inicial.
- **Pasos** Con supervisor_sur abrir URL de detalle de Centro y enviar la confirmación por código. Comparar MySQL. Comprobar exportación de auditoria_sur cuando Centro tenga un resultado.
- **Resultado esperado** 403 en GET y POST. Base de Centro intacta. CSV de Sur con cero votos de Centro.
- **Resultado real** Se observa **HTTP 403** con `supervisor_sur` en la captura del intento de confirmación. `autor_supervisor` también recibió **HTTP 403**. El resumen web de `auditoria_sur` muestra sede Sur y total 0 para el intervalo 28 a 29 de diciembre. Falta el GET denegado con la URL de E-71 y el CSV descargado de Sur.
- **Consulta SQL** `SOURCE C:/laragon/www/Sosa_Judith_Actividad07_Caso07/sql/04-verificar.sql`.
- **Estado de MySQL** La captura posterior contiene una confirmación previa con detalle 50/31/19, mientras el detalle de origen muestra 50/25/25. Sin una consulta previa del mismo escenario, la comparación antes y después queda pendiente.
- **Commit de referencia** `cf61f6a` (código del ZIP).
- **Evidencia**

![HTTP 403 en la captura del intento de supervisor_sur](capturas/P05-post.png)

![Consulta SQL posterior disponible](capturas/P05-despues.png)

![Resumen web de Auditoría Sur con total cero](capturas/P05-sur.csv.png)

![HTTP 403 con la cuenta autor_supervisor](capturas/P05-autor.png)

## P06 · Reversión y reintento con la misma clave

- **Requisito** RF03 y transacción.
- **Cuenta** supervisor_centro.
- **Datos iniciales** E-71 V1 en revisión, sin confirmación.
- **Pasos** Restaurar y activar p06-activar.sql. Confirmar. Comparar MySQL. Desactivar el fallo y usar el formulario Reintentar con la misma clave.
- **Resultado esperado** 500 y reversión total. Al repetir, V2 con un comprobante y un solo Confirmar.
- **Resultado real** El archivo rotulado como fallo muestra **HTTP 409 por clave usada**, sin la pantalla HTTP 500 ni el formulario de reintento. Falta evidenciar el fallo controlado y el reintento con la misma clave.
- **Consulta SQL** `SOURCE C:/laragon/www/Sosa_Judith_Actividad07_Caso07/sql/04-verificar.sql`.
- **Estado de MySQL** Pendiente de verificar. Faltan las consultas posteriores al fallo y al reintento para comprobar la reversión y la confirmación posterior.
- **Commit de referencia** `cf61f6a` (código del ZIP).
- **Evidencia**

![Mensaje 409 registrado en el archivo de P06](capturas/P06-fallo.png)

## P07 · Reenvío idempotente

- **Requisito** RF03 y clave de envío.
- **Cuenta** supervisor_centro.
- **Datos iniciales** E-71 confirmado por P01, C-71-V2.
- **Pasos** Repetir el envío original con datos iguales. Reabrir el panel y cambiar A a 52 y B a 29 manteniendo la clave.
- **Resultado esperado** El primer reenvío recupera C-71-V2. El segundo recibe 409. Queda una confirmación y un solo Confirmar.
- **Resultado real** El reenvío idéntico recuperó el **comprobante original C-71-V2**. El intento con cambios mostró **HTTP 409** por uso de la misma clave con otros datos.
- **Consulta SQL** `SOURCE C:/laragon/www/Sosa_Judith_Actividad07_Caso07/sql/04-verificar.sql`.
- **Estado de MySQL** La consulta posterior muestra una confirmación, los votos originales de P01 y A como ganadora. El recorte termina antes del historial, por lo que el número de movimientos tras el reenvío queda pendiente de mostrar.
- **Commit de referencia** `cf61f6a` (código del ZIP).
- **Evidencia**

![Recuperación del comprobante original](capturas/P07-repetido.png)

![Conflicto por reutilizar la clave con cambios](capturas/P07-conflicto.png)

![Una confirmación y detalle original en MySQL](capturas/P07-mysql.png)

## P08 · Dos sesiones con claves distintas

- **Requisito** RF03, RF05 y control de versión.
- **Cuenta** supervisor_centro y supervisor_centro2.
- **Datos iniciales** E-71 V1 en revisión. Abrir dos sesiones, ambas con formulario de V1 y distinta clave.
- **Pasos** Enviar ambos formularios de V1 sin recargar el segundo. Consultar MySQL. Exportar CSV y comparar con P01.
- **Resultado esperado** Un envío confirma V2 y el otro recibe 409. Una confirmación y un Confirmar. A 51, B 30, C 19 y total 100 también en el resumen.
- **Resultado real** Pendiente de documentar la prueba de dos sesiones. Falta mostrar las dos claves, la confirmación V2 y el HTTP 409 de la segunda sesión.
- **Consulta SQL** `SOURCE C:/laragon/www/Sosa_Judith_Actividad07_Caso07/sql/04-verificar.sql`.
- **Estado de MySQL** Pendiente de documentar el conteo de confirmaciones, el historial y la comparación del resumen y CSV con P01.
- **Commit de referencia** Pendiente de registrar al ejecutar P08.
- **Evidencia**

Pendiente de adjuntar capturas o salidas de la ejecución.

## Comparación P01 y P08 de RF05

- **Filtro de P01** `auditoria_centro`, sede Centro, del 28/12/2026 al 29/12/2026.
- **Filas y total de P01** En la web y en la captura del CSV se ven A 51, B 30, C 19 y total 100. El ZIP contiene la imagen del CSV.
- **Comparación con P08** Pendiente de adjuntar el resumen y la exportación de P08.

![Resumen de P01 con sede, fechas y total](capturas/P01-resumen.png)

![Archivo CSV de P01 visualizado en el editor](capturas/P01-centro.csv.png)

## Variación individual y devolución

Antes de ejecutar calcula qué cambia si los blancos bajan de 15 a 5 y B sube de 30 a 40. Mantén A 51, C 19, nulos 5 y votantes 120. Escribe tu predicción antes de confirmar.

- **Predicción y justificación** La base válida subiría a 110. Como 2 × 51 = 102 no supera 110, A y B pasarían a segunda vuelta.
- **Motivo, versión original y versión reenviada** Pendiente de registrar en la ejecución de la variación.
- **Resultado real y salida MySQL** Pendiente de documentar.
- **Commit y evidencia** Pendiente de adjuntar.

## Comprobación reproducible y diseño

- **Comprobación PHP MySQLi** La salida de `php pruebas\consulta_mysqli.php E-71` en P01 muestra Confirmado V2, rama Directo, base válida 100 y 120 votantes. Véase [la captura MySQLi de P01](capturas/P01-mysqli.png).
- **Bloqueo** El repositorio bloquea el expediente con SELECT FOR UPDATE. Al confirmar bloquea también la versión de origen y sus votos. El servicio recupera la clave procesada antes de rechazar una versión antigua.
- **Restricciones** PK de confirmaciones por expediente, clave de envío UNIQUE y PK por expediente y código en votos_confirmados. La confirmación, el detalle, la versión y el historial usan una sola transacción.
- **Ámbito y autoría** El servicio obtiene la sede a partir de la cuenta de sesión y la compara con `expedientes.sede_id`. Para confirmar también exige que la cuenta sea distinta de `autor_id`. La captura de P05 muestra HTTP 403 al usar `autor_supervisor`.

## Uso de IA

- **Sugerencia recibida** Comparar el doble de los votos con la base válida y guardar el identificador y la huella del envío en la transacción.
- **Cómo la verifiqué** [Describe la comprobación que hiciste en P01/P02 o P06/P07.]
- **Qué ajusté o mantuve y por qué** Pendiente de que Judith anote el ajuste que hizo o la decisión que mantuvo tras su comprobación.
