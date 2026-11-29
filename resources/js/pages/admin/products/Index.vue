<script setup>
import { ref, onMounted, watch } from "vue";
import { Plus, Pencil, Trash2, Star, Search } from "lucide-vue-next";
import { useResource } from "../../../composables/useResource";
import { confirmDelete, toastSuccess, toastError, firstApiError } from "../../../lib/alert";
import Pagination from "../../../components/ui/Pagination.vue";
import EmptyState from "../../../components/ui/EmptyState.vue";
import api from "../../../lib/api";
import RichTextEditor from "../../../components/admin/RichTextEditor.vue";
import ImageUploader from "../../../components/admin/ImageUploader.vue";

const { items: products, meta, loading, fetchAll, create, updateWithFile, errors, saving, remove } =
    useResource("/api/v1/admin/products");

const search = ref("");
const category = ref("");
let searchTimeout = null;

function reload(page = 1) {
    fetchAll({ page, search: search.value || undefined, category: category.value || undefined });
}

watch([search, category], () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => reload(1), 300);
});

const showForm = ref(false);
const editingId = ref(null);
const categories = ref([]);
const emptyForm = () => ({ name: "", slug: "", product_category_id: categories.value[0]?.id || "", subcategory: "", description: "", fabrication: "", gsm_range: "", moq: "", sort_order: products.value.length + 1, is_featured: false, is_active: true });
const form = ref(emptyForm());
const imageFile = ref(null);
const existingImage = ref(null);

onMounted(async () => {
    reload();
    try { const { data } = await api.get('/api/v1/product-categories'); categories.value = data.data || []; } catch { categories.value = []; }
});

function openCreate() {
    editingId.value = null;
    form.value = emptyForm();
    imageFile.value = null;
    existingImage.value = null;
    showForm.value = true;
}

function openEdit(product) {
    editingId.value = product.id;
    form.value = {
        name: product.name,
        slug: product.slug,
        product_category_id: product.category?.id,
        subcategory: product.subcategory,
        description: product.description ?? "",
        fabrication: product.fabrication ?? "",
        gsm_range: product.gsm_range ?? "",
        moq: product.moq ?? "",
        sort_order: product.sort_order ?? 0,
        is_featured: product.is_featured,
        is_active: product.is_active,
    };
    imageFile.value = null;
    existingImage.value = product.image;
    showForm.value = true;
}

async function submit() {
    const payload = new FormData();
    Object.entries(form.value).forEach(([key, value]) => payload.append(key, value === true ? 1 : value === false ? 0 : value ?? ""));
    if (imageFile.value) payload.append("image", imageFile.value);

    try {
        if (editingId.value) {
            await updateWithFile(editingId.value, payload);
        } else {
            await create(payload);
        }
        toastSuccess(editingId.value ? "Product updated." : "Product created.");
        showForm.value = false;
        reload(meta.value?.current_page ?? 1);
    } catch (error) {
        toastError(firstApiError(error, "Couldn't save the product."));
    }
}

async function handleDelete(product) {
    const confirmed = await confirmDelete({ title: `Delete "${product.name}"?` });
    if (!confirmed) return;
    try {
        await remove(product.id);
        toastSuccess("Product deleted.");
    } catch (error) {
        toastError(firstApiError(error, "Couldn't delete this product."));
    }
}
</script>

<template>
    <div>
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-display font-semibold text-ink-900">Products</h1>
                <p class="text-sm text-gray-500 mt-0.5">Catalog shown on the public site.</p>
            </div>
            <button class="btn-primary" @click="showForm ? (showForm = false) : openCreate()">
                <Plus class="w-4 h-4" /> {{ showForm ? "Close" : "New product" }}
            </button>
        </div>

        <form v-if="showForm" class="card p-6 mb-6 grid md:grid-cols-2 gap-4" @submit.prevent="submit">
            <h2 class="md:col-span-2 font-display font-semibold text-ink-900">{{ editingId ? "Edit product" : "New product" }}</h2>

            <div>
                <label class="label">Name</label>
                <input v-model="form.name" class="input" required />
                <p v-if="errors.name" class="field-error">{{ errors.name[0] }}</p>
            </div>
            <div><label class="label">Slug <span class="font-normal text-ink-400">Optional</span></label><input v-model="form.slug" class="input" placeholder="Generated from product name" /><p v-if="errors.slug" class="field-error">{{ errors.slug[0] }}</p></div>
            <div>
                <label class="label">Category</label>
                <select v-model="form.product_category_id" class="input" required>
                    <option value="" disabled>Select a category</option>
                    <option v-for="item in categories" :key="item.id" :value="item.id">{{ item.name }}</option>
                </select>
            </div>
            <div>
                <label class="label">Subcategory</label>
                <input v-model="form.subcategory" placeholder="e.g. Activewear" class="input" required />
            </div>
            <div>
                <label class="label">Fabrication</label>
                <input v-model="form.fabrication" class="input" />
            </div>
            <div>
                <label class="label">GSM range</label>
                <input v-model="form.gsm_range" class="input" />
            </div>
            <div><label class="label">MOQ</label><input v-model="form.moq" class="input" /></div>
            <div><label class="label">Sort order</label><input v-model.number="form.sort_order" type="number" min="0" class="input" /></div>
            <label class="flex items-center gap-2 text-sm mt-6">
                <input v-model="form.is_featured" type="checkbox" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500" />
                Feature on homepage
            </label>
            <label class="flex items-center gap-2 text-sm mt-6"><input v-model="form.is_active" type="checkbox" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500" />Active</label>

            <div class="md:col-span-2">
                <label class="label">Image</label>
                <ImageUploader v-model="imageFile" :current="existingImage" label="Choose product image" />
            </div>

            <div class="md:col-span-2">
                <label class="label">Description</label>
                <RichTextEditor v-model="form.description" />
            </div>

            <button type="submit" class="btn-primary md:col-span-2" :disabled="saving">
                {{ saving ? "Saving..." : editingId ? "Save changes" : "Create product" }}
            </button>
        </form>

        <div class="flex flex-col sm:flex-row gap-3 mb-4">
            <div class="relative flex-1 max-w-sm">
                <Search class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
                <input v-model="search" type="text" placeholder="Search products..." class="input pl-9" />
            </div>
            <select v-model="category" class="input w-44">
                <option value="">All categories</option>
                <option v-for="item in categories" :key="item.id" :value="item.slug">{{ item.name }}</option>
            </select>
        </div>

        <empty-state v-if="!loading && products.length === 0" message="No products found." />

        <div v-else class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div v-for="product in products" :key="product.id" class="card-hover p-3">
                <div class="aspect-square bg-gray-100 rounded-lg mb-3 overflow-hidden relative">
                    <img v-if="product.image" :src="product.image" class="w-full h-full object-cover" />
                    <Star v-if="product.is_featured" class="absolute top-2 right-2 w-4 h-4 text-amber-400 fill-amber-400" />
                </div>
                <p class="font-medium text-sm text-ink-900 truncate">{{ product.name }}</p>
                <p class="text-xs text-gray-500 capitalize mb-2">{{ product.category?.name }} &middot; {{ product.subcategory }}</p>
                <div class="flex items-center gap-1">
                    <button class="icon-btn" title="Edit" @click="openEdit(product)"><Pencil class="w-4 h-4" /></button>
                    <button class="icon-btn hover:!text-red-600" title="Delete" @click="handleDelete(product)"><Trash2 class="w-4 h-4" /></button>
                </div>
            </div>
        </div>

        <pagination :meta="meta" @change="reload" />
    </div>
</template>
