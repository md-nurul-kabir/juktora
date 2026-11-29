<script setup>
import { ref, onMounted, computed } from "vue";
import { useRoute, useRouter } from "vue-router";
import { ArrowLeft } from "lucide-vue-next";
import api from "../../../lib/api";
import { useResource } from "../../../composables/useResource";
import { toastSuccess, toastError, firstApiError } from "../../../lib/alert";
import RichTextEditor from "../../../components/admin/RichTextEditor.vue";
import MultiSelect from "../../../components/admin/MultiSelect.vue";
import ImageUploader from "../../../components/admin/ImageUploader.vue";

const route = useRoute();
const router = useRouter();
const isEdit = computed(() => !!route.params.id);

const { create, updateWithFile, errors, saving } = useResource("/api/v1/admin/posts");

const form = ref({
    title: "",
    slug: "",
    excerpt: "",
    body: "",
    status: "draft",
    client_ids: [],
    category_ids: [],
    is_featured: false,
    meta_title: "",
    meta_description: "",
});

const clients = ref([]);
const categories = ref([]);
const coverImageFile = ref(null);
const existingCoverImage = ref(null);
const loadingPost = ref(false);

onMounted(async () => {
    const [clientResponse, categoryResponse] = await Promise.all([api.get('/api/v1/clients'), api.get('/api/v1/post-categories')]);
    clients.value = clientResponse.data.data;
    categories.value = categoryResponse.data.data;

    if (isEdit.value) {
        loadingPost.value = true;
        const { data: postRes } = await api.get(`/api/v1/admin/posts/${route.params.id}`);
        const post = postRes.data;
        form.value = {
            title: post.title,
            slug: post.slug,
            excerpt: post.excerpt ?? "",
            body: post.body ?? "",
            status: post.status,
            client_ids: post.clients.map((c) => c.id),
            category_ids: post.categories.map((c) => c.id),
            is_featured: post.is_featured,
            meta_title: post.meta_title || '',
            meta_description: post.meta_description || '',
        };
        existingCoverImage.value = post.cover_image;
        loadingPost.value = false;
    }
});

function buildFormData() {
    const payload = new FormData();
    for (const [key, value] of Object.entries(form.value)) {
        if (Array.isArray(value)) value.forEach((item) => payload.append(`${key}[]`, item));
        else payload.append(key, typeof value === 'boolean' ? (value ? '1' : '0') : value ?? '');
    }
    if (coverImageFile.value) payload.append('cover_image', coverImageFile.value);
    return payload;
}

async function submit() {
    try {
        if (isEdit.value) {
            await updateWithFile(route.params.id, buildFormData());
        } else {
            await create(buildFormData());
        }
        await toastSuccess(isEdit.value ? "Post updated." : "Post created.");
        router.push({ name: "admin.posts.index" });
    } catch (error) {
        toastError(firstApiError(error, "Couldn't save the post."));
    }
}
</script>

<template>
    <div class="max-w-3xl">
        <router-link :to="{ name: 'admin.posts.index' }" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-brand-700 mb-4">
            <ArrowLeft class="w-4 h-4" /> Back to posts
        </router-link>

        <h1 class="text-2xl font-display font-semibold text-ink-900 mb-6">{{ isEdit ? "Edit post" : "New post" }}</h1>

        <form class="space-y-6" @submit.prevent="submit">
            <div class="card p-6 space-y-5">
                <div>
                    <label class="label">Title</label>
                    <input v-model="form.title" type="text" class="input" required />
                    <p v-if="errors.title" class="field-error">{{ errors.title[0] }}</p>
                </div>

                <div><label class="label">Slug <span class="font-normal normal-case text-ink-400">Optional</span></label><input v-model="form.slug" class="input" placeholder="Generated from title" /></div>

                <div>
                    <label class="label">Excerpt</label>
                    <input v-model="form.excerpt" type="text" class="input" placeholder="Short teaser shown in listings" />
                </div>

                <div>
                    <label class="label">Cover image</label>
                    <ImageUploader v-model="coverImageFile" :current="existingCoverImage" label="Choose cover image" />
                </div>

                <div>
                    <label class="label">Body</label>
                    <rich-text-editor v-model="form.body" />
                    <p v-if="errors.body" class="field-error">{{ errors.body[0] }}</p>
                </div>

                <div>
                    <label class="label">Categories</label>
                    <multi-select v-model="form.category_ids" :options="categories" placeholder="Choose post categories..." />
                </div>

                <div>
                    <label class="label">Related clients</label>
                    <multi-select v-model="form.client_ids" :options="clients" placeholder="Search clients to tag..." />
                </div>

                <label class="flex items-center gap-2 text-sm"><input v-model="form.is_featured" type="checkbox" />Featured post</label>

                <div>
                    <label class="label">Status</label>
                    <select v-model="form.status" class="input w-48">
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                    </select>
                </div>
                <div><label class="label">SEO title</label><input v-model="form.meta_title" maxlength="255" class="input" /></div>
                <div><label class="label">SEO description</label><textarea v-model="form.meta_description" maxlength="300" class="input" rows="3" /></div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary" :disabled="saving">
                    {{ saving ? "Saving..." : isEdit ? "Save changes" : "Publish post" }}
                </button>
                <router-link :to="{ name: 'admin.posts.index' }" class="btn-secondary">Cancel</router-link>
            </div>
        </form>
    </div>
</template>
