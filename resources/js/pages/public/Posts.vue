<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { useRoute, useRouter, RouterLink } from 'vue-router'
import { Search, ArrowRight } from 'lucide-vue-next'
import api from '../../lib/api'
import { useSeo } from '../../composables/useSeo'
import SectionHeading from '../../components/ui/SectionHeading.vue'
import PostCard from '../../components/ui/PostCard.vue'
import CategoryChips from '../../components/ui/CategoryChips.vue'
import ImagePlaceholder from '../../components/ui/ImagePlaceholder.vue'
import Pagination from '../../components/ui/Pagination.vue'
import EmptyState from '../../components/ui/EmptyState.vue'
import Skeleton from '../../components/ui/Skeleton.vue'

const route = useRoute()
const router = useRouter()
const posts = ref([])
const categories = ref([])
const banners = ref([])
const popular = ref([])
const meta = ref(null)
const loading = ref(false)
const search = ref(String(route.query.search || ''))
const activeCategory = computed(() => String(route.query.category || ''))
const featured = computed(() => {
  if (route.query.category || route.query.search || Number(route.query.page || 1) > 1 || !posts.value.length) return null
  return posts.value.find((post) => post.is_featured) || posts.value[0]
})
const gridPosts = computed(() => posts.value.filter((post) => post.id !== featured.value?.id))
let timer
async function load() {
  loading.value = true
  try {
    const { data } = await api.get('/api/v1/posts', { params: { category: route.query.category, search: route.query.search, page: route.query.page || 1 } })
    posts.value = data.data.data || []; meta.value = data.data.meta
  } catch { posts.value = []; meta.value = null }
  finally { loading.value = false }
}
function updateQuery(query) { router.replace({ query: { ...route.query, ...query } }) }
function searchChanged() { clearTimeout(timer); timer = setTimeout(() => updateQuery({ search: search.value || undefined, page: undefined }), 250) }
onMounted(async () => {
  const results = await Promise.allSettled([api.get('/api/v1/post-categories'), api.get('/api/v1/banners', { params: { placement: 'posts_sidebar' } }), api.get('/api/v1/popular-posts')])
  if (results[0].status === 'fulfilled') categories.value = results[0].value.data.data || []
  if (results[1].status === 'fulfilled') banners.value = results[1].value.data.data || []
  if (results[2].status === 'fulfilled') popular.value = results[2].value.data.data || []
  load()
})
watch(() => route.query, (query) => { search.value = String(query.search || ''); load() }, { deep: true })
useSeo('Posts', 'Sourcing notes, product development guidance, and garment quality updates.')
</script>

<template>
  <header class="border-b border-cream-200 bg-cream-100 py-10"><div class="section"><p class="text-sm font-semibold uppercase tracking-widest text-brand-700">Journal</p><h1 class="mt-2 font-display text-3xl font-semibold">Posts and sourcing notes</h1><p class="mt-2 max-w-2xl text-ink-500">Practical updates about product development, quality coordination, and garment sourcing.</p></div></header>
  <div class="section grid gap-8 py-9 lg:grid-cols-[minmax(0,1fr)_300px]">
    <main>
      <div class="mb-5 flex flex-wrap items-center gap-2"><RouterLink to="/posts" class="rounded-full px-3 py-1.5 text-xs font-semibold" :class="!activeCategory ? 'bg-brand-600 text-white' : 'bg-white text-ink-700'">All posts</RouterLink><RouterLink v-for="category in categories" :key="category.id" :to="{ path: '/posts', query: { category: category.slug } }" class="rounded-full px-3 py-1.5 text-xs font-semibold" :class="activeCategory === category.slug ? 'bg-brand-600 text-white' : 'bg-white text-ink-700'">{{ category.name }} <span class="opacity-70">{{ category.posts_count }}</span></RouterLink>
        <label class="relative ml-auto block w-full sm:w-64"><span class="sr-only">Search posts</span><Search class="absolute left-3 top-3 h-4 w-4 text-ink-400" /><input v-model="search" class="input pl-9" placeholder="Search posts" @input="searchChanged" /></label>
      </div>
      <Skeleton v-if="loading" variant="card" :rows="3" />
      <EmptyState v-else-if="!posts.length" message="No posts have been published yet." />
      <template v-else>
        <article v-if="featured" class="mb-6 overflow-hidden rounded-2xl border border-cream-200 bg-white md:grid md:grid-cols-2">
          <RouterLink :to="`/posts/${featured.slug}`" class="relative aspect-[4/3] bg-cream-100 md:aspect-auto"><img v-if="featured.cover_image" :src="featured.cover_image" :alt="featured.title" class="h-full w-full object-cover" /><ImagePlaceholder v-else type="post" :subject="featured.title" :label="`${featured.title} sample image`" sample /><CategoryChips class="absolute bottom-3 left-3" :categories="featured.categories || []" /></RouterLink>
          <div class="p-5 md:p-7"><p class="text-xs font-semibold uppercase tracking-wide text-brand-700">Featured article</p><h2 class="mt-2 font-display text-2xl font-semibold"><RouterLink :to="`/posts/${featured.slug}`">{{ featured.title }}</RouterLink></h2><p class="mt-2 text-xs text-ink-500">{{ featured.author?.name }}<span v-if="featured.published_at"> · {{ new Date(featured.published_at).toLocaleDateString() }}</span></p><p class="mt-4 line-clamp-3 text-sm leading-6 text-ink-600">{{ featured.excerpt }}</p><RouterLink :to="`/posts/${featured.slug}`" class="mt-5 inline-flex items-center gap-2 font-semibold text-brand-700">Read article <ArrowRight class="h-4 w-4" /></RouterLink></div>
        </article>
        <div v-if="gridPosts.length" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3"><PostCard v-for="post in gridPosts" :key="post.id" :post="post" /></div>
      </template>
      <Pagination v-if="meta" :meta="meta" class="mt-8" @change="(page) => updateQuery({ page })" />
    </main>
    <aside class="space-y-6">
      <section class="card p-5"><h2 class="font-display font-semibold">Popular posts</h2><ol class="mt-3 space-y-3"><li v-for="(post,index) in popular" :key="post.id" class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-50 text-sm font-semibold text-brand-700">{{ index + 1 }}</span><RouterLink :to="`/posts/${post.slug}`" class="text-sm font-medium hover:text-brand-700">{{ post.title }}</RouterLink></li></ol></section>
      <a v-for="banner in banners" :key="banner.id" :href="banner.link_url || '/contact'" :target="banner.open_in_new_tab ? '_blank' : undefined" :rel="banner.open_in_new_tab ? 'noopener noreferrer' : undefined" class="block overflow-hidden rounded-2xl bg-cream-100"><img v-if="banner.image" :src="banner.image" :alt="banner.title || 'Sourcing information'" class="w-full object-cover" /><ImagePlaceholder v-else type="banner" :subject="banner.title" :label="banner.title || 'Sample banner image'" sample /></a>
      <section class="rounded-2xl bg-brand-50 p-5"><h2 class="font-display font-semibold">Need product sourcing support?</h2><p class="mt-2 text-sm text-ink-600">Share your specifications and delivery timing with our team.</p><RouterLink to="/contact" class="btn-primary btn-sm mt-4">Contact us</RouterLink></section>
    </aside>
  </div>
</template>
