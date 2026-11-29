<script setup>
import { nextTick, onBeforeUnmount, ref, watch } from 'vue'
import { X } from 'lucide-vue-next'

/** Accessible dialog: Esc closes, focus is trapped inside and restored on close. */
const props = defineProps({
    open: { type: Boolean, default: false },
    title: { type: String, default: '' },
    size: { type: String, default: 'md' }, // md | lg | full | sheet (full-screen drawer)
    dark: { type: Boolean, default: false },
    closeLabel: { type: String, default: 'Close' },
})
const emit = defineEmits(['close'])
const panel = ref(null)
let previouslyFocused = null

const FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'

function focusables() {
    return panel.value ? [...panel.value.querySelectorAll(FOCUSABLE)].filter((el) => !el.hasAttribute('aria-hidden')) : []
}

function onKeydown(event) {
    if (!props.open) return
    if (event.key === 'Escape') {
        event.preventDefault()
        emit('close')
        return
    }
    if (event.key !== 'Tab') return
    const items = focusables()
    if (!items.length) {
        event.preventDefault()
        panel.value?.focus()
        return
    }
    const first = items[0]
    const last = items[items.length - 1]
    if (event.shiftKey && document.activeElement === first) {
        event.preventDefault()
        last.focus()
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault()
        first.focus()
    }
}

watch(
    () => props.open,
    async (open) => {
        if (typeof document === 'undefined') return
        if (open) {
            previouslyFocused = document.activeElement
            document.addEventListener('keydown', onKeydown)
            document.body.style.overflow = 'hidden'
            await nextTick()
            ;(focusables()[0] || panel.value)?.focus()
        } else {
            document.removeEventListener('keydown', onKeydown)
            document.body.style.overflow = ''
            previouslyFocused?.focus?.()
        }
    },
    { immediate: true },
)

onBeforeUnmount(() => {
    document.removeEventListener('keydown', onKeydown)
    document.body.style.overflow = ''
})

defineExpose({ onKeydown })
</script>

<template>
    <Teleport to="body">
        <div v-if="open" class="fixed inset-0 z-[70] flex items-center justify-center" :class="[size === 'sheet' ? '' : 'p-4', dark ? 'bg-ink-900/90' : 'bg-ink-900/40']" @mousedown.self="emit('close')">
            <div
                ref="panel"
                role="dialog"
                aria-modal="true"
                :aria-label="title || undefined"
                tabindex="-1"
                class="relative max-h-full w-full overflow-y-auto outline-none"
                :class="[size === 'sheet' ? 'fixed inset-0 max-h-none bg-surface' : size === 'full' ? 'max-w-6xl' : size === 'lg' ? 'max-w-3xl' : 'max-w-lg', dark || size === 'sheet' ? '' : 'card card-pad shadow-pop']"
            >
                <div v-if="title && !dark && size !== 'sheet'" class="mb-4 flex items-start justify-between gap-4">
                    <h2 class="h3">{{ title }}</h2>
                    <button type="button" class="icon-btn -mr-2 -mt-2" :aria-label="closeLabel" @click="emit('close')"><X class="h-5 w-5" :stroke-width="1.75" /></button>
                </div>
                <slot />
            </div>
        </div>
    </Teleport>
</template>
