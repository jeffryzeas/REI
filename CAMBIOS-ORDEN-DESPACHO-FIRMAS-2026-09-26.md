# Cambios · Orden de Trabajo, Despacho, Clientes, Personal y Firmas

## Nuevo Despacho
- El Cliente es la primera selección del formulario.
- Contacto, teléfono y dirección se toman automáticamente desde la ficha del cliente y ya no se escriben manualmente en Nuevo Despacho.
- La persona que recibe/firma debe estar registrada dentro de la ficha del cliente.
- Transporte es obligatorio y se selecciona desde el módulo Transporte; transportista, conductor y placa se copian como datos históricos del despacho.
- Se eliminó Calibre (mm) del formulario de Nuevo Despacho. La etiqueta conserva su propio control de calibre.
- Se agregaron referencias `cliente_id`, `cliente_contacto_id` y `transporte_id` sin eliminar los campos de texto históricos.

## Clientes
- Se agregó el catálogo de personas autorizadas para recibir/firma dentro de cada cliente.
- El contacto principal también queda registrado como persona autorizada para recibir.
- Las personas adicionales pueden tener nombre, cargo, teléfono, estado y permiso de recepción.

## Personal
- Una persona puede tener varios cargos al mismo tiempo.
- Cargos disponibles: Operario, Operador, Responsable del Proceso, Inspector de Calidad, Supervisor de Producción, Chofer y Gerente General.
- Se eliminó `Receptor de Cliente` como cargo operativo; los receptores ahora pertenecen a la ficha del cliente.
- Se conserva `puesto` como campo principal de compatibilidad histórica y se agrega `puestos` en JSON para múltiples cargos.

## Orden de Trabajo
- Responsable del Proceso se selecciona únicamente entre personas con ese cargo.
- Supervisor se selecciona entre personal con cargo Supervisor.
- Elaboró, Revisó y Aprobó son listas según los cargos Operador, Inspector y Supervisor.
- Cant. procedencia, Cant. para procesar y Cantidad entregada aceptan texto, por ejemplo: `25 unidades · 2 golpeados`.
- Cliente y contacto quedan como datos ligados al Despacho y no se editan libremente en la OT.

## Configuración de Firmas
- Nuevo módulo `Config. Firmas`, accesible con permiso de Personal.
- Permite guardar predeterminados para:
  - Orden: Responsable del Proceso, Supervisor, Elaboró, Revisó y Aprobó.
  - Despacho: firma interna de Reciclaje.
  - Certificado: Inspector y Gerente.
- Los documentos nuevos guardan automáticamente esas selecciones, pero cada documento sigue siendo editable.
- La firma del cliente proviene de la ficha del cliente y la del chofer proviene del Transporte.

## Certificado
- Se habilitó edición de firmas sin habilitar creación manual del certificado.
- Inspector y Gerente se seleccionan desde Personal según cargo.
- Recibido por el Cliente se selecciona desde las personas autorizadas del cliente.
- Los nombres seleccionados ahora aparecen también en el PDF del certificado.
- La cantidad acepta texto para conservar cantidad + comentario.

## Migraciones requeridas
Esta versión agrega tablas/columnas y cambia a texto los campos de cantidad de OT/Certificado. En el proyecto Laravel completo ejecutar:

```bash
php artisan migrate
```

Las migraciones nuevas son:
- `2026_09_26_210001_add_multiple_roles_to_personal.php`
- `2026_09_26_210002_create_cliente_contactos_table.php`
- `2026_09_26_210003_link_sales_documents_and_text_quantities.php`
- `2026_09_26_210004_create_firma_configuraciones_table.php`

## Corrección Orden de Trabajo · guardado parcial y finalización explícita
- Se agrega migración correctiva para instalaciones existentes sin `ordenes_trabajo.codigo`.
- Guardar cambios conserva el estado actual; una OT pendiente ya no se finaliza accidentalmente.
- Se agrega botón independiente **Finalizar proceso**.
- Para finalizar se exige Responsable del Proceso, Supervisor, Elaboró, Revisó y Aprobó.
- Completar un Despacho ya no finaliza automáticamente su Orden de Trabajo.
- Búsqueda y regeneración de códigos toleran temporalmente una instalación que aún no ejecutó la migración correctiva.

## 2026-09-27 · PDF Despacho basado en HTML de referencia
- El PDF individual de Despacho dejó de depender de mPDF para la maquetación.
- Se reproduce el diseño HTML Carta de una sola hoja: membrete, franja de control, cinco secciones, firmas y pie institucional.
- El navegador rasteriza el HTML y el servidor lo inserta sin recorte en una hoja Letter 8.5 x 11.
- El botón PDF descarga el archivo sin abrir otra pestaña, con loading igual al flujo de Boletas.
