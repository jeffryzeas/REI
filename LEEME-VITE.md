# Migración a Vite (compilado) — REI

Este paquete **saca los CDN** y deja el sistema con Tailwind + Alpine + Lucide + SweetAlert
**compilados localmente**. NO toca la base de datos.

## ⚠️ IMPORTANTE — Probar en LOCAL primero, nunca directo en producción
1. Hacé una **copia de tu carpeta** o creá una rama: `git checkout -b migracion-vite`
2. Seguí los pasos y **verificá en local** que TODO se vea igual antes de subir.

---

## Archivos que trae este paquete (copiar sobre tu proyecto, reemplazando)
- `package.json`
- `tailwind.config.js`
- `postcss.config.js`
- `resources/css/app.css`
- `resources/js/app.js`
- `resources/views/layouts/app.blade.php`
- `resources/views/layouts/guest.blade.php`
- `resources/views/auth/login.blade.php`

> El resto de las vistas NO cambian: siguen usando `data-lucide`, `Swal`, etc.,
> y ahora esas librerías vienen del bundle compilado.

---

## Paso a paso (en tu PC)

### 1. Instalar las librerías
```
npm install
```

### 2. Probar en modo desarrollo
En una terminal:
```
npm run dev
```
En OTRA terminal:
```
php artisan serve
```
Abrí el sistema y **revisá TODO**:
- Que se vea igual (colores azul/oro, bordes de los campos).
- Los **íconos** (Lucide) aparecen.
- **Modo oscuro** funciona.
- Las **alertas** de éxito/error (SweetAlert) salen.
- Los botones de **eliminar** muestran la ventana bonita de confirmación.
- La **barra de carga** arriba al navegar.
- El **login** (íconos, ojito de la clave).

Si algo no se ve bien, NO sigas: avisame qué falla y lo corrijo.

### 3. Compilar para producción (solo si en local está perfecto)
Cortá `npm run dev` (Ctrl+C) y corré:
```
npm run build
```
Esto crea la carpeta **`public/build`** con el CSS y JS compilados.

---

## Subir a producción (Hostinger)

**Importante:** Hostinger normalmente NO tiene Node, así que **la carpeta `public/build`
la generás en tu PC y la subís al repo.**

1. Revisá que `public/build` NO esté ignorada. Abrí `.gitignore`: si ves una línea
   `/public/build`, borrala (o forzá el agregado con `git add -f public/build`).

2. Subí todo:
```
git add .
git commit -m "Migracion a Vite (assets compilados, sin CDN)"
git push
```

3. En Hostinger (SSH):
```
git pull
php artisan optimize:clear
```
No hay `migrate` (no hay cambios de base de datos).

4. Refrescá con **Ctrl+F5**. Ya carga todo desde tu servidor, sin depender de CDN.

---

## Si algo sale mal
Volvés a la rama anterior:
```
git checkout main
```
Y en el server `git pull` de nuevo. Como probaste en local primero, producción no se ve afectada
hasta que vos subas y hagas pull.
