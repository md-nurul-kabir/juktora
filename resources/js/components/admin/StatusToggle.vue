<script setup>
/** Accessible on/off switch (role="switch"). */
defineProps({ modelValue: { type: Boolean, default: false }, label: { type: String, default: 'Active' }, disabled: { type: Boolean, default: false } })
const emit = defineEmits(['update:modelValue'])
</script>

<template>
    <button
        type="button"
        role="switch"
        :aria-checked="modelValue ? 'true' : 'false'"
        :aria-label="label"
        :disabled="disabled"
        class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition-colors duration-150 disabled:opacity-50"
        :class="modelValue ? 'bg-brand-600' : 'bg-line'"
        @click="emit('update:modelValue', !modelValue)"
    >
        <span class="inline-block h-5 w-5 rounded-full bg-white shadow-sm transition-transform duration-150" :class="modelValue ? 'translate-x-[22px]' : 'translate-x-0.5'" />
    </button>
</template>
