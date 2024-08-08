import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        'node_modules/preline/dist/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                inter: ['Inter', ...defaultTheme.fontFamily.sans],
                quicksand: ['Quicksand', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'black-ui': '1F2937',
                'purple-ui': '#9370db',
                'yellow-ui': '#F3D400',
                'soft-blue-ui': '#F7FBFF',
                'blue-ui': '#1982D2',
                'badge-blue': '#2563EB',
                'badge-outline-blue': '#60A5FA',
                'pastel-background-sky': '#E0F1FF',
                'pastel-outline-sky': '#C7E7FF',
                'pastel-dot-sky': '#94CEFF',
                'chill-blue-ui': '#3F99DE',
                'light-blue-ui': '#BBE1FE',
                'preline-dark': '#1F2937',
                'preline-gray': '#E5E7EB',
                'tertiary-gray': '#6B7280',
                'secondary-gray': '#6B7280',
            },
            boxShadow: {
                'ui-yellow-horizon': '0px 4px 24px 0px #00000040',
                'account-type':
                    '0px 1.32px 1.32px 0px #0000000F, 0px 2.63px 1.97px 0px #00000012',
                'chevron-button': '0px 1px 2px 0px #0000000D',
                'text-input': '0px 1px 2px 0px #0000000D',
                card: '0px 8px 5px 0px #00000014, 0px 20px 13px 0px #00000008',
            },
            backgroundImage: {
                'radial-gradient':
                    'radial-gradient(50% 50% at 50% 35%, #FFFFFF 0%, #62AAE0 58.12%, #4399DA 77.27%, #1982D2 100%)',
            },
        },
    },

    plugins: [require('preline/plugin'), forms],
};
