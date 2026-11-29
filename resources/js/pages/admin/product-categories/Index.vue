<script setup>
import { ref, onMounted, watch } from 'vue'
import { Plus, Pencil, Trash2, ChevronUp, ChevronDown } from 'lucide-vue-next'
import { useResource } from '../../../composables/useResource'
import { confirmDelete, toastSuccess, toastError, firstApiError } from '../../../lib/alert'
import { iconNames } from '../../../lib/icons'
import ImageUploader from '../../../components/admin/ImageUploader.vue'
import EmptyState from '../../../components/ui/EmptyState.vue'
import Pagination from '../../../components/ui/Pagination.vue'
import api from '../../../lib/api'

const endpoint = '/api/v1/admin/product-categories'
const { items, meta, loading, fetchAll, create, updateWithFile, remove, saving, errors } = useResource(endpoint)
const search = ref('')
const formOpen = ref(false)
const editing = ref(null)
const image = ref(null)
const currentImage = ref('')
const form = ref({ name: '', slug: '', description: '', icon: 'Shirt', sort_order: 0, is_active: true, show_in_menu: true })
let timer
function load(page = 1) { fetchAll({ page, per_page: 48, search: search.value || undefined }) }
watch(search, () => { clearTimeout(timer); timer = setTimeout(() => load(1), 250) })
onMounted(() => load())
function openCreate() { editing.value = null; image.value = null; currentImage.value = ''; form.value = { name: '', slug: '', description: '', icon: 'Shirt', sort_order: items.value.length + 1, is_active: true, show_in_menu: true }; formOpen.value = true }
function openEdit(item) { editing.value = item.id; currentImage.value = item.image || ''; image.value = null; form.value = { name: item.name, slug: item.slug, description: item.description || '', icon: item.icon || '', sort_order: item.sort_order, is_active: item.is_active, show_in_menu: item.show_in_menu }; formOpen.value = true }
async function save() {
  const body = new FormData()
  for (const [key, value] of Object.entries(form.value)) body.append(key, typeof value === 'boolean' ? (value ? '1' : '0') : value ?? '')
  if (image.value) body.append('image', image.value)
  try { if (editing.value) await updateWithFile(editing.value, body); else await create(body); toastSuccess(editing.value ? 'Category updated.' : 'Category created.'); formOpen.value = false; load(meta.value?.current_page || 1) }
  catch (error) { toastError(firstApiError(error, 'Could not save the category.')) }
}
async function destroy(item) {
  if (item.is_default) return
  if (!await confirmDelete({ title: `Delete ${item.name}?`, text: item.products_count ? `Move or delete its ${item.products_count} products first.` : 'This category will be removed.' })) return
  try { await remove(item.id); toastSuccess('Category deleted.'); load(meta.value?.current_page || 1) } catch (error) { toastError(firstApiError(error, 'Could not delete this category.')) }
}
async function move(index, delta) {
  const rows = [...items.value]
  const target = index + delta
  if (target < 0 || target >= rows.length) return
  ;[rows[index], rows[target]] = [rows[target], rows[index]]
  try { await api.post(`${endpoint}/reorder`, { ids: rows.map((row) => row.id) }); load(meta.value?.current_page || 1) } catch (error) { toastError(firstApiError(error, 'Could not save category order.')) }
}
</script>

<template>
  <div>
    <div class="mb-6 flex items-center justify-between"><div><h1 class="font-display text-2xl font-semibold">Product categories</h1><p class="text-sm text-ink-500">Categories power the public menu and product filters.</p></div><button class="btn-primary" @click="formOpen ? (formOpen = false) : openCreate()"><Plus class="h-4 w-4" />{{ formOpen ? 'Close' : 'Add category' }}</button></div>
    <form v-if="formOpen" class="card mb-6 grid gap-4 p-5 md:grid-cols-2" @submit.prevent="save"><label class="label">Name<input v-model="form.name" class="input mt-1" required maxlength="100" /></label><label class="label">Slug<input v-model="form.slug" class="input mt-1" placeholder="Generated if blank" /></label><label class="label">Icon<select v-model="form.icon" class="input mt-1"><option v-for="name in iconNames" :key="name" :value="name">{{ name }}</option></select></label><label class="label">Sort order<input v-model.number="form.sort_order" type="number" min="0" class="input mt-1" /></label><label class="label md:col-span-2">Description<textarea v-model="form.description" class="input mt-1" rows="2" /></label><div class="md:col-span-2"><ImageUploader v-model="image" :current="currentImage" label="Category image" /></div><label class="flex items-center gap-2 text-sm"><input v-model="form.is_active" type="checkbox" />Active</label><label class="flex items-center gap-2 text-sm"><input v-model="form.show_in_menu" type="checkbox" />Show in menu</label><button class="btn-primary md:col-span-2" :disabled="saving">Save category</button></form>
    <input v-model="search" class="input mb-4 max-w-sm" placeholder="Search categories" />
    <EmptyState v-if="!loading && !items.length" message="No product categories found." />
    <div v-else class="space-y-3"><article v-for="(item,index) in items" :key="item.id" class="card flex items-center gap-4 p-4"><img v-if="item.image" :src="item.image" :alt="item.name" class="h-14 w-16 rounded-lg object-cover" /><span v-else class="h-14 w-16 rounded-lg bg-cream-100" /><div class="min-w-0 flex-1"><h2 class="font-semibold">{{ item.name }} <span v-if="item.is_default" class="badge-green">Default</span></h2><p class="text-xs text-ink-500">{{ item.slug }} · {{ item.products_count }} products · {{ item.is_active ? 'Active' : 'Hidden' }}</p></div><button class="icon-btn" :aria-label="`Move ${item.name} up`" @click="move(index,-1)"><ChevronUp class="h-4 w-4" /></button><button class="icon-btn" :aria-label="`Move ${item.name} down`" @click="move(index,1)"><ChevronDown class="h-4 w-4" /></button><button class="icon-btn" aria-label="Edit category" @click="openEdit(item)"><Pencil class="h-4 w-4" /></button><button class="icon-btn text-red-600" :disabled="item.is_default || item.products_count > 0" :aria-label="`Delete ${item.name}`" @click="destroy(item)"><Trash2 class="h-4 w-4" /></button></article></div>
    <Pagination :meta="meta" @change="load" />
  </div>
</template>
