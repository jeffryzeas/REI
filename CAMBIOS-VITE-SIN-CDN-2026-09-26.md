# Frontend local con Vite · 2026-09-26

- Se eliminaron los CDN de Tailwind CSS, Alpine.js, SweetAlert2 y Lucide.
- Se restauró la carga de frontend con `@vite(['resources/css/app.css', 'resources/js/app.js'])`.
- Se agregaron `package.json`, `vite.config.js`, `postcss.config.js`, `tailwind.config.js`, `resources/css/app.css` y `resources/js/app.js`.
- Tailwind usa `@tailwindcss/forms` local.
- Alpine, SweetAlert2 y Lucide se importan desde npm y se exponen de forma compatible con las vistas actuales.
- Los colores primario/secundario configurables del Perfil del negocio se mantienen mediante variables CSS.
- Google reCAPTCHA continúa siendo una integración externa opcional; no es CDN. Solo se carga cuando hay claves configuradas.

## Producción

```bash
npm install
npm run build
```

Después del build debe existir `public/build/manifest.json`.
