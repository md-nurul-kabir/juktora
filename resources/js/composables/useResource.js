import { ref } from 'vue'
import api from '../lib/api'
import { firstApiError, toastError } from '../lib/alert'

/**
 * Generic admin CRUD composable shared by every admin list/form.
 * Paginated lists come as data.data.data + data.data.meta (ApiResponse::paginated);
 * plain arrays are accepted too.
 */
export function useResource(endpoint) {
    const items = ref([])
    const meta = ref(null)
    const loading = ref(false)
    const saving = ref(false)
    const errors = ref({})

    async function fetchAll(params = {}) {
        loading.value = true
        try {
            const { data } = await api.get(endpoint, { params })
            const payload = data?.data
            items.value = Array.isArray(payload) ? payload : payload?.data ?? []
            meta.value = Array.isArray(payload) ? null : payload?.meta ?? null
            return items.value
        } catch (error) {
            items.value = []
            meta.value = null
            toastError(firstApiError(error, 'Could not load this section.'))
            return []
        } finally {
            loading.value = false
        }
    }

    async function send(request) {
        saving.value = true
        errors.value = {}
        try {
            const { data } = await request()
            return data.data
        } catch (error) {
            if (error.response?.status === 422) errors.value = error.response.data.errors ?? {}
            throw error
        } finally {
            saving.value = false
        }
    }

    const find = (id) => send(() => api.get(`${endpoint}/${id}`))
    const create = (payload, config = {}) => send(() => api.post(endpoint, payload, config))
    const update = (id, payload) => send(() => api.put(`${endpoint}/${id}`, payload))

    /** Multipart update — Laravel needs POST + _method=PUT. */
    function updateWithFile(id, formData) {
        formData.set('_method', 'PUT')
        return send(() => api.post(`${endpoint}/${id}`, formData))
    }

    async function remove(id) {
        await api.delete(`${endpoint}/${id}`)
        items.value = items.value.filter((item) => item.id !== id)
        if (meta.value) meta.value = { ...meta.value, total: Math.max(0, (meta.value.total || 1) - 1) }
    }

    async function reorder(ids) {
        await api.post(`${endpoint}/reorder`, { ids })
    }

    return { items, meta, loading, saving, errors, fetchAll, find, create, update, updateWithFile, remove, reorder }
}

/** "Showing X to Y of Z results" from paginated meta. */
export function showingText(meta, count) {
    if (!meta) return count ? `Showing ${count} result${count === 1 ? '' : 's'}` : ''
    if (!meta.total) return 'No results'
    const from = (meta.current_page - 1) * meta.per_page + 1
    const to = Math.min(meta.total, from + count - 1)
    return `Showing ${from} to ${to} of ${meta.total} results`
}
