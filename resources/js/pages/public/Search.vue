<script setup>
import { ref, watch, computed } from 'vue'
import { useRoute } from 'vue-router'
import { Search as SearchIcon } from 'lucide-vue-next'
import api from '../../lib/api'
import { useSeo } from '../../composables/useSeo'
import ProductCard from '../../components/ui/ProductCard.vue'
import PostCard from '../../components/ui/PostCard.vue'
import EmptyState from '../../components/ui/EmptyState.vue'

const route = useRoute()
const results = ref({ products: [], posts: [] })
const query = computed(() => String(route.query.q || ''))
const loading = ref(false)
async function load() {
  if (query.value.trim().length < 2) { results.value = { products: [], posts: [] }; return }
  loading.value = true
  try { const { data } = await api.get('/api/v1/search', { params: { q: query.value } }); results.value = data.data }
  catch { results.value = { products: [], posts: [] } }
  finally { loading.value = false }
}
watch(query, load, { immediate: true })
useSeo(computed(() => `Search: ${query.value}`), computed(() => `Search products and posts for ${query.value}.`))
</script>

<template>
  <section class="border-b border-cream-200 bg-cream-100 py-10"><div class="section"><div class="flex items-center gap-3"><SearchIcon class="h-6 w-6 text-brand-600" /><h1 class="font-display text-3xl font-semibold">Search results</h1></div><p class="mt-2 text-ink-500">{{ query ? `Results for “${query}”` : 'Enter at least two characters to search.' }}</p></div></section>
  <section class="section space-y-10 py-10">
    <div v-if="loading" class="text-sm text-ink-500">Searching…</div>
    <EmptyState v-else-if="!results.products.length && !results.posts.length && query.length >= 2" message="No matching products or posts were found." />
    <section v-if="results.products.length"><h2 class="mb-5 font-display text-2xl font-semibold">Products</h2><div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"><ProductCard v-for="item in results.products" :key="item.id" :product="item" /></div></section>
    <section v-if="results.posts.length"><h2 class="mb-5 font-display text-2xl font-semibold">Posts</h2><div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"><PostCard v-for="item in results.posts" :key="item.id" :post="item" /></div></section>
  </section>
</template>
