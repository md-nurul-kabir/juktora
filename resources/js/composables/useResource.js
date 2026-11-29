import { ref } from "vue";
import api from "../lib/api";
import { firstApiError, toastError } from "../lib/alert";

/**
 * Generic admin CRUD composable — every admin list/form page
 * (Products, Clients, FAQs, ...) shares this instead of
 * re-implementing the same fetch/create/update/delete plumbing.
 */
export function useResource(endpoint) {
    const items = ref([]);
    const meta = ref(null);
    const loading = ref(false);
    const errors = ref({});
    const saving = ref(false);

    async function fetchAll(params = {}) {
        loading.value = true;
        try {
            const { data } = await api.get(endpoint, { params });
            items.value = data.data.data ?? data.data; // paginated or plain array
            meta.value = data.data.meta ?? null;
            return items.value;
        } catch (error) {
            items.value = [];
            meta.value = null;
            toastError(firstApiError(error, "Could not load this section."));
            return [];
        } finally {
            loading.value = false;
        }
    }

    async function create(payload, config = {}) {
        saving.value = true;
        errors.value = {};
        try {
            const { data } = await api.post(endpoint, payload, config);
            return data.data;
        } catch (error) {
            if (error.response?.status === 422) {
                errors.value = error.response.data.errors ?? {};
            }
            throw error;
        } finally {
            saving.value = false;
        }
    }

    /** JSON update (no file upload) */
    async function update(id, payload) {
        saving.value = true;
        errors.value = {};
        try {
            const { data } = await api.put(`${endpoint}/${id}`, payload);
            return data.data;
        } catch (error) {
            if (error.response?.status === 422) {
                errors.value = error.response.data.errors ?? {};
            }
            throw error;
        } finally {
            saving.value = false;
        }
    }

    /** Multipart update (file upload) — Laravel needs _method=PUT spoofing on POST */
    async function updateWithFile(id, formData) {
        saving.value = true;
        errors.value = {};
        formData.append("_method", "PUT");
        try {
            const { data } = await api.post(`${endpoint}/${id}`, formData);
            return data.data;
        } catch (error) {
            if (error.response?.status === 422) {
                errors.value = error.response.data.errors ?? {};
            }
            throw error;
        } finally {
            saving.value = false;
        }
    }

    async function remove(id) {
        await api.delete(`${endpoint}/${id}`);
        items.value = items.value.filter((item) => item.id !== id);
    }

    return { items, meta, loading, errors, saving, fetchAll, create, update, updateWithFile, remove };
}
