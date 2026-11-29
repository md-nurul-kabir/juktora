<script setup>
import { computed } from 'vue'
import { RouterLink } from 'vue-router'
import { useLocalePath } from '../../i18n/useLocalePath'

/** RouterLink that keeps the current locale prefix (/bn). Use for every internal public link. */
const props = defineProps({ to: { type: [String, Object], required: true } })
const localePath = useLocalePath()
const target = computed(() => localePath(props.to))
</script>

<template>
    <RouterLink :to="target"><slot /></RouterLink>
</template>
