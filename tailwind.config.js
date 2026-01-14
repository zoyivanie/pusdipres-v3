// tailwind.config.js
/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        // Ini penting! Pastikan path ini benar untuk proyek Laravel Anda
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {},
    },
    plugins: [],
};
