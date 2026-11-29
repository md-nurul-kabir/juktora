<script setup>
import { Inbox } from 'lucide-vue-next'

defineProps({ title: { type: String, default: '' }, text: { type: String, default: '' }, icon: { type: [Object, Function], default: () => Inbox } })
</script>

<template>
    <div class="card flex flex-col items-center px-6 py-14 text-center">
        <span class="icon-tile mb-4"><component :is="icon" class="h-5 w-5" :stroke-width="1.75" aria-hidden="true" /></span>
        <p v-if="title" class="h3">{{ title }}</p>
        <p v-if="text" class="mt-2 max-w-md text-ink-500">{{ text }}</p>
        <div v-if="$slots.default" class="mt-6"><slot /></div>
    </div>
</template>
