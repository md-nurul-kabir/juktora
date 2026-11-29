<script setup>
defineProps({ fields: { type: Array, default: () => [] } })
</script>

<template>
    <span v-if="fields.length" class="badge-warning" :title="`Missing Bengali: ${fields.join(', ')}`">Bengali missing</span>
</template>
