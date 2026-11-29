<script setup>
import { RouterLink } from 'vue-router'
import CategoryChips from './CategoryChips.vue'
import ImagePlaceholder from './ImagePlaceholder.vue'
defineProps({ post: { type: Object, required: true } })
</script>

<template>
  <article class="group overflow-hidden rounded-2xl border border-cream-200 bg-white transition hover:shadow-lg">
    <RouterLink :to="`/posts/${post.slug}`" class="block">
      <div class="relative aspect-[4/3] overflow-hidden bg-cream-100">
        <img v-if="post.cover_image" :src="post.cover_image" :alt="post.title" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" loading="lazy" />
        <ImagePlaceholder v-else type="post" :subject="post.title" :label="`${post.title} sample image`" sample />
        <CategoryChips class="absolute bottom-3 left-3" :categories="post.categories || []" />
      </div>
      <div class="p-4 sm:p-5"><h3 class="line-clamp-2 min-h-12 font-display font-semibold leading-6">{{ post.title }}</h3><p class="mt-2 text-xs text-ink-500">{{ post.author?.name || 'Editorial team' }}<span v-if="post.published_at"> · {{ new Date(post.published_at).toLocaleDateString() }}</span><span v-if="post.view_count"> · {{ post.view_count }} reads</span></p><p v-if="post.excerpt" class="mt-3 line-clamp-4 text-sm leading-6 text-ink-700">{{ post.excerpt }}</p><span class="mt-4 inline-flex text-sm font-semibold text-brand-700">Read article <span aria-hidden="true" class="ml-1">→</span></span></div>
    </RouterLink>
  </article>
</template>
