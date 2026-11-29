import { ref, unref, watch } from 'vue'
import api from '../lib/api'

/** GET helper for public pages: { data, loading, error, notFound, load }. Envelope `data` is unwrapped. */
export function useApi(url, { params = null, immediate = true, initial = null } = {}) {
    const data = ref(initial)
    const loading = ref(false)
    const error = ref(null)
    const notFound = ref(false)

    async function load() {
        loading.value = true
        error.value = null
        notFound.value = false
        try {
            const response = await api.get(unref(url), { params: unref(params) || undefined })
            data.value = response.data?.data ?? null
        } catch (e) {
            error.value = e
            notFound.value = e?.response?.status === 404
        } finally {
            loading.value = false
        }
        return data.value
    }

    if (immediate) load()
    if (params && typeof params === 'object' && 'value' in params) watch(params, load, { deep: true })

    return { data, loading, error, notFound, load }
}
