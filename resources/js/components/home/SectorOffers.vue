<script setup>
import { useI18n } from 'vue-i18n'
import { Globe, KeyRound, RefreshCw } from 'lucide-vue-next'
import { useSiteStore } from '../../stores/site'

/** The two ways to get a sector system: one-time build or rented platform. */
defineProps({ sector: { type: Object, required: true } })
const { t } = useI18n()
const site = useSiteStore()
</script>

<template>
    <div class="grid gap-4 md:grid-cols-2">
        <div v-if="sector.own_offer" class="rounded-xl border border-line p-5">
            <p class="flex items-center gap-2 font-display font-semibold text-ink-900"><KeyRound class="h-4 w-4 text-brand-text" :stroke-width="2" aria-hidden="true" />{{ t('sectors.own') }}</p>
            <p class="mt-2 text-[15px] text-ink-500">{{ sector.own_offer }}</p>
        </div>
        <div v-if="sector.rent_offer" class="rounded-xl border border-brand-200 bg-brand-50 p-5">
            <p class="flex items-center gap-2 font-display font-semibold text-ink-900"><RefreshCw class="h-4 w-4 text-brand-text" :stroke-width="2" aria-hidden="true" />{{ t('sectors.rent') }}</p>
            <p class="mt-2 text-[15px] text-ink-700">{{ sector.rent_offer }}</p>
            <p v-if="sector.subdomain && site.domain" class="mt-3 inline-flex items-center gap-2 rounded-lg border border-line bg-surface px-3 py-1.5 text-sm text-ink-700"><Globe class="h-3.5 w-3.5 text-brand-text" aria-hidden="true" /><span>{{ sector.subdomain }}.{{ site.domain }}</span></p>
            <p v-if="sector.subdomain" class="mt-2 text-sm text-ink-500">{{ t('sectors.subdomain_note') }}</p>
        </div>
    </div>
</template>
