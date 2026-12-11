/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                primary: '#1a3c6e',
                secondary: '#2d5a9e',
                accent: '#e8b931',
                success: '#28a745',
                danger: '#dc3545',
            },
            fontFamily: {
                arabic: ['Cairo', 'sans-serif'],
            },
        },
    },
    plugins: [],
}
