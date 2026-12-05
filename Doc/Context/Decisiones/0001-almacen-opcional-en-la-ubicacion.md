# 0001. El almacén de una ubicación es opcional

- Fecha: 2019-10-11
- Commits: `ff43033`
- Estado: vigente

## Contexto

Un mismo entorno físico puede abarcar varios almacenes lógicos (mensaje del commit).

## Decisión

`locations.codewarehouse` admite NULL. El autocompletado de `Controller/EditVariantLocation.php` busca ubicaciones sin almacén cuando no se indica ninguno, y `Model/Join/VariantLocation.php` usa LEFT JOIN con `almacenes`.

## Consecuencias

`uniq_locations` incluye columnas que pueden ser nulas; en los motores habituales NULL no cuenta como igual, así que la restricción no frena duplicados con almacén o niveles vacíos.
