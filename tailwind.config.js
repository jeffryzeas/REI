import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './app/**/*.php',
    ],
    darkMode: 'class',
    theme: {
        extend: {
            colors: {
                azul: {
                    50: '#eef3fb',
                    100: '#d7e5f5',
                    200: '#b3ccec',
                    300: '#8fb3e0',
                    400: '#3d84cf',
                    500: '#1c6fc0',
                    600: '#145ca6',
                    700: '#0a4a86',
                    800: 'rgb(var(--rei-primary-rgb, 11 60 116) / <alpha-value>)',
                    900: '#082a52',
                    950: '#061a33',
                },
                oro: {
                    50: '#fffaf0',
                    100: '#fdf0cc',
                    200: '#f7dda0',
                    300: '#e8c766',
                    400: '#d8ad38',
                    500: 'rgb(var(--rei-secondary-rgb, 201 151 31) / <alpha-value>)',
                    600: '#b8891c',
                    700: '#a9791c',
                    800: '#855f18',
                    900: '#704f18',
                },
                blue: {
                    50: '#eef3fb',
                    100: '#d7e5f5',
                    200: '#b3ccec',
                    300: '#8fb3e0',
                    400: '#3d84cf',
                    500: '#1c6fc0',
                    600: '#0B3C74',
                    700: '#0a3363',
                    800: '#082a52',
                    900: '#061a33',
                    950: '#04122a',
                },
            },
        },
    },
    plugins: [forms],
};
