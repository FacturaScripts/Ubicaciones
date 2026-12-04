# 0003. Medidas en milímetros y volumen calculado al guardar

- Fecha: 2026-11-04
- Commits: `f26a010`
- Estado: vigente

## Contexto

Se quisieron guardar las dimensiones de cada ubicación (versión 4.03).

## Decisión

`Model/Location.php` guarda ancho, alto y fondo en mm (enteros) y `volume` en m3. `calculateVolume()` se ejecuta dentro de `test()`, convierte a entero y rechaza negativos (`negative-measures-not-allowed`).

## Consecuencias

`volume` no se edita a mano: se recalcula en cada guardado. Cambiar de unidad exigiría migrar los datos existentes.
