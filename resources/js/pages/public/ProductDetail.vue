<script setup>
import { ref, watch, computed } from 'vue'
import { useRoute } from 'vue-router'
import { ChevronRight } from 'lucide-vue-next'
import api from '../../lib/api'
import { useSeo } from '../../composables/useSeo'
import ProductCard from '../../components/ui/ProductCard.vue'
import ImagePlaceholder from '../../components/ui/ImagePlaceholder.vue'

const route = useRoute()
const product = ref(null)
const notFound = ref(false)
async function load() {
  notFound.value = false
  try { const { data } = await api.get(`/api/v1/products/${route.params.slug}`); product.value = data.data }
  catch { notFound.value = true; product.value = null }
}
watch(() => route.params.slug, load, { immediate: true })
useSeo(computed(() => product.value?.name || 'Product'), computed(() => product.value?.description || 'Product details and sourcing enquiries.'))
</script>

<template>
  <section v-if="product" class="section py-10">
    <nav class="mb-7 flex items-center gap-2 text-sm text-ink-500"><RouterLink to="/products" class="hover:text-brand-700">Products</RouterLink><ChevronRight class="h-4 w-4" /><RouterLink v-if="product.category" :to="{ path: '/products', query: { category: product.category.slug } }" class="hover:text-brand-700">{{ product.category.name }}</RouterLink><ChevronRight v-if="product.category" class="h-4 w-4" /><span class="text-ink-900">{{ product.name }}</span></nav>
    <div class="grid gap-9 md:grid-cols-2">
      <div class="aspect-square overflow-hidden rounded-2xl bg-cream-100"><img v-if="product.image" :src="product.image" :alt="product.name" class="h-full w-full object-cover" /><ImagePlaceholder v-else type="product" :subject="product.name" :label="`${product.name} sample image`" sample /></div>
      <div class="py-2"><p class="font-semibold uppercase tracking-wide text-brand-700">{{ [product.category?.name, product.subcategory].filter(Boolean).join(' · ') }}</p><h1 class="mt-2 font-display text-3xl font-semibold tracking-tight">{{ product.name }}</h1>
        <dl class="mt-7 divide-y divide-cream-200 border-y border-cream-200 text-sm">
          <div v-for="[label, value] in [['Fabrication', product.fabrication], ['GSM range', product.gsm_range], ['MOQ', product.moq]].filter(([, value]) => value)" :key="label" class="flex gap-3 py-3"><dt class="w-32 shrink-0 text-ink-500">{{ label }}</dt><dd class="font-medium">{{ value }}</dd></div>
        </dl>
        <div v-if="product.description" class="prose prose-green mt-7 max-w-none" v-html="product.description" />
        <RouterLink :to="{ path: '/contact', query: { product: product.slug } }" class="btn-primary mt-8">Request a quote</RouterLink>
      </div>
    </div>
  </section>
  <div v-else-if="notFound" class="section py-20 text-center text-ink-500">Product not found.</div>
  <section v-if="product?.related?.length" class="section pb-14"><h2 class="mb-5 font-display text-2xl font-semibold">Related products</h2><div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4"><ProductCard v-for="item in product.related" :key="item.id" :product="item" /></div></section>
</template>
