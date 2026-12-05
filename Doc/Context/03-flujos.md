# Flujos principales

## Crear ubicaciones

Pestaña «Ubicaciones» en `ListAlmacen` (`Extension/Controller/ListAlmacen.php`, vista `ListLocation`) con búsqueda por niveles y filtros por almacén y pasillo. El alta usa `EditLocation`. `Location::url()` devuelve siempre a `ListAlmacen?activetab=List`.

## Asignar una variante a una ubicación

1. En la ficha de producto, la pestaña `ListVariantLocation` (`Extension/Controller/EditProducto.php`) lista las asignaciones de ese producto (`Where::eq('idproduct', ...)`).
2. El alta o edición usa `EditVariantLocation`, sin botón «nuevo» en su vista principal. En `loadData` oculta las columnas `code` y `product-code`, inyecta referencia y descripción del producto, rellena el select de variantes con las del producto y carga almacén y tipo desde la ubicación.
3. El campo ubicación es un autocompletado con `source=locations`: `autocompleteAction` lo desvía a `autocompleteForLocations`. Filtra por el almacén indicado (o ubicaciones sin almacén si va vacío) y por los términos escritos: la primera palabra busca en pasillo, la segunda en armario, la tercera en estante y la cuarta en cajón. Máximo `CodeModel::SEARCH_LIMIT` (50) resultados.

## Consultar desde el listado de productos

`ListProducto` añade una pestaña de solo lectura (sin nuevo, sin borrar, sin casillas) con filtros de almacén, pasillo, tipo (almacenaje o picking), estado del producto (bloqueado o no), producto y variante. El filtro de bloqueado usa `COALESCE(productos.bloqueado, false)` por compatibilidad con PostgreSQL (`CHANGELOG.es-ES.md`, 4.03).

## Por qué

- Autocompletado propio: el del core no filtra por almacén ni arma la descripción jerárquica (deducción por el código).
- Límite de 50 resultados y arreglos de las pestañas: `CHANGELOG.es-ES.md`, versión 4.03.

## Al cambiarlo

- El autocompletado asume el orden fijo pasillo, armario, estante, cajón; una palabra de más se ignora.
- Probar los filtros del listado en MySQL y PostgreSQL.
