<script setup>
import { useI18n } from 'vue-i18n'

/** Hero artwork: two real product screens (Tujitume dashboard, LSA Apparels website). */
defineProps({ projects: { type: Array, default: () => [] } })
const { t } = useI18n()
</script>

<template>
    <div class="relative mx-auto w-full max-w-[560px] pb-10 lg:max-w-none">
        <div class="card w-[92%] overflow-hidden shadow-soft">
            <div class="flex h-8 items-center gap-1.5 border-b border-line bg-bg px-4" aria-hidden="true"><span v-for="n in 3" :key="n" class="h-2 w-2 rounded-full bg-line" /></div>
            <img src="/images/hero/dashboard.jpg" :alt="t('home.hero_visual_label')" class="aspect-[16/10] w-full object-cover object-top" width="1200" height="750" />
        </div>
        <div class="card absolute bottom-0 right-0 w-[48%] overflow-hidden shadow-pop">
            <div class="flex h-6 items-center gap-1 border-b border-line bg-bg px-3" aria-hidden="true"><span v-for="n in 3" :key="n" class="h-1.5 w-1.5 rounded-full bg-line" /></div>
            <img src="/images/hero/website.jpg" alt="" class="aspect-[16/10] w-full object-cover object-top" width="800" height="500" />
        </div>
    </div>
</template>
