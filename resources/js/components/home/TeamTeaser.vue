<script setup>
import { useI18n } from 'vue-i18n'
import SectionHeader from '../ui/SectionHeader.vue'
import AppButton from '../ui/AppButton.vue'
import TeamCard from '../cards/TeamCard.vue'

defineProps({ members: { type: Array, default: () => [] }, alt: { type: Boolean, default: true } })
const { t } = useI18n()
</script>

<template>
    <section v-if="members.length" class="section" :class="alt ? 'section-alt' : ''">
        <div class="container-site">
            <SectionHeader :eyebrow="t('home.team_eyebrow')" :title="t('home.team_title')" :lead="t('home.team_lead')">
                <AppButton :to="{ name: 'team' }" variant="secondary" arrow>{{ t('buttons.meet_team') }}</AppButton>
            </SectionHeader>
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <TeamCard v-for="member in members" :key="member.id" v-reveal :member="member" />
            </div>
        </div>
    </section>
</template>
