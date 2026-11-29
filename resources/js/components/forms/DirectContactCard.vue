<script setup>
import { useI18n } from 'vue-i18n'
import { Clock, Mail, MessageCircle, Phone } from 'lucide-vue-next'
import { useSiteStore } from '../../stores/site'

const site = useSiteStore()
const { t } = useI18n()
</script>

<template>
    <div class="card card-pad">
        <p class="font-display text-base font-semibold text-ink-900">{{ t('contact.direct_title') }}</p>
        <p class="mt-1 text-[15px] text-ink-500">{{ t('contact.direct_text') }}</p>
        <ul class="mt-5 space-y-3 text-[15px]">
            <li v-if="site.whatsappUrl">
                <a :href="site.whatsappUrl" target="_blank" rel="noopener noreferrer" class="btn-primary w-full sm:w-auto"><MessageCircle class="h-4 w-4" :stroke-width="1.75" aria-hidden="true" />{{ t('buttons.chat_whatsapp') }}</a>
            </li>
            <li v-if="site.settings.phone" class="flex items-center gap-3">
                <span class="icon-tile h-9 w-9"><Phone class="h-4 w-4" :stroke-width="1.75" aria-hidden="true" /></span>
                <a :href="site.phoneHref" class="font-medium text-ink-900 hover:text-brand-text"><span class="sr-only">{{ t('contact.phone') }}: </span>{{ site.settings.phone }}</a>
            </li>
            <li v-if="site.settings.email" class="flex items-center gap-3">
                <span class="icon-tile h-9 w-9"><Mail class="h-4 w-4" :stroke-width="1.75" aria-hidden="true" /></span>
                <a :href="`mailto:${site.settings.email}`" class="break-all font-medium text-ink-900 hover:text-brand-text"><span class="sr-only">{{ t('contact.email') }}: </span>{{ site.settings.email }}</a>
            </li>
            <li v-if="site.settings.business_hours" class="flex items-center gap-3">
                <span class="icon-tile h-9 w-9"><Clock class="h-4 w-4" :stroke-width="1.75" aria-hidden="true" /></span>
                <span><span class="sr-only">{{ t('contact.hours') }}: </span>{{ site.settings.business_hours }}</span>
            </li>
        </ul>
    </div>
</template>
