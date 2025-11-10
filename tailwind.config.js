/** @type {import('tailwindcss').Config} */
export default {
    important: true,
    darkMode: "class",
    content: [
        // You will probably also need these lines
        "./resources/**/**/*.blade.php",
        "./resources/views/vendor/wire-elements-modal/*.blade.php",
        "./resources/**/**/*.js",
        "./app/View/Components/**/**/*.php",
        "./app/Livewire/**/**/*.php",

        // Add mary
        "./vendor/robsontenorio/mary/src/View/Components/**/*.php",
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",

        // Add flowbite
        "./node_modules/flowbite/**/*.js",
    ],
    theme: {
        extend: {},
    },

    // Add daisyUI
    plugins: [require("daisyui"), require("flowbite/plugin"), require('tailwind-scrollbar')],

    safelist: [
        {
            pattern: /(max|min)-(w)-(sm|md|lg|xl|2xl|3xl|4xl|5xl|6xl|7xl)/,
            variants: ["sm", "md", "lg", "xl"],
        },
        {
            // Para grid-cols de 1 a 12 (ajusta si necesitas más)
            pattern: /grid-cols-(\d+)/,
            variants: ["sm", "md", "lg", "xl"],
        },
        {
            // col-span de 1 a 12
            pattern: /col-span-(\d+)/,
            variants: ["sm", "md", "lg", "xl"],
        },
    ],
};
