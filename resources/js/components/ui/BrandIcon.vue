<script setup>
/** Solid brand marks that lucide does not provide. */
defineProps({ name: { type: String, required: true } })
const paths = {
    linkedin: 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 1 1 0-4.128 2.062 2.062 0 0 1 0 4.128zm1.782 13.019H3.555V9h3.564v11.452z',
}
</script>

<template><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><text v-if="name === 'fiverr'" x="12" y="18.5" text-anchor="middle" font-size="20" font-weight="800" font-family="Inter, Arial, sans-serif">fi</text><path v-else :d="paths[name]" /></svg></template>
