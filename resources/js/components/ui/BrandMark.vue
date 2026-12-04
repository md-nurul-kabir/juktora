<script setup>
import { computed } from 'vue'
import { useSiteStore } from '../../stores/site'

/** Logo image when uploaded, otherwise the JUKTORA wordmark with a small TECHNOLOGIES label. */
// The wordmark stays Latin in both languages (letter-spaced Bengali would break the script).
const props = defineProps({ dark: { type: Boolean, default: false }, label: { type: String, default: 'Technologies' } })
const site = useSiteStore()
const logo = computed(() => (props.dark ? site.settings.site_logo_dark || site.settings.site_logo : site.settings.site_logo))
const short = computed(() => site.settings.brand_short || 'Juktora')
</script>

<template>
    <span class="inline-flex items-center">
        <img v-if="logo" :src="logo" :alt="site.settings.site_name || short" class="h-10 w-auto max-w-[220px] object-contain" :class="dark && !site.settings.site_logo_dark ? 'brightness-0 invert' : ''" />
        <span v-else class="inline-flex items-baseline gap-2 leading-none">
            <span class="font-display text-xl font-bold tracking-[0.04em]" :class="dark ? 'text-white' : 'text-ink-900'">{{ short.toUpperCase() }}</span>
            <span class="text-[10px] font-semibold uppercase tracking-[0.18em]" :class="dark ? 'text-white/60' : 'text-brand-text'">{{ label }}</span>
        </span>
    </span>
</template>
