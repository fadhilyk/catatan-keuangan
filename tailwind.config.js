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
                primary: {
                    50: '#EEF6F5',
                    100: '#D5EAE8',
                    200: '#ABD5D1',
                    400: '#5CAEA8',
                    600: '#1A6B65',
                    700: '#145550',
                    800: '#0E403C',
                    900: '#082B28',
                },
                warm: {
                    50: '#F5F3F0',
                    100: '#E8E4DF',
                    200: '#D6D0C9',
                },
                income: {
                    DEFAULT: '#2E7D32',
                    bg: '#E8F5E9',
                },
                expense: {
                    DEFAULT: '#C62828',
                    bg: '#FFEBEE',
                },
            },
        },
    },

    plugins: [forms],
};
