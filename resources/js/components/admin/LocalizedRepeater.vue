<script setup>
import { computed, ref } from 'vue'
import LocaleTabs from './LocaleTabs.vue'
import RepeaterField from './RepeaterField.vue'

/** Bilingual repeater. v-model: { en: [...], bn: [...] } (rows are strings or objects). */
const props = defineProps({
    modelValue: { type: Object, default: () => ({ en: [], bn: [] }) },
    label: { type: String, default: 'Items' },
    fields: { type: Array, default: null },
    max: { type: Number, default: 8 },
    itemMaxlength: { type: Number, default: 120 },
    addLabel: { type: String, default: '' },
    errors: { type: Object, default: () => ({}) },
})
const emit = defineEmits(['update:modelValue'])
const id = `lp-${Math.random().toString(36).slice(2, 8)}`
const active = ref('en')
const value = computed(() => ({ en: props.modelValue?.en || [], bn: props.modelValue?.bn || [] }))
const bnMissing = computed(() => value.value.en.length > 0 && value.value.bn.length === 0)

function set(locale, rows) {
    emit('update:modelValue', { ...value.value, [locale]: rows })
}
function copy() {
    set('bn', JSON.parse(JSON.stringify(value.value.en)))
}
</script>

<template>
    <div>
        <LocaleTabs :id="id" v-model:active="active" :label="label" :bn-missing="bnMissing" @copy="copy" />
        <RepeaterField :key="active" :model-value="value[active]" :fields="fields" :max="max" :item-maxlength="itemMaxlength" label="" :add-label="addLabel || `Add ${label.toLowerCase()}`" :lang="active" @update:model-value="set(active, $event)" />
        <p v-if="errors.en" class="field-error">{{ errors.en }}</p>
        <p v-if="errors.bn" class="field-error">বাংলা: {{ errors.bn }}</p>
    </div>
</template>
