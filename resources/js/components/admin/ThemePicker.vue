<script setup>
import { computed, ref, watch } from 'vue'
import { AlertTriangle, Check } from 'lucide-vue-next'
import { isValidHex, luminance, paletteFromHex } from '../../lib/theme'

/**
 * Preset swatches + custom colour. v-model: { mode: 'preset'|'custom', preset, custom_color }.
 * Emits `palette` (the computed palette) whenever the effective colour changes.
 */
const props = defineProps({
    modelValue: { type: Object, default: () => ({ mode: 'preset', preset: 'teal', custom_color: null }) },
    presets: { type: Object, default: () => ({}) },
})
const emit = defineEmits(['update:modelValue', 'palette'])
const hexDraft = ref(props.modelValue.custom_color || '')
const hexError = ref('')

watch(() => props.modelValue.custom_color, (value) => {
    if (value && value.toUpperCase() !== hexDraft.value.toUpperCase()) hexDraft.value = value
})

const primary = computed(() => {
    if (props.modelValue.mode === 'custom' && isValidHex(props.modelValue.custom_color)) return props.modelValue.custom_color
    return props.presets[props.modelValue.preset]?.primary || props.presets.teal?.primary || '#0D9488'
})
const palette = computed(() => paletteFromHex(primary.value))
const darkText = computed(() => palette.value.on_brand !== '#FFFFFF')
const veryLight = computed(() => luminance(primary.value) > 0.5)

watch(palette, (value) => emit('palette', value), { immediate: true })

function choosePreset(key) {
    emit('update:modelValue', { ...props.modelValue, mode: 'preset', preset: key })
}

function setCustom(value) {
    const hex = String(value || '').trim()
    hexDraft.value = hex
    const normalised = hex.startsWith('#') ? hex : `#${hex}`
    if (!isValidHex(normalised)) {
        hexError.value = 'Enter a colour as #RRGGBB, for example #0D9488.'
        return
    }
    hexError.value = ''
    emit('update:modelValue', { ...props.modelValue, mode: 'custom', custom_color: normalised.toUpperCase() })
}

defineExpose({ palette })
</script>

<template>
    <div class="space-y-6">
        <fieldset>
            <legend class="label">Presets</legend>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 2xl:grid-cols-4" role="radiogroup" aria-label="Theme presets">
                <button
                    v-for="(preset, key) in presets"
                    :key="key"
                    type="button"
                    role="radio"
                    :aria-checked="modelValue.mode === 'preset' && modelValue.preset === key ? 'true' : 'false'"
                    :data-preset="key"
                    class="flex items-center gap-3 rounded-xl border bg-surface p-2.5 text-left text-sm font-medium transition-colors duration-150 hover:border-ink-400/50"
                    :class="modelValue.mode === 'preset' && modelValue.preset === key ? 'border-ink-900 ring-1 ring-ink-900' : 'border-line'"
                    @click="choosePreset(key)"
                >
                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg" :style="{ backgroundColor: preset.primary }">
                        <Check v-if="modelValue.mode === 'preset' && modelValue.preset === key" class="h-4 w-4" :style="{ color: paletteFromHex(preset.primary).on_brand }" :stroke-width="2.5" />
                    </span>
                    <span class="min-w-0">
                        <span class="block text-ink-900">{{ preset.name }}</span>
                        <span class="block font-mono text-xs uppercase text-ink-500">{{ preset.primary }}</span>
                    </span>
                </button>
            </div>
        </fieldset>

        <fieldset>
            <legend class="label">Custom colour</legend>
            <div class="flex flex-wrap items-center gap-3">
                <input type="color" class="h-11 w-14 cursor-pointer rounded-xl border border-line bg-surface p-1" :value="isValidHex(hexDraft) ? hexDraft : primary" aria-label="Pick a custom colour" data-color @input="setCustom($event.target.value)" />
                <input :value="hexDraft" type="text" class="input w-40 font-mono uppercase" :class="hexError ? 'input-error' : ''" placeholder="#0D9488" maxlength="7" aria-label="Custom colour hex value" data-hex @change="setCustom($event.target.value)" />
                <span v-if="modelValue.mode === 'custom'" class="badge-brand">Custom colour active</span>
            </div>
            <p v-if="hexError" class="field-error" role="alert" data-hex-error>{{ hexError }}</p>
        </fieldset>

        <div v-if="darkText" class="flex gap-3 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-sm text-amber-800" role="status" data-contrast-warning>
            <AlertTriangle class="mt-0.5 h-4 w-4 shrink-0" :stroke-width="1.75" aria-hidden="true" />
            <p>{{ veryLight ? 'Very light colour — button text will switch to dark so it stays readable.' : 'White text is below the 4.5:1 contrast ratio on this colour, so buttons use dark text.' }}</p>
        </div>
    </div>
</template>
