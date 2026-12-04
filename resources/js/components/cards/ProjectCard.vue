<script setup>
import { useI18n } from 'vue-i18n'
import { ArrowRight } from 'lucide-vue-next'
import LocalizedLink from '../ui/LocalizedLink.vue'
import ImagePlaceholder from '../ui/ImagePlaceholder.vue'

defineProps({ project: { type: Object, required: true }, headingLevel: { type: String, default: 'h3' } })
const { t } = useI18n()
</script>

<template>
    <!-- compact card: cover, category + year, a two-line title, one-line summary -->
    <article class="card-link group relative flex h-full flex-col overflow-hidden">
        <div class="aspect-[16/10] overflow-hidden border-b border-line bg-surface-alt">
            <img v-if="project.cover" :src="project.cover.thumb_url || project.cover.url" :alt="project.title" loading="lazy" width="800" height="500" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]" />
            <ImagePlaceholder v-else :label="project.title" />
        </div>
        <div class="flex flex-1 flex-col px-5 pb-5 pt-4">
            <div v-if="project.category || project.year" class="flex items-center justify-between gap-3">
                <span v-if="project.category" class="chip truncate px-2.5 py-0.5 text-[11.5px]">{{ project.category.name }}</span>
                <span v-if="project.year" class="shrink-0 text-xs tabular-nums text-ink-400">{{ project.year }}</span>
            </div>
            <component :is="headingLevel" class="mt-3 line-clamp-2 font-display text-[17px] font-semibold leading-snug text-ink-900">
                <LocalizedLink :to="{ name: 'project', params: { slug: project.slug } }" class="after:absolute after:inset-0 focus:outline-none">{{ project.title }}</LocalizedLink>
            </component>
            <p v-if="project.summary" class="mt-1.5 line-clamp-1 text-sm text-ink-500" :title="project.summary">{{ project.summary }}</p>
            <span class="mt-auto inline-flex items-center gap-1.5 pt-4 text-[13.5px] font-semibold text-brand-text" aria-hidden="true">{{ t('buttons.view_project') }}<ArrowRight class="h-3.5 w-3.5 transition-transform duration-150 group-hover:translate-x-0.5" :stroke-width="2" /></span>
        </div>
    </article>
</template>
