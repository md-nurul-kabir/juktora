<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue'
import { ImagePlus, Trash2, Undo2 } from 'lucide-vue-next'
import ImagePlaceholder from '../ui/ImagePlaceholder.vue'

/**
 * Single image picker with preview and client-side validation (type + size).
 * v-model: the chosen File (or null). `current` is the stored image URL; emits `remove`
 * when the user asks to delete the current image.
 */
const props = defineProps({
    modelValue: { type: Object, default: null },
    current: { type: String, default: '' },
    accept: { type: String, default: 'image/jpeg,image/png,image/webp' },
    maxSize: { type: Number, default: 5 }, // MB
    label: { type: String, default: 'Choose image' },
    removable: { type: Boolean, default: true },
    aspect: { type: String, default: 'aspect-[4/3]' },
    contain: { type: Boolean, default: false },
    id: { type: String, default: undefined },
})
const emit = defineEmits(['update:modelValue', 'remove'])
const preview = ref('')
const error = ref('')
let objectUrl = ''

const acceptedTypes = computed(() => props.accept.split(',').map((t) => t.trim()))
const hint = computed(() => {
    const names = acceptedTypes.value.map((t) => ({ 'image/jpeg': 'JPG', 'image/png': 'PNG', 'image/webp': 'WebP', 'image/svg+xml': 'SVG', 'image/x-icon': 'ICO', 'image/vnd.microsoft.icon': '' })[t]).filter(Boolean)
    return `${[...new Set(names)].join(', ')} up to ${props.maxSize} MB`
})

watch(() => props.modelValue, (file) => {
    if (objectUrl) URL.revokeObjectURL(objectUrl)
    objectUrl = file ? URL.createObjectURL(file) : ''
    preview.value = objectUrl
}, { immediate: true })
onBeforeUnmount(() => objectUrl && URL.revokeObjectURL(objectUrl))

function choose(event) {
    const file = event.target.files?.[0]
    event.target.value = ''
    error.value = ''
    if (!file) return
    const icoOk = acceptedTypes.value.includes('image/x-icon') && /\.ico$/i.test(file.name)
    if (!acceptedTypes.value.includes(file.type) && !icoOk) {
        error.value = `This file type is not supported. Use ${hint.value.split(' up to')[0]}.`
        return
    }
    if (file.size > props.maxSize * 1024 * 1024) {
        error.value = `Choose an image smaller than ${props.maxSize} MB.`
        return
    }
    emit('update:modelValue', file)
}
</script>

<template>
    <div>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
            <div class="w-40 shrink-0 overflow-hidden rounded-xl border border-line bg-surface-alt" :class="aspect">
                <img v-if="preview || current" :src="preview || current" alt="" class="h-full w-full" :class="contain ? 'object-contain p-2' : 'object-cover'" />
                <ImagePlaceholder v-else :label="`${label} preview`" />
            </div>
            <div class="space-y-2">
                <div class="flex flex-wrap gap-2">
                    <label class="btn-secondary btn-sm cursor-pointer focus-within:ring-2 focus-within:ring-brand-500/40">
                        <ImagePlus class="h-4 w-4" :stroke-width="1.75" aria-hidden="true" />{{ label }}
                        <input :id="id" type="file" class="sr-only" :accept="accept" @change="choose" />
                    </label>
                    <button v-if="preview" type="button" class="btn-ghost btn-sm" @click="emit('update:modelValue', null)"><Undo2 class="h-4 w-4" :stroke-width="1.75" />Undo</button>
                    <button v-else-if="current && removable" type="button" class="btn-ghost btn-sm text-red-600" @click="emit('remove')"><Trash2 class="h-4 w-4" :stroke-width="1.75" />Remove</button>
                </div>
                <p class="help mt-0">{{ hint }}</p>
                <p v-if="error" role="alert" class="field-error mt-0">{{ error }}</p>
            </div>
        </div>
    </div>
</template>
