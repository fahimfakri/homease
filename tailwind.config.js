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
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    teal: '#0F766E',
                    'teal-dark': '#0B5D57',
                    'teal-light': '#14B8A6',
                    navy: '#14213D',
                    orange: '#EA580C',
                    'orange-dark': '#C2410C',
                },
            },
        },
    },

    plugins: [forms],
};
