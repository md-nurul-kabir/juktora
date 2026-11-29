<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { Pencil, Plus, Trash2 } from 'lucide-vue-next'
import { useResource, showingText } from '../../composables/useResource'
import { confirmDelete, firstApiError, toastError, toastSuccess } from '../../lib/alert'
import { iconNames } from '../../lib/icons'
import Modal from '../ui/Modal.vue'
import Pagination from '../ui/Pagination.vue'
import EmptyState from '../ui/EmptyState.vue'
import Skeleton from '../ui/Skeleton.vue'
import PageHeader from './PageHeader.vue'
import ListToolbar from './ListToolbar.vue'
import StatusToggle from './StatusToggle.vue'
import BnMissingChip from './BnMissingChip.vue'
import SortableList from './SortableList.vue'
import LocalizedInput from './LocalizedInput.vue'
import LocalizedTextarea from './LocalizedTextarea.vue'
import LocalizedRichText from './LocalizedRichText.vue'
import LocalizedRepeater from './LocalizedRepeater.vue'
import RepeaterField from './RepeaterField.vue'
import TagInput from './TagInput.vue'
import ImageUploader from './ImageUploader.vue'
import { fieldError, fieldErrors, localized, localizedList, toFormData } from './formData'

/**
 * Schema-driven admin list + modal form. Field types:
 * ltext, ltextarea, lrich, llist (localized string list), lrepeater, text, url, textarea,
 * select, icon, boolean, number, tags, image, repeater.
 */
const props = defineProps({
    endpoint: { type: String, required: true },
    title: { type: String, required: true },
    subtitle: { type: String, default: '' },
    singular: { type: String, default: 'item' },
    fields: { type: Array, required: true },
    translatable: { type: Boolean, default: true },
    sortable: { type: Boolean, default: true },
    multipart: { type: Boolean, default: false },
    titleOf: { type: Function, default: (item) => item.title?.en ?? item.name?.en ?? item.name ?? item.question?.en ?? item.label?.en ?? `#${item.id}` },
})

const resource = useResource(props.endpoint)
const { items, meta, loading, saving, errors } = resource
const search = ref('')
const route = useRoute()
const missingBn = ref(String(route?.query?.missing_bn || '') === '1')
const page = ref(1)
const formOpen = ref(false)
const editing = ref(null)
const form = reactive({})
const removed = reactive({})

const filtered = computed(() => !!search.value || missingBn.value)
const perPage = computed(() => (props.sortable ? 100 : 20))

function load() {
    return resource.fetchAll({ search: search.value || undefined, missing_bn: missingBn.value ? 1 : undefined, page: page.value, per_page: perPage.value })
}

let timer
watch([search, missingBn], () => {
    clearTimeout(timer)
    timer = setTimeout(() => {
        page.value = 1
        load()
    }, 300)
})
onMounted(load)

function blankValue(field) {
    if (field.default !== undefined) return typeof field.default === 'function' ? field.default() : field.default
    return { ltext: { en: '', bn: '' }, ltextarea: { en: '', bn: '' }, lrich: { en: '', bn: '' }, llist: { en: [], bn: [] }, lrepeater: { en: [], bn: [] }, boolean: false, tags: [], repeater: [], image: null }[field.type] ?? ''
}

function fromItem(field, item) {
    const value = item[field.key]
    if (['ltext', 'ltextarea', 'lrich'].includes(field.type)) return localized(value)
    if (['llist', 'lrepeater'].includes(field.type)) return localizedList(value)
    if (field.type === 'boolean') return !!value
    if (field.type === 'tags' || field.type === 'repeater') return Array.isArray(value) ? JSON.parse(JSON.stringify(value)) : []
    if (field.type === 'image') return null
    return value ?? ''
}

function openForm(item = null) {
    editing.value = item
    errors.value = {}
    for (const field of props.fields) {
        form[field.key] = item ? fromItem(field, item) : blankValue(field)
        removed[field.key] = false
    }
    formOpen.value = true
}

function payload() {
    const values = {}
    for (const field of props.fields) {
        if (field.type === 'image') {
            if (form[field.key]) values[field.key] = form[field.key]
            else if (removed[field.key]) values[field.removeKey || `remove_${field.key}`] = true
            continue
        }
        let value = form[field.key]
        if (field.type === 'number') value = value === '' || value === null ? null : Number(value)
        if (field.type === 'url' || field.type === 'text' || field.type === 'select' || field.type === 'icon') value = value === '' ? null : value
        values[field.key] = value
    }
    return values
}

async function save() {
    const values = payload()
    try {
        if (props.multipart) {
            const body = toFormData(values)
            if (editing.value) await resource.updateWithFile(editing.value.id, body)
            else await resource.create(body)
        } else if (editing.value) {
            await resource.update(editing.value.id, values)
        } else {
            await resource.create(values)
        }
        toastSuccess(editing.value ? `${capitalize(props.singular)} updated.` : `${capitalize(props.singular)} created.`)
        formOpen.value = false
        await load()
    } catch (error) {
        toastError(firstApiError(error))
    }
}

async function toggleActive(item, value) {
    const previous = item.is_active
    item.is_active = value
    try {
        await resource.update(item.id, { is_active: value })
        toastSuccess(value ? `${capitalize(props.singular)} shown on the site.` : `${capitalize(props.singular)} hidden from the site.`)
    } catch (error) {
        item.is_active = previous
        toastError(firstApiError(error))
    }
}

async function destroy(item) {
    if (!(await confirmDelete({ title: `Delete “${props.titleOf(item)}”?` }))) return
    try {
        await resource.remove(item.id)
        toastSuccess(`${capitalize(props.singular)} deleted.`)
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

const capitalize = (s) => s.charAt(0).toUpperCase() + s.slice(1)
const iconOptions = iconNames.map((name) => ({ value: name, label: name }))

defineExpose({ load, openForm, save, form })
</script>

<template>
    <div>
        <PageHeader :title="title" :subtitle="subtitle">
            <button type="button" class="btn-primary" data-create @click="openForm()"><Plus class="h-4 w-4" :stroke-width="1.75" />Add {{ singular }}</button>
        </PageHeader>

        <ListToolbar v-model:search="search" v-model:missing-bn="missingBn" :translatable="translatable" :placeholder="`Search ${title.toLowerCase()}…`" />

        <div class="card overflow-hidden">
            <div v-if="loading && !items.length" class="space-y-3 p-4"><Skeleton v-for="n in 4" :key="n" class="h-12 w-full" /></div>
            <EmptyState v-else-if="!items.length" :title="filtered ? 'No matching results' : `No ${title.toLowerCase()} yet`" :text="filtered ? 'Try a different search or filter.' : `Add your first ${singular} to show it on the site.`" class="border-0">
                <button v-if="!filtered" type="button" class="btn-primary" @click="openForm()"><Plus class="h-4 w-4" :stroke-width="1.75" />Add {{ singular }}</button>
            </EmptyState>
            <SortableList v-else :items="items" :disabled="!sortable || filtered || loading" :label="titleOf" @reorder="reorder">
                <template #default="{ item }">
                    <div class="flex items-center gap-3">
                        <div class="min-w-0 flex-1">
                            <slot name="row" :item="item">
                                <p class="truncate font-medium text-ink-900">{{ titleOf(item) }}</p>
                            </slot>
                        </div>
                        <BnMissingChip :fields="item.bn_missing || []" class="hidden sm:inline-flex" />
                        <StatusToggle v-if="'is_active' in item" :model-value="item.is_active" :label="`Show ${titleOf(item)} on the site`" @update:model-value="toggleActive(item, $event)" />
                        <button type="button" class="icon-btn" :aria-label="`Edit ${titleOf(item)}`" data-edit @click="openForm(item)"><Pencil class="h-4 w-4" :stroke-width="1.75" /></button>
                        <button type="button" class="icon-btn hover:text-red-600" :aria-label="`Delete ${titleOf(item)}`" data-delete @click="destroy(item)"><Trash2 class="h-4 w-4" :stroke-width="1.75" /></button>
                    </div>
                </template>
            </SortableList>
        </div>
        <div class="mt-4 flex flex-col items-center justify-between gap-3 sm:flex-row">
            <p class="text-sm text-ink-500">{{ showingText(meta, items.length) }}<span v-if="sortable && filtered"> · clear search and filters to reorder</span></p>
            <Pagination :meta="meta" @change="(p) => { page = p; load() }" />
        </div>

        <Modal :open="formOpen" size="lg" :title="editing ? `Edit ${singular}` : `Add ${singular}`" @close="formOpen = false">
            <form class="space-y-5" novalidate @submit.prevent="save">
                <template v-for="field in fields" :key="field.key">
                    <LocalizedInput v-if="field.type === 'ltext'" v-model="form[field.key]" :label="field.label" :required="field.required" :maxlength="field.maxlength || 255" :help="field.help" :errors="fieldErrors(errors, field.key)" />
                    <LocalizedTextarea v-else-if="field.type === 'ltextarea'" v-model="form[field.key]" :label="field.label" :required="field.required" :maxlength="field.maxlength || 2000" :rows="field.rows || 4" :help="field.help" :errors="fieldErrors(errors, field.key)" />
                    <LocalizedRichText v-else-if="field.type === 'lrich'" v-model="form[field.key]" :label="field.label" :required="field.required" :errors="fieldErrors(errors, field.key)" />
                    <LocalizedRepeater v-else-if="field.type === 'llist' || field.type === 'lrepeater'" v-model="form[field.key]" :label="field.label" :fields="field.fields || null" :max="field.max || 8" :item-maxlength="field.itemMaxlength || 100" :errors="fieldErrors(errors, field.key)" />
                    <div v-else-if="field.type === 'boolean'" class="flex items-center justify-between gap-4 rounded-xl border border-line p-3.5">
                        <span><span class="block text-sm font-medium text-ink-900">{{ field.label }}</span><span v-if="field.help" class="help mt-0 block">{{ field.help }}</span></span>
                        <StatusToggle v-model="form[field.key]" :label="field.label" />
                    </div>
                    <div v-else-if="field.type === 'image'">
                        <span class="label">{{ field.label }}</span>
                        <ImageUploader v-model="form[field.key]" :current="removed[field.key] ? '' : editing?.[field.currentKey || field.key] || ''" :label="field.button || 'Choose image'" :contain="field.contain" @remove="removed[field.key] = true" />
                        <p v-if="fieldError(errors, field.key)" class="field-error">{{ fieldError(errors, field.key) }}</p>
                    </div>
                    <div v-else-if="field.type === 'repeater'">
                        <RepeaterField v-model="form[field.key]" :label="field.label" :fields="field.fields" :max="field.max || 5" />
                        <p v-if="fieldError(errors, field.key)" class="field-error">{{ fieldError(errors, field.key) }}</p>
                    </div>
                    <div v-else>
                        <label :for="`f-${field.key}`" class="label">{{ field.label }}<span v-if="field.required" class="text-red-600" aria-hidden="true"> *</span></label>
                        <select v-if="field.type === 'select' || field.type === 'icon'" :id="`f-${field.key}`" v-model="form[field.key]" class="input">
                            <option value="">{{ field.placeholder || '—' }}</option>
                            <option v-for="option in field.type === 'icon' ? iconOptions : field.options" :key="option.value" :value="option.value">{{ option.label }}</option>
                        </select>
                        <textarea v-else-if="field.type === 'textarea'" :id="`f-${field.key}`" v-model="form[field.key]" class="input" :rows="field.rows || 3" :maxlength="field.maxlength || 2000" />
                        <TagInput v-else-if="field.type === 'tags'" :id="`f-${field.key}`" v-model="form[field.key]" :max="field.max || 12" />
                        <input v-else :id="`f-${field.key}`" v-model="form[field.key]" class="input" :class="fieldError(errors, field.key) ? 'input-error' : ''" :type="field.type === 'number' ? 'number' : field.type === 'url' ? 'url' : 'text'" :maxlength="field.maxlength || 255" :placeholder="field.placeholder || ''" />
                        <p v-if="field.help" class="help">{{ field.help }}</p>
                        <p v-if="fieldError(errors, field.key)" class="field-error">{{ fieldError(errors, field.key) }}</p>
                    </div>
                </template>
                <div class="flex justify-end gap-2 border-t border-line pt-5">
                    <button type="button" class="btn-secondary" @click="formOpen = false">Cancel</button>
                    <button type="submit" class="btn-primary" :disabled="saving">{{ saving ? 'Saving…' : editing ? 'Save changes' : `Create ${singular}` }}</button>
                </div>
            </form>
        </Modal>
    </div>
</template>
