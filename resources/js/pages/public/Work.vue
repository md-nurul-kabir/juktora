<script setup>
import { computed, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { Search } from 'lucide-vue-next'
import api from '../../lib/api'
import { useApi } from '../../composables/useApi'
import { useSeo } from '../../composables/useSeo'
import PageHero from '../../components/ui/PageHero.vue'
import ProjectCard from '../../components/cards/ProjectCard.vue'
import Pagination from '../../components/ui/Pagination.vue'
import EmptyState from '../../components/ui/EmptyState.vue'
import Skeleton from '../../components/ui/Skeleton.vue'
import CtaBand from '../../components/home/CtaBand.vue'

const route = useRoute()
const router = useRouter()
const { t } = useI18n()
const { data: page } = useApi('/api/v1/pages/work')
const { data: categories } = useApi('/api/v1/project-categories', { initial: [] })
const visibleCategories = computed(() => (categories.value || []).filter((c) => c.projects_count > 0))

const filters = ref({ category: route.query.category || '', search: route.query.search || '', page: Number(route.query.page) || 1 })
const projects = ref([])
const meta = ref(null)
const loading = ref(true)
const searchInput = ref(filters.value.search)

async function load() {
    loading.value = true
    try {
        const params = Object.fromEntries(Object.entries(filters.value).filter(([, v]) => v !== '' && v !== null))
        const { data } = await api.get('/api/v1/projects', { params })
        projects.value = data.data.data
        meta.value = data.data.meta
    } catch {
        projects.value = []
        meta.value = null
    } finally {
        loading.value = false
    }
}

watch(filters, (value) => {
    const query = Object.fromEntries(Object.entries(value).filter(([k, v]) => v !== '' && !(k === 'page' && v === 1)))
    router.replace({ query })
    load()
}, { deep: true, immediate: true })

let debounce
watch(searchInput, (value) => {
    clearTimeout(debounce)
    debounce = setTimeout(() => (filters.value = { ...filters.value, search: value.trim(), page: 1 }), 300)
})

const setCategory = (slug) => (filters.value = { ...filters.value, category: slug, page: 1 })
const setPage = (p) => {
    filters.value = { ...filters.value, page: p }
    window.scrollTo({ top: 0 })
}
const title = computed(() => page.value?.title || t('nav.work'))
useSeo({ title, description: computed(() => page.value?.meta_description || page.value?.subtitle) })
</script>

<template>
    <PageHero :eyebrow="t('work.eyebrow')" :title="title" :lead="page?.subtitle || ''" />
    <section class="section pt-10">
        <div class="container-site">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:flex-wrap sm:px-0" role="group" :aria-label="t('work.category')">
                    <button type="button" class="btn-sm shrink-0 rounded-full border font-semibold transition-colors duration-150" :class="!filters.category ? 'border-brand-600 bg-brand-600 text-on-brand' : 'border-line bg-surface text-ink-700 hover:border-ink-400/50'" :aria-pressed="!filters.category" @click="setCategory('')">{{ t('buttons.all') }}</button>
                    <button v-for="category in visibleCategories" :key="category.id" type="button" class="btn-sm shrink-0 rounded-full border font-semibold transition-colors duration-150" :class="filters.category === category.slug ? 'border-brand-600 bg-brand-600 text-on-brand' : 'border-line bg-surface text-ink-700 hover:border-ink-400/50'" :aria-pressed="filters.category === category.slug" @click="setCategory(category.slug)">{{ category.name }}</button>
                </div>
                <label class="relative w-full lg:w-72">
                    <span class="sr-only">{{ t('work.search') }}</span>
                    <Search class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-400" :stroke-width="1.75" aria-hidden="true" />
                    <input v-model="searchInput" type="search" class="input pl-10" :placeholder="t('work.search_placeholder')" />
                </label>
            </div>

            <p v-if="meta && !loading" class="mt-6 text-sm text-ink-500" aria-live="polite">{{ t('work.results', meta.total) }}</p>

            <div v-if="loading" class="mt-6 grid gap-x-6 gap-y-9 sm:grid-cols-2 lg:grid-cols-4"><Skeleton v-for="n in 6" :key="n" class="h-72" /></div>
            <EmptyState v-else-if="!projects.length" class="mt-6" :title="filters.category || filters.search ? t('work.empty_title') : t('work.none_yet')" :text="filters.category || filters.search ? t('work.empty_text') : ''" />
            <div v-else class="mt-6 grid gap-x-6 gap-y-9 sm:grid-cols-2 lg:grid-cols-4">
                <ProjectCard v-for="project in projects" :key="project.id" :project="project" heading-level="h2" />
            </div>

            <Pagination class="mt-12" :meta="meta" :label="t('a11y.pagination')" :previous-label="t('buttons.previous')" :next-label="t('buttons.next')" :page-label="(n) => t('a11y.page', { n })" @change="setPage" />
        </div>
    </section>
    <CtaBand />
</template>
