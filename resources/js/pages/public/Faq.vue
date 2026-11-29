<script setup>
import { useI18n } from 'vue-i18n'
import { useApi } from '../../composables/useApi'
import { useSeo } from '../../composables/useSeo'
import PageHero from '../../components/ui/PageHero.vue'
import Accordion from '../../components/ui/Accordion.vue'
import EmptyState from '../../components/ui/EmptyState.vue'
import Skeleton from '../../components/ui/Skeleton.vue'
import CtaBand from '../../components/home/CtaBand.vue'

const { t } = useI18n()
const { data: faqs, loading } = useApi('/api/v1/faqs', { initial: [] })
useSeo({ title: t('faq.title'), description: t('faq.lead') })
</script>

<template>
    <PageHero :eyebrow="t('faq.eyebrow')" :title="t('faq.title')" :lead="t('faq.lead')" />
    <section class="section">
        <div class="container-site max-w-4xl">
            <div v-if="loading && !faqs.length" class="space-y-3"><Skeleton v-for="n in 5" :key="n" class="h-16" /></div>
            <EmptyState v-else-if="!faqs.length" :title="t('faq.empty')" />
            <Accordion v-else :items="faqs" />
        </div>
    </section>
    <CtaBand />
</template>
