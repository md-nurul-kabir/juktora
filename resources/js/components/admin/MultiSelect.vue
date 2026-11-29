<script setup>
import { computed, ref } from 'vue'
import { ChevronDown, Search, X } from 'lucide-vue-next'

/** Searchable multi-select. options: [{ id, name }], v-model: array of ids. */
const props = defineProps({
    modelValue: { type: Array, default: () => [] },
    options: { type: Array, default: () => [] },
    placeholder: { type: String, default: 'Search…' },
    emptyText: { type: String, default: 'No options available.' },
    id: { type: String, default: undefined },
})
const emit = defineEmits(['update:modelValue'])
const open = ref(false)
const query = ref('')
const input = ref(null)

const selected = computed(() => props.options.filter((o) => props.modelValue.includes(o.id)))
const filtered = computed(() => props.options.filter((o) => !props.modelValue.includes(o.id) && o.name.toLowerCase().includes(query.value.toLowerCase())))

function add(id) {
    emit('update:modelValue', [...props.modelValue, id])
    query.value = ''
}
function remove(id) {
    emit('update:modelValue', props.modelValue.filter((v) => v !== id))
}
function closeSoon() {
    setTimeout(() => (open.value = false), 150)
}
</script>

<template>
    <div class="relative">
        <div class="input flex cursor-text flex-wrap items-center gap-1.5 py-1.5" @click="open = true; input?.focus()">
            <span v-for="item in selected" :key="item.id" class="chip pr-1">
                {{ item.name }}
                <button type="button" class="rounded-full p-0.5 hover:bg-brand-100" :aria-label="`Remove ${item.name}`" @click.stop="remove(item.id)"><X class="h-3 w-3" :stroke-width="2" /></button>
            </span>
            <span class="flex min-w-[120px] flex-1 items-center gap-1.5">
                <Search v-if="!selected.length" class="h-4 w-4 shrink-0 text-ink-400" :stroke-width="1.75" aria-hidden="true" />
                <input :id="id" ref="input" v-model="query" type="text" class="min-w-0 flex-1 border-0 bg-transparent p-1 text-[15px] outline-none focus:ring-0" :placeholder="selected.length ? '' : placeholder" role="combobox" :aria-expanded="open ? 'true' : 'false'" @focus="open = true" @blur="closeSoon" @keydown.escape="open = false" />
            </span>
            <ChevronDown class="h-4 w-4 shrink-0 text-ink-400" :stroke-width="1.75" aria-hidden="true" />
        </div>
        <ul v-if="open" class="absolute z-30 mt-1 max-h-56 w-full overflow-auto rounded-xl border border-line bg-surface py-1 shadow-pop" role="listbox">
            <li v-for="option in filtered" :key="option.id">
                <button type="button" role="option" class="w-full px-3.5 py-2 text-left text-sm text-ink-700 hover:bg-brand-50 hover:text-brand-text" @mousedown.prevent="add(option.id)">{{ option.name }}</button>
            </li>
            <li v-if="!filtered.length" class="px-3.5 py-2 text-sm text-ink-400">{{ options.length ? 'No matches.' : emptyText }}</li>
        </ul>
    </div>
</template>
