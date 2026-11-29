<script setup>
import { computed } from 'vue'
import { ArrowRight, ArrowUpRight } from 'lucide-vue-next'
import LocalizedLink from './LocalizedLink.vue'

/** One button set for public and admin: primary / secondary / ghost, md (44px) / lg (52px) / sm. */
const props = defineProps({
    variant: { type: String, default: 'primary' },
    size: { type: String, default: 'md' },
    to: { type: [String, Object], default: null },
    href: { type: String, default: null },
    external: { type: Boolean, default: false },
    arrow: { type: Boolean, default: false },
    type: { type: String, default: 'button' },
    disabled: { type: Boolean, default: false },
    loading: { type: Boolean, default: false },
})

const classes = computed(() => [
    `btn-${props.variant}`,
    props.size === 'lg' ? 'btn-lg' : props.size === 'sm' ? 'btn-sm' : '',
])
const tag = computed(() => (props.to ? LocalizedLink : props.href ? 'a' : 'button'))
const attrs = computed(() => {
    if (props.to) return { to: props.to }
    if (props.href) return { href: props.href, ...(props.external ? { target: '_blank', rel: 'noopener noreferrer' } : {}) }
    return { type: props.type, disabled: props.disabled || props.loading }
})
</script>

<template>
    <component :is="tag" v-bind="attrs" :class="classes" :aria-busy="loading || undefined">
        <svg v-if="loading" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity="0.25" stroke-width="3" />
            <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
        </svg>
        <slot />
        <ArrowUpRight v-if="arrow && external" class="h-4 w-4" :stroke-width="1.75" aria-hidden="true" />
        <ArrowRight v-else-if="arrow" class="h-4 w-4" :stroke-width="1.75" aria-hidden="true" />
    </component>
</template>
