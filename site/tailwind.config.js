import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Enums/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Montserrat', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                marsala: { DEFAULT: '#8B3A3A', dark: '#722f2f', light: '#f5e6e6' },
                petroleo: { DEFAULT: '#2E3A59', dark: '#232d46' },
                cinza: { DEFAULT: '#BFC8D1', light: '#eef1f4' },
            },
        },
    },

    plugins: [forms, typography],
};
