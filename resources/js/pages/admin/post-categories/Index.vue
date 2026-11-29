<script setup>
import { ref, onMounted, watch } from 'vue'
import { Plus, Pencil, Trash2, ChevronUp, ChevronDown } from 'lucide-vue-next'
import { useResource } from '../../../composables/useResource'
import { confirmDelete, toastSuccess, toastError, firstApiError } from '../../../lib/alert'
import EmptyState from '../../../components/ui/EmptyState.vue'
import Pagination from '../../../components/ui/Pagination.vue'
import api from '../../../lib/api'

const endpoint = '/api/v1/admin/post-categories'
const { items, meta, loading, fetchAll, create, update, remove } = useResource(endpoint)
const search = ref('')
const editing = ref(null)
const showForm = ref(false)
const form = ref({ name: '', slug: '', description: '', sort_order: 0, is_active: true })
let timer
function load(page = 1) { fetchAll({ page, search: search.value || undefined }) }
watch(search, () => { clearTimeout(timer); timer = setTimeout(() => load(1), 250) })
onMounted(() => load())
function open(item = null) { editing.value = item?.id || null; form.value = item ? { name: item.name, slug: item.slug, description: item.description || '', sort_order: item.sort_order, is_active: item.is_active } : { name: '', slug: '', description: '', sort_order: items.value.length + 1, is_active: true }; showForm.value = true }
async function save() { try { if (editing.value) await update(editing.value, form.value); else await create(form.value); toastSuccess(editing.value ? 'Post category updated.' : 'Post category created.'); showForm.value = false; load(meta.value?.current_page || 1) } catch (error) { toastError(firstApiError(error, 'Could not save the category.')) } }
async function destroy(item) { if (!await confirmDelete({ title: `Delete ${item.name}?`, text: 'Posts will be detached from this category.' })) return; try { await remove(item.id); toastSuccess('Post category deleted.'); load(meta.value?.current_page || 1) } catch (error) { toastError(firstApiError(error)) } }
async function move(index, delta) { const rows = [...items.value]; const target = index + delta; if (target < 0 || target >= rows.length) return; [rows[index], rows[target]] = [rows[target], rows[index]]; try { await api.post(`${endpoint}/reorder`, { ids: rows.map((row) => row.id) }); load(meta.value?.current_page || 1) } catch (error) { toastError(firstApiError(error)) } }
</script>

<template>
  <div><div class="mb-6 flex items-center justify-between"><div><h1 class="font-display text-2xl font-semibold">Post categories</h1><p class="text-sm text-ink-500">Organise posts and public filters.</p></div><button class="btn-primary" @click="showForm ? (showForm = false) : open()"><Plus class="h-4 w-4" />{{ showForm ? 'Close' : 'Add category' }}</button></div>
    <form v-if="showForm" class="card mb-5 grid gap-4 p-5 md:grid-cols-2" @submit.prevent="save"><label class="label">Name<input v-model="form.name" class="input mt-1" required /></label><label class="label">Slug<input v-model="form.slug" class="input mt-1" placeholder="Generated if blank" /></label><label class="label md:col-span-2">Description<textarea v-model="form.description" class="input mt-1" /></label><label class="flex items-center gap-2 text-sm"><input v-model="form.is_active" type="checkbox" />Active</label><button class="btn-primary md:col-span-2">Save category</button></form>
    <input v-model="search" class="input mb-4 max-w-sm" placeholder="Search categories" /><EmptyState v-if="!loading && !items.length" message="No post categories found." />
    <div class="space-y-3"><article v-for="(item,index) in items" :key="item.id" class="card flex items-center gap-3 p-4"><div class="flex-1"><h2 class="font-semibold">{{ item.name }}</h2><p class="text-xs text-ink-500">{{ item.slug }} · {{ item.posts_count }} posts</p></div><button class="icon-btn" :aria-label="`Move ${item.name} up`" @click="move(index,-1)"><ChevronUp class="h-4 w-4" /></button><button class="icon-btn" :aria-label="`Move ${item.name} down`" @click="move(index,1)"><ChevronDown class="h-4 w-4" /></button><button class="icon-btn" aria-label="Edit category" @click="open(item)"><Pencil class="h-4 w-4" /></button><button class="icon-btn text-red-600" aria-label="Delete category" @click="destroy(item)"><Trash2 class="h-4 w-4" /></button></article></div><Pagination :meta="meta" @change="load" />
  </div>
</template>
