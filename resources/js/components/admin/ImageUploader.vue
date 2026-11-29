<script setup>
import { ref, watch, onBeforeUnmount } from 'vue'
import { ImagePlus, X } from 'lucide-vue-next'
import ImagePlaceholder from '../ui/ImagePlaceholder.vue'

const props = defineProps({ modelValue: { type: Object, default: null }, current: { type: String, default: '' }, accept: { type: String, default: 'image/jpeg,image/png,image/webp' }, maxSize: { type: Number, default: 4 }, label: { type: String, default: 'Choose image' } })
const emit = defineEmits(['update:modelValue', 'remove'])
const preview = ref('')
const error = ref('')
let objectUrl
watch(() => props.modelValue, (file) => {
  if (objectUrl) URL.revokeObjectURL(objectUrl)
  objectUrl = file ? URL.createObjectURL(file) : ''
  preview.value = objectUrl
}, { immediate: true })
onBeforeUnmount(() => objectUrl && URL.revokeObjectURL(objectUrl))
function choose(event) {
  const file = event.target.files?.[0]
  error.value = ''
  if (!file) return
  if (file.size > props.maxSize * 1024 * 1024) { error.value = `Choose an image smaller than ${props.maxSize} MB.`; event.target.value = ''; return }
  emit('update:modelValue', file)
}
function clear() { emit('update:modelValue', null); emit('remove'); preview.value = ''; if (objectUrl) URL.revokeObjectURL(objectUrl); objectUrl = '' }
</script>

<template>
  <div>
    <div class="flex items-center gap-4">
      <div class="h-24 w-28 overflow-hidden rounded-xl border border-cream-200 bg-cream-100">
        <img v-if="preview || current" :src="preview || current" :alt="label" class="h-full w-full object-cover" />
        <ImagePlaceholder v-else type="banner" :label="`${label} preview`" />
      </div>
      <div class="flex flex-wrap gap-2">
        <label class="btn-secondary btn-sm cursor-pointer"><ImagePlus class="h-4 w-4" />{{ label }}<input type="file" class="sr-only" :accept="accept" @change="choose" /></label>
        <button v-if="preview" type="button" class="btn-ghost btn-sm" @click="clear"><X class="h-4 w-4" />Remove new image</button>
      </div>
    </div>
    <p class="mt-1 text-xs text-ink-500">JPG, PNG, or WebP up to {{ maxSize }} MB.</p>
    <p v-if="error" role="alert" class="field-error">{{ error }}</p>
  </div>
</template>
