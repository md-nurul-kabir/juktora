<script setup>
import { ref, onMounted } from "vue";
import { Plus, Pencil, Trash2 } from "lucide-vue-next";
import { useResource } from "../../../composables/useResource";
import { useAuthStore } from "../../../stores/auth";
import { confirmDelete, toastSuccess, toastError, firstApiError } from "../../../lib/alert";
import Pagination from "../../../components/ui/Pagination.vue";
import EmptyState from "../../../components/ui/EmptyState.vue";

const { items: users, meta, loading, fetchAll, create, update, errors, saving, remove } = useResource("/api/v1/admin/users");
const auth = useAuthStore();

const showForm = ref(false);
const editingId = ref(null);
const form = ref({ name: "", email: "", password: "", role: "editor" });

onMounted(() => fetchAll());

async function submit() {
    const editing = Boolean(editingId.value);
    try {
        if (editing) await update(editingId.value, { name: form.value.name, role: form.value.role });
        else await create(form.value);
        form.value = { name: "", email: "", password: "", role: "editor" };
        editingId.value = null;
        showForm.value = false;
        toastSuccess(editing ? "User updated." : "User created.");
        await fetchAll({ page: meta.value?.current_page || 1 });
    } catch (error) {
        toastError(firstApiError(error, "Couldn't create this user."));
    }
}

function open(user = null) {
    editingId.value = user?.id ?? null;
    form.value = user ? { name: user.name, email: user.email, password: "", role: user.roles?.[0] || "editor" } : { name: "", email: "", password: "", role: "editor" };
    showForm.value = true;
}

async function handleDelete(user) {
    const confirmed = await confirmDelete({ title: `Remove ${user.name}?`, text: "They will lose access immediately." });
    if (!confirmed) return;
    try {
        await remove(user.id);
        toastSuccess("User removed.");
    } catch (error) {
        toastError(firstApiError(error));
    }
}
</script>

<template>
    <div>
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-display font-semibold text-ink-900">Users</h1>
                <p class="text-sm text-gray-500 mt-0.5">Admin and editor accounts.</p>
            </div>
            <button class="btn-primary" @click="showForm ? (showForm = false) : open()">
                <Plus class="w-4 h-4" /> {{ showForm ? "Close" : "New user" }}
            </button>
        </div>

        <form v-if="showForm" class="card p-6 mb-6 grid md:grid-cols-2 gap-4" @submit.prevent="submit">
            <h2 class="md:col-span-2 font-display font-semibold">{{ editingId ? 'Edit user' : 'New user' }}</h2>
            <div>
                <label class="label">Name</label>
                <input v-model="form.name" class="input" required />
                <p v-if="errors.name" class="field-error">{{ errors.name[0] }}</p>
            </div>
            <div>
                <label class="label">Email</label>
                <input v-model="form.email" type="email" class="input" required :disabled="Boolean(editingId)" />
                <p v-if="errors.email" class="field-error">{{ errors.email[0] }}</p>
            </div>
            <div v-if="!editingId">
                <label class="label">Password</label>
                <input v-model="form.password" type="password" class="input" required />
                <p v-if="errors.password" class="field-error">{{ errors.password[0] }}</p>
            </div>
            <div>
                <label class="label">Role</label>
                <select v-model="form.role" class="input">
                    <option value="editor">Editor</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button type="submit" class="btn-primary md:col-span-2" :disabled="saving">{{ saving ? 'Saving…' : editingId ? 'Save changes' : 'Create user' }}</button>
        </form>

        <empty-state v-if="!loading && users.length === 0" message="No users yet." />

        <div v-else class="card overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-5 py-3 font-medium">Name</th>
                        <th class="px-5 py-3 font-medium">Email</th>
                        <th class="px-5 py-3 font-medium">Role</th>
                        <th class="px-5 py-3 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50/60">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center text-xs font-semibold">
                                    {{ user.name?.charAt(0) }}
                                </div>
                                {{ user.name }}
                            </div>
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ user.email }}</td>
                        <td class="px-5 py-3"><span class="badge-gray capitalize">{{ user.roles?.join(", ") }}</span></td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex justify-end gap-1"><button class="icon-btn" title="Edit" @click="open(user)"><Pencil class="w-4 h-4" /></button><button class="icon-btn hover:!text-red-600" title="Remove" :disabled="user.id === auth.user?.id" :aria-label="user.id === auth.user?.id ? 'You cannot remove your own account' : `Remove ${user.name}`" @click="handleDelete(user)">
                                <Trash2 class="w-4 h-4" />
                            </button></div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <pagination :meta="meta" @change="(page) => fetchAll({ page })" />
    </div>
</template>
