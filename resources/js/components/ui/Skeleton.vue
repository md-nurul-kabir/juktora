<script setup>
defineProps({ rows: { type: Number, default: 3 }, variant: { type: String, default: 'text' } })
</script>

<template>
  <div class="animate-pulse space-y-3" aria-hidden="true">
    <div v-for="row in rows" :key="row" class="rounded-lg bg-cream-200" :class="variant === 'card' ? 'aspect-[4/3] w-full' : 'h-4'" />
  </div>
</template>
