<script setup>
import { ref, onMounted, watch } from "vue";
import { Plus, Pencil, Trash2, Building2, ExternalLink, Search } from "lucide-vue-next";
import { useResource } from "../../../composables/useResource";
import { confirmDelete, toastSuccess, toastError, firstApiError } from "../../../lib/alert";
import Pagination from "../../../components/ui/Pagination.vue";
import EmptyState from "../../../components/ui/EmptyState.vue";
import ImageUploader from "../../../components/admin/ImageUploader.vue";

const { items: clients, meta, loading, fetchAll, create, updateWithFile, errors, saving, remove } =
    useResource("/api/v1/admin/clients");

const search = ref("");
let searchTimeout = null;

function reload(page = 1) {
    fetchAll({ page, search: search.value || undefined });
}

watch(search, () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => reload(1), 300);
});

const showForm = ref(false);
const editingId = ref(null);
const emptyForm = () => ({ name: "", website: "", country: "", description: "", sort_order: 0 });
const form = ref(emptyForm());
const logoFile = ref(null);
const existingLogo = ref(null);

onMounted(() => reload());

function openCreate() {
    editingId.value = null;
    form.value = emptyForm();
    logoFile.value = null;
    existingLogo.value = null;
    showForm.value = true;
}

function openEdit(client) {
    editingId.value = client.id;
    form.value = {
        name: client.name,
        website: client.website ?? "",
        country: client.country ?? "",
        description: client.description ?? "",
        sort_order: client.sort_order ?? 0,
    };
    logoFile.value = null;
    existingLogo.value = client.logo;
    showForm.value = true;
}

async function submit() {
    const payload = new FormData();
    Object.entries(form.value).forEach(([key, value]) => payload.append(key, value ?? ""));
    if (logoFile.value) payload.append("logo", logoFile.value);

    try {
        if (editingId.value) {
            await updateWithFile(editingId.value, payload);
        } else {
            await create(payload);
        }
        toastSuccess(editingId.value ? "Client updated." : "Client created.");
        showForm.value = false;
        reload(meta.value?.current_page ?? 1);
    } catch (error) {
        toastError(firstApiError(error, "Couldn't save the client."));
    }
}

async function handleDelete(client) {
    const confirmed = await confirmDelete({ title: `Delete "${client.name}"?` });
    if (!confirmed) return;
    try {
        await remove(client.id);
        toastSuccess("Client deleted.");
    } catch (error) {
        toastError(firstApiError(error, "Couldn't delete this client."));
    }
}
</script>

<template>
    <div>
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-display font-semibold text-ink-900">Clients</h1>
                <p class="text-sm text-gray-500 mt-0.5">Buyers and partners featured on the site.</p>
            </div>
            <button class="btn-primary" @click="showForm ? (showForm = false) : openCreate()">
                <Plus class="w-4 h-4" /> {{ showForm ? "Close" : "New client" }}
            </button>
        </div>

        <form v-if="showForm" class="card p-6 mb-6 grid md:grid-cols-2 gap-4" @submit.prevent="submit">
            <h2 class="md:col-span-2 font-display font-semibold text-ink-900">{{ editingId ? "Edit client" : "New client" }}</h2>

            <div>
                <label class="label">Name</label>
                <input v-model="form.name" class="input" required />
                <p v-if="errors.name" class="field-error">{{ errors.name[0] }}</p>
            </div>
            <div>
                <label class="label">Website</label>
                <input v-model="form.website" class="input" placeholder="https://..." />
            </div>
            <div>
                <label class="label">Country</label>
                <input v-model="form.country" class="input" />
            </div>
            <div><label class="label">Logo</label><ImageUploader v-model="logoFile" :current="existingLogo" label="Choose client logo" /></div>
            <div><label class="label">Sort order</label><input v-model.number="form.sort_order" type="number" min="0" class="input" /></div>
            <div class="md:col-span-2">
                <label class="label">Description</label>
                <textarea v-model="form.description" class="input" rows="3" />
            </div>

            <button type="submit" class="btn-primary md:col-span-2" :disabled="saving">
                {{ saving ? "Saving..." : editingId ? "Save changes" : "Create client" }}
            </button>
        </form>

        <div class="flex gap-3 mb-4">
            <div class="relative flex-1 max-w-sm">
                <Search class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
                <input v-model="search" type="text" placeholder="Search clients..." class="input pl-9" />
            </div>
        </div>

        <empty-state v-if="!loading && clients.length === 0" message="No clients found." />

        <div v-else class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div v-for="client in clients" :key="client.id" class="card-hover p-4 text-center">
                <div class="w-14 h-14 mx-auto rounded-lg bg-gray-50 flex items-center justify-center overflow-hidden mb-3">
                    <img v-if="client.logo" :src="client.logo" class="w-full h-full object-contain" />
                    <Building2 v-else class="w-6 h-6 text-gray-300" />
                </div>
                <p class="font-medium text-sm text-ink-900 truncate">{{ client.name }}</p>
                <p class="text-xs text-gray-500 mb-2 flex items-center justify-center gap-1">
                    {{ client.country }}
                    <a v-if="client.website" :href="client.website" target="_blank" rel="noopener"><ExternalLink class="w-3 h-3" /></a>
                </p>
                <div class="flex items-center justify-center gap-1">
                    <button class="icon-btn" title="Edit" @click="openEdit(client)"><Pencil class="w-4 h-4" /></button>
                    <button class="icon-btn hover:!text-red-600" title="Delete" @click="handleDelete(client)"><Trash2 class="w-4 h-4" /></button>
                </div>
            </div>
        </div>

        <pagination :meta="meta" @change="reload" />
    </div>
</template>
