/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/***/*.blade.php",
        "./resources/****/*.blade.php",
        "./resources/*****/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
    ],
    theme: {
        screens: {
            xs: "480px",
            sm: "640px",
            md: "768px",
            lg: "1024px",
            xl: "1280px",
            "2xl": "1536px",
        },
        extend: {
            borderRadius: {
                "4xl": "2rem", // rounded-4xl diatur menjadi 2rem
                "5xl": "4rem", // rounded-5xl diatur menjadi 4rem
            },
        },
    },
    plugins: [require("tailwindcss-patterns")],
};
