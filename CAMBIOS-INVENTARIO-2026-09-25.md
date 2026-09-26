# Mejoras de inventario — 25/09/2026

Este paquete conserva la estructura y tablas existentes. **No requiere una migración nueva de base de datos.**

## Solventes

- La lista abre mostrando únicamente solventes **activos**.
- Los solventes finalizados/inactivos se consultan mediante el filtro de estado.
- Se agregaron filtros por **rango de fechas** (inicio para activos y finalización para finalizados).
- El historial abre con el **mes actual**, permite rango de fechas y usa paginación de 20 registros.
- Se agregó informe PDF del período con mPDF.
- Un solvente finalizado no admite nuevos retiros hasta ser reabierto.
- No se puede reducir el total de galones por debajo de lo ya consumido.
- Los retiros se registran dentro de una transacción con bloqueo de la fila del solvente para evitar saldo negativo ante solicitudes simultáneas.

## Pintura

- Pintura se maneja como un módulo permanente: **no se finaliza**.
- Al crear una pintura con cantidad inicial, esa cantidad queda registrada en `pintura_entradas` como **Inventario inicial**.
- Después de crearla, el total ya no se modifica desde “Editar”. Todo aumento de stock debe registrarse por **Entrada**, dejando trazabilidad.
- Entradas y gastos deben ser mayores que cero.
- Los gastos se validan dentro de una transacción y nunca pueden superar el stock disponible.
- Historial por rango de fechas, con inicio en el mes actual.
- Filtro de historial: **Entradas y gastos / Solo entradas / Solo gastos**.
- Paginación independiente para entradas y gastos.
- Resumen del período: entradas, gastos y estañones pintados.
- PDF mPDF del historial respetando rango y tipo de movimiento seleccionado.

## Insumos

- Entradas y salidas deben ser mayores que cero.
- Las salidas se validan dentro de una transacción con bloqueo del insumo.
- No se puede borrar una entrada si hacerlo dejaría el stock negativo.
- Historial con mes actual por defecto, rango de fechas, filtro entrada/salida y paginación.
- PDF mPDF del historial filtrado.

## Pichingas

- Las cantidades deben ser mayores que cero.
- Las salidas de inventario se serializan por tipo mediante transacción/bloqueo y no pueden superar el disponible.
- No se puede eliminar una entrada de inventario si eso produciría saldo negativo.
- No se puede eliminar un tipo que ya tiene movimientos de inventario.
- El “Ingreso simple del día” sigue funcionando como antes y no afecta stock.

## Seguridad e integridad

- Se verificó que los movimientos que se eliminan pertenezcan realmente al solvente/pintura/insumo indicado en la URL.
- Los errores de validación ahora también se muestran mediante la alerta general de la interfaz.
- Se validó sintaxis PHP de todos los archivos PHP incluidos en `app`, `routes` y `database`.

## Archivos principales modificados

- `app/Http/Controllers/SolventeController.php`
- `app/Http/Controllers/PinturaController.php`
- `app/Http/Controllers/InsumoController.php`
- `app/Http/Controllers/PichingaController.php`
- `routes/web.php`
- `resources/views/solventes/index.blade.php`
- `resources/views/solventes/show.blade.php`
- `resources/views/pinturas/_form.blade.php`
- `resources/views/pinturas/show.blade.php`
- `resources/views/insumos/show.blade.php`
- `resources/views/pdf/informe_pintura.blade.php`
- `resources/views/pdf/informe_solvente.blade.php`
- `resources/views/pdf/informe_insumo.blade.php`
- `resources/views/layouts/app.blade.php`

## Nota de prueba

El ZIP recibido no contiene `artisan`, `composer.json`, `.env` ni `vendor`, por lo que no es posible ejecutar el framework o las pruebas de integración desde este paquete aislado. La validación realizada fue estática y de sintaxis PHP sobre el código recibido/modificado. Al integrarlo en la instalación completa, conviene probar manualmente una entrada y una salida en cada módulo y abrir cada PDF desde el historial.

## Mejora del módulo Desechos

Se reforzó el módulo sin modificar la línea visual existente y sin agregar migraciones:

- El historial abre por defecto en el mes actual para evitar cargar miles de registros.
- Se mantiene compatibilidad con el filtro antiguo por mes y se agrega rango `desde` / `hasta`.
- La búsqueda ahora incluye origen, tipo de estañón, tipo de residuo, persona y nota.
- Se agregó filtro exacto por tipo de residuo usando los valores ya registrados.
- El peso total ahora corresponde a todos los resultados filtrados, no solo a la página visible.
- Se muestra también la cantidad total de registros del filtro.
- Se agregó informe PDF con mPDF, respetando el período y filtros activos.
- El peso, cuando se registra, debe ser de al menos 0.01 kg y respeta el límite del campo decimal existente.
- El tipo de residuo pasa a ser obligatorio para evitar registros sin identificación útil.
- Se normalizan espacios accidentales al guardar textos.
- Al editar, se conserva el nombre histórico de quien retiró el desecho aunque esa persona ya esté inactiva.
- Se eliminó la ruta REST `show` que no tenía implementación; las rutas utilizadas por el módulo se mantienen.
