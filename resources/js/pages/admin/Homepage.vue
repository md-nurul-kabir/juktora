<script setup>
import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import api from '../../lib/api'
import { toastSuccess, toastError, firstApiError } from '../../lib/alert'

const rows = ref([])
const categories = ref([])
const loading = ref(true)
const saving = ref('')

onMounted(async () => {
  try {
    const [sections, cats] = await Promise.all([
      api.get('/api/v1/admin/home-sections'),
      api.get('/api/v1/admin/product-categories', { params: { per_page: 48 } }),
    ])
    rows.value = sections.data.data.map((row) => ({ ...row, config: row.config || {} }))
    categories.value = cats.data.data.data || []
  } catch (error) {
    toastError(firstApiError(error))
  } finally {
    loading.value = false
  }
})

async function save(row) {
  saving.value = row.key
  try {
    const { data } = await api.put(`/api/v1/admin/home-sections/${row.key}`, row)
    Object.assign(row, data.data)
    toastSuccess(`${row.title} section saved.`)
  } catch (error) {
    toastError(firstApiError(error))
  } finally {
    saving.value = ''
  }
}
</script>

<template>
  <div>
    <header class="mb-6">
      <h1 class="font-display text-2xl font-semibold">Homepage</h1>
      <p class="text-sm text-ink-500">Edit section titles, details, content limits, sources, and visibility.</p>
    </header>

    <p v-if="loading">Loading sections…</p>
    <div v-else class="space-y-4">
      <form v-for="row in rows" :key="row.key" class="card grid gap-4 p-5 md:grid-cols-2" @submit.prevent="save(row)">
        <div class="md:col-span-2 flex items-center justify-between">
          <h2 class="font-semibold capitalize">{{ row.title || row.key.replaceAll('_', ' ') }}</h2>
          <label class="flex items-center gap-2 text-sm"><input v-model="row.is_visible" type="checkbox">Visible</label>
        </div>

        <label class="label">Title<input v-model="row.title" class="input mt-1" required></label>
        <label class="label">Highlight word<input v-model="row.highlight" class="input mt-1"></label>
        <label class="label md:col-span-2">Subtitle<input v-model="row.subtitle" class="input mt-1"></label>
        <label class="label">Item limit<input v-model.number="row.item_limit" type="number" min="1" max="24" class="input mt-1"></label>

        <template v-if="row.key === 'featured'">
          <div class="space-y-3 md:col-span-2">
            <p class="label">Show featured content</p>
            <label class="flex items-center gap-2 text-sm"><input v-model="row.config.include_posts" type="checkbox">Featured posts</label>
            <label class="flex items-center gap-2 text-sm"><input v-model="row.config.include_products" type="checkbox">Featured products</label>
            <p class="text-xs text-ink-500">Choose individual items with the “Featured post” and “Featured product” options in their editors.</p>
            <div class="flex flex-wrap gap-2">
              <RouterLink to="/admin/posts" class="btn-secondary btn-sm">Choose posts</RouterLink>
              <RouterLink to="/admin/products" class="btn-secondary btn-sm">Choose products</RouterLink>
            </div>
          </div>
        </template>

        <template v-if="row.key === 'showcase'">
          <label class="label">Product source<select v-model="row.config.source" class="input mt-1"><option value="featured">Featured</option><option value="latest">Latest</option></select></label>
          <label class="label">Product category<select v-model="row.config.category_slug" class="input mt-1"><option :value="null">All categories</option><option v-for="category in categories" :key="category.id" :value="category.slug">{{ category.name }}</option></select></label>
        </template>

        <template v-if="row.key === 'latest_read'">
          <label class="label">About widget title<input v-model="row.config.about_title" class="input mt-1"></label>
          <label class="label">About widget highlight<input v-model="row.config.about_highlight" class="input mt-1"></label>
        </template>

        <button class="btn-primary md:col-span-2" :disabled="saving === row.key">{{ saving === row.key ? 'Saving…' : 'Save section' }}</button>
      </form>
    </div>

    <nav class="mt-6 flex flex-wrap gap-3">
      <RouterLink class="btn-secondary" to="/admin/carousel">Manage carousel</RouterLink>
      <RouterLink class="btn-secondary" to="/admin/banners">Manage banners</RouterLink>
    </nav>
  </div>
</template>
