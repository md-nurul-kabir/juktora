<script setup>
import { useI18n } from 'vue-i18n'
import { ArrowRight } from 'lucide-vue-next'
import SectionHeader from '../ui/SectionHeader.vue'
import LocalizedLink from '../ui/LocalizedLink.vue'
import { iconFor } from '../../lib/icons'

defineProps({ industries: { type: Array, default: () => [] } })
const { t } = useI18n()
</script>

<template>
    <section v-if="industries.length" class="section">
        <div class="container-site">
            <SectionHeader :eyebrow="t('home.industries_eyebrow')" :title="t('home.industries_title')" :lead="t('home.industries_lead')" />
            <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <li v-for="(item, i) in industries" :key="i" v-reveal>
                    <component :is="item.service_slug ? LocalizedLink : 'div'" :to="item.service_slug ? { name: 'service', params: { slug: item.service_slug } } : undefined" class="group flex h-full gap-4 card-pad" :class="item.service_slug ? 'card-link' : 'card'">
                        <span class="icon-tile"><component :is="iconFor(item.icon)" class="h-5 w-5" :stroke-width="1.75" aria-hidden="true" /></span>
                        <span class="min-w-0 flex-1">
                            <span class="flex items-start justify-between gap-3">
                                <span class="h3 block text-[1.125rem]">{{ item.title }}</span>
                                <ArrowRight v-if="item.service_slug" class="mt-1 h-4 w-4 shrink-0 text-ink-400 transition duration-150 group-hover:translate-x-0.5 group-hover:text-brand-text" :stroke-width="1.75" aria-hidden="true" />
                            </span>
                            <span v-if="item.text" class="mt-1.5 block text-[15px] text-ink-500">{{ item.text }}</span>
                        </span>
                    </component>
                </li>
            </ul>
        </div>
    </section>
</template>
