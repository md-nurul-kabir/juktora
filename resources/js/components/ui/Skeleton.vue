<script setup>
defineProps({ class: { type: String, default: 'h-4 w-full' } })
</script>

<template>
    <div :class="['animate-pulse rounded-xl bg-surface-alt', $props.class]" aria-hidden="true" />
</template>
