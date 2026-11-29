<script setup>
import { useI18n } from 'vue-i18n'

defineProps({ clients: { type: Array, default: () => [] } })
const { t } = useI18n()
</script>

<template>
    <section v-if="clients.length" class="border-y border-line bg-surface py-10">
        <div class="container-site flex flex-col items-center gap-6 md:flex-row md:gap-10">
            <p class="eyebrow shrink-0 text-ink-500">{{ t('home.clients_title') }}</p>
            <ul class="flex flex-1 flex-wrap items-center justify-center gap-x-10 gap-y-6 md:justify-start">
                <li v-for="client in clients" :key="client.id">
                    <component :is="client.website ? 'a' : 'span'" :href="client.website || undefined" :target="client.website ? '_blank' : undefined" rel="noopener noreferrer" class="block opacity-70 grayscale transition duration-150 hover:opacity-100 hover:grayscale-0">
                        <img v-if="client.logo" :src="client.logo" :alt="client.name" loading="lazy" class="h-8 w-auto max-w-[140px] object-contain" />
                        <span v-else class="font-display text-lg font-semibold text-ink-500">{{ client.name }}</span>
                    </component>
                </li>
            </ul>
        </div>
    </section>
</template>
