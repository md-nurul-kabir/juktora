<script setup>
import { Package, Newspaper, Users, Image as ImageIcon } from 'lucide-vue-next'
import { computed, ref } from 'vue'
import { sampleImageUrl } from '../../lib/sampleImages'

const props = defineProps({
  type: { type: String, default: 'product' },
  label: { type: String, default: '' },
  sample: { type: Boolean, default: false },
  seed: { type: [String, Number], default: '' },
  subject: { type: String, default: '' },
})
const failed = ref(false)
const sampleUrl = computed(() => sampleImageUrl(props.type, props.subject || props.seed || props.label))
const icon = computed(() => ({ post: Newspaper, client: Users, banner: ImageIcon })[props.type] || Package)
</script>

<template>
  <div class="relative flex h-full min-h-24 w-full items-center justify-center overflow-hidden bg-gradient-to-br from-cream-100 to-brand-50 text-brand-600" role="img" :aria-label="label || `${type} image unavailable`">
    <img v-if="sample && !failed" :src="sampleUrl" :alt="label" class="absolute inset-0 h-full w-full object-cover" loading="lazy" @error="failed = true" />
    <component v-else :is="icon" class="h-8 w-8 opacity-70" aria-hidden="true" />
  </div>
</template>
