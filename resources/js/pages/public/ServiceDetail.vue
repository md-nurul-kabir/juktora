<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { Check, MessageCircle } from 'lucide-vue-next'
import { useApi } from '../../composables/useApi'
import { useSeo } from '../../composables/useSeo'
import { useSiteStore } from '../../stores/site'
import { iconFor } from '../../lib/icons'
import SectorOffers from '../../components/home/SectorOffers.vue'
import Breadcrumbs from '../../components/ui/Breadcrumbs.vue'
import AppButton from '../../components/ui/AppButton.vue'
import ProjectCard from '../../components/cards/ProjectCard.vue'
import Skeleton from '../../components/ui/Skeleton.vue'
import NotFound from './NotFound.vue'

const route = useRoute()
const site = useSiteStore()
const { t } = useI18n()
const { data: service, loading, notFound } = useApi(`/api/v1/services/${encodeURIComponent(route.params.slug)}`)
useSeo({ title: computed(() => service.value?.title), description: computed(() => service.value?.short_description) })
const others = computed(() => site.navServices.filter((s) => s.slug !== route.params.slug).slice(0, 6))
</script>

<template>
    <NotFound v-if="notFound" />
    <div v-else-if="loading || !service" class="container-site space-y-5 py-16"><Skeleton class="h-5 w-56" /><Skeleton class="h-14 w-full max-w-2xl" /><Skeleton class="h-64 w-full" /></div>
    <template v-else>
        <section class="border-b border-line">
            <div class="container-site pb-12 pt-10 sm:pt-14">
                <Breadcrumbs :label="t('a11y.breadcrumb')" :items="[{ label: t('nav.home'), to: '/' }, { label: t('nav.services'), to: { name: 'services' } }, { label: service.title }]" />
                <div class="mt-8 flex items-start gap-5">
                    <span class="icon-tile hidden h-14 w-14 sm:inline-flex"><component :is="iconFor(service.icon)" class="h-7 w-7" :stroke-width="1.75" aria-hidden="true" /></span>
                    <div>
                        <h1 class="h1 max-w-4xl text-balance">{{ service.title }}</h1>
                        <p v-if="service.short_description" class="lead mt-5">{{ service.short_description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container-site grid gap-12 lg:grid-cols-[1.6fr_1fr]">
                <div>
                    <div v-if="service.description" class="rich" v-html="service.description" />
                    <SectorOffers v-if="service.type === 'sector'" class="mt-8" :sector="service" />
                    <div v-if="service.features.length" class="mt-10">
                        <h2 class="h3">{{ t('services.features') }}</h2>
                        <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                            <li v-for="feature in service.features" :key="feature" class="card flex gap-3 p-4 text-[15px]"><Check class="mt-0.5 h-5 w-5 shrink-0 text-brand-text" :stroke-width="2" aria-hidden="true" />{{ feature }}</li>
                        </ul>
                    </div>
                </div>
                <aside>
                    <div class="card card-pad lg:sticky lg:top-28">
                        <h2 class="h3">{{ t('services.cta_title') }}</h2>
                        <p class="mt-2 text-[15px] text-ink-500">{{ t('services.cta_text') }}</p>
                        <div class="mt-6 flex flex-col gap-2.5">
                            <AppButton :to="{ name: 'contact', query: { service: service.slug } }" arrow class="w-full">{{ t('buttons.get_quote') }}</AppButton>
                            <AppButton v-if="site.whatsappUrl" :href="site.whatsappUrl" external variant="secondary" class="w-full"><MessageCircle class="h-4 w-4" :stroke-width="1.75" aria-hidden="true" />{{ t('buttons.whatsapp') }}</AppButton>
                        </div>
                    </div>
                </aside>
            </div>
        </section>

        <section v-if="service.related_projects.length" class="section section-alt">
            <div class="container-site">
                <h2 class="h2">{{ t('services.related_work') }}</h2>
                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <ProjectCard v-for="project in service.related_projects" :key="project.id" :project="project" />
                </div>
            </div>
        </section>

        <section v-if="others.length" class="section">
            <div class="container-site">
                <h2 class="h3">{{ t('services.other_services') }}</h2>
                <ul class="mt-5 flex flex-wrap gap-2">
                    <li v-for="other in others" :key="other.id"><AppButton :to="{ name: 'service', params: { slug: other.slug } }" variant="secondary" size="sm">{{ other.title }}</AppButton></li>
                </ul>
            </div>
        </section>
    </template>
</template>
