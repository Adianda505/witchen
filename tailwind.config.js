import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    darkMode: 'class',

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                witchen: {
                    50: '#FDF6ED',
                    100: '#F9E6CC',
                    200: '#F3CFA0',
                    300: '#EBB574',
                    400: '#DD9E59',
                    500: '#C98A45',
                    600: '#B07535',
                    700: '#8E5D2A',
                    800: '#6E4721',
                    900: '#523518',
                    950: '#2F1E0D',
                },
            },
        },
    },

    plugins: [forms],
};
