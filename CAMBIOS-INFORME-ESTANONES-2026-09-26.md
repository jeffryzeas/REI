# Informe de Estañones · 2026-09-26

## Nuevo módulo independiente

Se retiró el antiguo acceso de “Informe” que estaba dentro del módulo de Boletas y se creó un módulo independiente llamado **Informe Estañones**.

### Reglas del informe
- Solo trabaja por **mes**; no usa rangos libres de fechas.
- Cada informe corresponde a **un proveedor + un mes**.
- Solo incluye filas de boleta marcadas como **Recolección**.
- Las boletas de clientes no se incluyen.
- Las nuevas boletas guardan si el campo Nombre provino de un Cliente o Proveedor y el ID del registro relacionado.
- Para boletas antiguas sin ese vínculo, existe compatibilidad por coincidencia con el nombre del proveedor.

### Identificación
- N.º de informe automático.
- Código automático con el mes, por ejemplo: `IE-202609-0001`.
- Solicitar nuevamente el mismo proveedor y mes abre el informe existente en vez de duplicarlo.

### Tabla
Columnas:
1. N.º de boleta
2. Fecha
3. Tipo de envase
4. Cantidad
5. Peso
6. Comentario

El campo `Otro` de la boleta se conserva como comentario original.

### Comentarios
Se pueden registrar comentarios:
- individualmente por línea;
- para todas las líneas de una boleta;
- para todas las líneas del informe.

Los comentarios manuales no modifican la boleta original.

### PDF
- A4 horizontal.
- Cabecera con logos y datos configurados en Perfil del negocio.
- Tabla de ancho completo y tipografía legible.
- Resumen de boletas, líneas, cantidad y peso.
- Firmas de Gerente, Aprobado por, Nombre del proveedor y Fecha del informe.
- Descarga directa del PDF.

## Clientes y Proveedores
- Búsquedas ampliadas.
- Filtros por estado y, en Proveedores, por tipo.
- Tarjetas de resumen.
- Nueva ficha de detalle.
- Historial relacionado visible.
- Formularios reorganizados y más claros.
- Se impide eliminar clientes/proveedores que ya tengan movimientos relacionados; se recomienda marcarlos como inactivos.

## Migraciones nuevas
Esta versión agrega migraciones para:
- guardar la procedencia Cliente/Proveedor del campo Nombre de la boleta;
- crear `informes_estanones`;
- crear `informe_estanon_lineas`.

Después de incorporar estos archivos en el proyecto Laravel completo, ejecutar:

```bash
php artisan migrate
```
