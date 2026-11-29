<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { Check, Clock, MessageCircle } from 'lucide-vue-next'
import AppButton from '../ui/AppButton.vue'
import { useSiteStore } from '../../stores/site'

const props = defineProps({ plan: { type: Object, required: true } })
const { t } = useI18n()
const site = useSiteStore()
const whatsapp = computed(() => {
    if (!site.whatsappUrl) return null
    return `${site.whatsappUrl}?text=${encodeURIComponent(`${props.plan.name} — ${t('buttons.get_quote')}`)}`
})
</script>

<template>
    <article class="flex h-full flex-col rounded-2xl border p-6 sm:p-7" :class="plan.is_highlighted ? 'border-brand-200 bg-brand-50' : 'border-line bg-surface'">
        <div class="flex flex-wrap items-center gap-2">
            <span v-if="plan.badge" class="chip-outline">{{ plan.badge }}</span>
            <span v-if="plan.is_highlighted && plan.badge !== t('pricing.most_popular')" class="chip">{{ t('pricing.most_popular') }}</span>
        </div>
        <h3 class="h3 mt-4 text-[1.375rem]">{{ plan.name }}</h3>
        <p v-if="plan.audience" class="mt-2 text-[15px] text-ink-500">{{ plan.audience }}</p>

        <div class="my-6 border-t" :class="plan.is_highlighted ? 'border-brand-200' : 'border-line'" />

        <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
            <span class="rounded-lg bg-surface px-3 py-1 font-display text-lg font-semibold text-ink-900 ring-1 ring-inset" :class="plan.is_highlighted ? 'ring-brand-200' : 'ring-line'">{{ plan.price_label }}</span>
            <span v-if="plan.duration_label" class="inline-flex items-center gap-1.5 text-sm text-ink-500"><Clock class="h-4 w-4" :stroke-width="1.75" aria-hidden="true" />{{ plan.duration_label }}</span>
        </div>
        <p v-if="plan.price_note" class="mt-3 text-sm text-ink-500">{{ plan.price_note }}</p>

        <div class="my-6 border-t" :class="plan.is_highlighted ? 'border-brand-200' : 'border-line'" />

        <p class="sr-only">{{ t('pricing.includes') }}</p>
        <ul class="space-y-3 text-[15px] text-ink-700">
            <li v-for="feature in plan.features" :key="feature" class="flex gap-2.5"><Check class="mt-1 h-4 w-4 shrink-0 text-brand-text" :stroke-width="2" aria-hidden="true" /><span>{{ feature }}</span></li>
        </ul>

        <div class="mt-auto flex flex-col gap-2.5 pt-8">
            <AppButton :to="{ name: 'contact', query: { plan: plan.slug } }" arrow class="w-full">{{ plan.cta_label || t('buttons.get_quote') }}</AppButton>
            <AppButton v-if="whatsapp" :href="whatsapp" external variant="secondary" class="w-full">
                <MessageCircle class="h-4 w-4" :stroke-width="1.75" aria-hidden="true" />{{ t('buttons.whatsapp') }}
            </AppButton>
        </div>
    </article>
</template>
