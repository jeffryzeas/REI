# Correcciones Carga + códigos de estañones - 2026-09-29

## Carga
- Corregida la migración `2026_09_29_200000_allow_repeated_products_in_carga_blocks.php` para MySQL error 1553.
- Antes de quitar el índice único se crean índices normales para las columnas usadas por claves foráneas.
- El mismo producto puede repetirse varias veces en el mismo bloque y en bloques distintos.
- Se agregó eliminación completa de una carga desde su ficha.
- El título, fecha, referencia y observaciones de una carga abierta continúan siendo editables.
- Los productos de cada viaje pueden editarse y eliminarse.
- Si se elimina un producto ya utilizado, las líneas del bloque se conservan mediante un nombre histórico y siguen entrando en los totales/PDF/SMS.
- `PDF productos cargados`: solo resumen final.
- `PDF general auditoría`: productos cargados totales + bloques + comentarios + trazabilidad.

## Solventes / estañones
- El código del estañón ya no se escribe manualmente.
- Se genera al guardar con formato `EST-000001` usando el ID del registro.
- La migración agrega la columna `codigo` si faltaba y completa automáticamente registros anteriores sin código.

## Instalación
Ejecutar:

```bash
php artisan migrate
php artisan optimize:clear
```
