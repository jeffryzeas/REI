# Mejoras de Reportes y Boletas — 2026-09-25

## Reportes
- Todos los informes de inventario/historial usan A4 vertical: general, solventes, pintura, insumos, desechos y boletas.
- Se creó una cabecera PDF común basada en la cabecera del reporte de Despacho: logo principal, logo PYME y líneas corporativas.
- Desechos dejó de generar PDF A4 horizontal y ahora se adapta a A4 vertical.
- El módulo Reportes acepta mes o rango Desde/Hasta y usa el mes actual por defecto.
- Se separaron claramente movimientos del período y existencias actuales.
- El reporte general incluye solventes, pintura, insumos, desechos, pichingas, boletas y despachos.
- Se corrigió la consistencia de pichingas: el informe general cuenta solo movimientos marcados para inventario (`cuenta=true`).
- Se agregaron resúmenes operativos y accesos al reporte de boletas.

## Boletas
- La vista de una boleta ahora reproduce el formato físico de la boleta de Requisición de Envases: cabecera, número, datos generales, 15 filas, columnas y firmas.
- La misma plantilla sirve para la vista en pantalla y para el PDF individual, evitando diferencias entre ambos.
- El PDF individual de boleta se mantiene A4 horizontal para respetar la proporción del documento físico.
- Se agregó PDF vertical para el reporte histórico de boletas.
- Historial de boletas: mes actual por defecto, rango Desde/Hasta, búsqueda, movimiento, paginación y totales.
- Reporte de boletas: resumen por nombre, entradas/salidas, paginación y PDF filtrado.
- Se corrigió la pérdida de datos de detalle: antes una fila solo se guardaba si tenía Cant.; ahora se guarda si existe cualquier dato en Cant., Entrega, Recolección, Peso u Otro.
- Cantidad y peso tienen validación numérica y límites razonables.
- Una boleta no puede guardarse totalmente vacía: debe existir al menos una línea de envase con información.
- El consecutivo automático evita reutilizar un número que ya exista.
- El tipo Entrada/Salida y Observaciones se conservan como control interno sin deformar la copia visual de la boleta física.

## Base de datos
- No se agregaron migraciones ni se cambió la estructura de tablas para estas mejoras.

## Corrección PDF de boleta

- La boleta HTML y la boleta PDF vuelven a usar la misma plantilla compartida.
- Se reemplazó CSS problemático para mPDF por una geometría basada en tablas y medidas simples.
- El logo se incrusta como Data URI cuando se genera el PDF, evitando fallos de rutas locales o instalaciones Windows.
- La boleta PDF se fuerza a una sola página A4 horizontal, sin salto automático.
- Se mantienen las 15 filas, cabecera, número, datos, columnas y zonas de firma.
- No se rasteriza la boleta: el texto queda nítido y seleccionable y el archivo pesa menos que una captura PNG/JPG.


### Ajuste adicional · PDF de boletas por imagen HD
- La ruta `Boleta -> PDF / Imprimir` ya no intenta dibujar directamente el HTML con mPDF, porque en algunos entornos salía en blanco o diferente a la vista HTML.
- Ahora abre una vista temporal que captura la boleta en el navegador con `html2canvas` (alta resolución) y envía esa imagen al servidor.
- El servidor incrusta la imagen PNG dentro de un PDF A4 horizontal usando mPDF.
- Ventaja: el PDF sale prácticamente igual a como se ve en HTML, sin depender de que mPDF interprete correctamente el CSS.

### Corrección final · captura local y PDF no blanco
- La captura de la boleta ya no usa CDN ni `html2canvas`; funciona con APIs nativas del navegador.
- La boleta se rasteriza en PNG HD localmente y se envía como archivo multipart, no como Base64 dentro de un input.
- El servidor valida la imagen y obtiene su tamaño real.
- mPDF recibe el binario mediante `imageVars` y coloca la imagen proporcionalmente centrada en A4 horizontal.
- Se eliminó el archivo temporal que podía provocar PDF en blanco en algunos entornos.

### Corrección de captura PDF · canvas contaminado
- La pantalla de generación ahora muestra únicamente un loading mientras trabaja.
- La boleta usada para captura se renderiza fuera de pantalla.
- El include de la boleta usa `modoPdf=true`, por lo que el logo se incrusta como Base64 local antes de capturar.
- La captura ya no intenta conservar imágenes externas; cualquier imagen que no sea `data:image/...` se excluye para evitar `Tainted canvases may not be exported`.
- El SVG intermedio se carga como data URI autocontenida antes de pasarlo al canvas.

- Se cambió nuevamente la generación del PDF individual de Boletas: ahora mPDF renderiza una plantilla HTML mínima con la captura PNG embebida en Base64, porque el método directo `Image()` podía devolver páginas blancas en algunos equipos.

- Corrección de escala del PDF individual: la captura ahora se guarda como archivo temporal PNG/JPG real y mPDF la inserta directamente con coordenadas/tamaño calculados en milímetros. Se eliminó la plantilla HTML intermedia que podía mostrar la boleta diminuta en una esquina.

- Corrección definitiva del PDF individual de boleta: se eliminó mPDF de este flujo. El navegador genera una captura JPG HD y el controlador construye un PDF A4 horizontal directamente con el JPEG como XObject PDF. Esto evita páginas blancas y escalados erróneos causados por el renderizado de imágenes de mPDF.

- Ajuste de UX: el PDF individual de Boleta se genera ahora en un iframe invisible. El usuario permanece en la misma pantalla, ve únicamente un loading y el PDF se descarga automáticamente; ya no se abre otra pestaña ni el visor PDF.
- Ajuste de captura: la zona de impresión usa 1140 px con 30 px de margen interno y `box-sizing:border-box`, evitando el recorte del borde derecho.

### Lógica nueva de Boletas · Entrega/Recolección por fila
- Se eliminó el selector global visible de `Movimiento` del módulo Boletas. La columna heredada de base de datos se conserva solo por compatibilidad y ya no controla reportes ni interfaz.
- `Entrega` ahora es una casilla y representa una salida.
- `Recolección` ahora es una casilla y representa una entrada.
- Una misma fila y una misma boleta pueden tener Entrega y Recolección a la vez.
- En la boleta visual las casillas marcadas se imprimen como `X`.
- El proveedor se selecciona desde Proveedores registrados, con buscador que filtra la lista y carga la dirección registrada.
- `POR RECICLAJE DE ENVASES` se selecciona desde Personal registrado.
- `POR EL CLIENTE` permite elegir Cliente, Proveedor u Otro. En Otro se habilitan nombre y cédula manuales.
- Se pueden agregar filas adicionales y repetir cualquier tipo de envase. El campo Otro permite comentarios específicos para esa fila.
- Los reportes cuentan boletas con Recolección, con Entrega y boletas mixtas usando el JSON real de detalles, no el campo heredado `movimiento`.
- El PDF individual cambió a A4 vertical y mantiene la descarga directa sin abrir otra pestaña. Si una boleta crece demasiado por filas adicionales, el constructor admite varias páginas.

- Se corrigió la boleta para que el campo visible vuelva a ser **Nombre** (no Proveedor), con selección desde Cliente o Proveedor en el formulario.
- Se ajustó nuevamente el diseño superior de la boleta para acercarlo más al talonario físico: cabecera, lema, ubicación de BOLETA/N° y rótulo de RECICLAJE DE ESTAÑONES.

- Informe Estañones simplificado: una sola firma **Autorizado por**, proveedor únicamente como columna de la tabla y código mostrado una sola vez en la cabecera.

- Membrete del Informe de Estañones corregido: nombre de la empresa y `Página X de Y` ahora aparecen en la cabecera superior de cada hoja; se eliminó esa información del pie.

- Membrete de Informe Estañones ajustado: el nombre de la empresa es ahora el título principal superior; la numeración de página queda únicamente en el pie.

- Despacho: Configuración de Firmas incorpora dos firmas adicionales seleccionables desde Personal activo con cargos asignados; se copian al despacho para conservar histórico y son editables al llenar.

- Certificado fue retirado de Configuración de Firmas: sus PDFs muestran únicamente líneas de firma, sin nombres preconfigurados.

- Se corrigió el nombre institucional a **RECICLAJE DE ENVASES INDUSTRIALES** en el membrete de Despacho y valores por defecto.
- Certificado se rediseñó siguiendo la plantilla HTML institucional en tamaño Carta y ahora usa captura HTML → JPG → PDF para respetar el diseño del navegador.
