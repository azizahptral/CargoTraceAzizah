import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                matcha: {
                    50: '#f4f8f3',
                    100: '#e5f0e3',
                    200: '#cce2c9',
                    300: '#a7cea1',
                    400: '#7eb675',
                    500: '#5c9c52',
                    600: '#467d3e',
                    700: '#386333',
                    800: '#2f4f2c',
                    900: '#274225',
                    950: '#122411',
                },
            },
        },
    },

    plugins: [forms],
};
