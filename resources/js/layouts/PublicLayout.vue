<script setup>
import { computed } from 'vue'
import { useHead } from '@vueuse/head'
import { useSiteStore } from '../stores/site'
import { buildSiteThemeStyle } from '../lib/siteTheme'
import TopBar from '../components/layout/TopBar.vue'
import SiteHeader from '../components/layout/SiteHeader.vue'
import SiteFooter from '../components/layout/SiteFooter.vue'
import BackToTop from '../components/layout/BackToTop.vue'

const site = useSiteStore()
const themeStyle = computed(() => buildSiteThemeStyle(site.settings, site.themes))
useHead({
  title: site.settings.seo_default_title || site.settings.site_name || 'BD Knitwears',
  meta: [{ name: 'description', content: site.settings.seo_default_description || site.settings.site_tagline || '' }],
})
</script>

<template>
  <div id="site-root" class="flex min-h-screen flex-col bg-cream-50 font-sans text-ink-900" :style="themeStyle">
    <TopBar />
    <SiteHeader />
    <main class="flex-1"><slot /></main>
    <SiteFooter />
    <BackToTop />
  </div>
</template>
