<script setup>
import { computed } from 'vue'
import { ChevronLeft, ChevronRight } from 'lucide-vue-next'

/** Works with ApiResponse::paginated meta: { current_page, last_page, per_page, total }. */
const props = defineProps({
    meta: { type: Object, default: null },
    label: { type: String, default: 'Pagination' },
    previousLabel: { type: String, default: 'Previous' },
    nextLabel: { type: String, default: 'Next' },
    pageLabel: { type: Function, default: (n) => `Page ${n}` },
})
const emit = defineEmits(['change'])

const pages = computed(() => {
    const last = props.meta?.last_page || 1
    const current = props.meta?.current_page || 1
    const set = new Set([1, last, current - 1, current, current + 1].filter((n) => n >= 1 && n <= last))
    const sorted = [...set].sort((a, b) => a - b)
    const out = []
    sorted.forEach((n, i) => {
        if (i && n - sorted[i - 1] > 1) out.push('…')
        out.push(n)
    })
    return out
})
</script>

<template>
    <nav v-if="meta && meta.last_page > 1" :aria-label="label" class="flex items-center justify-center gap-1.5">
        <button type="button" class="icon-btn border border-line bg-surface" :disabled="meta.current_page <= 1" :aria-label="previousLabel" @click="emit('change', meta.current_page - 1)">
            <ChevronLeft class="h-4 w-4" :stroke-width="1.75" />
        </button>
        <template v-for="(p, i) in pages" :key="`${p}-${i}`">
            <span v-if="p === '…'" class="px-2 text-ink-400">…</span>
            <button
                v-else
                type="button"
                class="inline-flex h-10 min-w-10 items-center justify-center rounded-xl px-3 text-sm font-semibold tabular-nums transition-colors duration-150"
                :class="p === meta.current_page ? 'bg-brand-600 text-on-brand' : 'border border-line bg-surface text-ink-700 hover:bg-bg'"
                :aria-current="p === meta.current_page ? 'page' : undefined"
                :aria-label="pageLabel(p)"
                @click="emit('change', p)"
            >
                {{ p }}
            </button>
        </template>
        <button type="button" class="icon-btn border border-line bg-surface" :disabled="meta.current_page >= meta.last_page" :aria-label="nextLabel" @click="emit('change', meta.current_page + 1)">
            <ChevronRight class="h-4 w-4" :stroke-width="1.75" />
        </button>
    </nav>
</template>
