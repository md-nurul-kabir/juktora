<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { useApi } from '../../composables/useApi'
import { useSeo } from '../../composables/useSeo'
import { formatDate } from '../../lib/format'
import Breadcrumbs from '../../components/ui/Breadcrumbs.vue'
import Skeleton from '../../components/ui/Skeleton.vue'
import CtaBand from '../../components/home/CtaBand.vue'
import NotFound from './NotFound.vue'

const route = useRoute()
const { t, locale } = useI18n()
const { data: post, loading, notFound } = useApi(`/api/v1/posts/${encodeURIComponent(route.params.slug)}`)
useSeo({ title: computed(() => post.value?.meta_title || post.value?.title), description: computed(() => post.value?.meta_description || post.value?.excerpt), image: computed(() => post.value?.cover_image) })
</script>

<template>
    <NotFound v-if="notFound" />
    <div v-else-if="loading || !post" class="container-site max-w-3xl space-y-5 py-16"><Skeleton class="h-12 w-full" /><Skeleton class="h-64 w-full" /></div>
    <article v-else class="section pt-10">
        <div class="container-site max-w-3xl">
            <Breadcrumbs :label="t('a11y.breadcrumb')" :items="[{ label: t('nav.home'), to: '/' }, { label: t('nav.insights'), to: { name: 'insights' } }, { label: post.title }]" />
            <h1 class="h1 mt-8 text-balance">{{ post.title }}</h1>
            <p class="mt-4 text-ink-500">{{ t('insights.published', { date: formatDate(post.published_at, locale) }) }}<template v-if="post.author"> · {{ post.author.name }}</template></p>
            <img v-if="post.cover_image" :src="post.cover_image" :alt="post.title" class="mt-10 aspect-[16/9] w-full rounded-2xl border border-line object-cover" />
            <div class="rich mt-10" v-html="post.body" />
        </div>
    </article>
    <CtaBand />
</template>
