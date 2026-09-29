# Módulo de Pichingas — rediseño empresarial (2026-09-29)

## Interfaz
- Se reemplazaron los tres formularios separados por un único formulario de operación.
- El usuario elige Entrada/Lavado, Salida o Informativo y el formulario adapta los campos.
- Se reorganizaron métricas, inventario rápido, movimientos del día, catálogo y SMS en pestañas claras.
- Se rediseñó también el historial para mantener la misma línea visual.

## SMS
- Se eliminó el total general del mensaje de pichingas.
- Cada producto queda separado visualmente por una línea.
- Los tipos con inventario disponible igual a 0 no aparecen en la sección de inventario del SMS.
- Se conserva el filtro por responsable y se muestran notas cuando existen.

## Catálogo de tipos
- Se agregó edición real de tipos.
- Al renombrar un tipo, sus movimientos históricos se renombran también para conservar consistencia de inventario, reportes y SMS.
- Se permite eliminar un tipo del catálogo incluso si tiene historial, siempre que su stock actual sea 0.
- El historial de movimientos no se elimina al borrar el tipo del catálogo.
- Se mantiene activar/desactivar como opción adicional.

## Base de datos
- No se agregó ni modificó ninguna tabla o columna.
- No requiere migración.
