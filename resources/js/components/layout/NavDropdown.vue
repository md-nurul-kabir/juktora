<script setup>
import { ref, onBeforeUnmount } from 'vue'
import { ChevronDown } from 'lucide-vue-next'
import { RouterLink } from 'vue-router'

defineProps({ categories: { type: Array, default: () => [] } })
const open = ref(false)
let closeTimer
function scheduleClose() { closeTimer = setTimeout(() => { open.value = false }, 150) }
function cancelClose() { clearTimeout(closeTimer) }
onBeforeUnmount(() => clearTimeout(closeTimer))
</script>

<template>
  <div class="relative" @mouseenter="cancelClose" @mouseleave="scheduleClose" @focusin="cancelClose" @focusout="scheduleClose">
    <button type="button" class="inline-flex items-center gap-1 py-3 hover:text-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-600" :aria-expanded="open" aria-haspopup="true" @click="open = !open" @keydown.escape="open = false">
      Products <ChevronDown class="h-4 w-4" />
    </button>
    <div v-if="open" class="absolute left-0 top-full z-50 min-w-56 rounded-xl border border-cream-200 bg-white p-2 shadow-xl" role="menu">
      <RouterLink to="/products" role="menuitem" class="block rounded-lg px-3 py-2 hover:bg-cream-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-600" @click="open = false">All products</RouterLink>
      <RouterLink v-for="category in categories" :key="category.id" :to="{ path: '/products', query: { category: category.slug } }" role="menuitem" class="block rounded-lg px-3 py-2 hover:bg-cream-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-600" @click="open = false">{{ category.name }}</RouterLink>
    </div>
  </div>
</template>
