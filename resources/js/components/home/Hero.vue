<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { Code2, Boxes, Sparkles, Globe } from 'lucide-vue-next'
import AppButton from '../ui/AppButton.vue'
import HeroVisual from './HeroVisual.vue'
import { splitHighlight } from '../../lib/format'

const props = defineProps({ hero: { type: Object, default: () => ({}) }, projects: { type: Array, default: () => [] } })
const { t } = useI18n()
const parts = computed(() => splitHighlight(props.hero.title || '', props.hero.highlight || ''))
const pointIcons = [Code2, Boxes, Sparkles, Globe]
</script>

<template>
    <section class="relative overflow-hidden">
        <!-- the page's single soft radial tint -->
        <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true" style="background: radial-gradient(60% 55% at 85% 20%, rgb(var(--brand-100) / 0.75), transparent 70%)" />
        <div class="container-site pb-14 pt-12 sm:pt-16 lg:pb-20 lg:pt-20">
            <div class="grid items-center gap-12 lg:grid-cols-[1.05fr_1fr] lg:gap-16">
                <div>
                    <p v-if="hero.eyebrow" class="chip mb-6 py-1.5 text-[13px]">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-600" aria-hidden="true" />{{ hero.eyebrow }}
                    </p>
                    <h1 class="h1 text-balance">
                        <template v-for="(part, i) in parts" :key="i"><span v-if="part.highlight" class="text-brand-text">{{ part.text }}</span><template v-else>{{ part.text }}</template></template>
                    </h1>
                    <p v-if="hero.lead" class="lead mt-6">{{ hero.lead }}</p>
                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <AppButton :to="{ name: 'contact' }" size="lg" arrow>{{ t('buttons.start_project') }}</AppButton>
                        <AppButton :to="{ name: 'work' }" size="lg" variant="secondary">{{ t('buttons.view_work') }}</AppButton>
                    </div>
                </div>
                <HeroVisual :projects="projects" />
            </div>

            <ul v-if="hero.points?.length" class="mt-16 grid grid-cols-1 gap-y-5 border-t border-line pt-8 sm:grid-cols-2 lg:mt-20 lg:grid-cols-4 lg:divide-x lg:divide-line">
                <li v-for="(point, i) in hero.points" :key="point" class="flex items-center gap-3 lg:px-6 lg:first:pl-0">
                    <component :is="pointIcons[i % pointIcons.length]" class="h-5 w-5 shrink-0 text-brand-text" :stroke-width="1.75" aria-hidden="true" />
                    <span class="text-[15px] font-medium text-ink-900">{{ point }}</span>
                </li>
            </ul>
        </div>
    </section>
</template>
