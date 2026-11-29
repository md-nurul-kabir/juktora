<script setup>
import { computed } from 'vue'
import { RouterLink } from 'vue-router'
import { MapPin, Phone, Mail, Share2, ArrowUpRight, Facebook, Instagram, Linkedin, Youtube, Twitter } from 'lucide-vue-next'
import { useSiteStore } from '../../stores/site'
import ImagePlaceholder from '../ui/ImagePlaceholder.vue'

const site = useSiteStore()
const products = computed(() => site.footer?.col2?.products || [])
const trending = computed(() => site.footer?.col3?.posts || [])
const settings = computed(() => site.settings || {})
const socialIcons = { facebook: Facebook, instagram: Instagram, linkedin: Linkedin, youtube: Youtube, x: Twitter }
</script>

<template>
  <footer class="mt-16 border-t-4 border-brand-600 bg-footer text-white">
    <div class="section grid gap-10 py-12 md:grid-cols-2 xl:grid-cols-3">
      <section>
        <RouterLink to="/" class="mb-4 inline-flex items-center gap-3">
          <img :src="settings.site_logo || '/images/bd-knitwears-logo.svg'" :alt="settings.site_name || 'BD Knitwears'" class="h-10 w-44 object-contain object-left" />
        </RouterLink>
        <p class="max-w-sm text-sm leading-6 text-white/75">{{ settings.footer_about_text || settings.site_tagline }}</p>
        <ul class="mt-5 space-y-2 text-sm text-white/75">
          <li v-if="settings.address" class="flex gap-2"><MapPin class="mt-0.5 h-4 w-4 shrink-0" />{{ settings.address }}</li>
          <li v-if="settings.phone" class="flex gap-2"><Phone class="h-4 w-4 shrink-0" /><a :href="`tel:${settings.phone}`">{{ settings.phone }}</a></li>
          <li v-if="settings.email" class="flex gap-2"><Mail class="h-4 w-4 shrink-0" /><a :href="`mailto:${settings.email}`">{{ settings.email }}</a></li>
          <li v-if="settings.secondary_email" class="flex gap-2"><Mail class="h-4 w-4 shrink-0" /><a :href="`mailto:${settings.secondary_email}`">{{ settings.secondary_email }}</a></li>
        </ul>
        <div class="mt-4 flex gap-3">
          <a v-for="item in site.social" :key="item.name" :href="item.url" :aria-label="item.name" target="_blank" rel="noopener noreferrer" class="rounded p-2 text-white/80 hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"><component :is="socialIcons[item.name] || Share2" class="h-4 w-4" /></a>
        </div>
      </section>
      <section>
        <h2 class="mb-4 border-b border-white/20 pb-3 font-display text-base font-semibold">{{ site.footer?.col2?.title || 'Garments & Clothing' }}</h2>
        <ul class="divide-y divide-white/10">
          <li v-for="item in products" :key="item.id" class="py-3">
            <div class="flex gap-3">
              <div class="h-14 w-16 shrink-0 overflow-hidden rounded-lg bg-white/10">
                <img v-if="item.image" :src="item.image" :alt="item.name" class="h-full w-full object-cover" />
                <ImagePlaceholder v-else type="product" :subject="item.name" :label="`${item.name} sample image`" sample />
              </div>
              <span><RouterLink v-if="item.category" :to="{ path: '/products', query: { category: item.category.slug } }" class="block text-xs text-brand-300">{{ item.category.name }}</RouterLink><RouterLink :to="`/products/${item.slug}`" class="line-clamp-2 text-sm font-medium">{{ item.name }}</RouterLink></span>
            </div>
          </li>
        </ul>
      </section>
      <section>
        <h2 class="mb-4 border-b border-white/20 pb-3 font-display text-base font-semibold">{{ site.footer?.col3?.title || 'Trending' }}</h2>
        <ol class="space-y-4">
          <li v-for="(item, index) in trending" :key="item.id" class="flex gap-3">
            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-600 text-xs font-bold">{{ index + 1 }}</span>
            <RouterLink :to="`/posts/${item.slug}`" class="text-sm font-medium hover:text-brand-300">{{ item.title }}<small class="mt-1 block text-white/50">{{ item.categories?.map((c) => c.name).join(' · ') }}</small></RouterLink>
          </li>
        </ol>
      </section>
    </div>
    <div class="border-t border-white/15">
      <div class="section flex flex-col gap-3 py-4 text-xs text-white/65 sm:flex-row sm:items-center sm:justify-between">
        <span>{{ settings.footer_copyright || `© ${new Date().getFullYear()} ${settings.site_name || 'BD Knitwears'}` }}</span>
        <div class="flex gap-4"><RouterLink to="/faq" class="hover:text-white">FAQ</RouterLink><RouterLink to="/contact" class="hover:text-white">Contact</RouterLink><RouterLink to="/login" class="hover:text-white">Admin</RouterLink></div>
        <RouterLink to="#top" class="inline-flex items-center gap-1 hover:text-white">Back to top <ArrowUpRight class="h-3 w-3" /></RouterLink>
      </div>
    </div>
  </footer>
</template>
