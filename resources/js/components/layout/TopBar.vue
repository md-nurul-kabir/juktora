<script setup>
import { computed } from 'vue'
import { useSiteStore } from '../../stores/site'
import { Facebook, Instagram, Linkedin, Youtube, Twitter, Share2, Phone, Mail } from 'lucide-vue-next'

const site = useSiteStore()
const icons = { facebook: Facebook, instagram: Instagram, linkedin: Linkedin, youtube: Youtube, x: Twitter }
const socials = computed(() => (site.social || []).map((item) => ({ ...item, icon: icons[item.name] || Share2 })))
</script>

<template>
  <div class="bg-brand-600 text-white text-xs" :style="{ fontSize: `${Number(site.settings.topbar_font_size) || 12}px` }">
    <div class="section min-h-9 flex items-center justify-between gap-4">
      <span :style="Number(site.settings.topbar_left_text_size) > 0 ? { fontSize: `${Number(site.settings.topbar_left_text_size)}px` } : undefined">{{ site.settings.topbar_text || site.settings.site_name || 'Garment sourcing and quality coordination' }}</span>
      <div class="hidden items-center gap-3 sm:flex"><a v-if="site.settings.phone" :href="`tel:${site.settings.phone}`" class="inline-flex items-center gap-1"><Phone class="h-3 w-3"/>{{site.settings.phone}}</a><a v-if="site.settings.email" :href="`mailto:${site.settings.email}`" class="inline-flex items-center gap-1"><Mail class="h-3 w-3"/>{{site.settings.email}}</a></div>
      <div class="flex items-center gap-3" aria-label="Social media links">
        <a v-for="item in socials" :key="item.name" :href="item.url" target="_blank" rel="noopener noreferrer" :aria-label="item.name" class="rounded p-1 hover:bg-white/15 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white">
          <component :is="item.icon" class="h-4 w-4" aria-hidden="true" />
        </a>
      </div>
    </div>
  </div>
</template>
