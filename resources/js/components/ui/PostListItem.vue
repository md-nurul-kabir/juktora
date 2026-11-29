<script setup>
import { RouterLink } from 'vue-router'
import CategoryChips from './CategoryChips.vue'
import ImagePlaceholder from './ImagePlaceholder.vue'
defineProps({ post: { type: Object, required: true } })
</script>

<template>
  <article class="grid gap-4 border-b border-cream-200 py-5 sm:grid-cols-[220px_1fr]">
    <RouterLink :to="`/posts/${post.slug}`" class="relative aspect-[4/3] overflow-hidden rounded-xl bg-cream-100 sm:aspect-[5/3]">
      <img v-if="post.cover_image" :src="post.cover_image" :alt="post.title" class="h-full w-full object-cover" loading="lazy" />
      <ImagePlaceholder v-else type="post" :subject="post.title" :label="`${post.title} sample image`" sample />
      <CategoryChips class="absolute bottom-2 left-2" :categories="post.categories || []" />
    </RouterLink>
    <div><RouterLink :to="`/posts/${post.slug}`"><h3 class="font-display text-xl font-semibold leading-snug hover:text-brand-700">{{ post.title }}</h3></RouterLink><p class="mt-2 text-xs text-ink-500">{{ post.author?.name || 'Editorial team' }}<span v-if="post.published_at"> · {{ new Date(post.published_at).toLocaleDateString() }}</span><span v-if="post.view_count"> · {{ post.view_count }} views</span></p><p class="mt-3 line-clamp-5 text-sm leading-6 text-ink-700">{{ post.excerpt }}</p><RouterLink :to="`/posts/${post.slug}`" class="mt-3 inline-flex text-sm font-semibold text-brand-700">Continue reading <span aria-hidden="true" class="ml-1">→</span></RouterLink></div>
  </article>
</template>
