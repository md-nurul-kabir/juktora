<script setup>
import { useI18n } from 'vue-i18n'
import { useSiteStore } from '../stores/site'
import SiteHeader from '../components/layout/SiteHeader.vue'
import SiteFooter from '../components/layout/SiteFooter.vue'
import WhatsAppFab from '../components/layout/WhatsAppFab.vue'
import BackToTop from '../components/layout/BackToTop.vue'

const site = useSiteStore()
const { t } = useI18n()
</script>

<template>
    <div class="flex min-h-screen flex-col">
        <a href="#main" class="sr-only z-[80] rounded-xl bg-surface px-4 py-2 font-semibold text-ink-900 focus:not-sr-only focus:fixed focus:left-4 focus:top-4">{{ t('a11y.skip_to_content') }}</a>
        <SiteHeader />
        <main id="main" class="flex-1" tabindex="-1"><slot /></main>
        <SiteFooter />
        <WhatsAppFab v-if="site.features.whatsapp_button && site.whatsappUrl" :href="site.whatsappUrl" />
        <BackToTop :raised="!!(site.features.whatsapp_button && site.whatsappUrl)" />
    </div>
</template>
