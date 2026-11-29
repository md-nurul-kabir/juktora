// JS port of App\Support\ThemePalette — must stay byte-for-byte equivalent
// (verified against tests/fixtures/theme-palettes.json by Vitest and Pest).
export const MIX = {
    50: ['white', 0.95], 100: ['white', 0.9], 200: ['white', 0.78], 300: ['white', 0.6], 400: ['white', 0.3],
    500: ['white', 0.12], 600: [null, 0], 700: ['black', 0.18], 800: ['black', 0.36], 900: ['black', 0.52], 950: ['black', 0.7],
}
export const BACKGROUND = '#FAFAF7'
export const DARK_TEXT = '#0B1220'

export const isValidHex = (hex) => typeof hex === 'string' && /^#[0-9a-fA-F]{6}$/.test(hex)

export function toRgb(hex) {
    const h = hex.replace('#', '')
    return [parseInt(h.slice(0, 2), 16), parseInt(h.slice(2, 4), 16), parseInt(h.slice(4, 6), 16)]
}

export function toHex(rgb) {
    return '#' + rgb.map((c) => Math.max(0, Math.min(255, c)).toString(16).padStart(2, '0')).join('').toUpperCase()
}

// PHP round() rounds half away from zero; channels are non-negative so Math.round matches.
const roundHalfUp = (n) => Math.floor(n + 0.5)

export function luminance(hex) {
    const [r, g, b] = toRgb(hex).map((c) => {
        const v = c / 255
        return v <= 0.03928 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4
    })
    return 0.2126 * r + 0.7152 * g + 0.0722 * b
}

export function contrast(a, b) {
    const la = luminance(a)
    const lb = luminance(b)
    return (Math.max(la, lb) + 0.05) / (Math.min(la, lb) + 0.05)
}

export function paletteFromHex(hex) {
    if (!isValidHex(hex)) throw new Error(`Invalid colour ${hex}; expected #RRGGBB`)
    const base = toRgb(hex)
    const scale = {}
    for (const [shade, [mixWith, amount]] of Object.entries(MIX)) {
        if (mixWith === null) {
            scale[shade] = toHex(base)
            continue
        }
        const target = mixWith === 'white' ? 255 : 0
        scale[shade] = toHex(base.map((c) => roundHalfUp(c + (target - c) * amount)))
    }
    const onBrand = contrast(scale[600], '#FFFFFF') >= 4.5 ? '#FFFFFF' : DARK_TEXT
    let brandTextShade = 950
    for (const shade of [600, 700, 800, 900]) {
        if (contrast(scale[shade], BACKGROUND) >= 4.5) {
            brandTextShade = shade
            break
        }
    }
    return { primary: hex.toUpperCase(), scale, on_brand: onBrand, brand_text: scale[brandTextShade] }
}

export const channels = (hex) => toRgb(hex).join(' ')

/** CSS variable map for a palette (same names as ThemePalette::cssVariables). */
export function cssVariables(palette) {
    const vars = {}
    for (const [shade, hex] of Object.entries(palette.scale)) vars[`--brand-${shade}`] = channels(hex)
    vars['--on-brand'] = channels(palette.on_brand)
    vars['--brand-text'] = channels(palette.brand_text)
    vars['--brand-hover'] = channels(palette.on_brand === '#FFFFFF' ? palette.scale[700] : palette.scale[500])
    return vars
}

/** Applies a palette (or /layout theme payload) to :root and the theme-color meta. */
export function applyTheme(theme, root = typeof document !== 'undefined' ? document.documentElement : null) {
    if (!root || !theme?.scale) return
    for (const [name, value] of Object.entries(cssVariables(theme))) root.style.setProperty(name, value)
    const meta = typeof document !== 'undefined' ? document.querySelector('meta[name="theme-color"]') : null
    if (meta && theme.primary) meta.setAttribute('content', theme.primary)
}
