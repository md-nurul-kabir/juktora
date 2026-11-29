<script setup>
import { onMounted, reactive, ref, watch } from 'vue'
import { Pencil, Plus, Trash2 } from 'lucide-vue-next'
import { useResource, showingText } from '../../../composables/useResource'
import { useAuthStore } from '../../../stores/auth'
import { confirmDelete, firstApiError, toastError, toastSuccess } from '../../../lib/alert'
import PageHeader from '../../../components/admin/PageHeader.vue'
import ListToolbar from '../../../components/admin/ListToolbar.vue'
import Modal from '../../../components/ui/Modal.vue'
import Pagination from '../../../components/ui/Pagination.vue'
import Skeleton from '../../../components/ui/Skeleton.vue'
import EmptyState from '../../../components/ui/EmptyState.vue'
import Avatar from '../../../components/ui/Avatar.vue'
import { fieldError } from '../../../components/admin/formData'

const auth = useAuthStore()
const resource = useResource('/api/v1/admin/users')
const { items, meta, loading, saving, errors } = resource
const search = ref('')
const page = ref(1)
const open = ref(false)
const editing = ref(null)
const form = reactive({ name: '', email: '', password: '', role: 'editor' })

const load = () => resource.fetchAll({ search: search.value || undefined, page: page.value })
let timer
watch(search, () => {
    clearTimeout(timer)
    timer = setTimeout(() => {
        page.value = 1
        load()
    }, 300)
})
onMounted(load)

function openForm(user = null) {
    editing.value = user
    errors.value = {}
    Object.assign(form, { name: user?.name || '', email: user?.email || '', password: '', role: user?.roles?.[0] || 'editor' })
    open.value = true
}

async function save() {
    try {
        if (editing.value) {
            await resource.update(editing.value.id, { name: form.name, role: form.role, password: form.password || null })
            toastSuccess('User updated.')
        } else {
            await resource.create({ ...form })
            toastSuccess('User created.')
        }
        open.value = false
        load()
    } catch (error) {
        toastError(firstApiError(error))
    }
}

async function destroy(user) {
    if (!(await confirmDelete({ title: `Delete ${user.name}?`, text: 'They will no longer be able to sign in.' }))) return
    try {
        await resource.remove(user.id)
        toastSuccess('User deleted.')
    } catch (error) {
        toastError(firstApiError(error))
    }
}
</script>

<template>
    <div>
        <PageHeader title="Users" subtitle="Admins can do everything; editors manage content and inquiries but not settings, appearance or users.">
            <button type="button" class="btn-primary" @click="openForm()"><Plus class="h-4 w-4" :stroke-width="1.75" />Add user</button>
        </PageHeader>
        <ListToolbar v-model:search="search" :translatable="false" placeholder="Search by name or email…" />
        <div class="card overflow-hidden">
            <div v-if="loading && !items.length" class="space-y-3 p-4"><Skeleton v-for="n in 3" :key="n" class="h-12 w-full" /></div>
            <EmptyState v-else-if="!items.length" title="No users found" class="border-0" />
            <ul v-else class="divide-y divide-line">
                <li v-for="user in items" :key="user.id" class="flex items-center gap-3 px-4 py-3">
                    <Avatar :name="user.name" size="h-10 w-10 text-sm" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-medium text-ink-900">{{ user.name }} <span v-if="user.id === auth.user?.id" class="text-sm font-normal text-ink-500">(you)</span></p>
                        <p class="truncate text-sm text-ink-500">{{ user.email }}</p>
                    </div>
                    <span class="capitalize" :class="user.roles.includes('admin') ? 'badge-brand' : 'badge-neutral'">{{ user.roles.join(', ') || 'no role' }}</span>
                    <button type="button" class="icon-btn" :aria-label="`Edit ${user.name}`" @click="openForm(user)"><Pencil class="h-4 w-4" :stroke-width="1.75" /></button>
                    <button type="button" class="icon-btn hover:text-red-600" :aria-label="`Delete ${user.name}`" :disabled="user.id === auth.user?.id" @click="destroy(user)"><Trash2 class="h-4 w-4" :stroke-width="1.75" /></button>
                </li>
            </ul>
        </div>
        <div class="mt-4 flex flex-col items-center justify-between gap-3 sm:flex-row">
            <p class="text-sm text-ink-500">{{ showingText(meta, items.length) }}</p>
            <Pagination :meta="meta" @change="(p) => { page = p; load() }" />
        </div>

        <Modal :open="open" :title="editing ? 'Edit user' : 'Add user'" @close="open = false">
            <form class="space-y-4" novalidate @submit.prevent="save">
                <div><label class="label" for="u-name">Name</label><input id="u-name" v-model="form.name" class="input" required maxlength="255" /><p v-if="fieldError(errors, 'name')" class="field-error">{{ fieldError(errors, 'name') }}</p></div>
                <div><label class="label" for="u-email">Email</label><input id="u-email" v-model="form.email" type="email" class="input" :disabled="!!editing" required /><p v-if="fieldError(errors, 'email')" class="field-error">{{ fieldError(errors, 'email') }}</p></div>
                <div>
                    <label class="label" for="u-password">{{ editing ? 'New password (optional)' : 'Password' }}</label>
                    <input id="u-password" v-model="form.password" type="password" class="input" autocomplete="new-password" />
                    <p v-if="fieldError(errors, 'password')" class="field-error">{{ fieldError(errors, 'password') }}</p>
                </div>
                <div>
                    <label class="label" for="u-role">Role</label>
                    <select id="u-role" v-model="form.role" class="input"><option value="editor">Editor</option><option value="admin">Admin</option></select>
                    <p v-if="fieldError(errors, 'role')" class="field-error">{{ fieldError(errors, 'role') }}</p>
                </div>
                <div class="flex justify-end gap-2 border-t border-line pt-4">
                    <button type="button" class="btn-secondary" @click="open = false">Cancel</button>
                    <button type="submit" class="btn-primary" :disabled="saving">{{ saving ? 'Saving…' : 'Save' }}</button>
                </div>
            </form>
        </Modal>
    </div>
</template>
