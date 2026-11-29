<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'

/** Two overlapping browser frames with featured project covers, or a brand-tinted wireframe. */
const props = defineProps({ projects: { type: Array, default: () => [] } })
const { t } = useI18n()
const covers = computed(() => props.projects.filter((p) => p.cover?.thumb_url || p.cover?.url).slice(0, 2))
</script>

<template>
    <div class="relative mx-auto w-full max-w-[560px] lg:max-w-none">
        <template v-if="covers.length">
            <div class="card overflow-hidden shadow-soft" :class="covers.length > 1 ? 'w-[88%]' : 'w-full'">
                <div class="flex h-9 items-center gap-1.5 border-b border-line bg-bg px-4" aria-hidden="true">
                    <span class="h-2.5 w-2.5 rounded-full bg-line" /><span class="h-2.5 w-2.5 rounded-full bg-line" /><span class="h-2.5 w-2.5 rounded-full bg-line" />
                    <span class="ml-3 h-4 w-40 rounded-full bg-surface-alt" />
                </div>
                <img :src="covers[0].cover.thumb_url || covers[0].cover.url" :alt="covers[0].title" class="aspect-[16/10] w-full object-cover" width="800" height="500" />
            </div>
            <div v-if="covers[1]" class="card absolute -bottom-8 right-0 w-[58%] overflow-hidden shadow-pop">
                <div class="flex h-7 items-center gap-1 border-b border-line bg-bg px-3" aria-hidden="true">
                    <span class="h-2 w-2 rounded-full bg-line" /><span class="h-2 w-2 rounded-full bg-line" /><span class="h-2 w-2 rounded-full bg-line" />
                </div>
                <img :src="covers[1].cover.thumb_url || covers[1].cover.url" :alt="covers[1].title" class="aspect-[16/10] w-full object-cover" width="800" height="500" loading="lazy" />
            </div>
        </template>

        <svg v-else viewBox="0 0 560 420" class="h-auto w-full" role="img" :aria-label="t('home.hero_visual_label')">
            <!-- main browser window -->
            <rect x="0.5" y="0.5" width="500" height="340" rx="16" class="fill-surface stroke-line" />
            <path d="M16.5 .5h468a16 16 0 0 1 16 16v20H.5v-20a16 16 0 0 1 16-16z" class="fill-bg" />
            <line x1="0.5" y1="36.5" x2="500.5" y2="36.5" class="stroke-line" />
            <circle cx="22" cy="18.5" r="4.5" class="fill-line" /><circle cx="38" cy="18.5" r="4.5" class="fill-line" /><circle cx="54" cy="18.5" r="4.5" class="fill-line" />
            <rect x="78" y="12" width="160" height="13" rx="6.5" class="fill-surface-alt" />
            <!-- sidebar -->
            <rect x="16" y="52" width="104" height="272" rx="10" class="fill-bg" />
            <rect x="28" y="66" width="56" height="10" rx="5" class="fill-brand-600" />
            <rect x="28" y="92" width="76" height="8" rx="4" class="fill-line" />
            <rect x="28" y="112" width="64" height="8" rx="4" class="fill-line" />
            <rect x="28" y="132" width="70" height="8" rx="4" class="fill-line" />
            <rect x="28" y="152" width="58" height="8" rx="4" class="fill-line" />
            <!-- stat cards -->
            <rect x="136" y="52" width="108" height="64" rx="10" class="fill-brand-50" />
            <rect x="148" y="66" width="40" height="7" rx="3.5" class="fill-brand-200" />
            <rect x="148" y="84" width="64" height="16" rx="5" class="fill-brand-600" />
            <rect x="256" y="52" width="108" height="64" rx="10" class="fill-bg stroke-line" />
            <rect x="268" y="66" width="40" height="7" rx="3.5" class="fill-line" />
            <rect x="268" y="84" width="56" height="16" rx="5" class="fill-ink-400/40" />
            <rect x="376" y="52" width="108" height="64" rx="10" class="fill-bg stroke-line" />
            <rect x="388" y="66" width="40" height="7" rx="3.5" class="fill-line" />
            <rect x="388" y="84" width="72" height="16" rx="5" class="fill-ink-400/40" />
            <!-- chart -->
            <rect x="136" y="128" width="348" height="196" rx="10" class="fill-bg stroke-line" />
            <g class="fill-brand-200">
                <rect x="160" y="236" width="22" height="64" rx="5" /><rect x="198" y="210" width="22" height="90" rx="5" /><rect x="236" y="250" width="22" height="50" rx="5" />
                <rect x="274" y="196" width="22" height="104" rx="5" /><rect x="350" y="222" width="22" height="78" rx="5" /><rect x="426" y="204" width="22" height="96" rx="5" />
            </g>
            <g class="fill-brand-600"><rect x="312" y="168" width="22" height="132" rx="5" /><rect x="388" y="180" width="22" height="120" rx="5" /></g>
            <rect x="152" y="144" width="96" height="9" rx="4.5" class="fill-line" />
            <!-- phone -->
            <rect x="400.5" y="190.5" width="150" height="228" rx="22" class="fill-surface stroke-line" />
            <rect x="452" y="202" width="46" height="6" rx="3" class="fill-line" />
            <rect x="416" y="222" width="118" height="70" rx="12" class="fill-brand-50" />
            <circle cx="440" cy="246" r="11" class="fill-brand-600" />
            <rect x="458" y="240" width="60" height="7" rx="3.5" class="fill-brand-200" />
            <rect x="458" y="254" width="42" height="6" rx="3" class="fill-brand-200" />
            <rect x="416" y="304" width="118" height="12" rx="6" class="fill-line" />
            <rect x="416" y="324" width="96" height="12" rx="6" class="fill-line" />
            <rect x="416" y="368" width="118" height="34" rx="10" class="fill-brand-600" />
        </svg>
    </div>
</template>
