# Sistema de Trazabilidad REI — v5

## Hora de Costa Rica e idioma español
El sistema ya está configurado para usar la **hora de Costa Rica** y mostrar fechas en **español** (ej. "Martes 01 de Septiembre, 2026") y horas en **AM/PM**.
Para que quede 100% consistente (incluso al guardar registros), agregá esta línea en tu archivo **.env**:
```
APP_TIMEZONE=America/Costa_Rica
APP_LOCALE=es
```
Luego corré: `php artisan config:clear`


## Novedades de seguridad y comodidad (última entrega)
- **Protección de datos en uso**: no se puede borrar un cliente, transporte o personal que ya figura en un despacho u orden.
- **Cambiar mi contraseña**: cada usuario cambia su propia clave desde el ícono de la llave (arriba a la derecha), sin depender del admin.
- **reCAPTCHA opcional**: en *Perfil del negocio → Seguridad*, si pegás las claves de Google reCAPTCHA, el login pide "no soy un robot". Si las dejás vacías, entra normal.
- **Login más limpio**: muestra el **logo de la empresa** (el que subís en Perfil) y el nombre.
- **Ícono (favicon)**: la pestaña del navegador usa el logo de la empresa.
- **Copyright**: al pie dice **Jeffry Zeas**.
- **Reporte de Boletas**: botón *Reporte* en Boletas → resumen por proveedor y detalle, filtrable por **mes** y **proveedor**. Además la lista tiene búsqueda y filtro por mes/movimiento.
- **Registro de errores (log)**: módulo solo para admin que muestra los errores del sistema con botón **Copiar todo** (para pegármelos si algo falla) y **Limpiar**.

> Esta entrega agrega columnas nuevas al perfil (reCAPTCHA). Corré una vez:
> `php artisan migrate:fresh --seed` y `php artisan optimize:clear`.


## Mejoras de esta entrega (confiabilidad y utilidades)
- **Numeración a prueba de borrados**: los códigos ya no se repiten si borrás un registro (usan el máximo de la secuencia, no el conteo).
- **Búsqueda y filtros** en despachos, órdenes, certificados, clientes, proveedores, personal y transporte (buscá por código, cliente, factura, etc.).
- **Exportar a Excel**: en Despachos hay botón **Exportar** (genera un CSV que abre en Excel, respeta la búsqueda).
- **Panel mejorado**: despachos del mes, en ruta, terminados y últimos despachos.
- **Guardrail**: no se puede marcar un despacho como "Terminado" sin ingresar la cantidad.
- **Etiqueta PDF** pulida.

## Respaldos automáticos de la base de datos
1. En la carpeta `respaldos/` está el archivo **`respaldo-db.bat`**. Abrilo con el Bloc de notas y ajustá arriba:
   - `DB_NOMBRE` (nombre de tu base, ej. `rei`), `DB_USUARIO` (normalmente `root`), `DB_PASS` (vacío si no tenés).
2. Doble clic al `.bat` para probar: genera un archivo `rei_FECHA.sql` en la misma carpeta.
3. Para que corra **solo cada día**: abrí el **Programador de tareas** de Windows → Crear tarea básica →
   diaria → "Iniciar un programa" → seleccioná el `respaldo-db.bat`. Listo, respaldo diario automático.
> Guardá de vez en cuando esos `.sql` en una USB o en la nube (Drive) por seguridad.

## Dejar el sistema SIEMPRE disponible (sin la terminal abierta)
`php artisan serve` funciona, pero se cae si cerrás la terminal. Para dejarlo estable con **Apache (XAMPP)**:
1. Copiá el proyecto a `C:\xampp\htdocs\REI`.
2. En XAMPP, editá `C:\xampp\apache\conf\extra\httpd-vhosts.conf` y agregá:
```
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/REI/public"
    ServerName rei.local
    <Directory "C:/xampp/htdocs/REI/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```
3. En `C:\Windows\System32\drivers\etc\hosts` agregá la línea: `127.0.0.1   rei.local`
4. Reiniciá Apache desde el panel de XAMPP y entrá a **http://rei.local**
> Así el sistema queda disponible mientras XAMPP esté encendido, sin depender de la terminal.


## Ajustes recientes (despacho + transporte)
- Nuevo **módulo Transporte**: registrás transportista, conductor y **placa** aparte; al crear un despacho lo elegís y se autollena.
- Al crear el despacho, las firmas se cargan solas: **Gerente** (Personal con puesto Gerente), **Chofer** (el del transporte) y **Cliente** (quien recibe, se elige de Personal — nuevo puesto "Receptor de Cliente").
- Se renombró **Orden de compra** (antes decía "orden de pedido").
- El PDF del despacho muestra el **código del certificado** en Documentos Entregados y las firmas quedaron más profesionales.
- Recordá correr `php artisan migrate:fresh --seed` (hay tablas y columnas nuevas).


## Ajustes de esta entrega (importante)
- **Los campos ya tienen borde** (se activó el plugin de formularios de Tailwind por CDN).
- **Cuando un campo se llena, se pone con borde verde** (aviso visual).
- **Ejemplos (placeholders)** en los campos para guiar al usuario.
- En el **Despacho**, el **cliente** y el **chofer/transportista** ahora son **listas desplegables**
  tomadas de los módulos **Clientes** y **Personal** (registralos primero).
- **Solo el administrador puede eliminar**; los demás ni ven el botón.
- **La Orden de Trabajo, el Certificado y la Etiqueta ya no se crean a mano**: nacen siempre del Despacho.
- En cada documento se **resalta el estado** (pendiente/finalizada/emitido, etc.).
- Los documentos se **llenan**, no se "editan": lo único que actualiza el **código** es el
  **número de viaje** y la **fecha** (y el cambio se propaga al lote de la OT, Certificado y Etiqueta).


Novedades grandes en esta versión:
- **Roles y permisos**: rol **admin** (ve todo) y rol **usuario** (solo los módulos que el admin le marque).
- **Login por nombre de usuario** (ej. `jeffryzeas`). El correo pasa a ser **solo contacto**.
- **El admin crea los usuarios** (el registro público quedó deshabilitado).
- **Módulos nuevos**: Clientes, Proveedores, Personal, **Auditoría/Bitácora** y **Perfil del negocio**.
- **Perfil del negocio**: subir **logo** y **logo PYME**, elegir **colores**, y editar **nombre, dirección y la frase que sale abajo de los PDF**.

---

## Instalación (paso a paso)

### 1. Librería de PDF (si no la instalaste antes)
```bash
composer require mpdf/mpdf
```

### 2. Copiar los archivos sobre tu proyecto
Pegá `app/`, `database/`, `routes/` y `resources/` reemplazando cuando pregunte.
> Se reemplazan también: `app/Models/User.php`, `app/Providers/AppServiceProvider.php`,
> `app/Http/Requests/Auth/LoginRequest.php`, `routes/auth.php` y `resources/views/auth/login.blade.php`.

### 3. Recrear las tablas (hay columnas nuevas en users + tablas nuevas)
```bash
php artisan migrate:fresh
```

### 4. Enlace para ver los logos que se suban
```bash
php artisan storage:link
```

### 5. Limpiar caché
```bash
php artisan optimize:clear
```

### 6. Crear el PRIMER usuario administrador

**Opción A (recomendada): con el seeder.** Ya viene un seeder que crea el admin y el perfil.
```bash
php artisan migrate:fresh --seed
```
Esto recrea las tablas Y crea el admin automáticamente. Usuario: `jeffryzeas` · Contraseña: `123456`.

> ⚠️ Cada vez que corrás `migrate:fresh` se borra TODO (incluido el admin). Con `--seed` el admin
> se vuelve a crear solo. Sin `--seed`, tenés que crearlo con tinker (opción B).

**Opción B: con tinker.**
```bash
php artisan tinker
```
Y adentro pegás (cambiá la contraseña):
```php
App\Models\User::create([
  'name'     => 'Jeffry Zeas',
  'username' => 'jeffryzeas',
  'email'    => 'jeffry@rei.cr',   // solo contacto, puede ir vacío
  'password' => bcrypt('123456'),
  'role'     => 'admin',
  'activo'   => true,
]);
```

### 7. Levantar
```bash
php artisan serve
```
Entrás con **usuario** `jeffryzeas` y la contraseña que pusiste.

---

## Cómo funcionan los roles y permisos
- El **admin** entra al módulo **Usuarios** y crea a los demás.
- Al crear un usuario elige el **rol**:
  - **Administrador**: puede todo.
  - **Usuario**: solo ve los módulos que se le **marquen** (Boletas, Órdenes, Despachos,
    Certificados, Etiquetas, Clientes, Proveedores, Personal, Auditoría).
- El menú lateral se ajusta solo: cada quien ve únicamente sus módulos.
- Si alguien intenta entrar a un módulo sin permiso, el sistema lo bloquea (error 403).

## Auditoría / Bitácora
Guarda automáticamente quién **creó, actualizó o eliminó** registros, y los **inicios de sesión**
(con fecha, usuario e IP). Se ve en el módulo **Auditoría** con filtros por usuario y módulo.

## Perfil del negocio
En **Perfil del negocio** (solo admin) podés:
- Cambiar **nombre, dirección, teléfono, ID PYME**.
- Subir **logo** y **logo PYME** (aparecen en el menú y en los PDF).
- Elegir **colores** (primario y secundario) que pintan el sistema.
- Editar la **frase que sale abajo de los PDF**.

## Nota sobre la contraseña de un usuario
Al editar un usuario, si dejás la contraseña **vacía**, no se cambia. Si escribís una, se actualiza.

## Actualización 2026-09-26 · Despacho / Orden / Firmas
Después de reemplazar los archivos de esta versión, ejecute `php artisan migrate` para crear contactos autorizados de clientes, cargos múltiples de Personal, referencias de Cliente/Transporte y configuración de firmas.

## Frontend local con Vite (sin CDN)

Los recursos visuales del sistema se cargan localmente mediante Vite. Tailwind CSS, Alpine.js, SweetAlert2 y Lucide ya no se descargan desde CDN.

Después de copiar o actualizar el proyecto:

```bash
npm install
npm run build
```

Para desarrollo puede usarse:

```bash
npm run dev
```

En producción debe existir `public/build/manifest.json`, generado por `npm run build`.

> Google reCAPTCHA es un servicio externo opcional y no es un CDN. Si se configuran claves de reCAPTCHA, el inicio de sesión sí requiere conexión con Google. Sin claves configuradas, esa integración no se carga.
