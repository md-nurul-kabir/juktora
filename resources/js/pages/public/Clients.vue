<script setup>
import { ref, onMounted, computed } from 'vue'
import { RouterLink } from 'vue-router'
import { ExternalLink } from 'lucide-vue-next'
import api from '../../lib/api'
import { useSeo } from '../../composables/useSeo'
import EmptyState from '../../components/ui/EmptyState.vue'
import ImagePlaceholder from '../../components/ui/ImagePlaceholder.vue'

const page = ref(null)
const clients = ref([])
onMounted(async () => {
  const [pageResult, clientsResult] = await Promise.allSettled([api.get('/api/v1/pages/clients'), api.get('/api/v1/clients')])
  if (pageResult.status === 'fulfilled') page.value = pageResult.value.data.data
  if (clientsResult.status === 'fulfilled') clients.value = clientsResult.value.data.data || []
})
useSeo(computed(() => page.value?.meta_title || page.value?.title || 'Clients'), computed(() => page.value?.meta_description || page.value?.subtitle || 'Meet our garment sourcing partners.'))
</script>

<template>
  <div>
    <header class="relative overflow-hidden bg-brand-950 text-white"><img v-if="page?.hero_image" :src="page.hero_image" :alt="page.title" class="absolute inset-0 h-64 w-full object-cover opacity-25" /><ImagePlaceholder v-else type="banner" seed="clients" label="Sample clients page image" class="absolute inset-0 h-64 opacity-25" sample /><div class="section relative py-16 md:py-20"><p class="text-sm font-semibold uppercase tracking-widest text-brand-300">Clients and partners</p><h1 class="mt-2 font-display text-3xl font-semibold md:text-5xl">{{ page?.title || 'Our partners' }}</h1><p class="mt-3 max-w-3xl text-white/75">{{ page?.subtitle }}</p></div></header>
    <section v-if="page?.body" class="section py-10"><div class="prose prose-green max-w-4xl" v-html="page.body" /></section>
    <section class="section py-10"><EmptyState v-if="!clients.length" message="Partner information will appear here when added." /><div v-else class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"><article v-for="client in clients" :key="client.id" class="card p-5"><a v-if="client.website" :href="client.website" target="_blank" rel="noopener noreferrer" class="group block"><div class="mb-4 flex h-28 items-center justify-center overflow-hidden rounded-xl bg-cream-100"><img v-if="client.logo" :src="client.logo" :alt="client.name" class="max-h-20 max-w-full object-contain" /><ImagePlaceholder v-else type="client" :subject="client.name" :label="`${client.name} sample logo image`" class="h-28" sample /></div><h2 class="flex items-center gap-2 font-display font-semibold">{{ client.name }}<ExternalLink class="h-4 w-4 text-brand-600" /></h2></a><div v-else><div class="mb-4 flex h-28 items-center justify-center overflow-hidden rounded-xl bg-cream-100"><img v-if="client.logo" :src="client.logo" :alt="client.name" class="max-h-20 max-w-full object-contain" /><ImagePlaceholder v-else type="client" :subject="client.name" :label="`${client.name} sample logo image`" class="h-28" sample /></div><h2 class="font-display font-semibold">{{ client.name }}</h2></div><p v-if="client.country" class="mt-1 text-xs text-ink-500">{{ client.country }}</p><p v-if="client.description" class="mt-3 text-sm text-ink-600">{{ client.description }}</p></article></div></section>
    <section class="bg-cream-100 py-10"><div class="section flex flex-col justify-between gap-4 sm:flex-row sm:items-center"><div><h2 class="font-display text-2xl font-semibold">Become a sourcing partner</h2><p class="mt-1 text-ink-500">Share your product or buying requirements with our team.</p></div><RouterLink to="/contact" class="btn-primary">Contact us</RouterLink></div></section>
  </div>
</template>
