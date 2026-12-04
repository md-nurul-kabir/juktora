<script setup>
import { useI18n } from 'vue-i18n'
import SectionHeader from '../ui/SectionHeader.vue'
import AppButton from '../ui/AppButton.vue'
import ServiceCard from '../cards/ServiceCard.vue'

defineProps({ services: { type: Array, default: () => [] } })
const { t } = useI18n()
</script>

<template>
    <section v-if="services.length" class="section">
        <div class="container-site">
            <SectionHeader :eyebrow="t('home.services_eyebrow')" :title="t('home.services_title')" :lead="t('home.services_lead')">
                <AppButton :to="{ name: 'services' }" variant="secondary" arrow>{{ t('buttons.view_all_services') }}</AppButton>
            </SectionHeader>
            <div class="mt-10 grid gap-5 sm:grid-cols-2" :class="services.length === 2 ? '' : 'lg:grid-cols-3'">
                <ServiceCard v-for="service in services" :key="service.id" v-reveal :service="service" :detailed="services.length <= 2" />
            </div>
        </div>
    </section>
</template>
