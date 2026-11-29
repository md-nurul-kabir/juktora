<script setup>
import { ref, computed } from 'vue'
import { RouterLink } from 'vue-router'
import { Search, Menu, X } from 'lucide-vue-next'
import { useSiteStore } from '../../stores/site'
import NavDropdown from './NavDropdown.vue'
import SearchOverlay from './SearchOverlay.vue'

const site = useSiteStore()
const drawer = ref(false)
const productsOpen = ref(false)
const searchOpen = ref(false)
const ctaLink = computed(() => site.settings.header_cta_link || '/contact')
const ctaExternal = computed(() => /^https?:\/\//i.test(ctaLink.value))
const logoWidth = computed(() => Number(site.settings.header_logo_width) > 0 ? `${Number(site.settings.header_logo_width)}px` : null)
const logoHeight = computed(() => Number(site.settings.header_logo_height) > 0 ? `${Number(site.settings.header_logo_height)}px` : null)
const nav = [
  { to: '/', label: 'Home' }, { to: '/about', label: 'About' },
  { to: '/quality', label: 'Quality' }, { to: '/clients', label: 'Clients' }, { to: '/posts', label: 'Posts' },
]
</script>

<template>
  <header class="sticky top-0 z-50 border-b border-cream-200 bg-white/95 shadow-sm backdrop-blur">
    <div class="section flex min-h-[72px] items-center justify-between gap-4 py-2">
      <RouterLink to="/" class="flex w-36 shrink-0 flex-col items-start justify-center rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-600 sm:w-44" :style="logoWidth ? { width: logoWidth } : undefined" aria-label="Home">
        <img :src="site.settings.site_logo || '/images/bd-knitwears-logo.svg'" :alt="site.settings.site_name || 'BD Knitwears'" class="w-full object-contain object-left" :class="logoHeight ? '' : 'h-10'" :style="logoHeight ? { height: logoHeight } : undefined" />
      </RouterLink>

      <nav class="hidden min-w-0 flex-1 items-center justify-center gap-4 text-sm font-medium text-ink-700 xl:gap-6 lg:flex" aria-label="Main navigation">
        <RouterLink v-for="item in nav.slice(0, 2)" :key="item.label" :to="item.to" class="hover:text-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-600">{{ item.label }}</RouterLink>
        <NavDropdown :categories="site.categories" />
        <RouterLink v-for="item in nav.slice(2)" :key="item.label" :to="item.to" class="hover:text-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-600">{{ item.label }}</RouterLink>
      </nav>

      <div class="hidden shrink-0 items-center gap-2 lg:flex">
        <button class="icon-btn" aria-label="Open search" @click="searchOpen = true"><Search class="h-5 w-5" /></button>
        <a v-if="/^https?:\/\//i.test(ctaLink)" :href="ctaLink" class="btn-primary btn-sm">{{ site.settings.header_cta_label || 'Get a quote' }}</a>
        <RouterLink v-else :to="ctaLink" class="btn-primary btn-sm">{{ site.settings.header_cta_label || 'Get a quote' }}</RouterLink>
      </div>
      <div class="flex items-center gap-1 lg:hidden">
        <button class="icon-btn" aria-label="Open search" @click="searchOpen = true"><Search class="h-5 w-5" /></button>
        <button class="icon-btn" :aria-label="drawer ? 'Close menu' : 'Open menu'" :aria-expanded="drawer" @click="drawer = !drawer"><X v-if="drawer" class="h-5 w-5" /><Menu v-else class="h-5 w-5" /></button>
      </div>
    </div>

    <nav v-if="drawer" class="border-t border-cream-200 bg-white px-4 py-3 lg:hidden" aria-label="Mobile navigation">
      <RouterLink v-for="item in nav.slice(0, 2)" :key="item.label" :to="item.to" class="block rounded-lg px-3 py-2 hover:bg-cream-100" @click="drawer = false">{{ item.label }}</RouterLink>
      <button class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left hover:bg-cream-100" :aria-expanded="productsOpen" @click="productsOpen = !productsOpen">Products <span aria-hidden="true">{{ productsOpen ? '−' : '+' }}</span></button>
      <div v-if="productsOpen" class="ml-3 border-l border-cream-200 pl-3">
        <RouterLink to="/products" class="block rounded-lg px-3 py-2" @click="drawer = false">All products</RouterLink>
        <RouterLink v-for="category in site.categories" :key="category.id" :to="{ path: '/products', query: { category: category.slug } }" class="block rounded-lg px-3 py-2" @click="drawer = false">{{ category.name }}</RouterLink>
      </div>
      <RouterLink v-for="item in nav.slice(2)" :key="item.label" :to="item.to" class="block rounded-lg px-3 py-2 hover:bg-cream-100" @click="drawer = false">{{ item.label }}</RouterLink>
      <a v-if="ctaExternal" :href="ctaLink" class="btn-primary mt-3 w-full" @click="drawer = false">{{ site.settings.header_cta_label || 'Get a quote' }}</a><RouterLink v-else :to="ctaLink" class="btn-primary mt-3 w-full" @click="drawer = false">{{ site.settings.header_cta_label || 'Get a quote' }}</RouterLink>
    </nav>
    <SearchOverlay v-if="searchOpen" @close="searchOpen = false" />
  </header>
</template>
