<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue'
import { useI18n } from 'vue-i18n'
import { ArrowUp } from 'lucide-vue-next'

/** Sits above the WhatsApp button when both are shown, so they never overlap. */
defineProps({ raised: { type: Boolean, default: false } })
const { t } = useI18n()
const visible = ref(false)
const onScroll = () => (visible.value = window.scrollY > 800)
onMounted(() => window.addEventListener('scroll', onScroll, { passive: true }))
onBeforeUnmount(() => window.removeEventListener('scroll', onScroll))
const top = () => window.scrollTo({ top: 0, behavior: window.matchMedia?.('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' })
</script>

<template>
    <button v-show="visible" type="button" class="fixed right-5 z-40 inline-flex h-11 w-11 items-center justify-center rounded-full border border-line bg-surface text-ink-700 shadow-soft transition-colors duration-150 hover:text-ink-900" :class="raised ? 'bottom-[88px]' : 'bottom-5'" :aria-label="t('a11y.back_to_top')" @click="top">
        <ArrowUp class="h-5 w-5" :stroke-width="1.75" aria-hidden="true" />
    </button>
</template>
