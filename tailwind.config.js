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
            colors: {
                "on-error-container": "#93000a",
                "surface-container-lowest": "#ffffff",
                "on-surface": "#191c1f",
                "news-vibrant": "#E63946",
                "inverse-primary": "#a0c9ff",
                "surface-variant": "#e2e2e7",
                "primary-fixed": "#d2e4ff",
                "on-error": "#ffffff",
                "primary-fixed-dim": "#a0c9ff",
                "secondary-fixed": "#93f2f2",
                "surface-container-high": "#e7e8ed",
                "tertiary-fixed-dim": "#ffb780",
                "error-container": "#ffdad6",
                "primary-container": "#0f4c81",
                "tertiary": "#532800",
                "on-primary-fixed": "#001c37",
                "on-secondary": "#ffffff",
                "on-surface-variant": "#42474f",
                "on-tertiary-container": "#f9a767",
                "surface-container": "#ededf3",
                "umkm-growth": "#2A9D8F",
                "surface-container-highest": "#e2e2e7",
                "on-primary-container": "#8ebdf9",
                "on-secondary-fixed-variant": "#004f4f",
                "error": "#ba1a1a",
                "on-secondary-container": "#006e6e",
                "surface-container-low": "#f3f3f8",
                "on-primary": "#ffffff",
                "surface-tint": "#2d6197",
                "on-tertiary-fixed": "#2f1400",
                "on-background": "#191c1f",
                "tertiary-fixed": "#ffdcc4",
                "surface": "#f9f9fe",
                "secondary-fixed-dim": "#76d6d5",
                "surface-dim": "#d9dadf",
                "on-secondary-fixed": "#002020",
                "secondary-container": "#90efef",
                "tertiary-container": "#743b00",
                "on-tertiary-fixed-variant": "#6f3800",
                "inverse-on-surface": "#f0f0f5",
                "surface-background": "#F8FAFC",
                "primary": "#00355f",
                "verified-badge": "#FFB703",
                "on-primary-fixed-variant": "#07497d",
                "background": "#f9f9fe",
                "text-main": "#1E293B",
                "secondary": "#006a6a",
                "surface-bright": "#f9f9fe",
                "outline": "#727780",
                "on-tertiary": "#ffffff",
                "outline-variant": "#c2c7d1",
                "inverse-surface": "#2e3034"
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            spacing: {
                "stack-lg": "3rem",
                "container-max": "1280px",
                "gutter": "1.5rem",
                "stack-md": "1.5rem",
                "margin-mobile": "1rem",
                "stack-sm": "0.5rem"
            }
        },
    },

    plugins: [forms],
};
