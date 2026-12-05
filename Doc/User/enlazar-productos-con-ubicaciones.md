Para saber dónde se guarda cada producto, se enlazan sus variantes con las [ubicaciones del almacén](crear-ubicaciones.md). Una variante puede estar en varias ubicaciones y una ubicación puede tener varias variantes.

## 📍 Dónde encontrarlo

Accede al menú **Almacén → Productos**, abre el producto y entra en la pestaña **Localizaciones**. Ahí se ven las ubicaciones de cada una de sus variantes, con su almacén, código de barras, atributos, pasillo, armario, estante, cajón y tipo.

![Pestaña Localizaciones del producto](../Assets/enlazar-productos-con-ubicaciones/01-pestana-del-producto.png)

1. Pestaña **Localizaciones**.
2. Botón verde **+**: crea una asociación.
3. Botón rojo de la papelera: elimina las asociaciones marcadas.

## ⚙️ Crear una asociación

1. En la pestaña **Localizaciones** del producto, pulsa el botón verde **+**.
2. Rellena los campos del formulario.
3. Pulsa **Guardar**.

![Formulario de una asociación](../Assets/enlazar-productos-con-ubicaciones/02-formulario.png)

1. **Variante**.
2. **Almacén**.
3. **Ubicación**.
4. **Tipo**.
5. **Ayuda**.

### 📋 Campos

- **Producto** y **Descripción**: Datos del producto. No se pueden editar.
- **Variante**: Variante que se va a ubicar, elegida de la lista de variantes del producto. Es obligatoria.
- **Almacén**: Almacén en el que se busca la ubicación.
- **Ubicación**: Posición dentro del almacén. Es obligatoria y se busca escribiendo los valores de Pasillo, Armario, Estante y Cajón separados por espacios y en ese orden. Solo aparecen las ubicaciones del almacén elegido, o las que no tienen almacén si no has elegido ninguno, y como máximo 50 resultados. Una vez seleccionada una ubicación, debes borrar todo el texto para elegir otra.
- **Tipo**: Muestra si es de tipo Ubicación o Picking. Se define en la propia ubicación, así que aquí no se puede editar. Se muestra después de guardar.

El botón **Ayuda** del formulario muestra un recordatorio de cómo buscar la ubicación.

No se puede enlazar dos veces la misma variante con la misma ubicación.

## ✏️ Modificar una asociación

Haz clic en el registro de la lista para abrir el formulario. Puedes cambiar la ubicación, pero no el producto ni la variante. Si la ubicación tiene almacén, tampoco puedes cambiar el almacén, y el buscador solo ofrece ubicaciones de ese mismo almacén.

## 🔎 Consultar las ubicaciones de todos los productos

En el menú **Almacén → Productos**, la pestaña **Localizaciones** de la lista de productos reúne las ubicaciones de todos ellos. Puedes buscar por pasillo, armario, estante o cajón, ordenar por almacén o por ubicación y filtrar por Almacén, Pasillo, Tipo, Estado, Producto y Referencia.

![Pestaña Localizaciones en la lista de productos](../Assets/enlazar-productos-con-ubicaciones/03-lista-de-productos.png)

1. Pestaña **Localizaciones**.
2. **Filtros**.

Esta pestaña es de consulta: no tiene los botones para crear ni eliminar. Las filas de los productos bloqueados aparecen resaltadas, y al hacer clic en un registro se abre su formulario.

## 🔗 Ver también

- [Crear ubicaciones en el almacén](crear-ubicaciones.md)
- [Eliminar asociaciones de ubicaciones](eliminar-asociaciones-de-ubicaciones.md)
