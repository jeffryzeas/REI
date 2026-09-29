# Módulo Carga · 2026-09-29

Se agregó un módulo independiente **Carga** para registrar viajes/tráilers por bloques de estiba.

## Flujo
1. Crear una carga (ej. "Carga de tráiler Nica").
2. Crear los productos exclusivos de ese viaje. No existe catálogo global para Carga.
3. Agregar Bloques de Estiba de forma secuencial.
4. En cada bloque registrar uno o varios productos, cantidad y comentario opcional.
5. El sistema suma automáticamente los productos de todos los bloques.
6. El SMS final muestra solo los totales de productos cargados, separados por línea.
7. Hay dos PDF mPDF:
   - **PDF totales**: solo el resultado final.
   - **PDF auditoría**: totales + detalle por bloques + trazabilidad.
8. Al finalizar, la carga queda bloqueada para edición.
9. Cualquier usuario con permiso `cargas` puede restaurarla; la actualización queda en Auditoría.

## Seguridad de datos
- No se puede finalizar una carga vacía.
- No se permiten cantidades 0 o negativas.
- Un producto no puede repetirse dos veces dentro del mismo bloque.
- Un producto usado en bloques no puede eliminarse hasta quitar sus registros.
- Los productos pertenecen únicamente a la carga donde fueron creados.

## Instalación
Ejecutar:

```bash
php artisan migrate
php artisan optimize:clear
```

No agrega dependencias npm nuevas, pero como se agregaron vistas con clases Tailwind se recomienda recompilar los assets:

```bash
npm run build
```
