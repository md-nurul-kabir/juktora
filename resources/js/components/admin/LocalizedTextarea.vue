<script setup>
import { computed, ref } from 'vue'
import LocaleTabs from './LocaleTabs.vue'

/** Bilingual textarea. v-model: { en, bn }. */
const props = defineProps({
    modelValue: { type: Object, default: () => ({ en: '', bn: '' }) },
    label: { type: String, default: '' },
    required: { type: Boolean, default: false },
    maxlength: { type: Number, default: 2000 },
    rows: { type: Number, default: 4 },
    placeholder: { type: String, default: '' },
    errors: { type: Object, default: () => ({}) },
    help: { type: String, default: '' },
})
const emit = defineEmits(['update:modelValue'])
const id = `lt-${Math.random().toString(36).slice(2, 8)}`
const active = ref('en')
const value = computed(() => props.modelValue || { en: '', bn: '' })
const bnMissing = computed(() => !!value.value.en && !value.value.bn)

function set(locale, text) {
    emit('update:modelValue', { ...value.value, [locale]: text })
}
</script>

<template>
    <div>
        <LocaleTabs :id="id" v-model:active="active" :label="label" :required="required" :bn-missing="bnMissing" @copy="set('bn', value.en || '')" />
        <textarea
            :id="`${id}-${active}`"
            :key="active"
            :value="value[active] ?? ''"
            :lang="active"
            :rows="rows"
            :maxlength="maxlength"
            :placeholder="placeholder"
            class="input"
            :class="errors[active] ? 'input-error' : ''"
            @input="set(active, $event.target.value)"
        />
        <p v-if="help" class="help">{{ help }}</p>
        <p v-if="errors.en" class="field-error">{{ errors.en }}</p>
        <p v-if="errors.bn" class="field-error">বাংলা: {{ errors.bn }}</p>
    </div>
</template>
