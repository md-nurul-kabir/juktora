<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'
import { ArrowUp } from 'lucide-vue-next'
const visible = ref(false)
const update = () => { visible.value = window.scrollY > 300 }
const scrollToTop = () => window.scrollTo({ top: 0, behavior: 'smooth' })
onMounted(() => window.addEventListener('scroll', update, { passive: true }))
onBeforeUnmount(() => window.removeEventListener('scroll', update))
</script>

<template>
  <button v-if="visible" type="button" aria-label="Back to top" class="fixed bottom-5 right-5 z-40 rounded-full bg-brand-600 p-3 text-white shadow-lg hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600" @click="scrollToTop"><ArrowUp class="h-5 w-5" /></button>
</template>
