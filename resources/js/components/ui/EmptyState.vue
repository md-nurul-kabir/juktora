<script setup>
defineProps({ message: { type: String, default: "Nothing here yet." } });
</script>

<template>
    <div class="text-center py-16 text-gray-400 text-sm">{{ message }}</div>
</template>
