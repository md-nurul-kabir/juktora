<script setup>
import { RouterLink } from 'vue-router'
import { ChevronRight } from 'lucide-vue-next'
import { computed } from 'vue'
const props = defineProps({ title: { type: String, required: true }, highlight: { type: String, default: '' }, to: { type: [String, Object], default: '' }, subtitle: { type: String, default: '' } })
const chunks = computed(() => {
  if (!props.highlight) return [{ text: props.title, highlighted: false }]
  const index = props.title.toLowerCase().indexOf(props.highlight.toLowerCase())
  if (index < 0) return [{ text: props.title, highlighted: false }, { text: ` ${props.highlight}`, highlighted: true }]
  return [
    { text: props.title.slice(0, index), highlighted: false },
    { text: props.title.slice(index, index + props.highlight.length), highlighted: true },
    { text: props.title.slice(index + props.highlight.length), highlighted: false },
  ]
})
</script>

<template>
  <div class="relative mb-7 border-b border-cream-200 pb-4">
    <div class="flex items-start justify-between gap-4">
      <div>
        <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900"><template v-for="(part, index) in chunks" :key="index"><span :class="part.highlighted ? 'text-brand-600' : ''">{{ part.text }}</span></template></h2>
        <p v-if="subtitle" class="mt-1 text-sm text-ink-500">{{ subtitle }}</p>
      </div>
      <RouterLink v-if="to" :to="to" class="rounded-bl-xl bg-brand-600 p-2 text-white transition hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600" aria-label="View all"><ChevronRight class="h-5 w-5" /></RouterLink>
    </div>
    <div class="absolute -bottom-px left-0 h-0.5 w-20 bg-brand-600" />
  </div>
</template>
