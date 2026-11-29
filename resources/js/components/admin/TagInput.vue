<script setup>
import { ref } from 'vue'
import { X } from 'lucide-vue-next'

/** Chip list input: Enter or comma adds, Backspace on empty removes the last tag. Trims and de-duplicates. */
const props = defineProps({
    modelValue: { type: Array, default: () => [] },
    max: { type: Number, default: 12 },
    maxlength: { type: Number, default: 40 },
    placeholder: { type: String, default: 'Type and press Enter' },
    id: { type: String, default: undefined },
})
const emit = defineEmits(['update:modelValue'])
const draft = ref('')

function add(raw = draft.value) {
    const parts = String(raw).split(',').map((p) => p.trim().slice(0, props.maxlength)).filter(Boolean)
    const next = [...props.modelValue]
    for (const part of parts) {
        if (next.length >= props.max) break
        if (!next.some((t) => t.toLowerCase() === part.toLowerCase())) next.push(part)
    }
    draft.value = ''
    if (next.length !== props.modelValue.length) emit('update:modelValue', next)
}
function remove(index) {
    emit('update:modelValue', props.modelValue.filter((_, i) => i !== index))
}
function onKey(event) {
    if (event.key === 'Enter' || event.key === ',') {
        event.preventDefault()
        add()
    } else if (event.key === 'Backspace' && !draft.value && props.modelValue.length) {
        remove(props.modelValue.length - 1)
    }
}
</script>

<template>
    <div class="input flex flex-wrap items-center gap-1.5 py-1.5">
        <span v-for="(tag, index) in modelValue" :key="tag" class="chip-neutral pr-1">
            {{ tag }}
            <button type="button" class="rounded-full p-0.5 hover:bg-line" :aria-label="`Remove ${tag}`" @click="remove(index)"><X class="h-3 w-3" :stroke-width="2" /></button>
        </span>
        <input
            :id="id"
            v-model="draft"
            type="text"
            class="min-w-[120px] flex-1 border-0 bg-transparent p-1 text-[15px] outline-none focus:ring-0"
            :placeholder="modelValue.length >= max ? `Maximum ${max}` : placeholder"
            :disabled="modelValue.length >= max"
            :maxlength="maxlength"
            @keydown="onKey"
            @blur="add()"
        />
    </div>
</template>
