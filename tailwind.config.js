/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    safelist: [
        'bg-amber-100', 'text-amber-700',
        'bg-sky-100', 'text-sky-700',
        'bg-indigo-100', 'text-indigo-700',
        'bg-orange-100', 'text-orange-700',
        'bg-red-100', 'text-red-700',
        'bg-emerald-100', 'text-emerald-700',
        'bg-slate-100', 'text-slate-600',
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#0f4c81',
                    dark: '#0d3f6b',
                    light: '#e8f0f8',
                },
            },
            fontFamily: {
                sans: ['system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'Arial', 'sans-serif'],
            },
        },
    },
    plugins: [],
};
