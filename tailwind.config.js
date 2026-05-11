/** @type {import('tailwindcss').Config} */
export default {

    darkMode: 'class',

    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
    ],

    theme: {
        extend: {

            colors: {
                primary: '#004a99',
                secondary: '#f4f4f4',
                accent: '#00aaff',
            },

            fontFamily: {
                sans: ['Inter', 'sans-serif'],
            },

            boxShadow: {
                soft: '0 10px 40px rgba(0,0,0,0.05)',
            },

            // ✅ INI YANG PENTING
            keyframes: {
                fadeInUp: {
                    '0%': {
                        opacity: '0',
                        transform: 'translateY(30px)'
                    },
                    '100%': {
                        opacity: '1',
                        transform: 'translateY(0)'
                    }
                }
            },

            animation: {
                fadeInUp: 'fadeInUp 0.8s ease-out forwards'
            }

        },
    },

    plugins: [],
}