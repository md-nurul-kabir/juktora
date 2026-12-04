<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { useApi } from '../../composables/useApi'
import { useSeo } from '../../composables/useSeo'
import { iconFor } from '../../lib/icons'
import PageHero from '../../components/ui/PageHero.vue'
import SectionHeader from '../../components/ui/SectionHeader.vue'
import Skeleton from '../../components/ui/Skeleton.vue'
import TeamTeaser from '../../components/home/TeamTeaser.vue'
import CtaBand from '../../components/home/CtaBand.vue'

const { t } = useI18n()
const { data: page, loading } = useApi('/api/v1/pages/about')
const { data: stats } = useApi('/api/v1/stats', { initial: [] })
const { data: team } = useApi('/api/v1/team', { initial: [] })
const values = computed(() => page.value?.sections?.values || [])
const principles = computed(() => page.value?.sections?.principles || [])
const title = computed(() => page.value?.title || t('nav.about'))
useSeo({ title, description: computed(() => page.value?.meta_description || page.value?.subtitle) })
</script>

<template>
    <PageHero :eyebrow="t('about.eyebrow')" :title="title" :lead="page?.subtitle || ''" />

    <section class="section">
        <!-- split panel: the image fills the left half top to bottom, the story sits on a matching light panel -->
        <div class="container-site grid gap-4 lg:grid-cols-2 lg:gap-5">
            <div v-if="page?.hero_image" class="overflow-hidden rounded-3xl border border-line bg-surface-alt">
                <img :src="page.hero_image" :alt="title" width="1600" height="1200" class="h-full min-h-[280px] w-full object-cover" loading="lazy" />
            </div>
            <div class="flex flex-col justify-center rounded-3xl border border-line bg-surface-alt p-8 sm:p-10 lg:p-14" :class="page?.hero_image ? '' : 'lg:col-span-2'">
                <p class="eyebrow mb-4">{{ t('about.story') }}</p>
                <div v-if="loading" class="space-y-3"><Skeleton class="h-5 w-full" /><Skeleton class="h-5 w-11/12" /><Skeleton class="h-5 w-4/5" /></div>
                <div v-else-if="page?.body" class="rich max-w-none text-[1.0625rem] [&>p:first-child]:mt-0 [&>p:last-child]:mb-0" v-html="page.body" />
            </div>
        </div>
    </section>

    <section v-if="stats?.length" class="border-y border-line bg-surface py-12">
        <div class="container-site">
            <h2 class="sr-only">{{ t('about.stats_title') }}</h2>
            <dl class="grid grid-cols-2 gap-8 md:grid-cols-4">
                <div v-for="stat in stats" :key="stat.id" class="flex flex-col-reverse gap-1"><dt class="text-[15px] text-ink-500">{{ stat.label }}</dt><dd class="font-display text-3xl font-semibold text-ink-900">{{ stat.value }}</dd></div>
            </dl>
        </div>
    </section>

    <section v-if="values.length" class="section section-alt">
        <div class="container-site">
            <SectionHeader :eyebrow="t('about.values_eyebrow')" :title="t('about.values_title')" />
            <div class="mt-12 grid gap-5 md:grid-cols-3">
                <article v-for="(value, i) in values" :key="i" v-reveal class="rounded-2xl border border-line bg-surface/60 p-6 sm:p-7">
                    <span class="icon-tile"><component :is="iconFor(value.icon)" class="h-5 w-5" :stroke-width="1.75" aria-hidden="true" /></span>
                    <h3 class="h3 mt-5">{{ value.title }}</h3>
                    <p class="mt-2 text-[15px] text-ink-500">{{ value.text }}</p>
                </article>
            </div>
        </div>
    </section>

    <section v-if="principles.length" class="section">
        <div class="container-site">
            <SectionHeader :eyebrow="t('about.principles_eyebrow')" :title="t('about.principles_title')" />
            <ol class="mt-12 grid gap-x-10 gap-y-8 md:grid-cols-2">
                <li v-for="(principle, i) in principles" :key="i" v-reveal class="flex gap-5 border-t border-line pt-6">
                    <span class="font-display text-sm font-semibold tabular-nums text-brand-text">{{ String(i + 1).padStart(2, '0') }}</span>
                    <div>
                        <h3 class="h3">{{ principle.title }}</h3>
                        <p class="mt-2 text-[15px] text-ink-500">{{ principle.text }}</p>
                    </div>
                </li>
            </ol>
        </div>
    </section>

    <TeamTeaser :members="(team || []).slice(0, 4)" />
    <div class="pt-16 md:pt-24"><CtaBand /></div>
</template>
