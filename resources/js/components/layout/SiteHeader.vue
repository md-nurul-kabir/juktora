<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { Menu } from 'lucide-vue-next'
import { useSiteStore } from '../../stores/site'
import LocalizedLink from '../ui/LocalizedLink.vue'
import AppButton from '../ui/AppButton.vue'
import BrandMark from '../ui/BrandMark.vue'
import ServicesDropdown from './ServicesDropdown.vue'
import LanguageSwitcher from './LanguageSwitcher.vue'
import MobileMenu from './MobileMenu.vue'

const site = useSiteStore()
const route = useRoute()
const { t } = useI18n()
const scrolled = ref(false)
const menuOpen = ref(false)

const links = computed(() => [
    { label: t('nav.work'), to: { name: 'work' }, names: ['work', 'project'] },
    { label: t('nav.pricing'), to: { name: 'pricing' }, names: ['pricing'] },
    { label: t('nav.team'), to: { name: 'team' }, names: ['team'] },
    { label: t('nav.about'), to: { name: 'about' }, names: ['about'] },
    ...(site.features.insights ? [{ label: t('nav.insights'), to: { name: 'insights' }, names: ['insights', 'insight'] }] : []),
])
const ctaLabel = computed(() => site.settings.header_cta_label || t('nav.start_project'))
const ctaTo = computed(() => {
    const link = site.settings.header_cta_link || '/contact'
    return /^https?:/.test(link) ? link : link
})
const ctaExternal = computed(() => /^https?:/.test(site.settings.header_cta_link || ''))

const onScroll = () => (scrolled.value = window.scrollY > 8)
onMounted(() => {
    onScroll()
    window.addEventListener('scroll', onScroll, { passive: true })
})
onBeforeUnmount(() => window.removeEventListener('scroll', onScroll))
</script>

<template>
    <header class="sticky top-0 z-50 px-3 pt-3 sm:px-4">
        <div class="mx-auto flex h-16 max-w-site items-center justify-between gap-4 rounded-2xl border border-line bg-surface px-3 pl-4 transition-shadow duration-150 sm:px-4 sm:pl-5" :class="scrolled ? 'shadow-soft' : ''">
            <LocalizedLink to="/" class="inline-flex shrink-0 items-center rounded-lg" :aria-label="site.settings.site_name || 'Juktora Technologies'">
                <BrandMark :label="t('footer.technologies')" />
            </LocalizedLink>

            <nav class="hidden items-center gap-1 lg:flex" :aria-label="t('nav.primary')">
                <ServicesDropdown :services="site.navServices" :active="['services', 'service'].includes(route.name)" />
                <LocalizedLink
                    v-for="link in links"
                    :key="link.label"
                    :to="link.to"
                    class="inline-flex h-10 items-center rounded-xl px-3 text-[15px] font-medium transition-colors duration-150"
                    :class="link.names.includes(route.name) ? 'bg-brand-50 text-brand-text' : 'text-ink-700 hover:text-ink-900'"
                    :aria-current="link.names.includes(route.name) ? 'page' : undefined"
                >
                    {{ link.label }}
                </LocalizedLink>
            </nav>

            <div class="flex items-center gap-2">
                <LanguageSwitcher class="hidden sm:inline-flex" />
                <AppButton v-if="ctaExternal" :href="site.settings.header_cta_link" external class="hidden md:inline-flex" arrow>{{ ctaLabel }}</AppButton>
                <AppButton v-else :to="ctaTo" class="hidden md:inline-flex" arrow>{{ ctaLabel }}</AppButton>
                <button type="button" class="icon-btn lg:hidden" :aria-label="t('a11y.open_menu')" aria-haspopup="dialog" :aria-expanded="menuOpen ? 'true' : 'false'" @click="menuOpen = true">
                    <Menu class="h-5 w-5" :stroke-width="1.75" />
                </button>
            </div>
        </div>
        <MobileMenu :open="menuOpen" :services="site.navServices" :links="links" :cta-label="ctaLabel" :cta-to="ctaTo" @close="menuOpen = false" />
    </header>
</template>
