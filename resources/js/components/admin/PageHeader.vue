<script setup>
defineProps({ title: { type: String, required: true }, subtitle: { type: String, default: '' } })
</script>

<template>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <slot name="before" />
            <h1 class="font-display text-2xl font-semibold text-ink-900">{{ title }}</h1>
            <p v-if="subtitle" class="mt-1 text-[15px] text-ink-500">{{ subtitle }}</p>
        </div>
        <div v-if="$slots.default" class="flex flex-wrap items-center gap-2"><slot /></div>
    </div>
</template>
