<script setup>
import { ref } from 'vue'
import { useI18n } from 'vue-i18n'
import api from '../../lib/api'
import { formatDate } from '../../lib/format'
import { useSeo } from '../../composables/useSeo'
import PageHero from '../../components/ui/PageHero.vue'
import LocalizedLink from '../../components/ui/LocalizedLink.vue'
import ImagePlaceholder from '../../components/ui/ImagePlaceholder.vue'
import Pagination from '../../components/ui/Pagination.vue'
import EmptyState from '../../components/ui/EmptyState.vue'
import Skeleton from '../../components/ui/Skeleton.vue'

const { t, locale } = useI18n()
const posts = ref([])
const meta = ref(null)
const loading = ref(true)
async function load(page = 1) {
    loading.value = true
    try {
        const { data } = await api.get('/api/v1/posts', { params: { page } })
        posts.value = data.data.data
        meta.value = data.data.meta
    } catch {
        posts.value = []
    } finally {
        loading.value = false
    }
}
load()
useSeo({ title: t('insights.title'), description: t('insights.lead') })
</script>

<template>
    <PageHero :eyebrow="t('insights.eyebrow')" :title="t('insights.title')" :lead="t('insights.lead')" />
    <section class="section">
        <div class="container-site">
            <div v-if="loading" class="grid gap-5 md:grid-cols-3"><Skeleton v-for="n in 3" :key="n" class="h-80" /></div>
            <EmptyState v-else-if="!posts.length" :title="t('insights.empty')" />
            <div v-else class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <article v-for="post in posts" :key="post.id" class="card-link relative flex flex-col overflow-hidden">
                    <div class="aspect-[16/10] border-b border-line bg-surface-alt">
                        <img v-if="post.cover_image" :src="post.cover_image" :alt="post.title" loading="lazy" class="h-full w-full object-cover" />
                        <ImagePlaceholder v-else />
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <p class="text-sm text-ink-500">{{ t('insights.published', { date: formatDate(post.published_at, locale) }) }}</p>
                        <h2 class="h3 mt-2"><LocalizedLink :to="{ name: 'insight', params: { slug: post.slug } }" class="after:absolute after:inset-0">{{ post.title }}</LocalizedLink></h2>
                        <p v-if="post.excerpt" class="mt-2 line-clamp-3 text-[15px] text-ink-500">{{ post.excerpt }}</p>
                    </div>
                </article>
            </div>
            <Pagination class="mt-12" :meta="meta" :label="t('a11y.pagination')" :previous-label="t('buttons.previous')" :next-label="t('buttons.next')" :page-label="(n) => t('a11y.page', { n })" @change="load" />
        </div>
    </section>
</template>
