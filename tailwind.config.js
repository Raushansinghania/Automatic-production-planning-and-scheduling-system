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
        // Status and priority badge colors — dynamic classes used in Blade templates
        { pattern: /^(bg|text|border)-(violet|indigo|emerald|red|amber|blue|orange|gray|cyan|pink|teal|green|purple)-(400|500|600)$/ },
        { pattern: /^(bg|text|border)-(violet|indigo|emerald|red|amber|blue|orange|gray|cyan|pink|teal|green|purple)-(500)\/(10|15|20|30)$/ },
        { pattern: /^ring-(violet|indigo|emerald|red|amber|blue|orange|gray)-(400|500)\/(30)$/ },
        // Explicit classes used for machine/priority/status badges
        'bg-violet-500/15', 'text-violet-400', 'border-violet-500/30',
        'bg-indigo-500/15', 'text-indigo-400', 'border-indigo-500/30',
        'bg-emerald-500/15', 'text-emerald-400', 'border-emerald-500/30',
        'bg-red-500/15',    'text-red-400',    'border-red-500/30',
        'bg-amber-500/15',  'text-amber-400',  'border-amber-500/30',
        'bg-blue-500/15',   'text-blue-400',   'border-blue-500/30',
        'bg-orange-500/15', 'text-orange-400', 'border-orange-500/30',
        'bg-gray-500/15',   'text-gray-400',   'border-gray-500/30',
        'bg-cyan-500/15',   'text-cyan-400',
        'bg-pink-500/15',   'text-pink-400',
        // Machine status colors
        'bg-emerald-400', 'bg-amber-400', 'bg-orange-400', 'bg-red-400',
        'bg-emerald-500', 'bg-amber-500', 'bg-blue-500', 'bg-violet-500',
        // Border colors for active nav
        'border-l-violet-500', 'border-l-red-500',
        // Width percentages for dynamic progress bars
        'w-0', 'w-full',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                gray: {
                    850: '#1a1f2e',
                    950: '#030712',
                },
            },
        },
    },

    plugins: [forms],
};
