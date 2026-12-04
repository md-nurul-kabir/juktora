import { defineStore } from 'pinia'
import api from '../lib/api'
import { applyTheme, paletteFromHex } from '../lib/theme'

/** Layout payload (settings, nav, footer, theme) for the current locale. */
export const useSiteStore = defineStore('site', {
    state: () => ({
        locale: null,
        domain: '',
        settings: {},
        theme: null,
        navServices: [],
        footer: { services: [] },
        social: [],
        features: { insights: false, whatsapp_button: true },
        whatsappUrl: null,
        phoneHref: null,
        loaded: false,
        loading: false,
    }),
    actions: {
        async fetchLayout(locale, { force = false } = {}) {
            if (this.loaded && this.locale === locale && !force) return
            this.loading = true
            try {
                const { data } = await api.get('/api/v1/layout', { headers: locale ? { 'X-Locale': locale } : {} })
                this.applyPayload(data?.data || {})
                this.locale = locale
                this.loaded = true
            } finally {
                this.loading = false
            }
        },
        applyPayload(payload) {
            this.domain = payload.domain || this.domain
            this.settings = payload.settings || {}
            this.navServices = payload.nav_services || []
            this.footer = payload.footer || { services: [] }
            this.social = payload.social || []
            this.features = payload.features || this.features
            this.whatsappUrl = payload.whatsapp_url || null
            this.phoneHref = payload.phone_href || null
            if (payload.theme) this.setTheme(payload.theme)
        },
        /** Accepts a /layout theme payload or a plain hex colour. */
        setTheme(theme) {
            const palette = typeof theme === 'string' ? paletteFromHex(theme) : theme
            this.theme = palette
            applyTheme(palette)
        },
    },
})
