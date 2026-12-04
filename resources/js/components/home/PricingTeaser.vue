<script setup>
import { useI18n } from 'vue-i18n'
import SectionHeader from '../ui/SectionHeader.vue'
import AppButton from '../ui/AppButton.vue'
import PricingCard from '../cards/PricingCard.vue'

defineProps({ plans: { type: Array, default: () => [] } })
const { t } = useI18n()
</script>

<template>
    <section v-if="plans.length" class="section section-alt">
        <div class="container-site">
            <SectionHeader :eyebrow="t('home.pricing_eyebrow')" :title="t('home.pricing_title')" :lead="t('home.pricing_lead')">
                <AppButton :to="{ name: 'pricing' }" variant="secondary" arrow>{{ t('buttons.see_all_pricing') }}</AppButton>
            </SectionHeader>
            <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                <PricingCard v-for="plan in plans" :key="plan.id" v-reveal :plan="plan" />
            </div>
        </div>
    </section>
</template>
