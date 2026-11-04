# Changelog

Todos los cambios notables en este proyecto se documentarán en este archivo.

## [4.03] - 2026-11-04
### Nuevas funcionalidades y mejoras
- Añadidas las medidas de las ubicaciones (ancho, alto y fondo) con el cálculo automático del volumen.
- Limitado a 50 resultados el buscador de ubicaciones al asignar una ubicación a una variante.
- Subida la versión mínima del core a 2026.6.

### Corrección de errores
- Corregida la pestaña de ubicaciones del listado de productos, que mostraba los botones de nuevo y eliminar y las casillas de selección.
- Corregida la pestaña de ubicaciones del listado de productos, que podía seguir vacía o con un total desactualizado hasta una hora después de añadir ubicaciones.
- Corregido el filtro de estado de la pestaña de ubicaciones del listado de productos en PostgreSQL.
- Corregida la edición de la ubicación de una variante, que no mostraba el almacén y solo ofrecía ubicaciones sin almacén.
- Corregida la limpieza de los campos de texto de las ubicaciones, que permitía guardar código HTML.
- Añadida la traducción que faltaba del estado "No bloqueado".
