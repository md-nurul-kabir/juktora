<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { useApi } from '../../composables/useApi'
import { useSeo } from '../../composables/useSeo'
import Hero from '../../components/home/Hero.vue'
import ClientsStrip from '../../components/home/ClientsStrip.vue'
import ServiceGrid from '../../components/home/ServiceGrid.vue'
import FeaturedWork from '../../components/home/FeaturedWork.vue'
import SectorShowcase from '../../components/home/SectorShowcase.vue'
import IndustriesGrid from '../../components/home/IndustriesGrid.vue'
import ProcessSteps from '../../components/home/ProcessSteps.vue'
import PricingTeaser from '../../components/home/PricingTeaser.vue'
import TeamTeaser from '../../components/home/TeamTeaser.vue'
import BriefSection from '../../components/home/BriefSection.vue'
import FaqSection from '../../components/home/FaqSection.vue'
import CtaBand from '../../components/home/CtaBand.vue'
import Skeleton from '../../components/ui/Skeleton.vue'

const { t } = useI18n()
const { data, loading } = useApi('/api/v1/home')
const home = computed(() => data.value || {})
useSeo({ description: computed(() => home.value.hero?.lead) })
</script>

<template>
    <div v-if="loading && !data" class="container-site space-y-6 py-20" aria-busy="true">
        <Skeleton class="h-8 w-48" /><Skeleton class="h-16 w-full max-w-2xl" /><Skeleton class="h-6 w-full max-w-xl" />
        <div class="grid gap-5 pt-10 md:grid-cols-3"><Skeleton class="h-56" /><Skeleton class="h-56" /><Skeleton class="h-56" /></div>
    </div>
    <template v-else>
        <Hero :hero="home.hero || {}" :projects="home.featured_projects || []" />
        <ClientsStrip :clients="home.clients || []" />
        <SectorShowcase :sectors="home.sectors || []" />
        <ServiceGrid :services="home.featured_services || []" />
        <FeaturedWork :projects="home.featured_projects || []" />
        <IndustriesGrid v-if="!home.sectors?.length" :industries="home.industries || []" />
        <ProcessSteps :steps="home.process_steps || []" />
        <PricingTeaser :plans="home.pricing_teaser || []" />
        <TeamTeaser :alt="false" :members="home.team_teaser || []" />
        <BriefSection :title="t('home.brief_title')" :lead="t('home.brief_lead')" />
        <FaqSection :faqs="home.faqs || []" />
        <CtaBand />
    </template>
</template>
