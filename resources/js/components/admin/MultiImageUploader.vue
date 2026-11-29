<script setup>
import { computed, onBeforeUnmount, reactive, ref, watch } from 'vue'
import { ArrowLeft, ArrowRight, Check, ImagePlus, Pencil, RotateCcw, Star, Trash2, X } from 'lucide-vue-next'
import api from '../../lib/api'
import { confirmDelete, firstApiError, toastError, toastSuccess } from '../../lib/alert'
import LocalizedInput from './LocalizedInput.vue'
import { localized } from './formData'

/**
 * Project gallery manager. Files are validated client-side, then uploaded
 * SEQUENTIALLY — one request per file — so post_max_size / max_file_uploads never
 * block a batch. Each file shows progress and can be retried.
 */
const props = defineProps({
    projectId: { type: [Number, String], required: true },
    images: { type: Array, default: () => [] },
    coverImageId: { type: [Number, null], default: null },
    max: { type: Number, default: 12 },
    maxSize: { type: Number, default: 5 }, // MB
})
const emit = defineEmits(['update'])
const TYPES = ['image/jpeg', 'image/png', 'image/webp']
const queue = ref([])
const rejected = ref([])
const running = ref(false)
const busy = ref(false)
const editing = ref(null)
const draft = reactive({ alt: { en: '', bn: '' }, caption: { en: '', bn: '' } })
// Local copy so consecutive uploads never lose an image while props catch up.
const known = ref([...props.images])
watch(() => props.images, (images) => (known.value = [...images]))
const base = computed(() => `/api/v1/admin/projects/${props.projectId}/images`)
const pending = computed(() => queue.value.filter((item) => item.status !== 'done').length)
const remaining = computed(() => Math.max(0, props.max - known.value.length - queue.value.filter((i) => i.status === 'queued' || i.status === 'uploading').length))

function addFiles(fileList) {
    rejected.value = []
    for (const file of [...(fileList || [])]) {
        if (!TYPES.includes(file.type)) {
            rejected.value.push(`${file.name}: only JPG, PNG or WebP images are allowed.`)
        } else if (file.size > props.maxSize * 1024 * 1024) {
            rejected.value.push(`${file.name}: larger than ${props.maxSize} MB.`)
        } else if (remaining.value <= 0) {
            rejected.value.push(`${file.name}: a project can have at most ${props.max} images.`)
        } else {
            queue.value.push({ key: `${Date.now()}-${Math.random()}`, file, name: file.name, preview: URL.createObjectURL(file), status: 'queued', progress: 0, error: '' })
        }
    }
    processQueue()
}

function onPick(event) {
    addFiles(event.target.files)
    event.target.value = ''
}

function onDrop(event) {
    addFiles(event.dataTransfer?.files)
}

async function processQueue() {
    if (running.value) return
    running.value = true
    try {
        let item
        while ((item = queue.value.find((i) => i.status === 'queued'))) {
            await uploadOne(item)
        }
    } finally {
        running.value = false
    }
    if (queue.value.length && queue.value.every((i) => i.status === 'done')) {
        toastSuccess(`${queue.value.length} image${queue.value.length === 1 ? '' : 's'} uploaded.`)
        clearDone()
    }
}

async function uploadOne(item) {
    item.status = 'uploading'
    item.progress = 0
    item.error = ''
    const body = new FormData()
    body.append('image', item.file)
    try {
        const { data } = await api.post(base.value, body, {
            onUploadProgress: (e) => {
                if (e.total) item.progress = Math.round((e.loaded / e.total) * 100)
            },
        })
        item.progress = 100
        item.status = 'done'
        known.value = [...known.value, data.data.image]
        emit('update', { images: known.value, cover_image_id: data.data.cover_image_id })
    } catch (error) {
        item.status = 'error'
        item.error = firstApiError(error, 'Upload failed.')
    }
}

function retry(item) {
    item.status = 'queued'
    processQueue()
}

function discard(item) {
    URL.revokeObjectURL(item.preview)
    queue.value = queue.value.filter((i) => i !== item)
}

function clearDone() {
    queue.value.filter((i) => i.status === 'done').forEach((i) => URL.revokeObjectURL(i.preview))
    queue.value = queue.value.filter((i) => i.status !== 'done')
}

function applyProject(project) {
    emit('update', { images: project.images, cover_image_id: project.cover_image_id })
}

async function setCover(image) {
    busy.value = true
    try {
        const { data } = await api.post(`${base.value}/${image.id}/cover`)
        applyProject(data.data)
        toastSuccess('Cover image updated.')
    } catch (error) {
        toastError(firstApiError(error))
    } finally {
        busy.value = false
    }
}

async function move(index, delta) {
    const target = index + delta
    if (target < 0 || target >= props.images.length) return
    const ids = props.images.map((i) => i.id)
    ;[ids[index], ids[target]] = [ids[target], ids[index]]
    busy.value = true
    try {
        const { data } = await api.post(`${base.value}/reorder`, { ids })
        applyProject(data.data)
        toastSuccess('Image order saved.')
    } catch (error) {
        toastError(firstApiError(error))
    } finally {
        busy.value = false
    }
}

async function remove(image) {
    if (!(await confirmDelete({ title: 'Delete this image?', text: 'The file is removed from the server.' }))) return
    busy.value = true
    try {
        const { data } = await api.delete(`${base.value}/${image.id}`)
        applyProject(data.data)
        toastSuccess('Image deleted.')
    } catch (error) {
        toastError(firstApiError(error))
    } finally {
        busy.value = false
    }
}

function edit(image) {
    editing.value = image.id
    draft.alt = localized(image.alt)
    draft.caption = localized(image.caption)
}

async function saveMeta(image) {
    busy.value = true
    try {
        const { data } = await api.put(`${base.value}/${image.id}`, { alt: draft.alt, caption: draft.caption })
        emit('update', { images: props.images.map((i) => (i.id === image.id ? data.data : i)), cover_image_id: props.coverImageId })
        editing.value = null
        toastSuccess('Image details saved.')
    } catch (error) {
        toastError(firstApiError(error))
    } finally {
        busy.value = false
    }
}

onBeforeUnmount(() => queue.value.forEach((i) => URL.revokeObjectURL(i.preview)))
defineExpose({ addFiles, queue, processQueue })
</script>

<template>
    <div class="space-y-4">
        <label class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-line bg-bg px-6 py-8 text-center transition-colors duration-150 hover:border-brand-300" :class="remaining <= 0 ? 'pointer-events-none opacity-60' : ''" @dragover.prevent @drop.prevent="onDrop">
            <span class="icon-tile"><ImagePlus class="h-5 w-5" :stroke-width="1.75" aria-hidden="true" /></span>
            <span class="font-semibold text-ink-900">Add images</span>
            <span class="text-sm text-ink-500">JPG, PNG or WebP · up to {{ maxSize }} MB each · {{ images.length }}/{{ max }} used. Drop files here or click to choose.</span>
            <input type="file" class="sr-only" multiple accept="image/jpeg,image/png,image/webp" :disabled="remaining <= 0" data-picker @change="onPick" />
        </label>

        <ul v-if="rejected.length" class="space-y-1 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700" role="alert" data-rejected>
            <li v-for="message in rejected" :key="message">{{ message }}</li>
        </ul>

        <ul v-if="queue.length" class="space-y-2" aria-label="Upload queue">
            <li v-for="item in queue" :key="item.key" class="flex items-center gap-3 rounded-xl border border-line bg-surface p-2.5" :data-status="item.status">
                <img :src="item.preview" alt="" class="h-12 w-16 shrink-0 rounded-lg object-cover" />
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-ink-900">{{ item.name }}</p>
                    <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-surface-alt" role="progressbar" :aria-valuenow="item.progress" aria-valuemin="0" aria-valuemax="100" :aria-label="`Upload progress for ${item.name}`">
                        <div class="h-full rounded-full transition-all duration-150" :class="item.status === 'error' ? 'bg-red-500' : 'bg-brand-600'" :style="{ width: `${item.status === 'error' ? 100 : item.progress}%` }" />
                    </div>
                    <p v-if="item.error" class="mt-1 text-xs text-red-600">{{ item.error }}</p>
                    <p v-else class="mt-1 text-xs text-ink-500">{{ item.status === 'queued' ? 'Waiting…' : item.status === 'uploading' ? `Uploading ${item.progress}%` : 'Uploaded' }}</p>
                </div>
                <button v-if="item.status === 'error'" type="button" class="btn-secondary btn-sm" data-retry @click="retry(item)"><RotateCcw class="h-4 w-4" :stroke-width="1.75" />Retry</button>
                <button v-if="item.status === 'error' || item.status === 'queued'" type="button" class="icon-btn" aria-label="Discard" @click="discard(item)"><X class="h-4 w-4" :stroke-width="1.75" /></button>
                <Check v-if="item.status === 'done'" class="h-5 w-5 text-green-600" :stroke-width="2" aria-hidden="true" />
            </li>
        </ul>

        <p v-if="!images.length && !queue.length" class="text-sm text-ink-500">No images yet. The first uploaded image becomes the cover.</p>

        <ul v-if="images.length" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3" aria-label="Project images">
            <li v-for="(image, index) in images" :key="image.id" class="overflow-hidden rounded-2xl border bg-surface" :class="image.id === coverImageId ? 'border-brand-300 ring-2 ring-brand-500/20' : 'border-line'" data-image>
                <div class="relative aspect-[16/10] bg-surface-alt">
                    <img :src="image.thumb_url || image.url" :alt="image.alt?.en || ''" class="h-full w-full object-cover" loading="lazy" />
                    <span v-if="image.id === coverImageId" class="absolute left-2 top-2 badge-brand bg-surface">Cover</span>
                </div>
                <div class="flex items-center justify-between gap-1 px-2 py-2">
                    <div class="flex gap-0.5">
                        <button type="button" class="icon-btn h-9 w-9" aria-label="Move left" :disabled="busy || index === 0" @click="move(index, -1)"><ArrowLeft class="h-4 w-4" :stroke-width="1.75" /></button>
                        <button type="button" class="icon-btn h-9 w-9" aria-label="Move right" :disabled="busy || index === images.length - 1" @click="move(index, 1)"><ArrowRight class="h-4 w-4" :stroke-width="1.75" /></button>
                    </div>
                    <div class="flex gap-0.5">
                        <button type="button" class="icon-btn h-9 w-9" :aria-label="image.id === coverImageId ? 'Current cover' : 'Set as cover'" :title="image.id === coverImageId ? 'Current cover' : 'Set as cover'" :disabled="busy || image.id === coverImageId" data-cover @click="setCover(image)">
                            <Star class="h-4 w-4" :class="image.id === coverImageId ? 'fill-current text-brand-text' : ''" :stroke-width="1.75" />
                        </button>
                        <button type="button" class="icon-btn h-9 w-9" aria-label="Edit alt text and caption" @click="editing === image.id ? (editing = null) : edit(image)"><Pencil class="h-4 w-4" :stroke-width="1.75" /></button>
                        <button type="button" class="icon-btn h-9 w-9 hover:text-red-600" aria-label="Delete image" :disabled="busy" data-delete @click="remove(image)"><Trash2 class="h-4 w-4" :stroke-width="1.75" /></button>
                    </div>
                </div>
                <div v-if="editing === image.id" class="space-y-3 border-t border-line p-3">
                    <LocalizedInput v-model="draft.alt" label="Alt text" :maxlength="200" />
                    <LocalizedInput v-model="draft.caption" label="Caption" :maxlength="300" />
                    <div class="flex justify-end gap-2">
                        <button type="button" class="btn-ghost btn-sm" @click="editing = null">Cancel</button>
                        <button type="button" class="btn-primary btn-sm" :disabled="busy" @click="saveMeta(image)">Save</button>
                    </div>
                </div>
            </li>
        </ul>
        <p v-if="pending" class="sr-only" aria-live="polite">{{ pending }} upload(s) in progress</p>
    </div>
</template>
