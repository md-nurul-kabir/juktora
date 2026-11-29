<script setup>
import { ref } from 'vue'
import { ChevronDown } from 'lucide-vue-next'

/** Accessible accordion: buttons with aria-expanded/controls; ↑ ↓ Home End move between headers. */
const props = defineProps({
    items: { type: Array, default: () => [] }, // [{ id, question, answer }]
    titleKey: { type: String, default: 'question' },
    bodyKey: { type: String, default: 'answer' },
    defaultOpen: { type: [Number, null], default: 0 },
})
const uid = Math.random().toString(36).slice(2, 8)
const open = ref(props.items.length ? props.defaultOpen : null)
const buttons = ref([])

function toggle(index) {
    open.value = open.value === index ? null : index
}

function onKey(event, index) {
    const last = props.items.length - 1
    const target = { ArrowDown: index === last ? 0 : index + 1, ArrowUp: index === 0 ? last : index - 1, Home: 0, End: last }[event.key]
    if (target === undefined) return
    event.preventDefault()
    buttons.value[target]?.focus()
}
</script>

<template>
    <div class="divide-y divide-line rounded-2xl border border-line bg-surface">
        <div v-for="(item, index) in items" :key="item.id ?? index">
            <h3 class="m-0">
                <button
                    :id="`acc-${uid}-h${index}`"
                    :ref="(el) => (buttons[index] = el)"
                    type="button"
                    class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-display text-base font-semibold text-ink-900 transition-colors duration-150 hover:text-brand-text sm:px-6 sm:py-5"
                    :aria-expanded="open === index ? 'true' : 'false'"
                    :aria-controls="`acc-${uid}-p${index}`"
                    @click="toggle(index)"
                    @keydown="onKey($event, index)"
                >
                    <span>{{ item[titleKey] }}</span>
                    <ChevronDown class="h-5 w-5 shrink-0 text-ink-400 transition-transform duration-150" :class="open === index ? 'rotate-180' : ''" :stroke-width="1.75" aria-hidden="true" />
                </button>
            </h3>
            <div
                v-show="open === index"
                :id="`acc-${uid}-p${index}`"
                role="region"
                :aria-labelledby="`acc-${uid}-h${index}`"
                class="px-5 pb-5 text-ink-500 sm:px-6"
            >
                <p class="max-w-prose whitespace-pre-line">{{ item[bodyKey] }}</p>
            </div>
        </div>
    </div>
</template>
