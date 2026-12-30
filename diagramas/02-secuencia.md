# Secuencia de CU03

```mermaid
sequenceDiagram
    actor N as Navegador
    participant C as Controlador PHP
    participant S as Servicio
    participant R as Repositorio PDO
    participant M as MySQL
    N->>C: POST con código, versión, datos y clave
    C->>S: Cuenta de sesión y solicitud
    S->>R: Validar sede, rol y autor
    alt Permiso denegado
        C-->>N: 403
    else Permiso correcto
        R->>M: BEGIN y bloqueo del expediente
        S->>R: Revalidar permiso y buscar clave
        alt Mismo envío ya confirmado
            R->>M: Liberar bloqueo
            C-->>N: 303 al comprobante original
        else Clave distinta en contenido o versión antigua
            R->>M: ROLLBACK
            C-->>N: 409
        else Solicitud nueva y vigente
            R->>M: Leer y bloquear versión y votos
            alt Base inválida o contenido no vigente
                R->>M: ROLLBACK
                C-->>N: 409
            else Regla cumplida
                S->>S: Decidir mayoría o segunda vuelta
                R->>M: Escribir clave, comprobante, detalle, versión e historial
                alt Error de escritura
                    R->>M: ROLLBACK
                    C-->>N: 500 y opción de reintento
                else Escritura exitosa
                    R->>M: COMMIT
                    C-->>N: 303 al comprobante
                end
            end
        end
    end
```
