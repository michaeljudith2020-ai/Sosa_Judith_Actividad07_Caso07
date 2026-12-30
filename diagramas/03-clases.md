# Clases y datos

```mermaid
classDiagram
    class ServicioEscrutinio {
        +autorizar(cuenta, expediente, accion)
        +modificar(actor, codigo, accion, version, datos)
        +datosVersion(id, version, bloquear)
        +resumen(cuenta, sede, desde, hasta)
    }
    class Repositorio {
        <<interface>>
        +expediente(codigo, bloquear)
        +consulta(sql, parametros)
        +atomico(operacion)
    }
    class RepositorioPDO
    class Reporte {
        <<abstract>>
        +renderizar(filas)
    }
    class ReporteHTML
    class ReporteCSV
    ServicioEscrutinio --> Repositorio
    Repositorio <|.. RepositorioPDO
    Reporte <|-- ReporteHTML
    Reporte <|-- ReporteCSV
```

El controlador es `public/index.php`. Estos son los vínculos de las entidades persistidas.

```mermaid
erDiagram
    SEDE ||--o{ CUENTA : asigna
    SEDE ||--o{ EXPEDIENTE : contiene
    CUENTA ||--o{ EXPEDIENTE : crea
    EXPEDIENTE ||--o{ VERSION : conserva
    EXPEDIENTE ||--o| CONFIRMACION : obtiene
    VERSION ||--o{ VOTO_VERSION : registra
    VERSION ||--o| CONFIRMACION : respalda
    CONFIRMACION ||--|{ VOTO_CONFIRMADO : copia
    OPCION ||--o{ VOTO_VERSION : clasifica
    OPCION ||--o{ VOTO_CONFIRMADO : clasifica
    EXPEDIENTE ||--o{ HISTORIAL : acumula
```

`confirmaciones.expediente_id` es PK y `clave` es UNIQUE. El bloqueo del expediente, la comparación de versión y esas restricciones aseguran una sola confirmación incluso con dos conexiones. El detalle confirmado se copia desde la versión bloqueada. La huella identifica el contenido canónico del POST y su versión, y se compara junto con cuenta, clave y expediente. El resumen agrega votos por lista y ambos reportes comparten las filas y el cálculo del total.
