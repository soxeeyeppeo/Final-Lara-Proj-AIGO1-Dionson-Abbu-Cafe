import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import plugin from 'tailwindcss/plugin';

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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [
        forms,
        // `mouse:hover:...` applies hover styles only on devices with a real pointer,
        // so a tap on a phone does not leave a card stuck in its hover state.
        plugin(({ addVariant }) => addVariant('mouse', '@media (hover: hover) and (pointer: fine)')),
    ],
};
