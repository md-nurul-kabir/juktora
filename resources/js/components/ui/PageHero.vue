<script setup>
/** Inner-page hero: breadcrumb slot, eyebrow, H1, lead. */
defineProps({ eyebrow: { type: String, default: '' }, title: { type: String, default: '' }, lead: { type: String, default: '' } })
</script>

<template>
    <section class="border-b border-line">
        <div class="container-site pb-12 pt-10 sm:pt-14 lg:pb-16">
            <slot name="breadcrumb" />
            <p v-if="eyebrow" class="eyebrow mb-3" :class="$slots.breadcrumb ? 'mt-6' : ''">{{ eyebrow }}</p>
            <h1 class="h1 max-w-4xl text-balance">{{ title }}</h1>
            <p v-if="lead" class="lead mt-5">{{ lead }}</p>
            <div v-if="$slots.default" class="mt-8"><slot /></div>
        </div>
    </section>
</template>
