<script setup>
import LocalizedLink from '../ui/LocalizedLink.vue'
import ImagePlaceholder from '../ui/ImagePlaceholder.vue'

defineProps({ project: { type: Object, required: true }, headingLevel: { type: String, default: 'h3' } })
</script>

<template>
    <article class="card-link group relative flex h-full flex-col overflow-hidden">
        <div class="aspect-[16/10] overflow-hidden border-b border-line bg-surface-alt">
            <img v-if="project.cover" :src="project.cover.thumb_url || project.cover.url" :alt="project.title" loading="lazy" width="800" height="500" class="h-full w-full object-cover" />
            <ImagePlaceholder v-else :label="project.title" />
        </div>
        <div class="flex flex-1 flex-col p-6">
            <span v-if="project.category" class="chip self-start">{{ project.category.name }}</span>
            <component :is="headingLevel" class="h3 mt-3">
                <LocalizedLink :to="{ name: 'project', params: { slug: project.slug } }" class="after:absolute after:inset-0 focus:outline-none">{{ project.title }}</LocalizedLink>
            </component>
            <p v-if="project.summary" class="mt-2 line-clamp-2 text-[15px] text-ink-500">{{ project.summary }}</p>
            <ul v-if="project.tech_stack?.length" class="mt-auto flex flex-wrap gap-1.5 pt-5">
                <li v-for="tech in project.tech_stack.slice(0, 4)" :key="tech" class="chip-neutral">{{ tech }}</li>
            </ul>
        </div>
    </article>
</template>
