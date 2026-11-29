import typography from '@tailwindcss/typography'
import forms from '@tailwindcss/forms'

const channel = (name) => `rgb(var(--${name}) / <alpha-value>)`
const shades = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950]

/** Design tokens: neutrals + one brand colour (CSS variables set from the theme). */
/** @type {import('tailwindcss').Config} */
export default {
    content: ['./resources/**/*.blade.php', './resources/**/*.js', './resources/**/*.vue'],
    theme: {
        extend: {
            fontFamily: {
                sans: ['var(--font-sans)'],
                display: ['var(--font-display)'],
            },
            colors: {
                bg: '#FAFAF7',
                surface: '#FFFFFF',
                'surface-alt': '#F3F2EC',
                line: '#E7E5DE',
                ink: { 900: '#14181F', 700: '#2F3744', 500: '#5B6472', 400: '#8A93A0', footer: '#0F172A' },
                brand: Object.fromEntries([...shades.map((s) => [s, channel(`brand-${s}`)]), ['DEFAULT', channel('brand-600')], ['hover', channel('brand-hover')]]),
                'on-brand': channel('on-brand'),
                'brand-text': channel('brand-text'),
            },
            maxWidth: { site: '1200px', prose: '65ch' },
            borderRadius: { xl: '12px', '2xl': '16px' },
            boxShadow: { soft: '0 8px 24px rgba(20, 24, 31, 0.06)', pop: '0 16px 40px rgba(20, 24, 31, 0.10)' },
            transitionDuration: { 150: '150ms', 250: '250ms' },
            height: { 11: '44px', 13: '52px' },
        },
    },
    plugins: [forms({ strategy: 'class' }), typography],
}
