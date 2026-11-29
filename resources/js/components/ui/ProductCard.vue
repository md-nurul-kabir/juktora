<script setup>
import { computed } from 'vue'
import { RouterLink } from 'vue-router'
import CategoryChips from './CategoryChips.vue'
import ImagePlaceholder from './ImagePlaceholder.vue'
const props = defineProps({ product: { type: Object, required: true } })
const description = computed(() => String(props.product.description || '').replace(/<[^>]*>/g, ' ').replace(/&nbsp;/gi, ' ').replace(/\s+/g, ' ').trim())
</script>

<template>
  <article class="group overflow-hidden rounded-2xl border border-cream-200 bg-white transition hover:-translate-y-0.5 hover:shadow-lg">
    <RouterLink :to="`/products/${product.slug}`" class="block">
      <div class="relative aspect-[4/3] overflow-hidden bg-cream-100">
        <img v-if="product.image" :src="product.image" :alt="product.name" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" loading="lazy" />
        <ImagePlaceholder v-else type="product" :subject="product.name" :label="`${product.name} sample image`" sample />
        <CategoryChips class="absolute bottom-3 left-3" :categories="[product.category].filter(Boolean)" />
      </div>
      <div class="p-4 sm:p-5">
        <h3 class="line-clamp-2 min-h-12 font-display font-semibold leading-6 text-ink-900">{{ product.name }}</h3>
        <p class="mt-2 text-sm text-ink-500">{{ [product.subcategory, product.category?.name].filter(Boolean).join(' · ') || 'Apparel development and sourcing' }}</p>
        <p v-if="description" class="mt-3 line-clamp-4 text-sm leading-6 text-ink-700">{{ description }}</p>
        <dl v-if="product.fabrication || product.gsm_range || product.moq" class="mt-4 grid gap-x-4 gap-y-2 border-t border-cream-200 pt-3 text-xs sm:grid-cols-2">
          <div v-if="product.fabrication"><dt class="font-semibold uppercase tracking-wide text-ink-400">Fabric</dt><dd class="mt-0.5 text-ink-700">{{ product.fabrication }}</dd></div>
          <div v-if="product.gsm_range"><dt class="font-semibold uppercase tracking-wide text-ink-400">GSM</dt><dd class="mt-0.5 text-ink-700">{{ product.gsm_range }}</dd></div>
          <div v-if="product.moq"><dt class="font-semibold uppercase tracking-wide text-ink-400">MOQ</dt><dd class="mt-0.5 text-ink-700">{{ product.moq }}</dd></div>
        </dl>
        <span class="mt-4 inline-flex text-sm font-semibold text-brand-700">View product details <span aria-hidden="true" class="ml-1">→</span></span>
      </div>
    </RouterLink>
  </article>
</template>
