<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ArrowLeft, ExternalLink } from 'lucide-vue-next'
import api from '../../../lib/api'
import { useResource } from '../../../composables/useResource'
import { firstApiError, toastError, toastSuccess } from '../../../lib/alert'
import PageHeader from '../../../components/admin/PageHeader.vue'
import LocalizedInput from '../../../components/admin/LocalizedInput.vue'
import LocalizedTextarea from '../../../components/admin/LocalizedTextarea.vue'
import LocalizedRichText from '../../../components/admin/LocalizedRichText.vue'
import TagInput from '../../../components/admin/TagInput.vue'
import MultiSelect from '../../../components/admin/MultiSelect.vue'
import StatusToggle from '../../../components/admin/StatusToggle.vue'
import BnMissingChip from '../../../components/admin/BnMissingChip.vue'
import MultiImageUploader from '../../../components/admin/MultiImageUploader.vue'
import Skeleton from '../../../components/ui/Skeleton.vue'
import { fieldError, fieldErrors, localized } from '../../../components/admin/formData'

const route = useRoute()
const router = useRouter()
const resource = useResource('/api/v1/admin/projects')
const { saving, errors } = resource
const id = computed(() => route.params.id || null)
const loading = ref(!!id.value)
const project = ref(null)
const meta = reactive({ services: [], categories: [] })
const form = reactive({
    title: { en: '', bn: '' },
    summary: { en: '', bn: '' },
    description: { en: '', bn: '' },
    slug: '',
    project_category_id: '',
    client_name: '',
    year: '',
    link_url: '',
    tech_stack: [],
    service_ids: [],
    is_featured: false,
    is_active: true,
})
const gallery = reactive({ images: [], cover_image_id: null })

function fill(data) {
    project.value = data
    Object.assign(form, {
        title: localized(data.title),
        summary: localized(data.summary),
        description: localized(data.description),
        slug: data.slug || '',
        project_category_id: data.project_category_id || '',
        client_name: data.client_name || '',
        year: data.year || '',
        link_url: data.link_url || '',
        tech_stack: [...(data.tech_stack || [])],
        service_ids: [...(data.service_ids || [])],
        is_featured: !!data.is_featured,
        is_active: !!data.is_active,
    })
    gallery.images = data.images || []
    gallery.cover_image_id = data.cover_image_id
}

onMounted(async () => {
    try {
        const { data } = await api.get('/api/v1/admin/meta')
        meta.services = data.data.services
        meta.categories = data.data.project_categories
    } catch (error) {
        toastError(firstApiError(error, 'Could not load services and categories.'))
    }
    if (id.value) {
        try {
            fill(await resource.find(id.value))
        } catch (error) {
            toastError(firstApiError(error, 'Project not found.'))
            router.replace({ name: 'admin.projects' })
        } finally {
            loading.value = false
        }
    }
})

function payload() {
    return {
        ...form,
        slug: form.slug || null,
        project_category_id: form.project_category_id || null,
        client_name: form.client_name || null,
        year: form.year ? Number(form.year) : null,
        link_url: form.link_url || null,
    }
}

async function save() {
    try {
        if (id.value) {
            fill(await resource.update(id.value, payload()))
            toastSuccess('Project saved.')
        } else {
            const created = await resource.create(payload())
            toastSuccess('Project created — now add images.')
            router.replace({ name: 'admin.projects.edit', params: { id: created.id } })
            fill(created)
        }
    } catch (error) {
        toastError(firstApiError(error))
    }
}

function onGallery(update) {
    gallery.images = update.images
    gallery.cover_image_id = update.cover_image_id
}
</script>

<template>
    <div>
        <PageHeader :title="id ? 'Edit project' : 'New project'" :subtitle="id ? project?.title?.en : 'Save the project first, then add images.'">
            <template #before>
                <RouterLink :to="{ name: 'admin.projects' }" class="mb-2 inline-flex items-center gap-1.5 text-sm text-ink-500 hover:text-ink-900"><ArrowLeft class="h-4 w-4" :stroke-width="1.75" />Projects</RouterLink>
            </template>
            <BnMissingChip v-if="project" :fields="project.bn_missing" />
            <a v-if="project?.is_active" :href="`/work/${project.slug}`" target="_blank" rel="noopener" class="btn-secondary"><ExternalLink class="h-4 w-4" :stroke-width="1.75" />View</a>
            <button type="submit" form="project-form" class="btn-primary" :disabled="saving || loading">{{ saving ? 'Saving…' : id ? 'Save changes' : 'Create project' }}</button>
        </PageHeader>

        <div v-if="loading" class="grid gap-6 lg:grid-cols-3"><Skeleton class="h-96 lg:col-span-2" /><Skeleton class="h-64" /></div>
        <form v-else id="project-form" class="grid items-start gap-6 lg:grid-cols-3" novalidate @submit.prevent="save">
            <div class="space-y-6 lg:col-span-2">
                <section class="card card-pad space-y-5">
                    <LocalizedInput v-model="form.title" label="Title" required :maxlength="150" :errors="fieldErrors(errors, 'title')" />
                    <LocalizedTextarea v-model="form.summary" label="Summary" :maxlength="300" :rows="2" help="One line for cards and social previews." :errors="fieldErrors(errors, 'summary')" />
                    <LocalizedRichText v-model="form.description" label="Description" :errors="fieldErrors(errors, 'description')" />
                </section>

                <section class="card card-pad">
                    <h2 class="mb-1 font-display text-lg font-semibold text-ink-900">Images</h2>
                    <p class="mb-4 text-sm text-ink-500">Up to 12 images. Each file is uploaded on its own, so large batches are fine.</p>
                    <MultiImageUploader v-if="id" :project-id="id" :images="gallery.images" :cover-image-id="gallery.cover_image_id" @update="onGallery" />
                    <p v-else class="rounded-xl bg-bg p-4 text-sm text-ink-500">Create the project to start adding images.</p>
                </section>
            </div>

            <aside class="space-y-6">
                <section class="card card-pad space-y-4">
                    <div class="flex items-center justify-between"><span class="text-sm font-medium text-ink-900">Active</span><StatusToggle v-model="form.is_active" label="Active" /></div>
                    <div class="flex items-center justify-between"><span class="text-sm font-medium text-ink-900">Featured on home</span><StatusToggle v-model="form.is_featured" label="Featured on home" /></div>
                </section>
                <section class="card card-pad space-y-4">
                    <div>
                        <label for="p-category" class="label">Category</label>
                        <select id="p-category" v-model="form.project_category_id" class="input">
                            <option value="">Uncategorised</option>
                            <option v-for="c in meta.categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label for="p-services" class="label">Services used</label>
                        <MultiSelect id="p-services" v-model="form.service_ids" :options="meta.services" placeholder="Search services…" empty-text="Add services first." />
                    </div>
                    <div>
                        <label for="p-tech" class="label">Tech stack</label>
                        <TagInput id="p-tech" v-model="form.tech_stack" :max="12" :maxlength="40" placeholder="e.g. Laravel, Vue" />
                        <p v-if="fieldError(errors, 'tech_stack')" class="field-error">{{ fieldError(errors, 'tech_stack') }}</p>
                    </div>
                    <div>
                        <label for="p-client" class="label">Client name</label>
                        <input id="p-client" v-model="form.client_name" class="input" maxlength="150" />
                    </div>
                    <div>
                        <label for="p-year" class="label">Year</label>
                        <input id="p-year" v-model="form.year" type="number" min="1990" class="input" :class="fieldError(errors, 'year') ? 'input-error' : ''" />
                        <p v-if="fieldError(errors, 'year')" class="field-error">{{ fieldError(errors, 'year') }}</p>
                    </div>
                    <div>
                        <label for="p-link" class="label">Live site link</label>
                        <input id="p-link" v-model="form.link_url" type="url" class="input" :class="fieldError(errors, 'link_url') ? 'input-error' : ''" placeholder="https://" maxlength="500" />
                        <p v-if="fieldError(errors, 'link_url')" class="field-error">{{ fieldError(errors, 'link_url') }}</p>
                    </div>
                    <div>
                        <label for="p-slug" class="label">Slug</label>
                        <input id="p-slug" v-model="form.slug" class="input" maxlength="160" placeholder="generated from the title" />
                        <p v-if="fieldError(errors, 'slug')" class="field-error">{{ fieldError(errors, 'slug') }}</p>
                    </div>
                </section>
            </aside>
        </form>
    </div>
</template>
