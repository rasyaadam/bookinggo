import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    safelist: [
        // Time slot picker — used dynamically via Alpine.js :class binding
        'bg-slate-200', 'bg-slate-100', 'bg-slate-50',
        'text-slate-400', 'text-slate-300', 'text-slate-700',
        'border-slate-200', 'border-slate-100',
        'bg-green-500', 'hover:bg-green-600', 'border-green-500',
        'bg-red-500', 'border-red-500',
        'bg-red-50', 'text-red-500', 'border-red-100',
        'bg-indigo-600', 'border-indigo-600', 'text-white',
        'ring-4', 'ring-indigo-100', 'shadow-lg', 'scale-95',
        'ring-2', 'ring-indigo-500',
        'cursor-not-allowed', 'opacity-60',
        'hover:border-indigo-500', 'hover:bg-indigo-50',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
