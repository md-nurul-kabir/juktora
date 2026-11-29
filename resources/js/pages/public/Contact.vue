<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { MapPin } from 'lucide-vue-next'
import { useApi } from '../../composables/useApi'
import { useSeo } from '../../composables/useSeo'
import { useSiteStore } from '../../stores/site'
import InquiryForm from '../../components/forms/InquiryForm.vue'
import DirectContactCard from '../../components/forms/DirectContactCard.vue'

const route = useRoute()
const site = useSiteStore()
const { t } = useI18n()
const { data: page } = useApi('/api/v1/pages/contact')
const { data: services } = useApi('/api/v1/services', { initial: [] })
const { data: plans } = useApi('/api/v1/pricing-plans', { initial: [] })
const title = computed(() => page.value?.title || t('home.brief_title'))
useSeo({ title, description: computed(() => page.value?.meta_description || page.value?.subtitle) })
</script>

<template>
    <section class="section pt-12 sm:pt-16">
        <div class="container-site grid gap-12 lg:grid-cols-[1fr_1.35fr] lg:gap-16">
            <div>
                <p class="eyebrow mb-3">{{ t('contact.eyebrow') }}</p>
                <h1 class="h1 text-balance">{{ title }}</h1>
                <p class="lead mt-5">{{ page?.subtitle || t('home.brief_lead') }}</p>
                <DirectContactCard class="mt-10" />
                <p v-if="site.settings.address" class="mt-6 flex gap-3 text-[15px] text-ink-500">
                    <MapPin class="mt-1 h-4 w-4 shrink-0" :stroke-width="1.75" aria-hidden="true" />
                    <span><span class="sr-only">{{ t('contact.address') }}: </span>{{ site.settings.address }}</span>
                </p>
            </div>
            <InquiryForm :services="services || []" :plans="plans || []" :initial-service="String(route.query.service || '')" :initial-plan="String(route.query.plan || '')" source-page="/contact" />
        </div>
    </section>
</template>
