<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { useApi } from '../../composables/useApi'
import { useSeo } from '../../composables/useSeo'
import PageHero from '../../components/ui/PageHero.vue'
import ServiceCard from '../../components/cards/ServiceCard.vue'
import EmptyState from '../../components/ui/EmptyState.vue'
import Skeleton from '../../components/ui/Skeleton.vue'
import SectorShowcase from '../../components/home/SectorShowcase.vue'
import CtaBand from '../../components/home/CtaBand.vue'

const { t } = useI18n()
const { data: page } = useApi('/api/v1/pages/services')
const { data: services, loading } = useApi('/api/v1/services', { initial: [] })
const sectors = computed(() => (services.value || []).filter((s) => s.type === 'sector'))
const builds = computed(() => (services.value || []).filter((s) => s.type !== 'sector'))
const title = computed(() => page.value?.title || t('nav.services'))
useSeo({ title, description: computed(() => page.value?.meta_description || page.value?.subtitle) })
</script>

<template>
    <PageHero :eyebrow="t('services.eyebrow')" :title="title" :lead="page?.subtitle || ''" />
    <SectorShowcase :sectors="sectors" />
    <section class="section">
        <div class="container-site">
            <div v-if="loading && !services.length" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"><Skeleton v-for="n in 6" :key="n" class="h-72" /></div>
            <EmptyState v-else-if="!services.length" :title="t('services.empty')" />
            <div v-else class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <ServiceCard v-for="service in builds" :key="service.id" v-reveal :service="service" detailed />
            </div>
        </div>
    </section>
    <CtaBand />
</template>
