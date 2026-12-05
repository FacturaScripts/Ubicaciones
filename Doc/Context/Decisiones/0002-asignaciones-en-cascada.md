# 0002. Las asignaciones se borran en cascada

- Fecha: 2024-03-07
- Commits: `d49fdae`
- Estado: vigente

## Contexto

Las claves ajenas de `variantslocations` hacia ubicaciones y variantes eran RESTRICT. El commit solo se titula «update restrictions».

## Decisión

Pasan a ON DELETE CASCADE con nombres nuevos (`ca_variantslocations_locations2`, `ca_variantslocations_variants2`) en `Table/variantslocations.xml`.

## Alternativas

Se mantuvo RESTRICT de 2019 a 2024. El historial no explica el motivo del cambio.

## Consecuencias

Borrar una variante o una ubicación elimina sus asignaciones sin aviso. Los nombres nuevos evitan chocar con las restricciones antiguas (deducción); no renombrarlos sin pensar en bases ya creadas.
