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
            colors: {
                ink: {
                    DEFAULT: '#1b1a17',
                    soft: '#3a3630',
                },
                paper: '#faf7f2',
                sand: {
                    DEFAULT: '#ece5da',
                    dark: '#ddd2c2',
                },
                denim: {
                    DEFAULT: '#33536b',
                    dark: '#243b4d',
                },
                maroon: '#7c2f38',
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif],
            },
        },
    },

    plugins: [forms],
};
