# Modelo de datos

Dos tablas propias (`Table/locations.xml`, `Table/variantslocations.xml`) más una vista de unión sin tabla.

## Cómo es hoy

### `locations` (modelo `Location`)

- `id` serial. `codewarehouse` es opcional y apunta a `almacenes.codalmacen` (borrado en cascada).
- Niveles de texto, de mayor a menor: `aisle` (pasillo), `rack` (armario), `shelf` (estante), `drawer` (cajón); 15 caracteres cada uno.
- `storagetype`: 0 almacenaje (`STORAGE_TYPE_STORAGE`), 1 picking (`STORAGE_TYPE_PICKING`). Por defecto 0.
- `validationcode` (13 caracteres): código de validación de la estantería, pensado para preparar pedidos de venta.
- `width`, `height`, `depth` en milímetros (enteros) y `volume` en metros cúbicos, calculado en `test()` como ancho x alto x fondo / 1.000.000.000, redondeado a 6 decimales. Las medidas negativas se rechazan.
- Restricción única `uniq_locations` sobre almacén, tipo y los cuatro niveles.
- `test()` exige al menos uno de los cuatro niveles (`one-field-required`) y limpia el HTML de los textos.
- `descriptionComplete()` une los niveles informados con ` > ` (por ejemplo «Pasillo: A > Armario: 2»).

### `variantslocations` (modelo `VariantLocation`)

- `idlocation`, `idproduct` y `reference`, los tres obligatorios, con clave ajena en cascada a `locations`, `productos` y `variantes`.
- Única por (`idlocation`, `reference`): una variante no puede estar dos veces en la misma ubicación, pero sí en varias.
- `idproduct` se guarda aparte de `reference` para filtrar por producto sin pasar por variantes.

### Vista `Join\VariantLocation`

INNER JOIN con productos, variantes y ubicaciones; LEFT JOIN con almacenes y valores de atributo (la ubicación puede no tener almacén). Expone `namewarehouse`, `nameproduct`, `blocked`, `barcode` y nombres de atributos.

## Por qué

- Almacén no obligatorio (`ff43033`): ver [0001](Decisiones/0001-almacen-opcional-en-la-ubicacion.md).
- La variante se identifica por `reference` y no por un id de variante (`84ed7a5`).
- Claves ajenas de RESTRICT a CASCADE con nombres nuevos acabados en `2` (`d49fdae`): ver [0002](Decisiones/0002-asignaciones-en-cascada.md).
- Medidas y volumen en 4.03 (`f26a010`): ver [0003](Decisiones/0003-volumen-calculado-en-test.md).
- El tipo de almacenamiento se quitó en 2019 (`e5036b5`) y volvió después (`4e0de20`, `0e021df`); hoy es campo y filtro.

## Al cambiarlo

- Tras ampliar columnas hay que limpiar la caché del core (`Cache::clear()`), no solo `MyFiles/Cache`.
- Si se añade un nivel a la ubicación, hay que tocar la restricción única, `descriptionComplete()`, el autocompletado (`getColumnValuesWhere`) y los filtros.
