<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { useApi } from '../../composables/useApi'
import { useSeo } from '../../composables/useSeo'
import PageHero from '../../components/ui/PageHero.vue'
import TeamCard from '../../components/cards/TeamCard.vue'
import EmptyState from '../../components/ui/EmptyState.vue'
import Skeleton from '../../components/ui/Skeleton.vue'
import CtaBand from '../../components/home/CtaBand.vue'

const { t } = useI18n()
const { data: page } = useApi('/api/v1/pages/team')
const { data: members, loading } = useApi('/api/v1/team', { initial: [] })
const title = computed(() => page.value?.title || t('nav.team'))
useSeo({ title, description: computed(() => page.value?.meta_description || page.value?.subtitle) })
</script>

<template>
    <PageHero :eyebrow="t('team.eyebrow')" :title="title" :lead="page?.subtitle || ''" />
    <section class="section section-alt">
        <div class="container-site">
            <div v-if="loading && !members.length" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4"><Skeleton v-for="n in 4" :key="n" class="h-96" /></div>
            <EmptyState v-else-if="!members.length" :title="t('team.empty')" />
            <div v-else class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <TeamCard v-for="member in members" :key="member.id" v-reveal :member="member" />
            </div>
        </div>
    </section>
    <div class="pt-16 md:pt-24"><CtaBand /></div>
</template>
