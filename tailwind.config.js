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
                brand: {
                    50: '#fff1f2',
                    100: '#ffe4e6',
                    200: '#fecdd3',
                    500: '#dc2626',
                    600: '#c1121f',
                    700: '#991b1b',
                    900: '#5f1118',
                },
                ink: '#181113',
            },
            boxShadow: {
                soft: '0 20px 50px rgba(24, 17, 19, .08)',
                glow: '0 20px 70px rgba(220, 38, 38, .22)',
            },
            fontSize: {
                xs: ['0.875rem', { lineHeight: '1.25rem' }],
                sm: ['1rem', { lineHeight: '1.625rem' }],
                base: ['1.0625rem', { lineHeight: '1.75rem' }],
                lg: ['1.1875rem', { lineHeight: '1.875rem' }],
                xl: ['1.375rem', { lineHeight: '1.875rem' }],
                '2xl': ['1.625rem', { lineHeight: '2rem' }],
                '3xl': ['2rem', { lineHeight: '2.375rem' }],
            },
        },
    },

    plugins: [forms],
};
