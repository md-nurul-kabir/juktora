const mix = (first, second, amount) => {
  const a = first.match(/[\da-f]{2}/gi).map((part) => parseInt(part, 16))
  const b = second.match(/[\da-f]{2}/gi).map((part) => parseInt(part, 16))
  return `#${a.map((value, index) => Math.round(value * (1 - amount) + b[index] * amount).toString(16).padStart(2, '0')).join('')}`
}

const channels = (hex) => hex.replace('#', '').match(/[\da-f]{2}/gi).map((part) => parseInt(part, 16)).join(' ')

export function buildSiteThemeStyle(settings = {}, themes = {}) {
  const selected = settings.site_theme || 'classic'
  if (selected === 'classic') return {}

  const preset = themes[selected] || themes.classic || {}
  const palette = selected === 'custom'
    ? {
        primary: settings.theme_primary,
        background: settings.theme_background,
        surface: settings.theme_surface,
        text: settings.theme_text,
        footer: settings.theme_footer,
      }
    : preset

  if (!palette.primary || !palette.background || !palette.surface || !palette.text || !palette.footer) return {}

  const { primary, background, surface, text, footer } = palette
  const brand = {
    50: mix(primary, '#ffffff', 0.95),
    100: mix(primary, '#ffffff', 0.89),
    200: mix(primary, '#ffffff', 0.78),
    300: mix(primary, '#ffffff', 0.62),
    400: mix(primary, '#ffffff', 0.40),
    500: mix(primary, '#ffffff', 0.18),
    600: primary,
    700: mix(primary, '#000000', 0.12),
    800: mix(primary, '#000000', 0.25),
    900: mix(primary, '#000000', 0.40),
    950: mix(primary, '#000000', 0.58),
  }
  const ink = {
    50: mix(text, '#ffffff', 0.97),
    100: mix(text, '#ffffff', 0.92),
    200: mix(text, '#ffffff', 0.84),
    300: mix(text, '#ffffff', 0.72),
    400: mix(text, '#ffffff', 0.56),
    500: mix(text, '#ffffff', 0.42),
    600: mix(text, '#ffffff', 0.30),
    700: mix(text, '#ffffff', 0.20),
    800: mix(text, '#ffffff', 0.10),
    900: text,
  }

  return {
    '--cream-50': channels(background),
    '--cream-100': channels(mix(background, text, 0.025)),
    '--cream-200': channels(mix(background, text, 0.06)),
    '--footer': channels(footer),
    ...Object.fromEntries(Object.entries(brand).map(([shade, color]) => [`--brand-${shade}`, channels(color)])),
    ...Object.fromEntries(Object.entries(ink).map(([shade, color]) => [`--ink-${shade}`, channels(color)])),
    '--theme-surface': surface,
    '--theme-muted': mix(text, background, 0.48),
  }
}
