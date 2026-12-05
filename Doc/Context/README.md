# Ubicaciones: contexto del equipo

Esta carpeta guarda **por qué el código es como es**: las decisiones que no se ven leyendo una sola clase, para que
todo el equipo y los agentes trabajen con el mismo contexto. Lee este índice y abre solo el tema o la decisión que
necesites.

Se puede dividir en tantos archivos y subcarpetas como haga falta; este índice dice qué hay en cada uno y se actualiza
en el mismo trabajo que cambia el código.

## Temas

- [`01-arquitectura.md`](01-arquitectura.md): piezas del plugin, qué extiende del core y dependencias.
- [`02-modelo-de-datos.md`](02-modelo-de-datos.md): tablas `locations` y `variantslocations`, restricciones y vista de unión.
- [`03-flujos.md`](03-flujos.md): crear ubicaciones, asignarlas a variantes, autocompletado y consulta desde productos.
- [`04-evolucion.md`](04-evolucion.md): etapas del código según el historial.

## Decisiones

- [`0001-almacen-opcional-en-la-ubicacion.md`](Decisiones/0001-almacen-opcional-en-la-ubicacion.md): por qué la ubicación no exige almacén.
- [`0002-asignaciones-en-cascada.md`](Decisiones/0002-asignaciones-en-cascada.md): claves ajenas de las asignaciones en cascada.
- [`0003-volumen-calculado-en-test.md`](Decisiones/0003-volumen-calculado-en-test.md): medidas en mm y volumen calculado al guardar.
