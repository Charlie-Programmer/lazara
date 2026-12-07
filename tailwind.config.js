
import defaultTheme from 'tailwindcss/defaultTheme';

export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    DEFAULT: '#B04A21',
                    dark: '#8F3A18',
                    soft: '#FBE9E1',
                },
                cream: '#F5EEE2',
                espresso: '#2B1A12',
            },
        },
    },
    plugins: [],
};
