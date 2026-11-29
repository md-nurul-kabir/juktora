<script setup>
defineProps({ status: { type: String, default: 'new' } })
const classes = { new: 'badge-brand', contacted: 'badge-warning', closed: 'badge-neutral' }
const labels = { new: 'New', contacted: 'Contacted', closed: 'Closed' }
</script>

<template>
    <span :class="classes[status] || 'badge-neutral'">{{ labels[status] || status }}</span>
</template>
