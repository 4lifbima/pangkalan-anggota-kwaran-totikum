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
                primary: '#5d029e',
                'primary-light': '#8a3dc4',
                'primary-bg': '#f5f0fa',
                surface: '#ffffff',
                subtle: '#f8f9fa',
                dark: '#1a1a1a'
            },
            boxShadow: {
                'soft': '0 10px 40px -10px rgba(93, 2, 158, 0.08)',
                'card': '0 4px 20px -2px rgba(0, 0, 0, 0.03)',
                'glow': '0 0 15px rgba(93, 2, 158, 0.3)'
            }
        },
    },

    plugins: [forms],
};
