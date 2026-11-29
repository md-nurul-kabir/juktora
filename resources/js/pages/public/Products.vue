<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { Search } from 'lucide-vue-next'
import api from '../../lib/api'
import ProductCard from '../../components/ui/ProductCard.vue'
import Pagination from '../../components/ui/Pagination.vue'
import EmptyState from '../../components/ui/EmptyState.vue'
import Skeleton from '../../components/ui/Skeleton.vue'
import { useSeo } from '../../composables/useSeo'

const route = useRoute()
const router = useRouter()
const categories = ref([])
const products = ref([])
const meta = ref(null)
const loading = ref(false)
const search = ref(String(route.query.search || ''))
const sort = ref(String(route.query.sort || 'latest'))
const activeSlug = computed(() => String(route.query.category || ''))
const activeCategory = computed(() => categories.value.find((item) => item.slug === activeSlug.value))
let timer
async function load() {
  loading.value = true
  try {
    const { data } = await api.get('/api/v1/products', { params: { category: activeSlug.value || undefined, search: route.query.search || undefined, sort: route.query.sort || 'latest', page: route.query.page || 1 } })
    products.value = data.data.data || []
    meta.value = data.data.meta || null
  } catch { products.value = []; meta.value = null }
  finally { loading.value = false }
}
function updateQuery(extra = {}) {
  router.replace({ query: { ...route.query, ...extra } })
}
function setSearch() {
  clearTimeout(timer)
  timer = setTimeout(() => updateQuery({ search: search.value || undefined, page: undefined }), 250)
}
function setCategory(slug) { updateQuery({ category: slug || undefined, page: undefined }) }
function setSort(value) { updateQuery({ sort: value, page: undefined }) }
onMounted(async () => {
  try { const { data } = await api.get('/api/v1/product-categories'); categories.value = data.data || [] } catch { categories.value = [] }
  load()
})
watch(() => route.query, (query) => { search.value = String(query.search || ''); sort.value = String(query.sort || 'latest'); load() }, { deep: true })
useSeo(computed(() => activeCategory.value?.name || 'Products'), computed(() => activeCategory.value?.description || 'Explore garment product categories and sourcing options.'))
</script>

<template>
  <section class="border-b border-cream-200 bg-cream-100 py-10"><div class="section"><p class="text-sm font-semibold uppercase tracking-wider text-brand-700">Product catalogue</p><h1 class="mt-2 font-display text-3xl font-semibold">{{ activeCategory?.name || 'Products' }}</h1><p class="mt-2 max-w-2xl text-ink-500">{{ activeCategory?.description || 'Browse product categories and share a style brief for sourcing support.' }}</p></div></section>
  <section class="section grid gap-8 py-9 lg:grid-cols-[220px_1fr]">
    <aside class="space-y-5">
      <label class="block"><span class="label">Search products</span><span class="relative block"><Search class="absolute left-3 top-3 h-4 w-4 text-ink-400" /><input v-model="search" class="input pl-9" placeholder="Search" @input="setSearch" /></span></label>
      <div><h2 class="label">Categories</h2><nav class="flex gap-2 overflow-x-auto pb-2 lg:block lg:space-y-1" aria-label="Product categories">
        <button class="shrink-0 rounded-lg px-3 py-2 text-left text-sm lg:w-full" :class="!activeSlug ? 'bg-brand-600 font-semibold text-white' : 'hover:bg-cream-100'" @click="setCategory('')">All products</button>
        <button v-for="category in categories" :key="category.id" class="flex shrink-0 items-center justify-between gap-3 rounded-lg px-3 py-2 text-left text-sm lg:w-full" :class="activeSlug === category.slug ? 'bg-brand-600 font-semibold text-white' : 'hover:bg-cream-100'" @click="setCategory(category.slug)"><span>{{ category.name }}</span><span class="text-xs opacity-70">{{ category.products_count }}</span></button>
      </nav></div>
      <label class="block"><span class="label">Sort by</span><select :value="sort" class="input" @change="setSort($event.target.value)"><option value="latest">Latest</option><option value="popular">Popular</option><option value="name">Name</option></select></label>
    </aside>
    <div>
      <div v-if="loading" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3"><Skeleton variant="card" :rows="6" /></div>
      <EmptyState v-else-if="!products.length" message="No products match your filters." />
      <div v-else class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3"><ProductCard v-for="product in products" :key="product.id" :product="product" /></div>
      <Pagination v-if="meta" :meta="meta" class="mt-8" @change="(page) => updateQuery({ page })" />
    </div>
  </section>
</template>
