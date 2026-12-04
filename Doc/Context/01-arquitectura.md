# Arquitectura

Ubicaciones sitúa las variantes de producto dentro de un almacén (pasillo, armario, estante, cajón). No depende de otros plugins (`facturascripts.ini` no declara `require`); pide core 2026.6 y PHP 8.1.

## Cómo es hoy

| Pieza | Archivo | Qué hace |
|---|---|---|
| Modelo `Location` | `Model/Location.php` | Una ubicación física (tabla `locations`). Normaliza textos, calcula el volumen y arma la descripción completa. |
| Modelo `VariantLocation` | `Model/VariantLocation.php` | Asigna una variante a una ubicación (tabla `variantslocations`). |
| Modelo de unión | `Model/Join/VariantLocation.php` | Vista SQL de lectura que junta asignación, ubicación, almacén, producto, variante y atributos. |
| Controladores | `Controller/EditLocation.php`, `Controller/EditVariantLocation.php` | Edición de una ubicación y de una asignación; la segunda añade el autocompletado de ubicaciones y rellena producto, variante y almacén. |
| Extensiones | `Extension/Controller/ListAlmacen.php`, `ListProducto.php`, `EditProducto.php` | Inyectan pestañas en las pantallas del core (almacenes, listado de productos, ficha de producto). |
| Vistas | `XMLView/*.xml`, `View/Block/EditVariantLocationInfo.html.twig` | Columnas de los listados y formularios; panel de ayuda plegable. |
| Inicio | `Init.php` | Solo carga las tres extensiones; `update()` y `uninstall()` están vacíos. |

Ambos controladores cuelgan del menú `warehouse`. Son páginas de edición que se abren desde las pestañas; no tienen listado propio.

## Por qué

- Las pestañas se añaden por extensión porque el plugin no es dueño de `ListAlmacen`, `ListProducto` ni `EditProducto`.
- `Join\VariantLocation` existe para mostrar nombres (almacén, producto, atributos) sin cargar un modelo por fila. Antes se llamaba `ModelView` y pasó a `Join` (`348034c`).

## Al cambiarlo

- `ListVariantLocation` es el nombre de vista en dos extensiones (`ListProducto` y `EditProducto`); no chocan porque son controladores distintos.
- Los filtros de `ListProducto` usan columnas con prefijo de tabla (`locations.storagetype`, `productos.bloqueado`) porque la consulta es un JOIN.
