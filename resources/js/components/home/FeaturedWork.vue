<script setup>
import { useI18n } from 'vue-i18n'
import SectionHeader from '../ui/SectionHeader.vue'
import AppButton from '../ui/AppButton.vue'
import ProjectCard from '../cards/ProjectCard.vue'

defineProps({ projects: { type: Array, default: () => [] } })
const { t } = useI18n()
</script>

<template>
    <section v-if="projects.length" class="section section-alt">
        <div class="container-site">
            <SectionHeader :eyebrow="t('home.work_eyebrow')" :title="t('home.work_title')" :lead="t('home.work_lead')">
                <AppButton :to="{ name: 'work' }" variant="secondary" arrow>{{ t('buttons.see_all_work') }}</AppButton>
            </SectionHeader>
            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <ProjectCard v-for="project in projects" :key="project.id" v-reveal :project="project" />
            </div>
        </div>
    </section>
</template>
