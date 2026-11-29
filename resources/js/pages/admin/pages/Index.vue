<script setup>
import { onMounted, ref } from 'vue'
import { ChevronRight, FileText } from 'lucide-vue-next'
import api from '../../../lib/api'
import { firstApiError, toastError } from '../../../lib/alert'
import PageHeader from '../../../components/admin/PageHeader.vue'
import BnMissingChip from '../../../components/admin/BnMissingChip.vue'
import Skeleton from '../../../components/ui/Skeleton.vue'

const pages = ref([])
const loading = ref(true)
const descriptions = {
    home: 'Hero intro, “How we work” steps and industry tiles.',
    about: 'Story, mission/vision/values and principles.',
    services: 'Services page intro.',
    work: 'Our Work page intro.',
    pricing: 'Pricing page intro.',
    team: 'Team page intro.',
    contact: 'Contact page headline and intro.',
}

onMounted(async () => {
    try {
        const { data } = await api.get('/api/v1/admin/pages')
        pages.value = data.data
    } catch (error) {
        toastError(firstApiError(error, 'Could not load pages.'))
    } finally {
        loading.value = false
    }
})
</script>

<template>
    <div>
        <PageHeader title="Pages" subtitle="Editable text for each public page, in English and Bengali." />
        <div class="card overflow-hidden">
            <div v-if="loading" class="space-y-3 p-4"><Skeleton v-for="n in 5" :key="n" class="h-12 w-full" /></div>
            <ul v-else class="divide-y divide-line">
                <li v-for="page in pages" :key="page.slug">
                    <RouterLink :to="{ name: 'admin.pages.edit', params: { slug: page.slug } }" class="flex items-center gap-4 px-4 py-4 transition-colors duration-150 hover:bg-bg">
                        <span class="icon-tile h-9 w-9"><FileText class="h-4 w-4" :stroke-width="1.75" /></span>
                        <span class="min-w-0 flex-1">
                            <span class="block font-medium capitalize text-ink-900">{{ page.slug }}</span>
                            <span class="block truncate text-sm text-ink-500">{{ descriptions[page.slug] || page.title }}</span>
                        </span>
                        <BnMissingChip :fields="page.bn_missing" />
                        <ChevronRight class="h-4 w-4 text-ink-400" :stroke-width="1.75" />
                    </RouterLink>
                </li>
            </ul>
        </div>
        <p class="mt-4 text-sm text-ink-500">The optional “At a glance” numbers on About are managed under <RouterLink :to="{ name: 'admin.stats' }" class="font-medium text-brand-text hover:underline">Stats</RouterLink>.</p>
    </div>
</template>
