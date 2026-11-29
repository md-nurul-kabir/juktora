<script setup>
import { ChevronDown, ChevronUp } from 'lucide-vue-next'

/**
 * Renders reorderable rows with up/down buttons. Emits `reorder` with the new id order.
 * Default slot: { item, index } — the buttons are rendered before the slot content.
 */
const props = defineProps({
    items: { type: Array, default: () => [] },
    disabled: { type: Boolean, default: false },
    label: { type: Function, default: (item) => `item ${item.id}` },
})
const emit = defineEmits(['reorder'])

function move(index, delta) {
    const target = index + delta
    if (target < 0 || target >= props.items.length) return
    const ids = props.items.map((item) => item.id)
    ;[ids[index], ids[target]] = [ids[target], ids[index]]
    emit('reorder', ids)
}

defineExpose({ move })
</script>

<template>
    <ul class="divide-y divide-line">
        <li v-for="(item, index) in items" :key="item.id" class="flex items-center gap-3 px-3 py-3 sm:px-4" data-row>
            <div class="flex shrink-0 flex-col">
                <button type="button" class="icon-btn h-7 w-8" :aria-label="`Move ${label(item)} up`" :disabled="disabled || index === 0" @click="move(index, -1)"><ChevronUp class="h-4 w-4" :stroke-width="1.75" /></button>
                <button type="button" class="icon-btn h-7 w-8" :aria-label="`Move ${label(item)} down`" :disabled="disabled || index === items.length - 1" @click="move(index, 1)"><ChevronDown class="h-4 w-4" :stroke-width="1.75" /></button>
            </div>
            <div class="min-w-0 flex-1"><slot :item="item" :index="index" /></div>
        </li>
    </ul>
</template>
