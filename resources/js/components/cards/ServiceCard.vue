<script setup>
import { useI18n } from 'vue-i18n'
import { ArrowRight, Check } from 'lucide-vue-next'
import LocalizedLink from '../ui/LocalizedLink.vue'
import { iconFor } from '../../lib/icons'

/** Clickable service card; `detailed` shows up to 4 features and a quote CTA. */
defineProps({ service: { type: Object, required: true }, detailed: { type: Boolean, default: false } })
const { t } = useI18n()
</script>

<template>
    <article class="card-link group relative flex h-full flex-col card-pad">
        <span class="icon-tile"><component :is="iconFor(service.icon)" class="h-5 w-5" :stroke-width="1.75" aria-hidden="true" /></span>
        <h3 class="h3 mt-5">
            <LocalizedLink :to="{ name: 'service', params: { slug: service.slug } }" class="after:absolute after:inset-0 after:rounded-2xl focus:outline-none">{{ service.title }}</LocalizedLink>
        </h3>
        <p v-if="service.short_description" class="mt-2 text-[15px] text-ink-500" :class="detailed ? '' : 'line-clamp-2'">{{ service.short_description }}</p>
        <ul v-if="detailed && service.features?.length" class="mt-5 space-y-2 text-[15px]">
            <li v-for="feature in service.features.slice(0, 4)" :key="feature" class="flex gap-2.5"><Check class="mt-1 h-4 w-4 shrink-0 text-brand-text" :stroke-width="2" aria-hidden="true" /><span>{{ feature }}</span></li>
        </ul>
        <div class="mt-auto flex flex-wrap items-center justify-between gap-3 pt-6">
            <span class="inline-flex items-center gap-1.5 text-[15px] font-semibold text-brand-text">{{ t('buttons.learn_more') }}<ArrowRight class="h-4 w-4 transition-transform duration-150 group-hover:translate-x-0.5" :stroke-width="1.75" aria-hidden="true" /></span>
            <LocalizedLink v-if="detailed" :to="{ name: 'contact', query: { service: service.slug } }" class="relative z-10 text-sm font-semibold text-ink-700 underline-offset-4 hover:text-ink-900 hover:underline">{{ t('buttons.get_quote') }} →</LocalizedLink>
        </div>
    </article>
</template>
