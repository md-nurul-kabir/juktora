<script setup>
import { Search } from 'lucide-vue-next'

/** Search box (debounced by the parent via watch) + optional "Missing Bengali" filter + filter slot. */
defineProps({ placeholder: { type: String, default: 'Search…' }, translatable: { type: Boolean, default: true } })
const search = defineModel('search', { type: String, default: '' })
const missingBn = defineModel('missingBn', { type: Boolean, default: false })
</script>

<template>
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
        <label class="relative block sm:w-72">
            <span class="sr-only">Search</span>
            <Search class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-400" :stroke-width="1.75" aria-hidden="true" />
            <input v-model="search" type="search" class="input pl-10" :placeholder="placeholder" />
        </label>
        <slot />
        <label v-if="translatable" class="inline-flex h-11 cursor-pointer items-center gap-2 rounded-xl border border-line bg-surface px-3.5 text-sm text-ink-700">
            <input v-model="missingBn" type="checkbox" class="checkbox" />
            Missing Bengali
        </label>
    </div>
</template>
