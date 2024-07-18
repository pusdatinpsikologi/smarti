/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "node_modules/preline/dist/*.js",
    ],
    theme: {
        fontFamily: {
            helnue: ["Helvetica Neue", "sans-serif"],
        },
    },
    plugins: [require("preline/plugin"), require("@tailwindcss/forms")],
};
