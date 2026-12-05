# Evolución

Historial de 94 commits (2019-2026). Los mensajes son breves; los motivos que no constan en ellos no se han inventado.

## Etapas

1. **2019, versión inicial.** Primer modelo en castellano (`Ubicacion`, `ProductoUbicacion`) sustituido en `5145f3e` por `Location` y `VariantLocation` en inglés, con vista de unión y controladores propios. Se quita la referencia al stock (`c5bbb23`) y el tipo de almacenamiento (`e5036b5`); el almacén deja de ser obligatorio (`ff43033`); la variante se enlaza por referencia (`84ed7a5`).
2. **2020.** Pestañas en `ListProducto` y `EditProducto` (`29aaf51`, `9f76088`); `ModelView` pasa a `Join` (`348034c`).
3. **2022 a 2024.** Adaptaciones al core, búsqueda por referencia (`ea79dd0`), campos de búsqueda (`5fa3e89`) y claves ajenas en cascada (`d49fdae`).
4. **2025.** Filtros por tipo de almacenamiento y por producto bloqueado (`0e021df`, `8dd6253`); refactor a core 2025 (`77ea33f`).
5. **2026.** Refactor a core 2026 (`6fbf331`) y versión 4.03 (`f26a010`): medidas y volumen, límite del buscador, mínimo core 2026.6 y arreglos de las pestañas.
