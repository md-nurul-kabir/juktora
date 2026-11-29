<script setup>
import { computed } from 'vue'
import { ChevronDown, ChevronUp, Plus, Trash2 } from 'lucide-vue-next'

/**
 * Repeatable rows. With `fields` each row is an object ({key,label,type,options,maxlength});
 * without `fields` each row is a single string (feature lists).
 */
const props = defineProps({
    modelValue: { type: Array, default: () => [] },
    fields: { type: Array, default: null },
    max: { type: Number, default: 8 },
    label: { type: String, default: 'Items' },
    addLabel: { type: String, default: '' },
    itemMaxlength: { type: Number, default: 120 },
    lang: { type: String, default: undefined },
})
const emit = defineEmits(['update:modelValue'])
const rows = computed(() => props.modelValue || [])
const isObject = computed(() => Array.isArray(props.fields) && props.fields.length > 0)

function blank() {
    return isObject.value ? Object.fromEntries(props.fields.map((f) => [f.key, f.default ?? ''])) : ''
}
function update(index, key, value) {
    emit('update:modelValue', rows.value.map((row, i) => (i !== index ? row : isObject.value ? { ...row, [key]: value } : value)))
}
function add() {
    if (rows.value.length < props.max) emit('update:modelValue', [...rows.value, blank()])
}
function remove(index) {
    emit('update:modelValue', rows.value.filter((_, i) => i !== index))
}
function move(index, delta) {
    const target = index + delta
    if (target < 0 || target >= rows.value.length) return
    const next = [...rows.value]
    ;[next[index], next[target]] = [next[target], next[index]]
    emit('update:modelValue', next)
}
</script>

<template>
    <fieldset class="space-y-2">
        <legend v-if="label" class="label">{{ label }}</legend>
        <div v-for="(row, index) in rows" :key="index" class="rounded-xl border border-line bg-surface p-3" data-row>
            <div class="flex items-start gap-2">
                <div v-if="!isObject" class="flex-1">
                    <input :value="row" :lang="lang" :maxlength="itemMaxlength" class="input" :aria-label="`${label} ${index + 1}`" @input="update(index, null, $event.target.value)" />
                </div>
                <div v-else class="grid flex-1 gap-3 sm:grid-cols-2">
                    <label v-for="field in fields" :key="field.key" class="block" :class="field.wide ? 'sm:col-span-2' : ''">
                        <span class="mb-1 block text-xs font-medium text-ink-500">{{ field.label }}</span>
                        <select v-if="field.type === 'select'" :value="row[field.key] ?? ''" class="input" @change="update(index, field.key, $event.target.value)">
                            <option v-if="!field.required" value="">{{ field.placeholder || '—' }}</option>
                            <option v-for="option in field.options" :key="option.value ?? option" :value="option.value ?? option">{{ option.label ?? option }}</option>
                        </select>
                        <textarea v-else-if="field.type === 'textarea'" :value="row[field.key] ?? ''" :lang="lang" rows="2" :maxlength="field.maxlength || 600" class="input" @input="update(index, field.key, $event.target.value)" />
                        <input v-else :value="row[field.key] ?? ''" :lang="lang" :type="field.type === 'url' ? 'url' : 'text'" :maxlength="field.maxlength || 255" :placeholder="field.placeholder || ''" class="input" @input="update(index, field.key, $event.target.value)" />
                    </label>
                </div>
                <div class="flex shrink-0 flex-col gap-0.5 sm:flex-row">
                    <button type="button" class="icon-btn h-9 w-9" aria-label="Move up" :disabled="index === 0" @click="move(index, -1)"><ChevronUp class="h-4 w-4" :stroke-width="1.75" /></button>
                    <button type="button" class="icon-btn h-9 w-9" aria-label="Move down" :disabled="index === rows.length - 1" @click="move(index, 1)"><ChevronDown class="h-4 w-4" :stroke-width="1.75" /></button>
                    <button type="button" class="icon-btn h-9 w-9 hover:text-red-600" aria-label="Remove item" @click="remove(index)"><Trash2 class="h-4 w-4" :stroke-width="1.75" /></button>
                </div>
            </div>
        </div>
        <button type="button" class="btn-secondary btn-sm" :disabled="rows.length >= max" data-add @click="add">
            <Plus class="h-4 w-4" :stroke-width="1.75" /> {{ addLabel || `Add ${label.toLowerCase()}` }}
        </button>
        <p class="help">{{ rows.length }} / {{ max }}</p>
    </fieldset>
</template>
