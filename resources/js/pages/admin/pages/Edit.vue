<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useRoute } from 'vue-router'
import { ArrowLeft, ExternalLink } from 'lucide-vue-next'
import api from '../../../lib/api'
import { confirmDelete, firstApiError, toastError, toastSuccess } from '../../../lib/alert'
import { iconNames } from '../../../lib/icons'
import PageHeader from '../../../components/admin/PageHeader.vue'
import LocalizedInput from '../../../components/admin/LocalizedInput.vue'
import LocalizedTextarea from '../../../components/admin/LocalizedTextarea.vue'
import LocalizedRichText from '../../../components/admin/LocalizedRichText.vue'
import LocalizedRepeater from '../../../components/admin/LocalizedRepeater.vue'
import ImageUploader from '../../../components/admin/ImageUploader.vue'
import BnMissingChip from '../../../components/admin/BnMissingChip.vue'
import Skeleton from '../../../components/ui/Skeleton.vue'
import { fieldErrors, localized } from '../../../components/admin/formData'

const route = useRoute()
const slug = computed(() => route.params.slug)
const loading = ref(true)
const saving = ref(false)
const errors = ref({})
const page = ref(null)
const services = ref([])
const heroFile = ref(null)
const form = reactive({ title: { en: '', bn: '' }, subtitle: { en: '', bn: '' }, body: { en: '', bn: '' }, meta_title: { en: '', bn: '' }, meta_description: { en: '', bn: '' }, sections: { en: {}, bn: {} } })

const SECTION_LABELS = {
    process_steps: { label: 'How we work — steps', help: 'Shown as numbered steps on the home page.' },
    industries: { label: 'Industry tiles', help: '“Solutions for Bangladeshi businesses” — each tile can link to a service.' },
    values: { label: 'Mission, vision & values', help: 'Three value cards on the About page.' },
    principles: { label: '“How we think” principles', help: 'Principle cards on the About page.' },
}
const schema = computed(() => page.value?.section_schema || {})
const showBody = computed(() => ['about'].includes(slug.value))
const iconOptions = iconNames.map((value) => ({ value, label: value }))
const fieldsFor = (key) => [
    { key: 'title', label: 'Title', maxlength: 120 },
    { key: 'icon', label: 'Icon', type: 'select', options: iconOptions, placeholder: 'No icon' },
    { key: 'text', label: 'Text', type: 'textarea', maxlength: 600, wide: true },
    ...(key === 'industries' ? [{ key: 'service_slug', label: 'Links to service', type: 'select', options: services.value, placeholder: 'No link', wide: true }] : []),
]

function fill(data) {
    page.value = data
    form.title = localized(data.title)
    form.subtitle = localized(data.subtitle)
    form.body = localized(data.body)
    form.meta_title = localized(data.meta_title)
    form.meta_description = localized(data.meta_description)
    const sections = { en: {}, bn: {} }
    for (const key of Object.keys(data.section_schema || {})) {
        sections.en[key] = JSON.parse(JSON.stringify(data.sections?.en?.[key] || []))
        sections.bn[key] = JSON.parse(JSON.stringify(data.sections?.bn?.[key] || []))
    }
    form.sections = sections
}

const sectionModel = (key) => ({ en: form.sections.en[key] || [], bn: form.sections.bn[key] || [] })
function setSection(key, value) {
    form.sections.en[key] = value.en
    form.sections.bn[key] = value.bn
}

onMounted(async () => {
    try {
        const [pageResponse, metaResponse] = await Promise.all([api.get(`/api/v1/admin/pages/${slug.value}`), api.get('/api/v1/admin/meta')])
        fill(pageResponse.data.data)
        services.value = metaResponse.data.data.services.map((s) => ({ value: s.slug, label: s.name }))
    } catch (error) {
        toastError(firstApiError(error, 'Could not load this page.'))
    } finally {
        loading.value = false
    }
})

async function save() {
    saving.value = true
    errors.value = {}
    try {
        const { data } = await api.put(`/api/v1/admin/pages/${slug.value}`, form)
        fill(data.data)
        toastSuccess('Page saved.')
    } catch (error) {
        if (error.response?.status === 422) errors.value = error.response.data.errors || {}
        toastError(firstApiError(error))
    } finally {
        saving.value = false
    }
}

async function uploadHero(file) {
    heroFile.value = file
    if (!file) return
    const body = new FormData()
    body.append('image', file)
    try {
        const { data } = await api.post(`/api/v1/admin/pages/${slug.value}/hero-image`, body)
        page.value = { ...page.value, hero_image: data.data.hero_image }
        toastSuccess('Hero image uploaded.')
    } catch (error) {
        toastError(firstApiError(error, 'Could not upload the image.'))
    } finally {
        heroFile.value = null
    }
}

async function removeHero() {
    if (!(await confirmDelete({ title: 'Remove the hero image?' }))) return
    try {
        await api.delete(`/api/v1/admin/pages/${slug.value}/hero-image`)
        page.value = { ...page.value, hero_image: null }
        toastSuccess('Hero image removed.')
    } catch (error) {
        toastError(firstApiError(error))
    }
}
</script>

<template>
    <div>
        <PageHeader :title="`Edit page · ${slug}`" subtitle="Leave Bengali empty to fall back to English (per section).">
            <template #before>
                <RouterLink :to="{ name: 'admin.pages' }" class="mb-2 inline-flex items-center gap-1.5 text-sm text-ink-500 hover:text-ink-900"><ArrowLeft class="h-4 w-4" :stroke-width="1.75" />Pages</RouterLink>
            </template>
            <BnMissingChip v-if="page" :fields="page.bn_missing || []" />
            <a :href="slug === 'home' ? '/' : `/${slug}`" target="_blank" rel="noopener" class="btn-secondary"><ExternalLink class="h-4 w-4" :stroke-width="1.75" />View</a>
            <button type="submit" form="page-form" class="btn-primary" :disabled="saving || loading">{{ saving ? 'Saving…' : 'Save page' }}</button>
        </PageHeader>

        <div v-if="loading" class="space-y-4"><Skeleton class="h-48" /><Skeleton class="h-64" /></div>
        <form v-else id="page-form" class="grid items-start gap-6 lg:grid-cols-3" novalidate @submit.prevent="save">
            <div class="space-y-6 lg:col-span-2">
                <section class="card card-pad space-y-5">
                    <LocalizedInput v-model="form.title" label="Title" required :maxlength="150" :errors="fieldErrors(errors, 'title')" />
                    <LocalizedTextarea v-model="form.subtitle" label="Intro / subtitle" :maxlength="300" :rows="2" :errors="fieldErrors(errors, 'subtitle')" />
                    <LocalizedRichText v-if="showBody" v-model="form.body" label="Body" :errors="fieldErrors(errors, 'body')" />
                </section>
                <section v-for="(max, key) in schema" :key="key" class="card card-pad">
                    <h2 class="font-display text-lg font-semibold text-ink-900">{{ SECTION_LABELS[key]?.label || key }}</h2>
                    <p class="mb-4 text-sm text-ink-500">{{ SECTION_LABELS[key]?.help }} Up to {{ max }} items.</p>
                    <LocalizedRepeater :model-value="sectionModel(key)" :label="SECTION_LABELS[key]?.label || key" :fields="fieldsFor(key)" :max="max" add-label="Add item" @update:model-value="setSection(key, $event)" />
                </section>
            </div>
            <aside class="space-y-6">
                <section class="card card-pad">
                    <h2 class="mb-3 font-display text-base font-semibold text-ink-900">Hero image</h2>
                    <ImageUploader :model-value="heroFile" :current="page?.hero_image || ''" label="Upload image" @update:model-value="uploadHero" @remove="removeHero" />
                    <p class="help">Optional. Uploaded immediately.</p>
                </section>
                <section class="card card-pad space-y-4">
                    <h2 class="font-display text-base font-semibold text-ink-900">Search & sharing</h2>
                    <LocalizedInput v-model="form.meta_title" label="Meta title" :maxlength="70" help="Defaults to the page title." :errors="fieldErrors(errors, 'meta_title')" />
                    <LocalizedTextarea v-model="form.meta_description" label="Meta description" :maxlength="300" :rows="3" :errors="fieldErrors(errors, 'meta_description')" />
                </section>
            </aside>
        </form>
    </div>
</template>
