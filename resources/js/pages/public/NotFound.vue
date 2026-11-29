<script setup>
import { useI18n } from 'vue-i18n'
import { useHead } from '@vueuse/head'
import AppButton from '../../components/ui/AppButton.vue'

const { t } = useI18n()
useHead({ title: t('errors.not_found_title'), meta: [{ name: 'robots', content: 'noindex' }] })
</script>

<template>
    <section class="section">
        <div class="container-site flex flex-col items-center text-center">
            <p class="font-display text-6xl font-bold text-brand-text">404</p>
            <h1 class="h2 mt-4">{{ t('errors.not_found_title') }}</h1>
            <p class="lead mx-auto mt-3">{{ t('errors.not_found_text') }}</p>
            <AppButton to="/" class="mt-8" arrow>{{ t('buttons.back_home') }}</AppButton>
        </div>
    </section>
</template>
