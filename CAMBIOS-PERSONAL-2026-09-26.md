# Mejora del módulo Personal · 2026-09-26

Se mejoró el módulo **Personal** sin modificar la estructura de su tabla ni requerir migraciones nuevas.

## Cambios

- Buscador por nombre, cédula, teléfono y correo.
- Filtros por estado (activo/inactivo) y puesto.
- Resumen de total, activos, inactivos y registros sin puesto.
- Nueva ficha individual de cada persona.
- Resumen de trazabilidad por módulo: Boletas, Informe Estañones, Despachos, Órdenes, Solventes, Pintura, Insumos, Desechos y Pichingas.
- Actividad reciente con enlaces a los documentos o módulos relacionados.
- El borrado queda protegido: si una persona tiene historial, se conserva y se marca inactiva en vez de eliminarla.
- Validación para evitar cédulas duplicadas.
- Limpieza de espacios en nombres/datos y normalización del correo.
- Formulario reorganizado por Identificación, Contacto y Estado.
- Los cambios de nombre no reescriben documentos históricos; se conserva la trazabilidad original.

## Base de datos

Esta mejora no agrega migraciones ni columnas nuevas.
