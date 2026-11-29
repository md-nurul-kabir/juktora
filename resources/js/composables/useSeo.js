import { computed, unref } from 'vue'
import { useHead } from '@vueuse/head'
import { useSiteStore } from '../stores/site'
import { sampleImageUrl } from '../lib/sampleImages'

const fallbackBrandImage = sampleImageUrl('banner', 'Bangladesh garment manufacturing')
const fallbackFavicon = '/images/bd-knitwears-logo.svg'

export function useSeo(title = '', description = '') {
  const site = useSiteStore()
  const fullTitle = computed(() => unref(title) ? `${unref(title)} · ${site.settings.site_name || 'BD Knitwears'}` : (site.settings.seo_default_title || site.settings.site_name || 'BD Knitwears'))
  const metaDescription = computed(() => unref(description) || site.settings.seo_default_description || site.settings.site_tagline || '')
  useHead(() => ({
    title: fullTitle,
    meta: [
      { name: 'description', content: metaDescription },
      { property: 'og:title', content: fullTitle },
      { property: 'og:description', content: metaDescription },
      { property: 'og:image', content: site.settings.og_image || fallbackBrandImage },
    ],
    link: [{ rel: 'icon', href: site.settings.favicon || fallbackFavicon }],
  }))
}
