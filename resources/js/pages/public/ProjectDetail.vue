<script setup>
import { computed, ref } from 'vue'
import { useRoute } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { ArrowLeft, ArrowRight, ArrowUpRight } from 'lucide-vue-next'
import { useApi } from '../../composables/useApi'
import { useSeo } from '../../composables/useSeo'
import Breadcrumbs from '../../components/ui/Breadcrumbs.vue'
import AppButton from '../../components/ui/AppButton.vue'
import LocalizedLink from '../../components/ui/LocalizedLink.vue'
import Lightbox from '../../components/ui/Lightbox.vue'
import ImagePlaceholder from '../../components/ui/ImagePlaceholder.vue'
import Skeleton from '../../components/ui/Skeleton.vue'
import CtaBand from '../../components/home/CtaBand.vue'
import NotFound from './NotFound.vue'

const route = useRoute()
const { t } = useI18n()
const { data: project, loading, notFound } = useApi(`/api/v1/projects/${encodeURIComponent(route.params.slug)}`)
useSeo({ title: computed(() => project.value?.title), description: computed(() => project.value?.summary), image: computed(() => project.value?.cover?.url) })

const active = ref(0)
const lightboxOpen = ref(false)
const images = computed(() => project.value?.images || [])
const current = computed(() => images.value[active.value] || null)
const open = (index) => {
    active.value = index
    lightboxOpen.value = true
}
const facts = computed(() => [
    project.value?.client_name && { label: t('work.client'), value: project.value.client_name },
    project.value?.year && { label: t('work.year'), value: project.value.year },
    project.value?.category && { label: t('work.category'), value: project.value.category.name },
].filter(Boolean))
</script>

<template>
    <NotFound v-if="notFound" />
    <div v-else-if="loading || !project" class="container-site space-y-5 py-16"><Skeleton class="h-5 w-56" /><Skeleton class="h-14 w-full max-w-2xl" /><Skeleton class="aspect-[16/9] w-full" /></div>
    <template v-else>
        <section class="border-b border-line">
            <div class="container-site pb-12 pt-10 sm:pt-14">
                <Breadcrumbs :label="t('a11y.breadcrumb')" :items="[{ label: t('nav.home'), to: '/' }, { label: t('nav.work'), to: { name: 'work' } }, { label: project.title }]" />
                <div class="mt-8 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <span v-if="project.category" class="chip mb-4">{{ project.category.name }}</span>
                        <h1 class="h1 text-balance">{{ project.title }}</h1>
                        <p v-if="project.summary" class="lead mt-5">{{ project.summary }}</p>
                    </div>
                    <AppButton v-if="project.link_url" :href="project.link_url" external arrow variant="secondary" size="lg">
                        {{ t('buttons.visit_site') }}<span class="sr-only"> ({{ t('a11y.external') }})</span>
                    </AppButton>
                </div>
                <dl v-if="facts.length" class="mt-10 flex flex-wrap gap-x-12 gap-y-4 border-t border-line pt-6">
                    <div v-for="fact in facts" :key="fact.label"><dt class="text-sm text-ink-500">{{ fact.label }}</dt><dd class="mt-0.5 font-semibold text-ink-900">{{ fact.value }}</dd></div>
                </dl>
            </div>
        </section>

        <section class="section pt-12">
            <div class="container-site">
                <!-- gallery -->
                <div :aria-label="t('work.gallery')" role="region">
                    <button v-if="current" type="button" class="block w-full overflow-hidden rounded-2xl border border-line bg-surface-alt" :aria-label="t('a11y.open_image', { n: active + 1, total: images.length })" @click="open(active)">
                        <img :src="current.url" :alt="current.alt || project.title" :width="current.width || 1600" :height="current.height || 1000" class="aspect-[16/9] w-full object-cover" />
                    </button>
                    <div v-else class="aspect-[16/9] overflow-hidden rounded-2xl border border-line"><ImagePlaceholder :label="project.title" /></div>
                    <p v-if="current?.caption" class="mt-3 text-sm text-ink-500">{{ current.caption }}</p>
                    <ul v-if="images.length > 1" class="mt-4 flex gap-3 overflow-x-auto pb-1">
                        <li v-for="(image, i) in images" :key="image.id" class="shrink-0">
                            <button type="button" class="block h-20 w-32 overflow-hidden rounded-xl border-2 transition-colors duration-150" :class="i === active ? 'border-brand-600' : 'border-transparent opacity-80 hover:opacity-100'" :aria-label="t('a11y.open_image', { n: i + 1, total: images.length })" :aria-current="i === active ? 'true' : undefined" @click="active = i" @dblclick="open(i)">
                                <img :src="image.thumb_url" :alt="image.alt || ''" loading="lazy" class="h-full w-full object-cover" />
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="mt-14 grid gap-12 lg:grid-cols-[1.6fr_1fr]">
                    <div>
                        <h2 class="h2">{{ t('work.overview') }}</h2>
                        <div v-if="project.description" class="rich mt-6" v-html="project.description" />
                    </div>
                    <aside class="space-y-8">
                        <div v-if="project.tech_stack.length">
                            <h2 class="h3">{{ t('work.tech_stack') }}</h2>
                            <ul class="mt-4 flex flex-wrap gap-2"><li v-for="tech in project.tech_stack" :key="tech" class="chip-neutral text-sm">{{ tech }}</li></ul>
                        </div>
                        <div v-if="project.services.length">
                            <h2 class="h3">{{ t('work.services_used') }}</h2>
                            <ul class="mt-4 space-y-2">
                                <li v-for="service in project.services" :key="service.id"><LocalizedLink :to="{ name: 'service', params: { slug: service.slug } }" class="inline-flex items-center gap-1.5 font-medium text-brand-text hover:underline">{{ service.title }}<ArrowUpRight class="h-4 w-4" :stroke-width="1.75" aria-hidden="true" /></LocalizedLink></li>
                            </ul>
                        </div>
                    </aside>
                </div>

                <nav v-if="project.previous || project.next" class="mt-16 grid gap-4 border-t border-line pt-8 sm:grid-cols-2" :aria-label="t('a11y.pagination')">
                    <LocalizedLink v-if="project.previous" :to="{ name: 'project', params: { slug: project.previous.slug } }" class="card-link group flex items-center gap-4 p-5">
                        <ArrowLeft class="h-5 w-5 shrink-0 text-ink-400 group-hover:text-brand-text" :stroke-width="1.75" aria-hidden="true" />
                        <span><span class="block text-sm text-ink-500">{{ t('work.previous_project') }}</span><span class="font-semibold text-ink-900">{{ project.previous.title }}</span></span>
                    </LocalizedLink>
                    <span v-else />
                    <LocalizedLink v-if="project.next" :to="{ name: 'project', params: { slug: project.next.slug } }" class="card-link group flex items-center justify-end gap-4 p-5 text-right">
                        <span><span class="block text-sm text-ink-500">{{ t('work.next_project') }}</span><span class="font-semibold text-ink-900">{{ project.next.title }}</span></span>
                        <ArrowRight class="h-5 w-5 shrink-0 text-ink-400 group-hover:text-brand-text" :stroke-width="1.75" aria-hidden="true" />
                    </LocalizedLink>
                </nav>
            </div>
        </section>
        <CtaBand />
        <Lightbox :images="images" :index="active" :open="lightboxOpen" @update:index="active = $event" @close="lightboxOpen = false" />
    </template>
</template>
