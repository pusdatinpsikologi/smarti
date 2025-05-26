import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

const colors = require('tailwindcss/colors');

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            fontSize: {
                'input/semi-bold': [
                    '15px',
                    {
                        lineHeight: '18.15px',
                        letterSpacing: '0.5%',
                        fontWeight: '600',
                    },
                ],
                'input/medium': [
                    '15px',
                    {
                        lineHeight: '18.15px',
                        letterSpacing: '0.5%',
                        fontWeight: '500',
                    },
                ],
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                inter: ['Inter', ...defaultTheme.fontFamily.sans],
                quicksand: ['Quicksand', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'black-ui': '#1F2937',
                'purple-ui': '#9370db',
                'yellow-ui': '#F3D400',
                'soft-blue-ui': '#F7FBFF',
                'blue-ui': '#1982D2',
                'slightly-dark-blue-ui': '#1774BD',
                'badge-blue': '#2563EB',
                'badge-outline-blue': '#60A5FA',
                'pastel-background-sky': '#E0F1FF',
                'pastel-outline-sky': '#C7E7FF',
                'pastel-dot-sky': '#94CEFF',
                'chill-blue-ui': '#3F99DE',
                'dark-blue-ui': '#005A9E',
                'light-blue-ui': '#BBE1FE',
                'light-blue': '#ADDBFF',
                'secondary-gray': '#6B7280',
                'pg-primary': colors.blue,
                'solid-red': '#DC2626',
                'soft-red': '#FEE2E2',
                'medium-green': '#CFE9DA',
                'solid-green': '#11ae5c',
                'light-yellow': '#FEFDF5',
                'tertiary-green': '#115E59',
                'tertiary-red': '#991B1B',
                'medium-red': '#EF4444',
                'slight-red': '#D63C3C',
                'soft-blue-sky': '#ECF3F8',
                'soft-green': '#F7FFFA',
                'dark-green': '#009F7D',
                'slight-grey': '#E1E1E1',
                'secondary-green': '#16A34A',
                'bubble-green': '#99F6E4',
                'soft-blue': '#DBEAFE',
                'smooth-green': '#CCFBF1',
                'medium-gray': '#F3F4F6',
                'light-grey': '#9CA3AF',
                'light-gray': '#F5F5F5',
                'soft-grey': '#E5E7EB',
                'medium-grey': '#D1D5DB',
                'soft-yellow': '#FEF9C3',
                'medium-chocolate': '#854D0E',
            },
            boxShadow: {
                'ui-yellow-horizon': '0px 4px 24px 0px #00000040',
                'account-type': '0px 1.32px 1.32px 0px #0000000F, 0px 2.63px 1.97px 0px #00000012',
                'chevron-button': '0px 1px 2px 0px #0000000D',
                'text-input': '0px 1px 2px 0px #0000000D',
                card: '0px 8px 5px 0px #00000014, 0px 20px 13px 0px #00000008',
                dropdown: '0px 4px 3px 0px #0000001A, 0px 10px 8px 0px #0000000A;',
            },
            backgroundImage: {
                'radial-gradient':
                    'radial-gradient(50% 50% at 50% 35%, #FFFFFF 0%, #62AAE0 58.12%, #4399DA 77.27%, #1982D2 100%)',
                'radial-gradient-sky': 'radial-gradient(circle, rgba(255,255,255,1) 0%, rgba(225,239,253,1) 100%)',
            },
            screens: {
                xs: '480px',
                '3xl': '1800px',
            },
        },
    },

    plugins: [forms],
};
