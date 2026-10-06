# Solvente 0 galones · Pintura única · Pichingas ordenadas · Editar/Eliminar en historial (2026-10-06)

## Solvente
- El retiro ahora acepta **0 galones** (antes exigía mayor a 0).
- Uso: estañones lavados con **solvente sobrante**. Con 0 galones el sistema pide al menos
  un dato de estañones (lavados, revisados o pendientes) y no permite "Uso vario".
- En el SMS aparece como `0 galones (solvente sobrante) · N estañones lavados`.
- Historial: botón **Editar** en cada retiro (fecha, persona, galones, estañones, nota) y
  **Eliminar** (solo administrador). Al editar se valida que no se saque más de lo disponible.

## Pintura
- La pintura se registra **una sola vez**. Si se intenta crear otra con el mismo nombre o código,
  el sistema no la crea y lo lleva a la pestaña **Entrada** de la pintura existente.
- "Nueva pintura" muestra la lista de pinturas ya registradas con acceso directo a "Agregar entrada".
- En la lista de pinturas hay accesos directos **Entrada** y **Gasto**.
- Historial: **Editar** y **Eliminar** (solo admin) tanto en entradas como en gastos.
  - Editar/eliminar una entrada ajusta el total acumulado; no deja inventario negativo.
  - Editar un gasto recalcula galones de pintura y thinner automáticamente.

## Pichingas (rediseño ordenado, igual que solvente/pintura)
- Pantalla principal: tarjetas de resumen + lista de **tipos** con Entradas, Salidas, Disponible.
  Botón **Abrir** en cada tipo. Pestañas: Tipos e inventario · Informativos · Mensaje.
- Ficha de cada tipo (nueva): pestañas **Resumen · Entrada (lavado) · Salida · Historial**.
- Historial (ficha, informativos e historial general): **Editar** y **Eliminar** (solo admin).
  Al editar se recalcula el inventario y se bloquea si quedaría negativo.

## Auditoría
- Retiros de solvente, entradas y gastos de pintura ahora quedan en Auditoría al crear, editar o eliminar.

## Instalación
- No hay migraciones nuevas (no cambia la base de datos).
- Como hay vistas nuevas con clases Tailwind, recompilar:
  ```
  npm run build
  php artisan optimize:clear
  ```
