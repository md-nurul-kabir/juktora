<script setup>
import { ref, computed, onMounted } from 'vue'
import { Save, Pencil, Trash2, Plus } from 'lucide-vue-next'
import api from '../../../lib/api'
import { confirmDelete, toastSuccess, toastError, firstApiError } from '../../../lib/alert'
import ImageUploader from '../../../components/admin/ImageUploader.vue'
import { iconNames } from '../../../lib/icons'

const groups = ['general', 'appearance', 'branding', 'contact', 'social', 'about_contact', 'footer', 'seo', 'advanced']
const labels = { general: 'General', appearance: 'Appearance', branding: 'Branding', contact: 'Contact', social: 'Social', about_contact: 'Owner profile', footer: 'Footer', seo: 'SEO', advanced: 'Advanced' }
const active = ref('general')
const schema = ref({})
const values = ref({})
const themes = ref({})
const custom = ref([])
const categories = ref([])
const imageFiles = ref({})
const saving = ref(false)
const password = ref({ old_password: '', new_password: '' })
const customForm = ref({ key: '', value: '', group: 'general', is_public: false })
const editingCustomId = ref(null)
const definitions = computed(() => schema.value[active.value] || [])
const imageKeys = computed(() => Object.values(schema.value).flat().filter((field) => field.type === 'image').map((field) => field.key))
async function load() {
  try {
    const [{ data: response }, { data: categoryResponse }] = await Promise.all([api.get('/api/v1/admin/settings'), api.get('/api/v1/product-categories')])
    schema.value = response.data.schema || {}; values.value = response.data.values || {}; custom.value = response.data.custom || []; themes.value = response.data.themes || {}; categories.value = categoryResponse.data || []
  } catch (error) { toastError(firstApiError(error, 'Could not load settings.')) }
}
async function saveAll() {
  saving.value = true
  try { await api.put('/api/v1/admin/settings', { values: Object.fromEntries(Object.entries(values.value).filter(([key]) => !imageKeys.value.includes(key))) }); toastSuccess('Settings saved.'); await load() }
  catch (error) { toastError(firstApiError(error, 'Could not save settings.')) }
  finally { saving.value = false }
}
async function saveImage(field, file) {
  if (!file) return
  const body = new FormData(); body.append('key', field.key); body.append('image', file)
  try { const { data } = await api.post('/api/v1/admin/settings/image', body); values.value[field.key] = data.data.value; toastSuccess(`${field.label} updated.`) }
  catch (error) { toastError(firstApiError(error, `Could not update ${field.label}.`)) }
  finally { imageFiles.value[field.key] = null }
}
async function savePassword() {
  try { await api.post('/api/v1/admin/update-password', password.value); password.value = { old_password: '', new_password: '' }; toastSuccess('Password updated.') }
  catch (error) { toastError(firstApiError(error, 'Could not update your password.')) }
}
async function saveCustom() {
  const editing = Boolean(editingCustomId.value)
  try {
    if (editing) await api.put(`/api/v1/admin/settings/${editingCustomId.value}`, customForm.value)
    else await api.put('/api/v1/admin/settings', customForm.value)
    editingCustomId.value = null
    customForm.value = { key: '', value: '', group: 'general', is_public: false }
    await load()
    toastSuccess(editing ? 'Custom setting updated.' : 'Custom setting saved.')
  }
  catch (error) { toastError(firstApiError(error, 'Could not save custom setting.')) }
}
function editCustom(setting) {
  editingCustomId.value = setting.id
  customForm.value = { key: setting.key, value: setting.value || '', group: setting.group || 'general', is_public: setting.is_public }
}
function cancelCustomEdit() {
  editingCustomId.value = null
  customForm.value = { key: '', value: '', group: 'general', is_public: false }
}
async function deleteCustom(setting) {
  if (!await confirmDelete({ title: `Delete ${setting.key}?` })) return
  try { await api.delete(`/api/v1/admin/settings/${setting.id}`); await load(); toastSuccess('Custom setting deleted.') }
  catch (error) { toastError(firstApiError(error)) }
}
onMounted(load)
</script>

<template>
  <div>
    <h1 class="font-display text-2xl font-semibold">Settings</h1><p class="mb-6 mt-1 text-sm text-ink-500">Edit the site identity, contact details, social links, and footer.</p>
    <nav class="mb-5 flex gap-2 overflow-x-auto" aria-label="Settings groups"><button v-for="group in groups" :key="group" class="shrink-0 rounded-full px-4 py-2 text-sm font-medium" :class="active === group ? 'bg-brand-600 text-white' : 'bg-white text-ink-700'" @click="active = group">{{ labels[group] }}</button></nav>
    <form v-if="active !== 'advanced'" class="card space-y-5 p-6" @submit.prevent="saveAll">
      <template v-for="field in definitions" :key="field.key">
        <div v-if="field.type === 'image'" class="max-w-lg"><label class="label">{{ field.label }}</label><p v-if="field.help" class="mb-2 text-xs text-ink-500">{{ field.help }}</p><ImageUploader :model-value="imageFiles[field.key] || null" :current="values[field.key]" :accept="field.key === 'favicon' ? 'image/jpeg,image/png,image/webp,image/x-icon' : 'image/jpeg,image/png,image/webp'" :label="`Choose ${field.label.toLowerCase()}`" @update:model-value="(file) => { imageFiles[field.key] = file; saveImage(field, file) }" /></div>
        <section v-else-if="field.type === 'theme'" class="max-w-5xl">
          <h2 class="label">{{ field.label }}</h2><p class="mb-4 text-sm text-ink-500">{{ field.help }}</p>
          <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            <button v-for="(theme, key) in themes" :key="key" type="button" class="rounded-xl border p-4 text-left transition" :class="values.site_theme === key ? 'border-brand-600 ring-2 ring-brand-200' : 'border-cream-200 hover:border-brand-300'" @click="values.site_theme = key">
              <span class="mb-3 flex h-10 overflow-hidden rounded-lg"><i class="flex-1" :style="{ background: theme.primary || values.theme_primary }"/><i class="flex-1" :style="{ background: theme.background || values.theme_background }"/><i class="flex-1" :style="{ background: theme.surface || values.theme_surface }"/><i class="flex-1" :style="{ background: theme.footer || values.theme_footer }"/></span>
              <span class="block text-sm font-semibold text-ink-900">{{ theme.name }}</span>
              <span v-if="values.site_theme === key" class="mt-1 block text-xs text-brand-700">Selected</span>
            </button>
          </div>
          <div v-if="values.site_theme === 'custom'" class="mt-5 grid gap-4 rounded-xl bg-cream-50 p-5 sm:grid-cols-2 lg:grid-cols-3">
            <label v-for="color in definitions.filter((item) => item.type === 'color')" :key="color.key" class="flex items-center gap-3 text-sm font-medium text-ink-800"><input v-model="values[color.key]" type="color" class="h-10 w-12 cursor-pointer rounded border-0 bg-transparent p-0"/><span>{{ color.label }}</span></label>
          </div>
            <div class="mt-5 overflow-hidden rounded-xl border border-cream-200" :style="{ background: values.site_theme === 'custom' ? values.theme_background : (themes[values.site_theme]?.background || '#fbfaf6'), color: values.site_theme === 'custom' ? values.theme_text : (themes[values.site_theme]?.text || '#111827') }">
            <div class="p-5"><p class="text-xs font-semibold uppercase tracking-wider">Live preview</p><h3 class="mt-2 text-xl font-semibold">BD Knitwears apparel sourcing</h3><p class="mt-1 text-sm opacity-75">A preview of your site's colors. Layout and content remain unchanged.</p><span class="mt-4 inline-flex rounded-lg px-4 py-2 text-sm font-semibold text-white" :style="{ background: values.site_theme === 'custom' ? values.theme_primary : (themes[values.site_theme]?.primary || '#16a34a') }">Get a quote</span><div class="mt-3 rounded-lg p-3 text-sm" :style="{ background: values.site_theme === 'custom' ? values.theme_surface : (themes[values.site_theme]?.surface || '#ffffff') }">Card surface preview</div></div>
          </div>
        </section>
        <label v-else-if="field.type === 'color'" class="hidden" />
        <label v-else-if="field.type === 'boolean'" class="flex max-w-2xl items-start gap-3"><input v-model="values[field.key]" type="checkbox" class="mt-1 h-4 w-4 rounded border-cream-300 text-brand-600 focus:ring-brand-500" /><span><span class="label">{{ field.label }}</span><span v-if="field.help" class="mt-1 block text-xs text-ink-500">{{ field.help }}</span></span></label>
        <label v-else class="block max-w-2xl"><span class="label">{{ field.label }}</span><p v-if="field.help" class="mb-1 text-xs text-ink-500">{{ field.help }}</p><select v-if="field.type === 'select' && field.key === 'footer_col2_category'" v-model="values[field.key]" class="input"><option v-for="category in categories" :key="category.slug" :value="category.slug">{{ category.name }}</option></select><textarea v-else-if="field.type === 'textarea'" v-model="values[field.key]" class="input" rows="4" /><input v-else v-model="values[field.key]" class="input" :type="field.type === 'email' ? 'email' : field.type === 'url' && field.key !== 'header_cta_link' ? 'url' : field.type === 'number' ? 'number' : 'text'" :min="field.min" :max="field.max" :step="field.type === 'number' ? 1 : undefined" /></label>
      </template>
      <button class="btn-primary" :disabled="saving"><Save class="h-4 w-4" />{{ saving ? 'Saving…' : 'Save settings' }}</button>
    </form>
    <section v-else class="space-y-5">
      <form class="card grid gap-4 p-5 md:grid-cols-2" @submit.prevent="saveCustom"><h2 class="md:col-span-2 font-display font-semibold">{{ editingCustomId ? 'Edit custom setting' : 'Add custom setting' }}</h2><label class="label">Key<input v-model="customForm.key" class="input mt-1" required /></label><label class="label">Group<input v-model="customForm.group" class="input mt-1" required /></label><label class="label md:col-span-2">Value<textarea v-model="customForm.value" class="input mt-1" /></label><label class="flex items-center gap-2 text-sm"><input v-model="customForm.is_public" type="checkbox" />Public value</label><div class="flex gap-2 md:col-span-2"><button class="btn-primary"><Plus class="h-4 w-4" />{{ editingCustomId ? 'Update custom setting' : 'Save custom setting' }}</button><button v-if="editingCustomId" type="button" class="btn-secondary" @click="cancelCustomEdit">Cancel</button></div></form>
      <div class="card divide-y divide-cream-200"><div v-for="setting in custom" :key="setting.id" class="flex items-center gap-3 p-4"><div class="flex-1"><p class="font-mono text-sm">{{ setting.key }}</p><p class="text-xs text-ink-500">{{ setting.value }}</p></div><span class="badge-gray">{{ setting.group }}</span><button class="icon-btn" :aria-label="`Edit ${setting.key}`" @click="editCustom(setting)"><Pencil class="h-4 w-4" /></button><button class="icon-btn text-red-600" :aria-label="`Delete ${setting.key}`" @click="deleteCustom(setting)"><Trash2 class="h-4 w-4" /></button></div></div>
      <form class="card flex flex-col gap-3 p-5 sm:flex-row sm:items-end" @submit.prevent="savePassword"><label class="label flex-1">Current password<input v-model="password.old_password" type="password" class="input mt-1" required autocomplete="current-password" /></label><label class="label flex-1">New password<input v-model="password.new_password" type="password" class="input mt-1" required autocomplete="new-password" /></label><button class="btn-primary">Update password</button></form>
    </section>
  </div>
</template>
