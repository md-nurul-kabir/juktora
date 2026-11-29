<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { Pencil, Plus, Trash2 } from 'lucide-vue-next'
import api from '../../../lib/api'
import { useResource, showingText } from '../../../composables/useResource'
import { confirmDelete, firstApiError, toastError, toastSuccess } from '../../../lib/alert'
import PageHeader from '../../../components/admin/PageHeader.vue'
import ListToolbar from '../../../components/admin/ListToolbar.vue'
import StatusToggle from '../../../components/admin/StatusToggle.vue'
import BnMissingChip from '../../../components/admin/BnMissingChip.vue'
import SortableList from '../../../components/admin/SortableList.vue'
import EmptyState from '../../../components/ui/EmptyState.vue'
import Skeleton from '../../../components/ui/Skeleton.vue'
import Pagination from '../../../components/ui/Pagination.vue'
import ImagePlaceholder from '../../../components/ui/ImagePlaceholder.vue'

const resource = useResource('/api/v1/admin/projects')
const { items, meta, loading } = resource
const search = ref('')
const route = useRoute()
const missingBn = ref(String(route.query.missing_bn || '') === '1')
const category = ref('')
const featured = ref('')
const page = ref(1)
const categories = ref([])
const filtered = computed(() => !!(search.value || missingBn.value || category.value || featured.value))

function load() {
    return resource.fetchAll({
        search: search.value || undefined,
        missing_bn: missingBn.value ? 1 : undefined,
        category: category.value || undefined,
        featured: featured.value === '' ? undefined : featured.value,
        page: page.value,
        per_page: 100,
    })
}

let timer
watch([search, missingBn, category, featured], () => {
    clearTimeout(timer)
    timer = setTimeout(() => {
        page.value = 1
        load()
    }, 300)
})

onMounted(async () => {
    load()
    try {
        const { data } = await api.get('/api/v1/admin/meta')
        categories.value = data.data.project_categories
    } catch {
        categories.value = []
    }
})

async function toggle(item, key, value) {
    const previous = item[key]
    item[key] = value
    try {
        await resource.update(item.id, { [key]: value })
        toastSuccess(key === 'is_active' ? (value ? 'Project published.' : 'Project hidden.') : value ? 'Project featured on the home page.' : 'Project removed from the home page.')
    } catch (error) {
        item[key] = previous
        toastError(firstApiError(error))
    }
}

async function destroy(item) {
    if (!(await confirmDelete({ title: `Delete “${item.title.en}”?`, text: 'The project and all of its images are removed.' }))) return
    try {
        await resource.remove(item.id)
        toastSuccess('Project deleted.')
    } catch (error) {
        toastError(firstApiError(error))
    }
}

async function reorder(ids) {
    const byId = Object.fromEntries(items.value.map((i) => [i.id, i]))
    const previous = [...items.value]
    items.value = ids.map((id) => byId[id])
    try {
        await resource.reorder(ids)
        toastSuccess('Order saved.')
    } catch (error) {
        items.value = previous
        toastError(firstApiError(error))
    }
}
</script>

<template>
    <div>
        <PageHeader title="Projects" subtitle="Our Work, project detail pages, featured work on the home page and service “related work”.">
            <RouterLink :to="{ name: 'admin.projects.create' }" class="btn-primary"><Plus class="h-4 w-4" :stroke-width="1.75" />Add project</RouterLink>
        </PageHeader>

        <ListToolbar v-model:search="search" v-model:missing-bn="missingBn" placeholder="Search projects…">
            <label class="sm:w-52">
                <span class="sr-only">Category</span>
                <select v-model="category" class="input">
                    <option value="">All categories</option>
                    <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                </select>
            </label>
            <label class="sm:w-44">
                <span class="sr-only">Featured</span>
                <select v-model="featured" class="input">
                    <option value="">Featured: any</option>
                    <option value="1">Featured only</option>
                    <option value="0">Not featured</option>
                </select>
            </label>
        </ListToolbar>

        <div class="card overflow-hidden">
            <div v-if="loading && !items.length" class="space-y-3 p-4"><Skeleton v-for="n in 4" :key="n" class="h-14 w-full" /></div>
            <EmptyState v-else-if="!items.length" :title="filtered ? 'No matching projects' : 'No projects yet'" :text="filtered ? 'Try another search or filter.' : 'Add your first project with images to show it on Our Work.'" class="border-0">
                <RouterLink v-if="!filtered" :to="{ name: 'admin.projects.create' }" class="btn-primary"><Plus class="h-4 w-4" :stroke-width="1.75" />Add project</RouterLink>
            </EmptyState>
            <SortableList v-else :items="items" :disabled="filtered || loading" :label="(item) => item.title.en" @reorder="reorder">
                <template #default="{ item }">
                    <div class="flex items-center gap-3">
                        <div class="aspect-[16/10] w-20 shrink-0 overflow-hidden rounded-lg border border-line">
                            <img v-if="item.cover" :src="item.cover.thumb_url" alt="" class="h-full w-full object-cover" loading="lazy" />
                            <ImagePlaceholder v-else />
                        </div>
                        <div class="min-w-0 flex-1">
                            <RouterLink :to="{ name: 'admin.projects.edit', params: { id: item.id } }" class="block truncate font-medium text-ink-900 hover:text-brand-text">{{ item.title.en }}</RouterLink>
                            <p class="truncate text-sm text-ink-500">{{ item.category?.name || 'Uncategorised' }} · {{ item.images.length }} image{{ item.images.length === 1 ? '' : 's' }}<span v-if="item.year"> · {{ item.year }}</span></p>
                        </div>
                        <BnMissingChip :fields="item.bn_missing" class="hidden md:inline-flex" />
                        <label class="hidden items-center gap-2 text-sm text-ink-500 sm:flex">Featured <StatusToggle :model-value="item.is_featured" :label="`Feature ${item.title.en} on the home page`" @update:model-value="toggle(item, 'is_featured', $event)" /></label>
                        <StatusToggle :model-value="item.is_active" :label="`Show ${item.title.en} on the site`" @update:model-value="toggle(item, 'is_active', $event)" />
                        <RouterLink :to="{ name: 'admin.projects.edit', params: { id: item.id } }" class="icon-btn" :aria-label="`Edit ${item.title.en}`"><Pencil class="h-4 w-4" :stroke-width="1.75" /></RouterLink>
                        <button type="button" class="icon-btn hover:text-red-600" :aria-label="`Delete ${item.title.en}`" @click="destroy(item)"><Trash2 class="h-4 w-4" :stroke-width="1.75" /></button>
                    </div>
                </template>
            </SortableList>
        </div>
        <div class="mt-4 flex flex-col items-center justify-between gap-3 sm:flex-row">
            <p class="text-sm text-ink-500">{{ showingText(meta, items.length) }}<span v-if="filtered"> · clear filters to reorder</span></p>
            <Pagination :meta="meta" @change="(p) => { page = p; load() }" />
        </div>
    </div>
</template>
