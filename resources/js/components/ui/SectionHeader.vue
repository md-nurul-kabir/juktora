<script setup>
/** Eyebrow + H2 + lead. Left-aligned by default; `center` for one or two sections. */
defineProps({
    eyebrow: { type: String, default: '' },
    title: { type: String, required: true },
    lead: { type: String, default: '' },
    center: { type: Boolean, default: false },
    as: { type: String, default: 'h2' },
})
</script>

<template>
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between" :class="center ? 'items-center text-center md:flex-col md:items-center' : ''">
        <div class="max-w-2xl" :class="center ? 'mx-auto' : ''">
            <p v-if="eyebrow" class="eyebrow mb-3">{{ eyebrow }}</p>
            <component :is="as" class="h2 text-balance">{{ title }}</component>
            <p v-if="lead" class="lead mt-4" :class="center ? 'mx-auto' : ''">{{ lead }}</p>
        </div>
        <div v-if="$slots.default" class="shrink-0"><slot /></div>
    </div>
</template>
