Las ubicaciones indican dónde se guarda la mercancía dentro de un almacén: pasillo, armario, estante y cajón. Una vez creadas, se pueden enlazar con las variantes de los productos para saber dónde está cada una.

## 📍 Dónde encontrarlo

Accede al menú **Almacén → Almacenes** y abre la pestaña **Localizaciones**. Ahí aparecen las ubicaciones de todos los almacenes.

![Lista de ubicaciones](../Assets/crear-ubicaciones/01-lista.png)

1. **Nuevo**: crea una ubicación.
2. **Filtros**: filtra por almacén o por pasillo.

En esta lista puedes buscar por pasillo, armario, estante o cajón y ordenar por almacén o por pasillo. Las columnas son almacén, pasillo, armario, estante, cajón, tipo y volumen.

## ⚙️ Pasos para crear una ubicación

1. En el menú **Almacén → Almacenes**, abre la pestaña **Localizaciones**.
2. Pulsa el botón **Nuevo**.
3. Rellena los campos del formulario.
4. Pulsa **Guardar**.

![Formulario de una ubicación](../Assets/crear-ubicaciones/02-formulario.png)

1. **Almacén**.
2. **Tipo**.
3. **Cod. Validación**.
4. **Pasillo**, **Armario**, **Estante** y **Cajón**.
5. **Medidas** (ancho, alto y fondo).
6. **Volumen**: se calcula solo.
7. **Guardar**.

La ubicación aparece en la lista y ya se puede [enlazar con los productos](enlazar-productos-con-ubicaciones.md).

## 📋 Campos

- **Almacén**: Almacén al que pertenece la ubicación. Es opcional, pero una ubicación sin almacén solo se podrá elegir al enlazar un producto si tampoco se indica almacén en ese momento.
- **Tipo**: Uso de la ubicación. Es obligatorio y se muestra en las listas de ubicaciones.
    - **Ubicación**: Para estanterías o palets donde se deja la mercancía en stock. Es el valor por defecto.
    - **Picking**: Para las posiciones desde las que se preparan los pedidos.
- **Cod. Validación**: Código opcional de hasta 13 caracteres para identificar la ubicación. Solo se guarda con ella: no tiene que ser único. Ejemplos: `A1B2C3`, `PAL001`, `PICK-A01`.
- **Pasillo**: Hasta 15 caracteres. Ejemplos: `A`, `PISO1`.
- **Armario**: Hasta 15 caracteres. Ejemplos: `03`, `ARM-02`.
- **Estante**: Hasta 15 caracteres. Ejemplos: `02`, `EST05`.
- **Cajón**: Hasta 15 caracteres. Ejemplos: `05`, `CJA1`.

Debes rellenar al menos uno de los campos Pasillo, Armario, Estante o Cajón.

### 📐 Medidas

Las medidas son opcionales y se indican en milímetros, con números enteros y sin valores negativos.

- **Ancho (mm)**: Ancho de la ubicación.
- **Alto (mm)**: Alto de la ubicación.
- **Fondo (mm)**: Fondo de la ubicación.
- **Volumen (m³)**: Se calcula al guardar multiplicando ancho, alto y fondo, y no se puede editar. Si falta alguna de las tres medidas, el volumen es 0. También se muestra en la lista de ubicaciones.

## 📌 Ejemplos

- Palet en zona de recepción: Tipo = Ubicación; Pasillo = `R1`; Armario = `P01`; Estante y Cajón vacíos; Cod. Validación = `PAL-R1-P01`.
- Posición de picking: Tipo = Picking; Pasillo = `A`; Armario = `01`; Estante = `02`; Cajón = `05`; Cod. Validación = `PICK-A010205`.

## 🚫 Qué impide guardar una ubicación

- **Sin datos de posición**: Si Pasillo, Armario, Estante y Cajón están vacíos, aparece el aviso "Debe informar al menos un valor para los campos".
- **Texto demasiado largo**: Aparece un aviso si un campo supera su longitud máxima. Las comillas y los signos `<` y `>` ocupan varios caracteres al guardarse.
- **Medidas negativas**: Aparece el aviso "Las medidas de la ubicación no pueden ser negativas".
- **Ubicación repetida**: No puede haber dos ubicaciones con el mismo almacén, tipo, pasillo, armario, estante y cajón. La misma posición sí puede existir una vez como Ubicación y otra como Picking.

## 🔗 Ver también

- [Enlazar productos con ubicaciones](enlazar-productos-con-ubicaciones.md)
- [Eliminar asociaciones de ubicaciones](eliminar-asociaciones-de-ubicaciones.md)
