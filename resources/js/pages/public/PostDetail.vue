<script setup>
import { ref, computed, watch } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import { Copy, Check } from 'lucide-vue-next'
import api from '../../lib/api'
import { useSeo } from '../../composables/useSeo'
import CategoryChips from '../../components/ui/CategoryChips.vue'
import PostCard from '../../components/ui/PostCard.vue'
import ImagePlaceholder from '../../components/ui/ImagePlaceholder.vue'
import { toastSuccess, toastError } from '../../lib/alert'

const route = useRoute()
const post = ref(null)
const copied = ref(false)
const readingMinutes = computed(() => Math.max(1, Math.ceil((post.value?.body?.replace(/<[^>]+>/g, ' ').trim().split(/\s+/).filter(Boolean).length || 0) / 200)))
async function load() {
  try { const { data } = await api.get(`/api/v1/posts/${route.params.slug}`); post.value = data.data }
  catch { post.value = null }
}
async function share() {
  try { await navigator.clipboard.writeText(window.location.href); copied.value = true; toastSuccess('Link copied.'); setTimeout(() => { copied.value = false }, 1800) }
  catch { toastError('Could not copy the link.') }
}
watch(() => route.params.slug, load, { immediate: true })
useSeo(computed(() => post.value?.meta_title || post.value?.title || 'Post'), computed(() => post.value?.meta_description || post.value?.excerpt || ''))
</script>

<template>
  <article v-if="post">
    <div class="relative max-h-[560px] overflow-hidden bg-brand-950"><div class="h-[300px] md:h-[460px]"><img v-if="post.cover_image" :src="post.cover_image" :alt="post.title" class="h-full w-full object-cover opacity-70" /><ImagePlaceholder v-else type="post" :subject="post.title" :label="`${post.title} sample image`" sample /></div><div class="absolute inset-0 bg-gradient-to-t from-ink-900/90 via-transparent to-transparent" /><div class="section absolute inset-x-0 bottom-0 pb-8 text-white"><CategoryChips :categories="post.categories || []" /><h1 class="mt-4 max-w-4xl font-display text-3xl font-semibold md:text-5xl">{{ post.title }}</h1><p class="mt-3 text-sm text-white/80">{{ post.author?.name || 'Editorial team' }} · {{ post.published_at ? new Date(post.published_at).toLocaleDateString() : '' }} · {{ post.view_count }} views · {{ readingMinutes }} min read</p></div></div>
    <div class="section grid gap-10 py-10 lg:grid-cols-[minmax(0,760px)_1fr]">
      <div><div class="mb-6 flex items-center justify-between border-b border-cream-200 pb-4"><RouterLink to="/posts" class="text-sm font-medium text-brand-700">← All posts</RouterLink><button class="btn-secondary btn-sm" @click="share"><Check v-if="copied" class="h-4 w-4" /><Copy v-else class="h-4 w-4" />{{ copied ? 'Copied' : 'Copy link' }}</button></div>
        <div class="prose prose-green max-w-none leading-7" v-html="post.body" />
        <section v-if="post.clients?.length" class="mt-10 border-t border-cream-200 pt-5"><h2 class="mb-3 text-sm font-semibold text-ink-500">Related clients</h2><div class="flex flex-wrap gap-2"><RouterLink v-for="client in post.clients" :key="client.id" to="/clients" class="badge-green">{{ client.name }}</RouterLink></div></section>
      </div>
      <aside><section class="rounded-2xl bg-cream-100 p-5"><h2 class="font-display font-semibold">Discuss a sourcing request</h2><p class="mt-2 text-sm text-ink-600">Tell us about your product requirements and timeline.</p><RouterLink to="/contact" class="btn-primary btn-sm mt-4">Contact us</RouterLink></section></aside>
    </div>
    <section v-if="post.related?.length" class="section pb-14"><h2 class="mb-5 font-display text-2xl font-semibold">Related posts</h2><div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"><PostCard v-for="item in post.related" :key="item.id" :post="item" /></div></section>
  </article>
  <div v-else class="section py-20 text-center text-ink-500">Post not found.</div>
</template>
