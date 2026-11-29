import { computed, unref } from 'vue'
import { useHead } from '@vueuse/head'
import { useRoute } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { useSiteStore } from '../stores/site'
import { localizePath, stripLocale } from '../i18n/useLocalePath'

/** Client-side head updates on navigation (the server renders the first paint). */
export function useSeo({ title, description, image } = {}) {
    const site = useSiteStore()
    const route = useRoute()
    const { locale } = useI18n()
    const origin = typeof window !== 'undefined' ? window.location.origin : ''

    const fullTitle = computed(() => {
        const t = unref(title)
        return t ? `${t} · ${site.settings.site_name || 'Juktora Technologies'}` : site.settings.seo_default_title || site.settings.site_name || 'Juktora Technologies'
    })
    const desc = computed(() => unref(description) || site.settings.seo_default_description || '')
    const img = computed(() => unref(image) || site.settings.og_image || null)
    const base = computed(() => stripLocale(route.path))

    useHead(() => ({
        title: fullTitle.value,
        htmlAttrs: { lang: locale.value },
        meta: [
            { name: 'description', content: desc.value },
            { property: 'og:title', content: fullTitle.value },
            { property: 'og:description', content: desc.value },
            { property: 'og:locale', content: locale.value === 'bn' ? 'bn_BD' : 'en_US' },
            ...(img.value ? [{ property: 'og:image', content: img.value }] : []),
        ],
        link: [
            { rel: 'canonical', href: origin + localizePath(base.value, locale.value) },
            { rel: 'alternate', hreflang: 'en', href: origin + localizePath(base.value, 'en') },
            { rel: 'alternate', hreflang: 'bn', href: origin + localizePath(base.value, 'bn') },
            { rel: 'alternate', hreflang: 'x-default', href: origin + localizePath(base.value, 'en') },
            ...(site.settings.favicon ? [{ rel: 'icon', href: site.settings.favicon }] : []),
        ],
    }))
}
