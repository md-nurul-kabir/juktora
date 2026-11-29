<script setup>
import { computed } from 'vue'
import LocalizedInput from './LocalizedInput.vue'
import LocalizedTextarea from './LocalizedTextarea.vue'
import StatusToggle from './StatusToggle.vue'

/** Renders one registry setting (config/site.php) by its type. Image settings are handled by the page. */
const props = defineProps({
    definition: { type: Object, required: true },
    modelValue: { type: [String, Number, Boolean, Object, null], default: null },
    errors: { type: Object, default: () => ({}) },
    presets: { type: Object, default: () => ({}) },
})
const emit = defineEmits(['update:modelValue'])
const id = computed(() => `setting-${props.definition.key}`)
const error = computed(() => [].concat(props.errors[`values.${props.definition.key}`] || [])[0] || '')
const localizedErrors = computed(() => ({
    en: [].concat(props.errors[`values.${props.definition.key}.en`] || [])[0] || error.value,
    bn: [].concat(props.errors[`values.${props.definition.key}.bn`] || [])[0] || '',
}))
const options = computed(() => {
    const o = props.definition.options
    if (o === 'theme_presets') return Object.entries(props.presets).map(([value, p]) => ({ value, label: p.name }))
    return (Array.isArray(o) ? o : []).map((value) => ({ value, label: value }))
})
const inputType = computed(() => ({ email: 'email', url: 'text', number: 'number', color: 'text' })[props.definition.type] || 'text')
</script>

<template>
    <div>
        <template v-if="definition.translatable">
            <LocalizedTextarea v-if="definition.type === 'textarea'" :model-value="modelValue || { en: '', bn: '' }" :label="definition.label" :help="definition.help" :rows="3" :errors="localizedErrors" @update:model-value="emit('update:modelValue', $event)" />
            <LocalizedInput v-else :model-value="modelValue || { en: '', bn: '' }" :label="definition.label" :help="definition.help" :errors="localizedErrors" @update:model-value="emit('update:modelValue', $event)" />
        </template>
        <div v-else-if="definition.type === 'boolean'" class="flex items-start justify-between gap-4 rounded-xl border border-line bg-surface p-4">
            <div>
                <p class="text-sm font-medium text-ink-900">{{ definition.label }}</p>
                <p v-if="definition.help" class="help mt-0.5">{{ definition.help }}</p>
            </div>
            <StatusToggle :model-value="!!modelValue" :label="definition.label" @update:model-value="emit('update:modelValue', $event)" />
        </div>
        <template v-else>
            <label :for="id" class="label">{{ definition.label }}</label>
            <select v-if="definition.type === 'select'" :id="id" :value="modelValue ?? ''" class="input" @change="emit('update:modelValue', $event.target.value)">
                <option v-for="option in options" :key="option.value" :value="option.value">{{ option.label }}</option>
            </select>
            <textarea v-else-if="definition.type === 'textarea'" :id="id" :value="modelValue ?? ''" rows="3" maxlength="2000" class="input" :class="error ? 'input-error' : ''" @input="emit('update:modelValue', $event.target.value)" />
            <input v-else :id="id" :value="modelValue ?? ''" :type="inputType" maxlength="500" class="input" :class="error ? 'input-error' : ''" @input="emit('update:modelValue', $event.target.value)" />
            <p v-if="definition.help" class="help">{{ definition.help }}</p>
            <p v-if="error" class="field-error">{{ error }}</p>
        </template>
    </div>
</template>
