<script setup>
import { useI18n } from 'vue-i18n'
import { useSiteStore } from '../../stores/site'
import InquiryForm from '../forms/InquiryForm.vue'
import DirectContactCard from '../forms/DirectContactCard.vue'

/** Landing "Tell us what you want to build" — same split layout as Contact, compact form. */
defineProps({ title: { type: String, default: '' }, lead: { type: String, default: '' } })
const site = useSiteStore()
const { t } = useI18n()
</script>

<template>
    <section id="brief" class="section section-alt">
        <div class="container-site grid gap-10 lg:grid-cols-[1fr_1.25fr] lg:gap-16">
            <div>
                <p class="eyebrow mb-3">{{ t('contact.eyebrow') }}</p>
                <h2 class="h2 text-balance">{{ title }}</h2>
                <p v-if="lead" class="lead mt-4">{{ lead }}</p>
                <DirectContactCard class="mt-8" />
            </div>
            <InquiryForm compact :services="site.navServices" source-page="/#brief" />
        </div>
    </section>
</template>
