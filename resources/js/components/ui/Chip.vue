<script setup>
defineProps({ variant: { type: String, default: 'brand' } })
</script>

<template>
    <span :class="variant === 'outline' ? 'chip-outline' : variant === 'neutral' ? 'chip-neutral' : 'chip'"><slot /></span>
</template>
