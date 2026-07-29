import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['Barlow Condensed', 'Impact', ...defaultTheme.fontFamily.sans],
            },

            colors: {
                brand: {
                    navy: '#0F2486',
                    blue: '#223389',
                    gold: '#B7791F',
                    goldLight: '#D6A23A',
                    white: '#F9FFFF',
                },
            },

            boxShadow: {
                soft: '0 18px 50px rgba(15, 36, 134, 0.10)',
            },
        },
    },

    plugins: [
        forms,
    ],
};
