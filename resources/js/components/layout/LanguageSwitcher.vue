<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { localizePath } from '../../i18n/useLocalePath'
import { setLocale } from '../../i18n'

/** EN | বাং pill: swaps the /bn prefix, keeps path + query + hash, stores the choice. */
const props = defineProps({ dark: { type: Boolean, default: false } })
const route = useRoute()
const { locale, t } = useI18n()

const options = computed(() => [
    { code: 'en', label: 'EN', name: 'English', to: localizePath(route.fullPath, 'en') },
    { code: 'bn', label: 'বাং', name: 'বাংলা', to: localizePath(route.fullPath, 'bn') },
])

function choose(code) {
    setLocale(code, { persist: true })
}
</script>

<template>
    <div class="inline-flex items-center rounded-full border p-0.5 text-sm" :class="props.dark ? 'border-white/15' : 'border-line bg-surface'" role="group" :aria-label="t('a11y.language')">
        <router-link
            v-for="option in options"
            :key="option.code"
            :to="option.to"
            :lang="option.code"
            :hreflang="option.code"
            :title="option.name"
            :aria-current="locale === option.code ? 'true' : undefined"
            class="inline-flex h-8 min-w-[44px] items-center justify-center rounded-full px-3 font-semibold transition-colors duration-150"
            :class="locale === option.code ? 'bg-brand-600 text-on-brand' : props.dark ? 'text-white/70 hover:text-white' : 'text-ink-500 hover:text-ink-900'"
            @click="choose(option.code)"
        >
            {{ option.label }}
        </router-link>
    </div>
</template>
