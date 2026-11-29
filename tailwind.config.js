import typography from '@tailwindcss/typography'

const cssColor = (variable) => `rgb(var(--${variable}) / <alpha-value>)`

/** @type {import("tailwindcss").Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ["Inter", "Noto Sans Bengali", "ui-sans-serif", "system-ui", "sans-serif"],
                display: ["Poppins", "Noto Sans Bengali", "ui-sans-serif", "system-ui", "sans-serif"],
            },
            colors: {
                cream: { 50: cssColor('cream-50'), 100: cssColor('cream-100'), 200: cssColor('cream-200') },
                footer: cssColor('footer'),
                brand: {
                    50: cssColor('brand-50'), 100: cssColor('brand-100'), 200: cssColor('brand-200'), 300: cssColor('brand-300'),
                    400: cssColor('brand-400'), 500: cssColor('brand-500'), 600: cssColor('brand-600'), 700: cssColor('brand-700'),
                    800: cssColor('brand-800'), 900: cssColor('brand-900'), 950: cssColor('brand-950'), DEFAULT: cssColor('brand-600'),
                },
                ink: {
                    50: cssColor('ink-50'), 100: cssColor('ink-100'), 200: cssColor('ink-200'), 300: cssColor('ink-300'),
                    400: cssColor('ink-400'), 500: cssColor('ink-500'), 600: cssColor('ink-600'), 700: cssColor('ink-700'),
                    800: cssColor('ink-800'), 900: cssColor('ink-900'),
                },
            },
        },
    },
    plugins: [typography],
};
