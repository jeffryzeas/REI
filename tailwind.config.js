import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                // azul-800 y oro-500 salen de variables CSS (los colores configurables del Perfil).
                azul: {
                    950: '#061a33', 900: '#082a52',
                    800: 'rgb(var(--azul-800) / <alpha-value>)',
                    600: '#145ca6', 400: '#3d84cf', 100: '#d7e5f5', 50: '#eef3fb',
                },
                oro: {
                    700: '#a9791c',
                    500: 'rgb(var(--oro-500) / <alpha-value>)',
                    300: '#e8c766',
                },
                // "blue" remapeado al azul institucional (compatibilidad con vistas viejas).
                blue: { 50:'#eef3fb',100:'#d7e5f5',200:'#b3ccec',300:'#8fb3e0',400:'#3d84cf',500:'#1c6fc0',600:'#0B3C74',700:'#0a3363',800:'#082a52',900:'#061a33',950:'#04122a' },
            },
        },
    },
    plugins: [forms],
};
