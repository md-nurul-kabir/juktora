<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { Palette, Plus, Send, Trash2 } from 'lucide-vue-next'
import api from '../../../lib/api'
import { confirmDelete, firstApiError, toastError, toastSuccess } from '../../../lib/alert'
import { useSiteStore } from '../../../stores/site'
import PageHeader from '../../../components/admin/PageHeader.vue'
import SettingsField from '../../../components/admin/SettingsField.vue'
import ImageUploader from '../../../components/admin/ImageUploader.vue'
import StatusToggle from '../../../components/admin/StatusToggle.vue'
import Skeleton from '../../../components/ui/Skeleton.vue'

const site = useSiteStore()
const TABS = [
    ['general', 'General'], ['branding', 'Branding'], ['hero', 'Hero'], ['contact', 'Contact'], ['social', 'Social'],
    ['email', 'Email'], ['footer', 'Footer'], ['seo', 'SEO'], ['features', 'Features'], ['advanced', 'Advanced'],
]
const tab = ref('general')
const loading = ref(true)
const saving = ref(false)
const errors = ref({})
const schema = ref({})
const presets = ref({})
const values = reactive({})
const custom = ref([])
const uploads = reactive({})
const testLocale = ref('en')
const sendingTest = ref(false)
const newCustom = reactive({ key: '', value: '', is_public: false })

const fields = computed(() => schema.value[tab.value] || [])
const tabErrors = (group) => (schema.value[group] || []).some((d) => Object.keys(errors.value).some((k) => k === `values.${d.key}` || k.startsWith(`values.${d.key}.`)))

onMounted(async () => {
    try {
        const { data } = await api.get('/api/v1/admin/settings')
        schema.value = data.data.schema
        presets.value = data.data.presets
        Object.assign(values, data.data.values)
        custom.value = data.data.custom
    } catch (error) {
        toastError(firstApiError(error, 'Could not load settings.'))
    } finally {
        loading.value = false
    }
})

async function save() {
    saving.value = true
    errors.value = {}
    const payload = {}
    for (const [group, definitions] of Object.entries(schema.value)) {
        if (group === 'appearance') continue // managed on the Appearance page
        for (const d of definitions) if (d.type !== 'image') payload[d.key] = values[d.key]
    }
    try {
        const { data } = await api.put('/api/v1/admin/settings', { values: payload })
        Object.assign(values, data.data.values)
        await site.fetchLayout('en', { force: true }).catch(() => {})
        toastSuccess('Settings saved.')
    } catch (error) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors || {}
            const first = TABS.find(([group]) => tabErrors(group))
            if (first) tab.value = first[0]
        }
        toastError(firstApiError(error))
    } finally {
        saving.value = false
    }
}

async function uploadImage(key, file) {
    uploads[key] = file
    if (!file) return
    const body = new FormData()
    body.append('key', key)
    body.append('image', file)
    try {
        const { data } = await api.post('/api/v1/admin/settings/image', body)
        values[key] = data.data.url
        site.settings[key] = data.data.url
        toastSuccess('Image uploaded.')
    } catch (error) {
        toastError(firstApiError(error, 'Could not upload the image.'))
    } finally {
        uploads[key] = null
    }
}

async function removeImage(key) {
    if (!(await confirmDelete({ title: 'Remove this image?' }))) return
    try {
        await api.delete(`/api/v1/admin/settings/image/${key}`)
        values[key] = null
        site.settings[key] = null
        toastSuccess('Image removed.')
    } catch (error) {
        toastError(firstApiError(error))
    }
}

async function sendTest() {
    sendingTest.value = true
    try {
        const { data } = await api.post('/api/v1/admin/settings/test-email', { locale: testLocale.value })
        toastSuccess(data.message || 'Test email sent.')
    } catch (error) {
        toastError(firstApiError(error, 'The test email could not be sent.'))
    } finally {
        sendingTest.value = false
    }
}

async function addCustom() {
    try {
        const { data } = await api.post('/api/v1/admin/settings/custom', { ...newCustom })
        custom.value.push(data.data)
        Object.assign(newCustom, { key: '', value: '', is_public: false })
        toastSuccess('Custom setting added.')
    } catch (error) {
        toastError(firstApiError(error))
    }
}

async function updateCustom(item) {
    try {
        await api.put(`/api/v1/admin/settings/custom/${item.id}`, { value: item.value, is_public: !!item.is_public })
        toastSuccess('Custom setting saved.')
    } catch (error) {
        toastError(firstApiError(error))
    }
}

async function deleteCustom(item) {
    if (!(await confirmDelete({ title: `Delete “${item.key}”?` }))) return
    try {
        await api.delete(`/api/v1/admin/settings/custom/${item.id}`)
        custom.value = custom.value.filter((c) => c.id !== item.id)
        toastSuccess('Custom setting deleted.')
    } catch (error) {
        toastError(firstApiError(error))
    }
}
</script>

<template>
    <div>
        <PageHeader title="Settings" subtitle="Site-wide content, contact details, emails and features.">
            <button v-if="tab !== 'advanced'" type="button" class="btn-primary" :disabled="saving || loading" @click="save">{{ saving ? 'Saving…' : 'Save settings' }}</button>
        </PageHeader>

        <div v-if="loading" class="space-y-4"><Skeleton class="h-11 w-full" /><Skeleton class="h-96" /></div>
        <div v-else class="grid items-start gap-6 lg:grid-cols-[200px_1fr]">
            <nav class="flex gap-1 overflow-x-auto lg:flex-col" role="tablist" aria-label="Settings sections">
                <button
                    v-for="[key, label] in TABS"
                    :key="key"
                    type="button"
                    role="tab"
                    :aria-selected="tab === key ? 'true' : 'false'"
                    class="inline-flex shrink-0 items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-sm font-medium transition-colors duration-150"
                    :class="tab === key ? 'bg-surface text-ink-900 shadow-sm ring-1 ring-line' : 'text-ink-500 hover:bg-surface hover:text-ink-900'"
                    @click="tab = key"
                >
                    {{ label }}<span v-if="tabErrors(key)" class="h-2 w-2 rounded-full bg-red-500" aria-label="has errors" />
                </button>
                <RouterLink :to="{ name: 'admin.appearance' }" class="inline-flex shrink-0 items-center gap-2 rounded-xl px-3.5 py-2.5 text-sm font-medium text-ink-500 hover:bg-surface hover:text-ink-900"><Palette class="h-4 w-4" :stroke-width="1.75" />Appearance</RouterLink>
            </nav>

            <section class="card card-pad">
                <div v-if="tab === 'branding'" class="space-y-6">
                    <div v-for="d in fields.filter((f) => f.type === 'image')" :key="d.key">
                        <p class="label">{{ d.label }}</p>
                        <ImageUploader :model-value="uploads[d.key] || null" :current="values[d.key] || ''" :accept="d.svg ? (d.ico ? 'image/svg+xml,image/png,image/jpeg,image/webp,image/x-icon,image/vnd.microsoft.icon' : 'image/svg+xml,image/png,image/jpeg,image/webp') : 'image/png,image/jpeg,image/webp'" :max-size="2" :contain="d.key !== 'og_image'" :label="`Upload ${d.label.toLowerCase()}`" @update:model-value="uploadImage(d.key, $event)" @remove="removeImage(d.key)" />
                        <p v-if="d.help" class="help">{{ d.help }}</p>
                    </div>
                    <p class="text-sm text-ink-500">Images are uploaded immediately. With no logo the header shows the text wordmark.</p>
                </div>

                <div v-else-if="tab === 'advanced'" class="space-y-5">
                    <p class="text-sm text-ink-500">Free-form key/value pairs for integrations (for example an analytics ID). Public values are exposed through the public settings API.</p>
                    <ul v-if="custom.length" class="divide-y divide-line rounded-xl border border-line">
                        <li v-for="item in custom" :key="item.id" class="grid items-center gap-3 p-3 sm:grid-cols-[180px_1fr_auto]">
                            <span class="truncate font-mono text-sm text-ink-900">{{ item.key }}</span>
                            <input v-model="item.value" class="input" :aria-label="`Value for ${item.key}`" @change="updateCustom(item)" />
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-ink-500">Public</span>
                                <StatusToggle :model-value="!!item.is_public" :label="`${item.key} is public`" @update:model-value="item.is_public = $event; updateCustom(item)" />
                                <button type="button" class="icon-btn hover:text-red-600" :aria-label="`Delete ${item.key}`" @click="deleteCustom(item)"><Trash2 class="h-4 w-4" :stroke-width="1.75" /></button>
                            </div>
                        </li>
                    </ul>
                    <form class="grid items-end gap-3 sm:grid-cols-[180px_1fr_auto_auto]" @submit.prevent="addCustom">
                        <label><span class="label">Key</span><input v-model="newCustom.key" class="input font-mono" required maxlength="100" placeholder="analytics_id" /></label>
                        <label><span class="label">Value</span><input v-model="newCustom.value" class="input" maxlength="5000" /></label>
                        <label class="flex h-11 items-center gap-2 text-sm text-ink-700"><input v-model="newCustom.is_public" type="checkbox" class="checkbox" />Public</label>
                        <button type="submit" class="btn-secondary"><Plus class="h-4 w-4" :stroke-width="1.75" />Add</button>
                    </form>
                </div>

                <div v-else class="space-y-5">
                    <SettingsField v-for="d in fields" :key="d.key" v-model="values[d.key]" :definition="d" :errors="errors" :presets="presets" />

                    <div v-if="tab === 'email'" class="rounded-xl border border-line bg-bg p-4">
                        <p class="font-medium text-ink-900">Send a test email</p>
                        <p class="help mt-0.5">Sends the visitor thank-you email to your own address using the saved settings. Save first if you changed the template.</p>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <select v-model="testLocale" class="input w-40" aria-label="Test email language">
                                <option value="en">English</option>
                                <option value="bn">বাংলা</option>
                            </select>
                            <button type="button" class="btn-secondary" :disabled="sendingTest" @click="sendTest"><Send class="h-4 w-4" :stroke-width="1.75" />{{ sendingTest ? 'Sending…' : 'Send test email' }}</button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>
