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
                sans: ['Inter', 'Outfit', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                sun: {
                    50: '#fdf8f6',
                    100: '#f2e8e5',
                    200: '#eaddd7',
                    300: '#e0cec7',
                    400: '#d2bab0',
                    500: '#c5a89d',
                    600: '#b59388',
                    700: '#9b766a',
                    800: '#846056',
                    900: '#684840',
                },
                blush: {
                    50: '#fff5f7',
                    100: '#ffe3ed',
                    200: '#ffc6dc',
                    300: '#ff98c0',
                    400: '#ff5c99',
                    500: '#ff257a',
                    600: '#ed0960',
                    700: '#c8004b',
                    800: '#a60341',
                    900: '#8b083a',
                },
                cream: '#FDFBF7',
                nude: '#E6D5C9',
            }
        },
    },

    plugins: [forms],
};
