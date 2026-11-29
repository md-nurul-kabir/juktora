<script setup>
import { useI18n } from 'vue-i18n'
import AppButton from '../ui/AppButton.vue'

defineProps({ title: { type: String, default: '' }, text: { type: String, default: '' } })
const { t } = useI18n()
</script>

<template>
    <section class="pb-16 md:pb-24">
        <div class="container-site">
            <div class="flex flex-col items-start justify-between gap-8 rounded-2xl border border-brand-100 bg-brand-50 px-6 py-10 sm:px-10 md:flex-row md:items-center md:px-14 md:py-14">
                <div class="max-w-2xl">
                    <h2 class="h2 text-balance">{{ title || t('home.cta_title') }}</h2>
                    <p class="mt-3 text-lg text-ink-500">{{ text || t('home.cta_text') }}</p>
                </div>
                <AppButton :to="{ name: 'contact' }" size="lg" arrow>{{ t('buttons.start_project') }}</AppButton>
            </div>
        </div>
    </section>
</template>
