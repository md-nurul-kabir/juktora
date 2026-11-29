import { useI18n } from 'vue-i18n'
import { DEFAULT_LOCALE } from './index'

/** Adds/strips the /bn prefix for a plain path (query and hash are preserved). */
export function localizePath(path, locale) {
    const clean = stripLocale(path)
    if (locale === DEFAULT_LOCALE) return clean
    if (clean === '/' || clean.startsWith('/?') || clean.startsWith('/#')) return `/${locale}${clean.slice(1)}`
    return `/${locale}${clean}`
}

export function stripLocale(path) {
    const stripped = String(path || '/').replace(/^\/bn(?=[/?#]|$)/, '')
    if (stripped === '') return '/'
    if (stripped[0] === '?' || stripped[0] === '#') return `/${stripped}`
    return stripped.startsWith('/') ? stripped : `/${stripped}`
}

/** Localises a route location (string path or {name, params}) for a locale. */
export function localizeLocation(to, locale) {
    if (to == null) return to
    if (typeof to === 'string') {
        if (/^(https?:|mailto:|tel:|#)/.test(to)) return to
        return localizePath(to, locale)
    }
    const params = { ...(to.params || {}) }
    if (locale === DEFAULT_LOCALE) delete params.locale
    else params.locale = locale

    return { ...to, params }
}

/** Returns a function that localises route locations for the current locale. */
export function useLocalePath() {
    const { locale } = useI18n()

    return (to) => localizeLocation(to, locale.value)
}
