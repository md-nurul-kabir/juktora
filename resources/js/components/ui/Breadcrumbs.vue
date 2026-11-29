<script setup>
import { ChevronRight } from 'lucide-vue-next'
import LocalizedLink from './LocalizedLink.vue'

defineProps({ items: { type: Array, default: () => [] }, label: { type: String, default: 'Breadcrumb' } }) // [{ label, to? }]
</script>

<template>
    <nav :aria-label="label">
        <ol class="flex flex-wrap items-center gap-1.5 text-sm text-ink-500">
            <li v-for="(item, i) in items" :key="i" class="flex items-center gap-1.5">
                <ChevronRight v-if="i" class="h-3.5 w-3.5 text-ink-400" :stroke-width="1.75" aria-hidden="true" />
                <LocalizedLink v-if="item.to" :to="item.to" class="transition-colors duration-150 hover:text-brand-text">{{ item.label }}</LocalizedLink>
                <span v-else aria-current="page" class="text-ink-700">{{ item.label }}</span>
            </li>
        </ol>
    </nav>
</template>
