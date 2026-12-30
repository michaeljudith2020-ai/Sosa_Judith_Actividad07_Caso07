# Casos de uso del escrutinio

```mermaid
flowchart TB
    O[Operador autor] --> V[CU01 Ver expediente]
    S[Supervisor] --> V
    A[Auditoría] --> V
    O --> E[CU02 Enviar a revisión]
    S --> C[CU03 Decidir elección]
    S --> D[CU04 Devolver con motivo]
    E -. incluye .-> X[CU06 Validar rol sede y autor]
    C -. incluye .-> X
    D -. incluye .-> X
    A --> R[CU05 Consultar votos por lista]
    CSV[CU07 Exportar CSV] -. extiende .-> R
```

Se compara el ID de sede de la cuenta de sesión con la sede persistida en el expediente. Para decidir o devolver, se exige rol supervisor y una cuenta diferente de `autor_id`. Se usa el ID de la cuenta, por lo que cambiar su rol después de la autoría no habilita la autoconfirmación.
