import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Support/**/*.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                display: ['"Playfair Display"', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                crema: { DEFAULT: '#FBF7F1', 100: '#F5EFE6', 200: '#EADFCF' },
                cafe: { 50: '#F7F1EC', 100: '#EADBCF', 300: '#C4A484', 500: '#8B5E3C', 700: '#6F4E37', 900: '#3E2A1E' },
                terracota: { 100: '#F6E3D6', 200: '#EBC3A6', DEFAULT: '#C97B4A', 600: '#B5653A' },
                salvia: { 100: '#E6EBDD', 500: '#8A9A5B', 800: '#4E5A2F' },
                oro: { 100: '#FCEFD3', DEFAULT: '#F2B33D', 600: '#D9962A' },
            },
            boxShadow: {
                soft: '0 2px 12px -2px rgba(62, 42, 30, 0.08)',
                lift: '0 20px 40px -14px rgba(62, 42, 30, 0.28)',
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(14px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
            },
            animation: {
                'fade-up': 'fade-up .6s ease-out both',
                float: 'float 6s ease-in-out infinite',
            },
        },
    },
    plugins: [forms],
};