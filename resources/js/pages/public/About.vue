<script setup>
import { ref, onMounted, computed } from 'vue'
import { RouterLink } from 'vue-router'
import { useSeo } from '../../composables/useSeo'
import { iconFor } from '../../lib/icons'
import api from '../../lib/api'
import ImagePlaceholder from '../../components/ui/ImagePlaceholder.vue'

const page = ref(null)
onMounted(async () => { try { const { data } = await api.get('/api/v1/pages/about'); page.value = data.data } catch { page.value = null } })
useSeo(computed(() => page.value?.meta_title || page.value?.title || 'About'), computed(() => page.value?.meta_description || page.value?.subtitle || 'Learn about our garment sourcing and product development services.'))
</script>

<template>
  <div v-if="page">
    <header class="relative overflow-hidden bg-brand-950 text-white">
      <img v-if="page.hero_image" :src="page.hero_image" :alt="page.title" class="absolute inset-0 h-full w-full object-cover opacity-30" />
      <ImagePlaceholder v-else type="banner" :seed="page.slug || 'about'" :label="'Sample About page image'" class="absolute inset-0 opacity-30" sample />
      <div class="section relative py-16 md:py-20"><p class="text-sm font-semibold uppercase tracking-widest text-brand-300">About us</p><h1 class="mt-2 font-display text-3xl font-semibold md:text-5xl">{{ page.title }}</h1><p class="mt-3 max-w-3xl text-white/75">{{ page.subtitle }}</p></div>
    </header>
    <section v-if="page.body" class="section py-12"><div class="prose prose-green max-w-4xl" v-html="page.body" /></section>
    <section v-if="page.stats?.length" class="bg-cream-100 py-8"><div class="section grid grid-cols-2 gap-4 md:grid-cols-4"><div v-for="stat in page.stats" :key="stat.id" class="rounded-xl bg-white p-5"><p class="text-2xl font-semibold text-brand-700">{{ stat.value }}</p><p class="mt-1 text-sm text-ink-500">{{ stat.label }}</p></div></div></section>
    <section class="section grid gap-8 py-12 md:grid-cols-3">
      <div v-for="key in ['highlights','services','values']" :key="key" v-if="page.sections?.[key]?.length" class="rounded-2xl border border-cream-200 bg-white p-6">
        <h2 class="mb-4 font-display text-xl font-semibold capitalize">{{ key }}</h2>
        <ul class="space-y-4"><li v-for="(item,index) in page.sections[key]" :key="index" class="flex gap-3"><component :is="iconFor(item.icon)" v-if="item.icon && iconFor(item.icon)" class="mt-1 h-5 w-5 shrink-0 text-brand-600" /><div><h3 class="font-semibold">{{ item.title }}</h3><p class="mt-1 text-sm leading-6 text-ink-500">{{ item.text }}</p></div></li></ul>
      </div>
    </section>
    <section v-if="page.contact" class="section pb-14"><div class="card overflow-hidden md:flex"><div class="flex items-center justify-center bg-cream-100 p-7 md:w-64"><div class="h-36 w-36 overflow-hidden rounded-full bg-white"><img v-if="page.contact.about_profile_image" :src="page.contact.about_profile_image" :alt="page.contact.md_name || 'Owner profile'" class="h-full w-full object-cover" /><ImagePlaceholder v-else type="profile" :seed="page.contact.md_name || 'owner'" label="Sample owner profile image" sample /></div></div><div class="p-7"><p class="text-xs font-semibold uppercase text-brand-700">Owner profile</p><h2 class="mt-1 font-display text-xl font-semibold">{{ page.contact.md_name || 'Owner profile' }}</h2><p v-if="page.contact.md_title" class="text-sm text-ink-500">{{ page.contact.md_title }}</p><p v-if="page.contact.md_bio" class="mt-3 max-w-xl text-sm text-ink-700">{{ page.contact.md_bio }}</p></div></div></section>
    <section class="bg-brand-700 py-10 text-white"><div class="section flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center"><div><h2 class="font-display text-2xl font-semibold">Discuss your next product brief</h2><p class="mt-1 text-white/75">Share the product details and timing you have in mind.</p></div><RouterLink to="/contact" class="btn bg-white text-brand-800">Contact us</RouterLink></div></section>
  </div>
  <div v-else class="section py-16 text-ink-500">Page content is not available.</div>
</template>
