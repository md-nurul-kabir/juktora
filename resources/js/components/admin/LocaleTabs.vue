<script setup>
import { computed } from 'vue'
import { Copy } from 'lucide-vue-next'

/**
 * Shared header for Localized* fields: label, EN | বাংলা tabs (dot = Bengali missing)
 * and a "Copy from English" action shown on the Bengali tab.
 */
const props = defineProps({
    label: { type: String, default: '' },
    required: { type: Boolean, default: false },
    bnMissing: { type: Boolean, default: false },
    id: { type: String, required: true },
})
const active = defineModel('active', { type: String, default: 'en' })
const emit = defineEmits(['copy'])
const tabs = computed(() => [
    { code: 'en', label: 'EN' },
    { code: 'bn', label: 'বাংলা' },
])
</script>

<template>
    <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2">
        <label :for="`${id}-${active}`" class="text-sm font-medium text-ink-900">
            {{ label }}<span v-if="required" class="text-red-600" aria-hidden="true"> *</span>
        </label>
        <div class="flex items-center gap-2">
            <button v-if="active === 'bn'" type="button" class="inline-flex items-center gap-1 rounded-lg px-2 py-1 text-xs font-medium text-brand-text hover:bg-brand-50" @click="emit('copy')">
                <Copy class="h-3.5 w-3.5" :stroke-width="1.75" aria-hidden="true" /> Copy from English
            </button>
            <div class="inline-flex rounded-lg border border-line bg-bg p-0.5" role="tablist" :aria-label="`${label} language`">
                <button
                    v-for="tab in tabs"
                    :key="tab.code"
                    type="button"
                    role="tab"
                    :aria-selected="active === tab.code ? 'true' : 'false'"
                    :data-locale="tab.code"
                    class="relative inline-flex h-7 items-center rounded-md px-2.5 text-xs font-semibold transition-colors duration-150"
                    :class="active === tab.code ? 'bg-surface text-ink-900 shadow-sm' : 'text-ink-500 hover:text-ink-900'"
                    @click="active = tab.code"
                >
                    {{ tab.label }}
                    <span v-if="tab.code === 'bn' && props.bnMissing" class="ml-1.5 inline-block h-1.5 w-1.5 rounded-full bg-amber-500" data-missing title="Bengali missing" />
                </button>
            </div>
        </div>
    </div>
</template>
