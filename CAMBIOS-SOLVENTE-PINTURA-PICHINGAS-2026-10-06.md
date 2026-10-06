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

## Pichingas (pantalla directa para registrar)
- Al entrar se abre directo en **Registrar**: dos botones grandes **Registrar lavados** / **Registrar salida**.
- El tipo se elige en una lista desplegable, igual que el responsable. En salida solo aparecen tipos con stock.
- Después de guardar se queda en la misma operación y con el mismo responsable, para registrar varios seguidos.
- Pestaña aparte **Inventario**: lavadas hoy, salidas hoy, disponible total y existencias por tipo.
- Pestañas: Registrar · Inventario · Movimientos del día · Catálogo de tipos · Mensaje.
- Catálogo ordenado (activos primero, por nombre) con lavadas, salidas, disponible, editar, activar/desactivar y eliminar.
- Registro informativo queda como opción secundaria abajo del formulario.
- Movimientos del día e Historial: **Editar** y **Eliminar** (solo admin); el inventario se recalcula y no puede quedar negativo.

## Auditoría
- Retiros de solvente, entradas y gastos de pintura ahora quedan en Auditoría al crear, editar o eliminar.

## Instalación
- Como hay vistas nuevas con clases Tailwind, recompilar:
  ```
  npm run build
  php artisan optimize:clear
  ```

## Ajustes adicionales
- **Pintura**: una vez registrada **no se puede eliminar** (ni siquiera el admin). Los errores se corrigen editando entradas/gastos.
- **SMS de pichingas**: el título ahora es **"Lavado del día"** y solo muestra lavados (las salidas no salen).
- **Estañón finalizado**: al finalizar se elige si el saldo es **Faltante** (por defecto) o **Sobrante**.
  El mensaje dice: `🏁 ESTAÑÓN FINALIZADO` + `⚠️ Saldo faltante: X galones` (o `➕ Saldo sobrante`).
  Si se reabre, el saldo se limpia.
- **Usuarios no admin**: solo editan. Eliminar sigue siendo solo del administrador; se agregó también a "Eliminar carga completa".

### Esta parte SÍ requiere migración
```
php artisan migrate
```
(agrega la columna `saldo_tipo` a `solventes`; no borra datos)

## Permiso propio para Configuración de firmas
- Se agregó el módulo **"Configuración de firmas"** a la lista de módulos permitidos de cada usuario.
- Antes dependía del permiso de **Personal**; ahora son independientes.
- Los usuarios que tenían "Personal" ya NO ven Configuración de firmas hasta que el admin les marque el nuevo permiso
  (Usuarios → Editar → Módulos permitidos). El admin siempre tiene acceso.
- No requiere migración.

## Panel (inicio)
- Se quitó el botón **Nuevo Despacho**; ahora el botón principal es **Nuevo informe** (Informe de estañones).
- La tarjeta de pintura muestra las **cubetas disponibles**. Si alguna pintura está por agotarse, la tarjeta se pone **roja**.
- Cada usuario solo ve las tarjetas de los módulos que tiene permitidos. Sin permiso de Despachos no ve:
  tarjeta Despachos, métricas de despacho, últimos despachos ni el flujo del proceso.
- Las alertas de inventario también se filtran por permiso.
