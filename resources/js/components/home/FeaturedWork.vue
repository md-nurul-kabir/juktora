<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import SectionHeader from '../ui/SectionHeader.vue'
import AppButton from '../ui/AppButton.vue'
import ProjectCard from '../cards/ProjectCard.vue'

const props = defineProps({ projects: { type: Array, default: () => [] } })
const { t } = useI18n()
// only full rows: 4 featured → one row of four; 5 → the first three; 3 or 6 → rows of three
const shown = computed(() => (props.projects.length === 5 ? props.projects.slice(0, 3) : props.projects.slice(0, 6)))
const cols = computed(() => (shown.value.length === 4 ? 'lg:grid-cols-4' : 'lg:grid-cols-3'))
</script>

<template>
    <section v-if="projects.length" class="section section-alt">
        <div class="container-site">
            <SectionHeader :eyebrow="t('home.work_eyebrow')" :title="t('home.work_title')" :lead="t('home.work_lead')">
                <AppButton :to="{ name: 'work' }" variant="secondary" arrow>{{ t('buttons.see_all_work') }}</AppButton>
            </SectionHeader>
            <div class="mt-12 grid gap-x-6 gap-y-9 sm:grid-cols-2" :class="cols">
                <ProjectCard v-for="project in shown" :key="project.id" v-reveal :project="project" />
            </div>
        </div>
    </section>
</template>
