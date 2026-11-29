<script setup>
import { computed } from 'vue'
import { initials } from '../../lib/format'

defineOptions({ inheritAttrs: false })
const props = defineProps({ src: { type: String, default: null }, name: { type: String, default: '' }, size: { type: String, default: 'h-14 w-14 text-base' } })
const letters = computed(() => initials(props.name))
</script>

<template>
    <img v-if="src" :src="src" :alt="name" loading="lazy" :class="['shrink-0 rounded-full object-cover', size]" v-bind="$attrs" />
    <span v-else :class="['inline-flex shrink-0 items-center justify-center rounded-full bg-brand-50 font-display font-semibold text-brand-text', size]" aria-hidden="true" v-bind="$attrs">{{ letters }}</span>
</template>
