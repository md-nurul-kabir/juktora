<script setup>
import { ref, onMounted, computed } from 'vue'
import { RouterLink } from 'vue-router'
import { ClipboardCheck, ShieldCheck } from 'lucide-vue-next'
import api from '../../lib/api'
import { useSeo } from '../../composables/useSeo'
import { iconFor } from '../../lib/icons'
import ImagePlaceholder from '../../components/ui/ImagePlaceholder.vue'

const page = ref(null)
onMounted(async () => { try { const { data } = await api.get('/api/v1/pages/quality'); page.value = data.data } catch { page.value = null } })
useSeo(computed(() => page.value?.meta_title || page.value?.title || 'Quality'), computed(() => page.value?.meta_description || page.value?.subtitle || 'Quality coordination for garment sourcing and shipment.'))
</script>

<template>
  <div v-if="page">
    <header class="relative overflow-hidden bg-brand-950 text-white"><img v-if="page.hero_image" :src="page.hero_image" :alt="page.title" class="absolute inset-0 h-full w-full object-cover opacity-25" /><ImagePlaceholder v-else type="banner" seed="quality" label="Sample quality page image" class="absolute inset-0 opacity-25" sample /><div class="section relative py-16 md:py-20"><ShieldCheck class="mb-4 h-10 w-10 text-brand-300" /><p class="text-sm font-semibold uppercase tracking-widest text-brand-300">Quality coordination</p><h1 class="mt-2 font-display text-3xl font-semibold md:text-5xl">{{ page.title }}</h1><p class="mt-3 max-w-3xl text-white/75">{{ page.subtitle }}</p></div></header>
    <section v-if="page.body" class="section py-12"><div class="prose prose-green max-w-4xl" v-html="page.body" /></section>
    <section v-if="page.sections?.process_steps?.length" class="section py-8"><h2 class="mb-6 font-display text-2xl font-semibold">Our coordination process</h2><ol class="grid gap-4 md:grid-cols-2"><li v-for="(step,index) in page.sections.process_steps" :key="index" class="card p-5"><div class="flex gap-4"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-50 font-semibold text-brand-700">{{ String(index + 1).padStart(2,'0') }}</span><div><component :is="iconFor(step.icon)" v-if="step.icon && iconFor(step.icon)" class="mb-2 h-5 w-5 text-brand-600" /><h3 class="font-semibold">{{ step.title }}</h3><p class="mt-1 text-sm leading-6 text-ink-500">{{ step.text }}</p></div></div></li></ol></section>
    <section v-if="page.sections?.commitments?.length" class="bg-cream-100 py-10"><div class="section"><h2 class="mb-5 font-display text-2xl font-semibold">What we coordinate</h2><div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4"><article v-for="(item,index) in page.sections.commitments" :key="index" class="rounded-xl bg-white p-5"><ClipboardCheck class="mb-3 h-5 w-5 text-brand-600" /><h3 class="font-semibold">{{ item.title }}</h3><p class="mt-2 text-sm text-ink-500">{{ item.text }}</p></article></div></div></section>
    <section class="section py-12"><div class="rounded-2xl bg-brand-700 p-8 text-white"><h2 class="font-display text-2xl font-semibold">Need a quality plan for your order?</h2><p class="mt-2 text-white/80">Tell us about the product, requirements, and timeline.</p><RouterLink to="/contact" class="btn mt-5 bg-white text-brand-800">Get in touch</RouterLink></div></section>
  </div><div v-else class="section py-16 text-ink-500">Page content is not available.</div>
</template>
