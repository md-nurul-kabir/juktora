<script setup>
import { computed, ref } from 'vue'
import LocaleTabs from './LocaleTabs.vue'
import RichTextEditor from './RichTextEditor.vue'

/** Bilingual TipTap editor (one editor instance per locale tab). v-model: { en, bn }. */
const props = defineProps({
    modelValue: { type: Object, default: () => ({ en: '', bn: '' }) },
    label: { type: String, default: '' },
    required: { type: Boolean, default: false },
    errors: { type: Object, default: () => ({}) },
})
const emit = defineEmits(['update:modelValue'])
const id = `lr-${Math.random().toString(36).slice(2, 8)}`
const active = ref('en')
const value = computed(() => props.modelValue || { en: '', bn: '' })
const isEmpty = (html) => !html || !String(html).replace(/<[^>]*>/g, '').trim()
const bnMissing = computed(() => !isEmpty(value.value.en) && isEmpty(value.value.bn))

function set(locale, html) {
    emit('update:modelValue', { ...value.value, [locale]: html })
}
</script>

<template>
    <div>
        <LocaleTabs :id="id" v-model:active="active" :label="label" :required="required" :bn-missing="bnMissing" @copy="set('bn', value.en || '')" />
        <RichTextEditor :id="`${id}-${active}`" :key="active" :lang="active" :model-value="value[active] || ''" @update:model-value="set(active, $event)" />
        <p v-if="errors.en" class="field-error">{{ errors.en }}</p>
        <p v-if="errors.bn" class="field-error">বাংলা: {{ errors.bn }}</p>
    </div>
</template>
