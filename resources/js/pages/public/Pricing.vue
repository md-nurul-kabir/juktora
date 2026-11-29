<script setup>
import { computed, ref } from 'vue'
import { useI18n } from 'vue-i18n'
import { Info } from 'lucide-vue-next'
import { useApi } from '../../composables/useApi'
import { useSeo } from '../../composables/useSeo'
import PageHero from '../../components/ui/PageHero.vue'
import PricingCard from '../../components/cards/PricingCard.vue'
import EmptyState from '../../components/ui/EmptyState.vue'
import Skeleton from '../../components/ui/Skeleton.vue'
import FaqSection from '../../components/home/FaqSection.vue'
import CtaBand from '../../components/home/CtaBand.vue'

const { t } = useI18n()
const { data: page } = useApi('/api/v1/pages/pricing')
const { data: plans, loading } = useApi('/api/v1/pricing-plans', { initial: [] })
const { data: faqs } = useApi('/api/v1/faqs', { initial: [] })

/** Segmented control when ≥ 2 distinct group_keys exist. */
const groups = computed(() => {
    const seen = new Map()
    for (const plan of plans.value || []) if (plan.group_key && !seen.has(plan.group_key)) seen.set(plan.group_key, plan.group || plan.group_key)
    return [...seen.entries()].map(([key, label]) => ({ key, label }))
})
const activeGroup = ref('')
const visible = computed(() => (activeGroup.value ? plans.value.filter((p) => p.group_key === activeGroup.value) : plans.value))
const title = computed(() => page.value?.title || t('home.pricing_title'))
useSeo({ title, description: computed(() => page.value?.meta_description || page.value?.subtitle) })
</script>

<template>
    <PageHero :eyebrow="t('pricing.eyebrow')" :title="title" :lead="page?.subtitle || t('home.pricing_lead')">
        <div class="flex max-w-2xl gap-3 rounded-2xl border border-line bg-surface p-4 text-[15px]">
            <Info class="mt-0.5 h-5 w-5 shrink-0 text-brand-text" :stroke-width="1.75" aria-hidden="true" />
            <p><strong class="font-semibold text-ink-900">{{ t('pricing.note_title') }}.</strong> <span class="text-ink-500">{{ t('pricing.note_text') }}</span></p>
        </div>
    </PageHero>

    <section class="section pt-10">
        <div class="container-site">
            <div v-if="groups.length >= 2" class="mb-8 inline-flex flex-wrap gap-1 rounded-2xl border border-line bg-surface p-1" role="tablist" :aria-label="t('pricing.eyebrow')">
                <button type="button" role="tab" class="btn-sm rounded-xl" :class="!activeGroup ? 'bg-brand-600 text-on-brand' : 'text-ink-700 hover:bg-bg'" :aria-selected="!activeGroup" @click="activeGroup = ''">{{ t('pricing.all_groups') }}</button>
                <button v-for="group in groups" :key="group.key" type="button" role="tab" class="btn-sm rounded-xl" :class="activeGroup === group.key ? 'bg-brand-600 text-on-brand' : 'text-ink-700 hover:bg-bg'" :aria-selected="activeGroup === group.key" @click="activeGroup = group.key">{{ group.label }}</button>
            </div>
            <div v-if="loading && !plans.length" class="grid gap-5 md:grid-cols-3"><Skeleton v-for="n in 3" :key="n" class="h-[520px]" /></div>
            <EmptyState v-else-if="!plans.length" :title="t('pricing.empty')" />
            <div v-else class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                <PricingCard v-for="plan in visible" :key="plan.id" :plan="plan" />
            </div>
        </div>
    </section>
    <FaqSection class="section-alt" :faqs="(faqs || []).slice(0, 6)" :title="t('pricing.faq_title')" />
    <div class="pt-16 md:pt-24"><CtaBand /></div>
</template>
