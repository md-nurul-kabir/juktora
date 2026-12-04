<script setup>
import { computed, ref } from 'vue'
import { useI18n } from 'vue-i18n'
import { Check } from 'lucide-vue-next'
import SectionHeader from '../ui/SectionHeader.vue'
import AppButton from '../ui/AppButton.vue'
import SectorOffers from './SectorOffers.vue'
import { iconFor } from '../../lib/icons'

/** Sector platforms: pick a sector, see what it manages, then own it (one-time) or rent it. */
const props = defineProps({ sectors: { type: Array, default: () => [] } })
const { t } = useI18n()
const selected = ref(0)
const current = computed(() => props.sectors[selected.value] || props.sectors[0])
</script>

<template>
    <section v-if="sectors.length" id="sectors" class="section section-alt">
        <div class="container-site">
            <SectionHeader :eyebrow="t('sectors.eyebrow')" :title="t('sectors.title')" :lead="t('sectors.lead')" />
            <div class="mt-10 grid gap-5 lg:grid-cols-[280px_1fr]">
                <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1 lg:mx-0 lg:flex-col lg:px-0" role="group" :aria-label="t('sectors.eyebrow')">
                    <button v-for="(sector, i) in sectors" :key="sector.id" type="button" class="flex shrink-0 items-center gap-3 rounded-xl border px-4 py-3 text-left text-[15px] font-medium transition-colors duration-150" :class="i === selected ? 'border-brand-600 bg-brand-600 text-on-brand' : 'border-line bg-surface text-ink-900 hover:border-brand-200'" :aria-pressed="i === selected" @click="selected = i">
                        <component :is="iconFor(sector.icon)" class="h-5 w-5 shrink-0" :stroke-width="1.75" aria-hidden="true" />{{ sector.title }}
                    </button>
                </div>
                <div class="rounded-2xl border border-line bg-surface p-6 sm:p-8" aria-live="polite">
                    <p v-if="current.audience" class="font-display text-xl font-semibold text-ink-900 sm:text-2xl">{{ current.audience }}</p>
                    <p class="mt-2 max-w-2xl text-[15px] text-ink-500">{{ current.short_description }}</p>
                    <ul class="mt-5 grid gap-x-6 gap-y-2.5 sm:grid-cols-2">
                        <li v-for="feature in current.features" :key="feature" class="flex gap-2.5 text-[15px] text-ink-700"><Check class="mt-1 h-4 w-4 shrink-0 text-brand-text" :stroke-width="2" aria-hidden="true" />{{ feature }}</li>
                    </ul>
                    <SectorOffers class="mt-7" :sector="current" />
                    <ol class="mt-6 grid gap-3 text-sm text-ink-700 sm:grid-cols-3" :aria-label="t('sectors.how')">
                        <li v-for="n in 3" :key="n" class="flex items-center gap-2.5"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-semibold text-brand-text">{{ n }}</span>{{ t(`sectors.step${n}`) }}</li>
                    </ol>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <AppButton :to="{ name: 'contact', query: { service: current.slug } }" arrow>{{ t('sectors.cta') }}</AppButton>
                        <AppButton :to="{ name: 'service', params: { slug: current.slug } }" variant="secondary">{{ t('buttons.learn_more') }}</AppButton>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
