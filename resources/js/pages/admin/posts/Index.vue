<script setup>
import { onMounted, ref, watch } from "vue";
import { RouterLink } from "vue-router";
import { Plus, Pencil, Trash2, Eye, EyeOff, FileText, Search } from "lucide-vue-next";
import { useResource } from "../../../composables/useResource";
import { useAuthStore } from "../../../stores/auth";
import { confirmDelete, toastSuccess, toastError, firstApiError } from "../../../lib/alert";
import api from "../../../lib/api";
import Pagination from "../../../components/ui/Pagination.vue";
import EmptyState from "../../../components/ui/EmptyState.vue";

const auth = useAuthStore();
const { items: posts, meta, loading, fetchAll, remove } = useResource("/api/v1/admin/posts");

const search = ref("");
const status = ref("");
let searchTimeout = null;

function reload(page = 1) {
    fetchAll({ page, search: search.value || undefined, status: status.value || undefined });
}

watch([search, status], () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => reload(1), 300);
});

onMounted(() => reload());

async function togglePublish(post) {
    const action = post.status === "published" ? "unpublish" : "publish";
    try {
        await api.post(`/api/v1/admin/posts/${post.id}/${action}`);
        toastSuccess(action === "publish" ? "Post published." : "Post moved back to draft.");
        reload(meta.value?.current_page);
    } catch (error) {
        toastError(firstApiError(error));
    }
}

async function handleDelete(post) {
    const confirmed = await confirmDelete({
        title: `Delete "${post.title}"?`,
        text: "This post will be permanently removed.",
    });
    if (!confirmed) return;

    try {
        await remove(post.id);
        toastSuccess("Post deleted.");
    } catch (error) {
        toastError(firstApiError(error, "Couldn't delete this post."));
    }
}
</script>

<template>
    <div>
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-display font-semibold text-ink-900">Posts</h1>
                <p class="text-sm text-gray-500 mt-0.5">Announcements, news, and client stories.</p>
            </div>
            <router-link :to="{ name: 'admin.posts.create' }" class="btn-primary">
                <Plus class="w-4 h-4" /> New post
            </router-link>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 mb-4">
            <div class="relative flex-1 max-w-sm">
                <Search class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
                <input v-model="search" type="text" placeholder="Search posts..." class="input pl-9" />
            </div>
            <select v-model="status" class="input w-40">
                <option value="">All status</option>
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>
        </div>

        <empty-state v-if="!loading && posts.length === 0" message="No posts found." />

        <div v-else class="card overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-5 py-3 font-medium">Post</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Author</th>
                        <th class="px-5 py-3 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="post in posts" :key="post.id" class="hover:bg-gray-50/60 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-gray-100 overflow-hidden shrink-0 flex items-center justify-center">
                                    <img v-if="post.cover_image" :src="post.cover_image" class="w-full h-full object-cover" />
                                    <FileText v-else class="w-4 h-4 text-gray-300" />
                                </div>
                                <span class="font-medium text-ink-900">{{ post.title }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <span :class="post.status === 'published' ? 'badge-green' : 'badge-gray'">
                                {{ post.status }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-gray-500">{{ post.author?.name }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-1">
                                <button class="icon-btn" :title="post.status === 'published' ? 'Unpublish' : 'Publish'" @click="togglePublish(post)">
                                    <component :is="post.status === 'published' ? EyeOff : Eye" class="w-4 h-4" />
                                </button>
                                <router-link :to="{ name: 'admin.posts.edit', params: { id: post.id } }" class="icon-btn" title="Edit">
                                    <Pencil class="w-4 h-4" />
                                </router-link>
                                <button v-if="auth.can('posts.delete')" class="icon-btn hover:!text-red-600" title="Delete" @click="handleDelete(post)">
                                    <Trash2 class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <pagination :meta="meta" @change="reload" />
    </div>
</template>
