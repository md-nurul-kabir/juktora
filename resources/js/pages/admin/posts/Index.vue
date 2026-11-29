<script setup>
import { onMounted, ref, watch } from 'vue'
import { Eye, EyeOff, Pencil, Plus, Trash2 } from 'lucide-vue-next'
import api from '../../../lib/api'
import { useResource, showingText } from '../../../composables/useResource'
import { useAuthStore } from '../../../stores/auth'
import { useSiteStore } from '../../../stores/site'
import { confirmDelete, firstApiError, toastError, toastSuccess } from '../../../lib/alert'
import { formatDateTime } from '../../../lib/format'
import PageHeader from '../../../components/admin/PageHeader.vue'
import ListToolbar from '../../../components/admin/ListToolbar.vue'
import BnMissingChip from '../../../components/admin/BnMissingChip.vue'
import Pagination from '../../../components/ui/Pagination.vue'
import Skeleton from '../../../components/ui/Skeleton.vue'
import EmptyState from '../../../components/ui/EmptyState.vue'

const auth = useAuthStore()
const site = useSiteStore()
const resource = useResource('/api/v1/admin/posts')
const { items, meta, loading } = resource
const search = ref('')
const missingBn = ref(false)
const status = ref('')
const page = ref(1)

const load = () => resource.fetchAll({ search: search.value || undefined, missing_bn: missingBn.value ? 1 : undefined, status: status.value || undefined, page: page.value })
let timer
watch([search, missingBn, status], () => {
    clearTimeout(timer)
    timer = setTimeout(() => {
        page.value = 1
        load()
    }, 300)
})
onMounted(load)

async function togglePublish(post) {
    const action = post.status === 'published' ? 'unpublish' : 'publish'
    try {
        const { data } = await api.post(`/api/v1/admin/posts/${post.id}/${action}`)
        Object.assign(post, data.data)
        toastSuccess(action === 'publish' ? 'Post published.' : 'Post moved to drafts.')
    } catch (error) {
        toastError(firstApiError(error))
    }
}

async function destroy(post) {
    if (!(await confirmDelete({ title: `Delete “${post.title.en}”?` }))) return
    try {
        await resource.remove(post.id)
        toastSuccess('Post deleted.')
    } catch (error) {
        toastError(firstApiError(error))
    }
}
</script>

<template>
    <div>
        <PageHeader title="Insights" subtitle="Blog posts. The public Insights section is shown only when enabled in Settings → Features.">
            <RouterLink :to="{ name: 'admin.posts.create' }" class="btn-primary"><Plus class="h-4 w-4" :stroke-width="1.75" />New post</RouterLink>
        </PageHeader>
        <p v-if="!site.features.insights" class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">Insights is currently hidden on the public site.</p>
        <ListToolbar v-model:search="search" v-model:missing-bn="missingBn" placeholder="Search posts…">
            <select v-model="status" class="input sm:w-40" aria-label="Status"><option value="">All statuses</option><option value="published">Published</option><option value="draft">Draft</option></select>
        </ListToolbar>
        <div class="card overflow-hidden">
            <div v-if="loading && !items.length" class="space-y-3 p-4"><Skeleton v-for="n in 3" :key="n" class="h-12 w-full" /></div>
            <EmptyState v-else-if="!items.length" title="No posts yet" text="Write your first article." class="border-0" />
            <ul v-else class="divide-y divide-line">
                <li v-for="post in items" :key="post.id" class="flex items-center gap-3 px-4 py-3">
                    <div class="min-w-0 flex-1">
                        <RouterLink :to="{ name: 'admin.posts.edit', params: { id: post.id } }" class="block truncate font-medium text-ink-900 hover:text-brand-text">{{ post.title.en }}</RouterLink>
                        <p class="truncate text-sm text-ink-500">{{ post.author?.name }} · {{ post.published_at ? formatDateTime(post.published_at) : 'Not published' }}</p>
                    </div>
                    <BnMissingChip :fields="post.bn_missing" class="hidden md:inline-flex" />
                    <span :class="post.status === 'published' ? 'badge-success' : 'badge-neutral'">{{ post.status === 'published' ? 'Published' : 'Draft' }}</span>
                    <button v-if="auth.can('posts.publish')" type="button" class="icon-btn" :aria-label="post.status === 'published' ? 'Unpublish' : 'Publish'" @click="togglePublish(post)"><component :is="post.status === 'published' ? EyeOff : Eye" class="h-4 w-4" :stroke-width="1.75" /></button>
                    <RouterLink :to="{ name: 'admin.posts.edit', params: { id: post.id } }" class="icon-btn" :aria-label="`Edit ${post.title.en}`"><Pencil class="h-4 w-4" :stroke-width="1.75" /></RouterLink>
                    <button v-if="auth.can('posts.delete')" type="button" class="icon-btn hover:text-red-600" :aria-label="`Delete ${post.title.en}`" @click="destroy(post)"><Trash2 class="h-4 w-4" :stroke-width="1.75" /></button>
                </li>
            </ul>
        </div>
        <div class="mt-4 flex flex-col items-center justify-between gap-3 sm:flex-row">
            <p class="text-sm text-ink-500">{{ showingText(meta, items.length) }}</p>
            <Pagination :meta="meta" @change="(p) => { page = p; load() }" />
        </div>
    </div>
</template>
