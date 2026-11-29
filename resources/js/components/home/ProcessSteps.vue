<script setup>
import { useI18n } from 'vue-i18n'
import SectionHeader from '../ui/SectionHeader.vue'
import { iconFor } from '../../lib/icons'

defineProps({ steps: { type: Array, default: () => [] } })
const { t } = useI18n()
</script>

<template>
    <section v-if="steps.length" class="section section-alt">
        <div class="container-site">
            <SectionHeader :eyebrow="t('home.process_eyebrow')" :title="t('home.process_title')" :lead="t('home.process_lead')" />
            <ol class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                <li v-for="(step, i) in steps" :key="i" v-reveal class="card card-pad relative flex flex-col">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-brand-600 font-display text-sm font-semibold text-on-brand tabular-nums" :aria-label="t('home.step', { n: i + 1 })">{{ String(i + 1).padStart(2, '0') }}</span>
                        <component :is="iconFor(step.icon)" class="h-5 w-5 text-ink-400" :stroke-width="1.75" aria-hidden="true" />
                    </div>
                    <h3 class="h3 mt-6">{{ step.title }}</h3>
                    <p v-if="step.text" class="mt-2 text-[15px] text-ink-500">{{ step.text }}</p>
                </li>
            </ol>
        </div>
    </section>
</template>
