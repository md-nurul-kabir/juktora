<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue'
import { ChevronLeft, ChevronRight, Pause, Play } from 'lucide-vue-next'

const props = defineProps({
  slides: { type: Array, default: () => [] },
  autoplay: { type: Boolean, default: false },
  interval: { type: Number, default: 2500 },
  loop: { type: Boolean, default: true },
  itemsPerView: { type: Number, default: 1 },
  label: { type: String, default: 'Featured content' },
})
const index = ref(0)
const perView = ref(props.itemsPerView)
const paused = ref(false)
const hovering = ref(false)
const focused = ref(false)
const reducedMotion = ref(false)
const startX = ref(null)
let timer
let mediaQuery
const onMotionChange = (event) => { reducedMotion.value = event.matches }
const pageCount = computed(() => Math.max(1, Math.ceil(props.slides.length / perView.value)))
const currentPage = computed(() => index.value >= Math.max(0, props.slides.length - perView.value) ? pageCount.value - 1 : Math.floor(index.value / perView.value))
const canControl = computed(() => props.slides.length > perView.value)
const offset = computed(() => index.value * (100 / perView.value))
function updatePerView() {
  if (window.innerWidth < 640) perView.value = 1
  else if (window.innerWidth < 1024) perView.value = Math.min(2, props.itemsPerView)
  else perView.value = props.itemsPerView
  index.value = Math.min(index.value, Math.max(0, props.slides.length - perView.value))
}
function go(page) {
  if (!props.slides.length) return
  const max = Math.max(0, props.slides.length - perView.value)
  const target = Math.min(page * perView.value, max)
  index.value = Math.max(0, target)
}
function next() {
  const max = Math.max(0, props.slides.length - perView.value)
  if (index.value >= max) { if (props.loop) index.value = 0; return }
  index.value = Math.min(index.value + perView.value, max)
}
function previous() {
  if (index.value === 0) { if (props.loop) index.value = Math.max(0, props.slides.length - perView.value); return }
  index.value = Math.max(0, index.value - perView.value)
}
function stop() { clearInterval(timer); timer = undefined }
function start() {
  stop()
  if (props.autoplay && canControl.value && !paused.value && !hovering.value && !focused.value) timer = setInterval(next, props.interval)
}
function keydown(event) {
  if (event.key === 'ArrowRight') { event.preventDefault(); next() }
  if (event.key === 'ArrowLeft') { event.preventDefault(); previous() }
}
function touchStart(event) { startX.value = event.changedTouches[0]?.clientX }
function touchEnd(event) {
  if (startX.value === null) return
  const delta = event.changedTouches[0].clientX - startX.value
  if (Math.abs(delta) > 40) delta < 0 ? next() : previous()
  startX.value = null
}
watch([() => props.slides.length, canControl, paused, reducedMotion], start)
onMounted(() => {
  mediaQuery = window.matchMedia('(prefers-reduced-motion: reduce)')
  reducedMotion.value = mediaQuery.matches
  mediaQuery.addEventListener?.('change', onMotionChange)
  updatePerView()
  window.addEventListener('resize', updatePerView)
  start()
})
onBeforeUnmount(() => { stop(); window.removeEventListener('resize', updatePerView); mediaQuery?.removeEventListener?.('change', onMotionChange) })
</script>

<template>
  <section class="relative" role="region" aria-roledescription="carousel" :aria-label="label" tabindex="0" @keydown="keydown" @mouseenter="hovering = true; stop()" @mouseleave="hovering = false; start()" @focusin="focused = true; stop()" @focusout="focused = false; start()" @touchstart.passive="touchStart" @touchend.passive="touchEnd">
    <div class="overflow-hidden rounded-2xl">
      <div class="flex" :style="{ transform: `translateX(-${offset}%)`, transition: reducedMotion ? 'none' : 'transform 350ms ease' }">
        <div v-for="(slide, slideIndex) in slides" :key="slide.id || slide.slug || slideIndex" class="shrink-0" :style="{ width: `${100 / perView}%` }"><slot :slide="slide" :index="slideIndex" /></div>
      </div>
    </div>
    <div v-if="canControl" class="mt-3 flex items-center justify-center gap-2">
      <button type="button" class="icon-btn" :aria-label="`Previous ${label}`" @click="previous"><ChevronLeft class="h-5 w-5" /></button>
      <button v-for="page in pageCount" :key="page" type="button" class="h-2.5 w-2.5 rounded-full focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600" :class="currentPage === page - 1 ? 'bg-brand-600' : 'bg-cream-200'" :aria-label="`Go to ${label} page ${page}`" :aria-current="currentPage === page - 1 ? 'true' : undefined" @click="go(page - 1)" />
      <button type="button" class="icon-btn" :aria-label="`Next ${label}`" @click="next"><ChevronRight class="h-5 w-5" /></button>
      <button v-if="autoplay" type="button" class="icon-btn" :aria-label="paused ? 'Resume autoplay' : 'Pause autoplay'" @click="paused = !paused; start()"><Play v-if="paused" class="h-4 w-4" /><Pause v-else class="h-4 w-4" /></button>
    </div>
  </section>
</template>
