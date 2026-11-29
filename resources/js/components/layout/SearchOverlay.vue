<script setup>
import { ref, watch } from 'vue'
import { useRouter } from 'vue-router'
import { RouterLink } from 'vue-router'
import { Search, X } from 'lucide-vue-next'
import api from '../../lib/api'

const emit = defineEmits(['close'])
const router = useRouter()
const query = ref('')
const results = ref({ products: [], posts: [] })
let timer
watch(query, (value) => {
  clearTimeout(timer)
  if (value.trim().length < 2) { results.value = { products: [], posts: [] }; return }
  timer = setTimeout(async () => {
    try { const { data } = await api.get('/api/v1/search', { params: { q: value } }); results.value = data.data }
    catch { results.value = { products: [], posts: [] } }
  }, 250)
})
function submit() { router.push({ path: '/search', query: { q: query.value } }); emit('close') }
</script>

<template>
  <div class="fixed inset-0 z-[70] bg-ink-900/60 p-4" @click.self="emit('close')" @keydown.escape="emit('close')">
    <div class="mx-auto mt-16 max-w-2xl rounded-2xl bg-white p-5 shadow-2xl" role="dialog" aria-modal="true" aria-label="Search products and posts">
      <form class="flex gap-2" @submit.prevent="submit">
        <label class="sr-only" for="site-search">Search</label>
        <input id="site-search" v-model="query" class="input" autofocus placeholder="Search products and posts" />
        <button class="btn-primary" aria-label="Search"><Search class="h-5 w-5" /></button>
        <button type="button" class="icon-btn" aria-label="Close search" @click="emit('close')"><X class="h-5 w-5" /></button>
      </form>
      <div v-if="query.length >= 2" class="mt-4 grid gap-5 sm:grid-cols-2">
        <div><p class="label">Products</p><RouterLink v-for="item in results.products" :key="item.id" :to="`/products/${item.slug}`" class="block py-2" @click="emit('close')">{{ item.name }}</RouterLink></div>
        <div><p class="label">Posts</p><RouterLink v-for="item in results.posts" :key="item.id" :to="`/posts/${item.slug}`" class="block py-2" @click="emit('close')">{{ item.title }}</RouterLink></div>
      </div>
    </div>
  </div>
</template>
