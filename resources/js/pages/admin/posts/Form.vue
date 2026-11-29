<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ArrowLeft } from 'lucide-vue-next'
import { useResource } from '../../../composables/useResource'
import { firstApiError, toastError, toastSuccess } from '../../../lib/alert'
import PageHeader from '../../../components/admin/PageHeader.vue'
import LocalizedInput from '../../../components/admin/LocalizedInput.vue'
import LocalizedTextarea from '../../../components/admin/LocalizedTextarea.vue'
import LocalizedRichText from '../../../components/admin/LocalizedRichText.vue'
import ImageUploader from '../../../components/admin/ImageUploader.vue'
import StatusToggle from '../../../components/admin/StatusToggle.vue'
import Skeleton from '../../../components/ui/Skeleton.vue'
import { fieldError, fieldErrors, localized, toFormData } from '../../../components/admin/formData'

const route = useRoute()
const router = useRouter()
const resource = useResource('/api/v1/admin/posts')
const { saving, errors } = resource
const id = computed(() => route.params.id || null)
const loading = ref(!!id.value)
const post = ref(null)
const cover = ref(null)
const removeCover = ref(false)
const form = reactive({ title: { en: '', bn: '' }, excerpt: { en: '', bn: '' }, body: { en: '', bn: '' }, meta_title: { en: '', bn: '' }, meta_description: { en: '', bn: '' }, slug: '', status: 'draft', is_featured: false })

function fill(data) {
    post.value = data
    Object.assign(form, {
        title: localized(data.title), excerpt: localized(data.excerpt), body: localized(data.body),
        meta_title: localized(data.meta_title), meta_description: localized(data.meta_description),
        slug: data.slug || '', status: data.status, is_featured: !!data.is_featured,
    })
    cover.value = null
    removeCover.value = false
}

onMounted(async () => {
    if (!id.value) return
    try {
        fill(await resource.find(id.value))
    } catch (error) {
        toastError(firstApiError(error, 'Post not found.'))
        router.replace({ name: 'admin.posts' })
    } finally {
        loading.value = false
    }
})

async function save() {
    const body = toFormData({ ...form, slug: form.slug || null, ...(cover.value ? { cover_image: cover.value } : {}), ...(removeCover.value ? { remove_cover_image: true } : {}) })
    try {
        if (id.value) {
            fill(await resource.updateWithFile(id.value, body))
            toastSuccess('Post saved.')
        } else {
            const created = await resource.create(body)
            toastSuccess('Post created.')
            router.replace({ name: 'admin.posts.edit', params: { id: created.id } })
        }
    } catch (error) {
        toastError(firstApiError(error))
    }
}
</script>

<template>
    <div>
        <PageHeader :title="id ? 'Edit post' : 'New post'">
            <template #before>
                <RouterLink :to="{ name: 'admin.posts' }" class="mb-2 inline-flex items-center gap-1.5 text-sm text-ink-500 hover:text-ink-900"><ArrowLeft class="h-4 w-4" :stroke-width="1.75" />Insights</RouterLink>
            </template>
            <button type="submit" form="post-form" class="btn-primary" :disabled="saving || loading">{{ saving ? 'Saving…' : 'Save post' }}</button>
        </PageHeader>
        <div v-if="loading" class="space-y-4"><Skeleton class="h-96" /></div>
        <form v-else id="post-form" class="grid items-start gap-6 lg:grid-cols-3" novalidate @submit.prevent="save">
            <section class="card card-pad space-y-5 lg:col-span-2">
                <LocalizedInput v-model="form.title" label="Title" required :maxlength="200" :errors="fieldErrors(errors, 'title')" />
                <LocalizedTextarea v-model="form.excerpt" label="Excerpt" :maxlength="500" :rows="2" :errors="fieldErrors(errors, 'excerpt')" />
                <LocalizedRichText v-model="form.body" label="Body" required :errors="fieldErrors(errors, 'body')" />
            </section>
            <aside class="space-y-6">
                <section class="card card-pad space-y-4">
                    <div>
                        <label for="post-status" class="label">Status</label>
                        <select id="post-status" v-model="form.status" class="input"><option value="draft">Draft</option><option value="published">Published</option></select>
                    </div>
                    <div class="flex items-center justify-between"><span class="text-sm font-medium text-ink-900">Featured</span><StatusToggle v-model="form.is_featured" label="Featured" /></div>
                    <div><label for="post-slug" class="label">Slug</label><input id="post-slug" v-model="form.slug" class="input" maxlength="200" /><p v-if="fieldError(errors, 'slug')" class="field-error">{{ fieldError(errors, 'slug') }}</p></div>
                </section>
                <section class="card card-pad">
                    <p class="label">Cover image</p>
                    <ImageUploader v-model="cover" :current="removeCover ? '' : post?.cover_image || ''" @remove="removeCover = true" />
                    <p v-if="fieldError(errors, 'cover_image')" class="field-error">{{ fieldError(errors, 'cover_image') }}</p>
                </section>
                <section class="card card-pad space-y-4">
                    <LocalizedInput v-model="form.meta_title" label="Meta title" :maxlength="70" :errors="fieldErrors(errors, 'meta_title')" />
                    <LocalizedTextarea v-model="form.meta_description" label="Meta description" :maxlength="300" :rows="3" :errors="fieldErrors(errors, 'meta_description')" />
                </section>
            </aside>
        </form>
    </div>
</template>
