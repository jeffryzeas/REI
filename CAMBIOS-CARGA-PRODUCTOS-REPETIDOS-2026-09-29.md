# Carga - productos repetidos por bloque

- Un mismo producto puede registrarse varias veces en el mismo Bloque de Estiba.
- También puede repetirse en bloques distintos.
- Cada registro mantiene su propia cantidad y comentario para auditoría.
- El resumen final, SMS y PDF de totales siguen sumando todas las apariciones del producto.
- Se eliminó la validación del controlador que impedía duplicados.
- Se agregó una migración que quita el índice único de `carga_bloque_items` sin borrar datos.

Después de instalar:

```bash
php artisan migrate
php artisan optimize:clear
```
