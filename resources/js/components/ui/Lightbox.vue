<script setup>
import { computed, onBeforeUnmount, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import { ChevronLeft, ChevronRight, X } from 'lucide-vue-next'
import Modal from './Modal.vue'

/** Gallery viewer: ← → navigate, Esc closes, focus trapped (via Modal). */
const props = defineProps({
    images: { type: Array, default: () => [] }, // [{ url, alt, caption, width, height }]
    index: { type: Number, default: 0 },
    open: { type: Boolean, default: false },
})
const emit = defineEmits(['close', 'update:index'])
const { t } = useI18n()
const current = computed(() => props.images[props.index] || null)

function go(delta) {
    if (props.images.length < 2) return
    emit('update:index', (props.index + delta + props.images.length) % props.images.length)
}

function onKey(event) {
    if (!props.open) return
    if (event.key === 'ArrowRight') go(1)
    if (event.key === 'ArrowLeft') go(-1)
}

watch(() => props.open, (open) => (open ? document.addEventListener('keydown', onKey) : document.removeEventListener('keydown', onKey)), { immediate: true })
onBeforeUnmount(() => document.removeEventListener('keydown', onKey))
</script>

<template>
    <Modal :open="open" dark size="full" :title="t('a11y.image_viewer')" :close-label="t('buttons.close')" @close="emit('close')">
        <figure v-if="current" class="relative flex flex-col items-center">
            <img :src="current.url" :alt="current.alt || ''" :width="current.width || undefined" :height="current.height || undefined" class="max-h-[78vh] w-auto rounded-xl object-contain" />
            <figcaption class="mt-4 flex w-full items-center justify-between gap-4 text-sm text-white/80">
                <span>{{ current.caption || current.alt || '' }}</span>
                <span v-if="images.length > 1" class="shrink-0 tabular-nums">{{ index + 1 }} / {{ images.length }}</span>
            </figcaption>
        </figure>
        <button type="button" class="absolute right-0 top-0 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-white hover:bg-white/20" :aria-label="t('buttons.close')" @click="emit('close')">
            <X class="h-5 w-5" :stroke-width="1.75" />
        </button>
        <template v-if="images.length > 1">
            <button type="button" class="absolute left-0 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-xl bg-white/10 text-white hover:bg-white/20" :aria-label="t('a11y.previous_image')" @click="go(-1)">
                <ChevronLeft class="h-5 w-5" :stroke-width="1.75" />
            </button>
            <button type="button" class="absolute right-0 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-xl bg-white/10 text-white hover:bg-white/20" :aria-label="t('a11y.next_image')" @click="go(1)">
                <ChevronRight class="h-5 w-5" :stroke-width="1.75" />
            </button>
        </template>
    </Modal>
</template>
