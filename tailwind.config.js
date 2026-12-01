import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    50: '#F0FDF8',
                    100: '#D9F5E9', // Accent
                    200: '#B5EAD4',
                    300: '#83D7B7',
                    400: '#4EBE95',
                    500: '#2E8B68', // Secondary
                    600: '#237356',
                    700: '#145C47', // Primary
                    800: '#104938',
                    900: '#0C372B',
                    950: '#051E17',
                },
            },
        },
    },

    plugins: [forms],
};
