import { beforeEach, describe, expect, it, vi } from 'vitest'
import { createPinia, setActivePinia } from 'pinia'
import api from '../../../resources/js/lib/api'
import { setLocale } from '../../../resources/js/i18n'
import { useSiteStore } from '../../../resources/js/stores/site'
import { useAuthStore } from '../../../resources/js/stores/auth'
import { paletteFromHex } from '../../../resources/js/lib/theme'

describe('api client', () => {
    it('sends X-Locale from the active locale', async () => {
        await setLocale('bn')
        const handler = api.interceptors.request.handlers.find(Boolean).fulfilled
        expect(handler({ headers: {} }).headers['X-Locale']).toBe('bn')
        expect(handler({ headers: { 'X-Locale': 'en' } }).headers['X-Locale']).toBe('en')
        await setLocale('en')
        expect(handler({ headers: {} }).headers['X-Locale']).toBe('en')
    })
})

describe('site store', () => {
    beforeEach(() => setActivePinia(createPinia()))

    it('loads the layout payload and applies the theme to :root', async () => {
        const theme = { ...paletteFromHex('#7C3AED'), mode: 'preset', preset: 'violet' }
        vi.spyOn(api, 'get').mockResolvedValue({ data: { data: { domain: 'juktora.tech', settings: { site_name: 'Juktora Technologies' }, theme, nav_services: [{ id: 1, title: 'ERP', slug: 'erp' }], footer: { services: [] }, social: [], features: { insights: false, whatsapp_button: true }, whatsapp_url: 'https://wa.me/8801933190565', phone_href: 'tel:+8801408512395' } } })
        const site = useSiteStore()
        await site.fetchLayout('en')
        expect(site.domain).toBe('juktora.tech')
        expect(site.navServices).toHaveLength(1)
        expect(site.whatsappUrl).toBe('https://wa.me/8801933190565')
        expect(document.documentElement.style.getPropertyValue('--brand-600')).toBe('124 58 237')
        await site.fetchLayout('en')
        expect(api.get).toHaveBeenCalledTimes(1) // cached per locale
        await site.fetchLayout('bn')
        expect(api.get).toHaveBeenCalledTimes(2)
        expect(api.get.mock.calls[1][1].headers['X-Locale']).toBe('bn')
    })

    it('accepts a plain hex for live previews', () => {
        const site = useSiteStore()
        site.setTheme('#E11D48')
        expect(document.documentElement.style.getPropertyValue('--brand-600')).toBe('225 29 72')
    })
})

describe('auth store', () => {
    beforeEach(() => setActivePinia(createPinia()))

    it('lets admins do everything and checks editor permissions', () => {
        const auth = useAuthStore()
        auth.setUser({ id: 1, roles: ['admin'], permissions: [] })
        expect(auth.can('settings.manage')).toBe(true)
        auth.setUser({ id: 2, roles: ['editor'], permissions: ['projects.manage'] })
        expect(auth.can('projects.manage')).toBe(true)
        expect(auth.can('settings.manage')).toBe(false)
        auth.setUser(null)
        expect(auth.isAuthenticated).toBe(false)
    })
})
