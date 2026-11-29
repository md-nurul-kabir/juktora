<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { Download, Eye, Trash2 } from 'lucide-vue-next'
import api from '../../../lib/api'
import { useResource, showingText } from '../../../composables/useResource'
import { confirmDelete, firstApiError, toastError, toastSuccess } from '../../../lib/alert'
import { formatDateTime } from '../../../lib/format'
import PageHeader from '../../../components/admin/PageHeader.vue'
import ListToolbar from '../../../components/admin/ListToolbar.vue'
import EmptyState from '../../../components/ui/EmptyState.vue'
import Skeleton from '../../../components/ui/Skeleton.vue'
import Pagination from '../../../components/ui/Pagination.vue'
import InquiryStatusBadge from '../../../components/admin/InquiryStatusBadge.vue'

const resource = useResource('/api/v1/admin/inquiries')
const { items, meta, loading } = resource
const route = useRoute()
const filters = reactive({ search: '', status: String(route.query.status || ''), type: '', locale: '', from: '', to: '' })
const page = ref(1)
const exporting = ref(false)
const params = computed(() => Object.fromEntries(Object.entries(filters).filter(([, v]) => v !== '')))
const filtered = computed(() => Object.keys(params.value).length > 0)

const load = () => resource.fetchAll({ ...params.value, page: page.value, per_page: 20 })

let timer
watch(filters, () => {
    clearTimeout(timer)
    timer = setTimeout(() => {
        page.value = 1
        load()
    }, 300)
})
onMounted(load)

async function exportCsv() {
    exporting.value = true
    try {
        const response = await api.get('/api/v1/admin/inquiries/export', { params: params.value, responseType: 'blob' })
        const url = URL.createObjectURL(response.data)
        const link = document.createElement('a')
        link.href = url
        link.download = `inquiries-${new Date().toISOString().slice(0, 10)}.csv`
        document.body.appendChild(link)
        link.click()
        link.remove()
        URL.revokeObjectURL(url)
        toastSuccess('CSV exported.')
    } catch (error) {
        toastError(firstApiError(error, 'Export failed.'))
    } finally {
        exporting.value = false
    }
}

async function destroy(item) {
    if (!(await confirmDelete({ title: `Delete inquiry ${item.reference}?` }))) return
    try {
        await resource.remove(item.id)
        toastSuccess('Inquiry deleted.')
    } catch (error) {
        toastError(firstApiError(error))
    }
}

function reset() {
    Object.assign(filters, { search: '', status: '', type: '', locale: '', from: '', to: '' })
}
</script>

<template>
    <div>
        <PageHeader title="Inquiries" subtitle="Messages and project briefs from the Contact page and the home page form.">
            <button type="button" class="btn-secondary" :disabled="exporting" @click="exportCsv"><Download class="h-4 w-4" :stroke-width="1.75" />{{ exporting ? 'Exporting…' : 'Export CSV' }}</button>
        </PageHeader>

        <ListToolbar v-model:search="filters.search" :translatable="false" placeholder="Name, email, reference…">
            <select v-model="filters.status" class="input sm:w-36" aria-label="Status">
                <option value="">All statuses</option>
                <option value="new">New</option>
                <option value="contacted">Contacted</option>
                <option value="closed">Closed</option>
            </select>
            <select v-model="filters.type" class="input sm:w-40" aria-label="Type">
                <option value="">All types</option>
                <option value="project_brief">Project brief</option>
                <option value="contact">Contact</option>
            </select>
            <select v-model="filters.locale" class="input sm:w-32" aria-label="Language">
                <option value="">All languages</option>
                <option value="en">English</option>
                <option value="bn">বাংলা</option>
            </select>
            <label class="flex items-center gap-2 text-sm text-ink-500">From <input v-model="filters.from" type="date" class="input w-auto" /></label>
            <label class="flex items-center gap-2 text-sm text-ink-500">To <input v-model="filters.to" type="date" class="input w-auto" /></label>
            <button v-if="filtered" type="button" class="btn-ghost btn-sm" @click="reset">Clear</button>
        </ListToolbar>

        <div class="card overflow-hidden">
            <div v-if="loading && !items.length" class="space-y-3 p-4"><Skeleton v-for="n in 5" :key="n" class="h-12 w-full" /></div>
            <EmptyState v-else-if="!items.length" :title="filtered ? 'No matching inquiries' : 'No inquiries yet'" :text="filtered ? 'Try different filters.' : 'New messages from the website appear here.'" class="border-0" />
            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-bg text-xs font-semibold uppercase tracking-wide text-ink-500">
                        <tr>
                            <th class="px-4 py-3">Reference</th>
                            <th class="px-4 py-3">From</th>
                            <th class="hidden px-4 py-3 md:table-cell">Service</th>
                            <th class="px-4 py-3">Lang</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="hidden px-4 py-3 lg:table-cell">Received</th>
                            <th class="px-4 py-3"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        <tr v-for="item in items" :key="item.id" class="hover:bg-bg">
                            <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-ink-700">{{ item.reference }}</td>
                            <td class="px-4 py-3">
                                <RouterLink :to="{ name: 'admin.inquiries.show', params: { id: item.id } }" class="font-medium text-ink-900 hover:text-brand-text">{{ item.name }}</RouterLink>
                                <p class="text-ink-500">{{ item.email }}</p>
                            </td>
                            <td class="hidden px-4 py-3 text-ink-700 md:table-cell">{{ item.service_slug || (item.type === 'contact' ? 'General message' : '—') }}</td>
                            <td class="px-4 py-3 uppercase text-ink-700">{{ item.locale }}</td>
                            <td class="px-4 py-3"><InquiryStatusBadge :status="item.status" /></td>
                            <td class="hidden whitespace-nowrap px-4 py-3 text-ink-500 lg:table-cell">{{ formatDateTime(item.created_at) }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <RouterLink :to="{ name: 'admin.inquiries.show', params: { id: item.id } }" class="icon-btn" :aria-label="`Open ${item.reference}`"><Eye class="h-4 w-4" :stroke-width="1.75" /></RouterLink>
                                <button type="button" class="icon-btn hover:text-red-600" :aria-label="`Delete ${item.reference}`" @click="destroy(item)"><Trash2 class="h-4 w-4" :stroke-width="1.75" /></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4 flex flex-col items-center justify-between gap-3 sm:flex-row">
            <p class="text-sm text-ink-500">{{ showingText(meta, items.length) }}</p>
            <Pagination :meta="meta" @change="(p) => { page = p; load() }" />
        </div>
    </div>
</template>
