<script setup>
import { ref, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import { ChevronDown, X } from 'lucide-vue-next'
import LocalizedLink from '../ui/LocalizedLink.vue'
import AppButton from '../ui/AppButton.vue'
import BrandMark from '../ui/BrandMark.vue'
import LanguageSwitcher from './LanguageSwitcher.vue'
import Modal from '../ui/Modal.vue'
import { iconFor } from '../../lib/icons'

/** Mobile drawer with an accordion for Services. Reuses Modal for focus trap + Esc. */
const props = defineProps({ open: { type: Boolean, default: false }, services: { type: Array, default: () => [] }, links: { type: Array, default: () => [] }, ctaLabel: { type: String, default: '' }, ctaTo: { type: [String, Object], default: '/contact' } })
const emit = defineEmits(['close'])
const { t } = useI18n()
const servicesOpen = ref(false)
watch(() => props.open, (open) => !open && (servicesOpen.value = false))
</script>

<template>
    <Modal :open="open" dark :title="t('nav.primary')" :close-label="t('a11y.close_menu')" @close="emit('close')">
        <div class="fixed inset-0 flex flex-col overflow-y-auto bg-surface" @click.self="emit('close')">
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-line px-4">
                <LocalizedLink to="/" class="inline-flex" @click="emit('close')"><BrandMark :label="t('footer.technologies')" /></LocalizedLink>
                <button type="button" class="icon-btn" :aria-label="t('a11y.close_menu')" @click="emit('close')"><X class="h-5 w-5" :stroke-width="1.75" /></button>
            </div>
            <nav class="flex-1 px-4 py-4" :aria-label="t('nav.primary')">
                <ul class="divide-y divide-line">
                    <li>
                        <button type="button" class="flex w-full items-center justify-between py-4 text-left font-display text-lg font-semibold text-ink-900" :aria-expanded="servicesOpen ? 'true' : 'false'" aria-controls="mobile-services" @click="servicesOpen = !servicesOpen">
                            {{ t('nav.services') }}
                            <ChevronDown class="h-5 w-5 text-ink-400 transition-transform duration-150" :class="servicesOpen ? 'rotate-180' : ''" :stroke-width="1.75" aria-hidden="true" />
                        </button>
                        <ul v-show="servicesOpen" id="mobile-services" class="space-y-1 pb-4">
                            <li v-for="service in services" :key="service.id">
                                <LocalizedLink :to="{ name: 'service', params: { slug: service.slug } }" class="flex items-center gap-3 rounded-xl px-2 py-2.5 text-[15px] text-ink-700 hover:bg-bg" @click="emit('close')">
                                    <component :is="iconFor(service.icon)" class="h-[18px] w-[18px] shrink-0 text-brand-text" :stroke-width="1.75" aria-hidden="true" />
                                    {{ service.title }}
                                </LocalizedLink>
                            </li>
                            <li>
                                <LocalizedLink :to="{ name: 'services' }" class="block px-2 py-2.5 text-[15px] font-semibold text-brand-text" @click="emit('close')">{{ t('nav.view_all_services') }} →</LocalizedLink>
                            </li>
                        </ul>
                    </li>
                    <li v-for="link in links" :key="link.label">
                        <LocalizedLink :to="link.to" class="block py-4 font-display text-lg font-semibold text-ink-900" @click="emit('close')">{{ link.label }}</LocalizedLink>
                    </li>
                </ul>
            </nav>
            <div class="space-y-4 border-t border-line px-4 py-5">
                <LanguageSwitcher />
                <AppButton :to="ctaTo" size="lg" arrow class="w-full" @click="emit('close')">{{ ctaLabel }}</AppButton>
            </div>
        </div>
    </Modal>
</template>
