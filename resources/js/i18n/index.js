import { createI18n } from 'vue-i18n'
import en from '../locales/en.json'

export const SUPPORTED_LOCALES = ['en', 'bn']
export const DEFAULT_LOCALE = 'en'
export const STORAGE_KEY = 'juktora.locale'

export const i18n = createI18n({
    legacy: false,
    globalInjection: true,
    locale: DEFAULT_LOCALE,
    fallbackLocale: DEFAULT_LOCALE,
    messages: { en },
    missingWarn: false,
    fallbackWarn: false,
})

const loaded = new Set(['en'])

/** Lazy-loads Bengali messages (separate chunk). */
export async function loadLocaleMessages(locale) {
    if (loaded.has(locale) || !SUPPORTED_LOCALES.includes(locale)) return
    const messages = await import(`../locales/${locale}.json`)
    i18n.global.setLocaleMessage(locale, messages.default ?? messages)
    loaded.add(locale)
}

export function currentLocale() {
    return i18n.global.locale.value
}

/** Sets the active locale, <html lang>, Bengali fonts and (optionally) the stored preference. */
export async function setLocale(locale, { persist = false } = {}) {
    const next = SUPPORTED_LOCALES.includes(locale) ? locale : DEFAULT_LOCALE
    await loadLocaleMessages(next)
    i18n.global.locale.value = next
    if (typeof document !== 'undefined') {
        document.documentElement.setAttribute('lang', next)
        if (next === 'bn') ensureBengaliFonts()
    }
    if (persist) storePreference(next)
    return next
}

export function storePreference(locale) {
    try {
        localStorage.setItem(STORAGE_KEY, locale)
    } catch {
        /* storage unavailable */
    }
}

export function storedPreference() {
    try {
        return localStorage.getItem(STORAGE_KEY)
    } catch {
        return null
    }
}

export function ensureBengaliFonts() {
    if (document.getElementById('font-bn')) return
    const link = document.createElement('link')
    link.id = 'font-bn'
    link.rel = 'stylesheet'
    link.href = 'https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@600;700&family=Noto+Sans+Bengali:wght@400;500;600&display=swap'
    document.head.appendChild(link)
}

export default i18n
