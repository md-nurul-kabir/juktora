<script setup>
import { nextTick, onBeforeUnmount, ref } from 'vue'
import { useI18n } from 'vue-i18n'
import { ArrowRight, ArrowUpRight, ChevronDown } from 'lucide-vue-next'
import LocalizedLink from '../ui/LocalizedLink.vue'
import { iconFor } from '../../lib/icons'

/** Two-column services menu: hover (150 ms intent), click/touch and keyboard. */
const props = defineProps({ services: { type: Array, default: () => [] }, active: { type: Boolean, default: false } })
const { t } = useI18n()
const open = ref(false)
const root = ref(null)
const trigger = ref(null)
const panel = ref(null)
let timer = null

function setOpen(value, delay = 0) {
    clearTimeout(timer)
    timer = setTimeout(() => (open.value = value), delay)
}

async function openAndFocus() {
    clearTimeout(timer)
    open.value = true
    await nextTick()
    panel.value?.querySelector('a')?.focus()
}

function close(focusTrigger = false) {
    clearTimeout(timer)
    open.value = false
    if (focusTrigger) trigger.value?.focus()
}

function onTriggerKey(event) {
    if (event.key === 'ArrowDown') {
        event.preventDefault()
        openAndFocus()
    } else if (event.key === 'Escape') {
        close(true)
    }
}

function onPanelKey(event) {
    const links = [...(panel.value?.querySelectorAll('a') || [])]
    const index = links.indexOf(document.activeElement)
    if (event.key === 'Escape') {
        event.preventDefault()
        close(true)
    } else if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault()
        const next = event.key === 'ArrowDown' ? (index + 1) % links.length : (index - 1 + links.length) % links.length
        links[next]?.focus()
    }
}

function onFocusOut(event) {
    if (!root.value?.contains(event.relatedTarget)) close()
}

function onDocumentClick(event) {
    if (open.value && !root.value?.contains(event.target)) close()
}
document.addEventListener('click', onDocumentClick)
onBeforeUnmount(() => {
    clearTimeout(timer)
    document.removeEventListener('click', onDocumentClick)
})

defineExpose({ open, close })
</script>

<template>
    <div ref="root" class="relative" @mouseenter="setOpen(true, 150)" @mouseleave="setOpen(false, 150)" @focusout="onFocusOut">
        <button
            ref="trigger"
            type="button"
            class="inline-flex h-10 items-center gap-1 rounded-xl px-3 text-[15px] font-medium transition-colors duration-150"
            :class="open || props.active ? 'bg-brand-200/60 font-semibold text-brand-text' : 'text-ink-700 hover:text-ink-900'"
            :aria-expanded="open ? 'true' : 'false'"
            aria-controls="services-menu"
            aria-haspopup="true"
            @click="open ? close() : setOpen(true)"
            @keydown="onTriggerKey"
        >
            {{ t('nav.services') }}
            <ChevronDown class="h-4 w-4 transition-transform duration-150" :class="open ? 'rotate-180' : ''" :stroke-width="1.75" aria-hidden="true" />
        </button>

        <div v-show="open" id="services-menu" ref="panel" class="absolute left-1/2 top-full z-50 w-[680px] -translate-x-1/2 pt-3" @keydown="onPanelKey">
            <div class="card overflow-hidden shadow-pop">
                <ul class="grid grid-cols-2 gap-1 p-3">
                    <li v-for="service in props.services" :key="service.id">
                        <LocalizedLink :to="{ name: 'service', params: { slug: service.slug } }" class="group flex gap-3 rounded-xl p-3 transition-colors duration-150 hover:bg-bg focus:bg-bg" @click="close()">
                            <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-text">
                                <component :is="iconFor(service.icon)" class="h-[18px] w-[18px]" :stroke-width="1.75" aria-hidden="true" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-start justify-between gap-2 text-sm font-semibold text-ink-900">
                                    <span>{{ service.title }}</span>
                                    <ArrowUpRight class="mt-0.5 h-3.5 w-3.5 shrink-0 text-ink-400 transition-colors duration-150 group-hover:text-brand-text" :stroke-width="1.75" aria-hidden="true" />
                                </span>
                                <span v-if="service.short_description" class="mt-0.5 line-clamp-1 block text-[13px] text-ink-500">{{ service.short_description }}</span>
                            </span>
                        </LocalizedLink>
                    </li>
                </ul>
                <div class="flex items-center justify-between border-t border-line bg-bg px-6 py-3.5 text-sm font-semibold">
                    <LocalizedLink :to="{ name: 'services' }" class="inline-flex items-center gap-1.5 text-ink-900 hover:text-brand-text" @click="close()">
                        {{ t('nav.view_all_services') }} <ArrowRight class="h-4 w-4" :stroke-width="1.75" aria-hidden="true" />
                    </LocalizedLink>
                    <LocalizedLink :to="{ name: 'contact' }" class="text-brand-text hover:underline" @click="close()">{{ t('nav.free_consultation') }}</LocalizedLink>
                </div>
            </div>
        </div>
    </div>
</template>
