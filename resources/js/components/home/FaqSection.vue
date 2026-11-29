<script setup>
import { useI18n } from 'vue-i18n'
import Accordion from '../ui/Accordion.vue'
import LocalizedLink from '../ui/LocalizedLink.vue'

defineProps({ faqs: { type: Array, default: () => [] }, title: { type: String, default: '' } })
const { t } = useI18n()
</script>

<template>
    <section v-if="faqs.length" class="section">
        <div class="container-site grid gap-10 lg:grid-cols-[1fr_1.6fr] lg:gap-16">
            <div>
                <p class="eyebrow mb-3">{{ t('home.faq_eyebrow') }}</p>
                <h2 class="h2 text-balance">{{ title || t('home.faq_title') }}</h2>
                <p class="mt-5 text-ink-500">
                    {{ t('home.faq_more') }}
                    <LocalizedLink :to="{ name: 'contact' }" class="font-semibold text-brand-text underline-offset-4 hover:underline">{{ t('buttons.contact_us') }}</LocalizedLink>
                </p>
            </div>
            <Accordion :items="faqs" />
        </div>
    </section>
</template>
