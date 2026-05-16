import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: "class",
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                "primary": "#003ec7",
                "primary-container": "#0052ff",
                "secondary": "#bc000a",
                "secondary-container": "#e2241f",
                "surface": "#fcf8f8",
                "on-surface": "#1c1b1b",
                "on-surface-variant": "#434656",
                "surface-container": "#f0edec",
                "surface-container-low": "#f6f3f2",
                "surface-container-high": "#ebe7e7",
                "outline": "#737688",
                "outline-variant": "#c3c5d9",
                "inverse-surface": "#313030",
            },
            fontFamily: {
                "display": ["Sora", "sans-serif"],
                "body": ["Inter", "sans-serif"],
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                "card": "1rem",
            },
        },
    },

    plugins: [forms],
};
