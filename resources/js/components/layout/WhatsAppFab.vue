<script setup>
import { useI18n } from 'vue-i18n'
import { MessageCircle } from 'lucide-vue-next'

defineProps({ href: { type: String, required: true } })
const { t } = useI18n()
</script>

<template>
    <a :href="href" target="_blank" rel="noopener noreferrer" class="fixed bottom-5 right-5 z-40 inline-flex h-13 w-13 items-center justify-center rounded-full bg-brand-600 text-on-brand shadow-soft transition-colors duration-150 hover:bg-brand-hover" :aria-label="t('a11y.open_whatsapp')">
        <MessageCircle class="h-6 w-6" :stroke-width="1.75" aria-hidden="true" />
    </a>
</template>
