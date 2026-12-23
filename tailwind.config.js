import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    safelist: [
        'lg:grid-cols-1', 'lg:grid-cols-2', 'lg:grid-cols-3', 'lg:grid-cols-4', 'lg:grid-cols-5',
    ],

    theme: {
        extend: {
            colors: {
                // Azul del logo GROUP LARAMS (#0044A5)
                brand: {
                    50: '#eef5ff',
                    100: '#d9e8ff',
                    200: '#bcd6ff',
                    300: '#8ebcff',
                    400: '#5996ff',
                    500: '#2f6ff5',
                    600: '#0f52e0',
                    700: '#0044a5',
                    800: '#073a8a',
                    900: '#0b316f',
                    950: '#071d44',
                },
                // Naranja del logo GROUP LARAMS (#FC7C01)
                accent: {
                    50: '#fff7ec',
                    100: '#ffecd3',
                    200: '#ffd5a5',
                    300: '#ffb76d',
                    400: '#ff8d32',
                    500: '#fc7c01',
                    600: '#ed5d00',
                    700: '#c54402',
                    800: '#9c360b',
                    900: '#7e2f0c',
                },
                ink: {
                    DEFAULT: '#0a1628',
                    soft: '#16243a',
                },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                display: ['Sora', '"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                soft: '0 10px 40px -12px rgba(7, 29, 68, 0.18)',
                glow: '0 18px 50px -12px rgba(252, 124, 1, 0.45)',
            },
            keyframes: {
                kenburns: {
                    '0%': { transform: 'scale(1.05) translate(0, 0)' },
                    '100%': { transform: 'scale(1.18) translate(-2%, -2%)' },
                },
                'dash-move': {
                    to: { strokeDashoffset: '-40' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
                marquee: {
                    '0%': { transform: 'translateX(0)' },
                    '100%': { transform: 'translateX(-50%)' },
                },
                'truck-drive': {
                    '0%': { offsetDistance: '0%' },
                    '100%': { offsetDistance: '100%' },
                },
            },
            animation: {
                kenburns: 'kenburns 18s ease-out infinite alternate',
                'dash-move': 'dash-move 1.2s linear infinite',
                float: 'float 5s ease-in-out infinite',
                marquee: 'marquee 40s linear infinite',
            },
        },
    },

    plugins: [forms],
};
