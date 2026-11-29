<script setup>
import { useI18n } from 'vue-i18n'
import { Check } from 'lucide-vue-next'
import { iconFor } from '../../lib/icons'

/** Radio-group of service tiles + "Something else". v-model is the service slug ('' = none). */
const props = defineProps({ services: { type: Array, default: () => [] }, modelValue: { type: String, default: '' }, name: { type: String, default: 'service' } })
const emit = defineEmits(['update:modelValue'])
const { t } = useI18n()
const options = () => [...props.services.map((s) => ({ value: s.slug, label: s.title, icon: s.icon })), { value: 'other', label: t('form.something_else'), icon: 'Sparkles' }]
</script>

<template>
    <div role="radiogroup" class="grid gap-2.5 sm:grid-cols-2">
        <label
            v-for="option in options()"
            :key="option.value"
            class="relative flex min-h-[52px] cursor-pointer items-center gap-3 rounded-xl border px-4 py-3 text-[15px] font-medium transition-colors duration-150 focus-within:ring-2 focus-within:ring-brand-500/40"
            :class="modelValue === option.value ? 'border-brand-600 bg-brand-50 text-ink-900' : 'border-line bg-surface text-ink-700 hover:border-ink-400/50'"
        >
            <input class="sr-only" type="radio" :name="name" :value="option.value" :checked="modelValue === option.value" @change="emit('update:modelValue', option.value)" />
            <component :is="iconFor(option.icon)" class="h-[18px] w-[18px] shrink-0" :class="modelValue === option.value ? 'text-brand-text' : 'text-ink-400'" :stroke-width="1.75" aria-hidden="true" />
            <span class="flex-1">{{ option.label }}</span>
            <Check v-if="modelValue === option.value" class="h-4 w-4 shrink-0 text-brand-text" :stroke-width="2.25" aria-hidden="true" />
        </label>
    </div>
</template>
