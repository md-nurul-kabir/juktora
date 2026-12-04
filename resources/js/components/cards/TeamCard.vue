<script setup>
import { useI18n } from 'vue-i18n'
import { Github, Globe, Linkedin, Mail, Twitter, Facebook } from 'lucide-vue-next'
import BrandIcon from '../ui/BrandIcon.vue'
import Avatar from '../ui/Avatar.vue'

defineProps({ member: { type: Object, required: true } })
const { t } = useI18n()
const linkIcons = { website: Globe, linkedin: Linkedin, github: Github, x: Twitter, facebook: Facebook, email: Mail }
const linkNames = { website: 'Website', linkedin: 'LinkedIn', github: 'GitHub', x: 'X', facebook: 'Facebook', email: 'Email', fiverr: 'Fiverr' }
</script>

<template>
    <!-- centred profile: round photo, name, role, short bio, round link buttons -->
    <article class="flex h-full flex-col items-center rounded-2xl border border-line bg-surface/60 px-5 py-6 text-center transition duration-150 hover:shadow-soft">
        <div class="h-24 w-24 shrink-0 overflow-hidden rounded-full bg-surface-alt ring-4 ring-brand-50">
            <img v-if="member.photo" :src="member.photo" :alt="member.name" loading="lazy" width="256" height="256" class="h-full w-full object-cover" />
            <div v-else class="flex h-full items-center justify-center"><Avatar :name="member.name" size="h-20 w-20 text-2xl" /></div>
        </div>
        <h3 class="mt-4 font-display text-[17px] font-semibold leading-snug text-ink-900">{{ member.name }}</h3>
        <p v-if="member.position" class="mt-1 text-sm font-semibold leading-snug text-brand-text">{{ member.position }}</p>
        <p v-if="member.bio" class="mt-2 line-clamp-4 text-sm leading-relaxed text-ink-500">{{ member.bio }}</p>
        <ul v-if="member.links?.length" class="mt-auto flex justify-center gap-2 pt-4" :aria-label="t('team.links', { name: member.name })">
            <li v-for="link in member.links" :key="link.type + link.url">
                <a :href="link.url" :target="link.type === 'email' ? undefined : '_blank'" rel="noopener noreferrer" class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-600 text-on-brand transition-colors duration-150 hover:bg-brand-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600" :aria-label="`${linkNames[link.type] || link.type} — ${member.name}`">
                    <BrandIcon v-if="['linkedin', 'fiverr'].includes(link.type)" :name="link.type" class="h-4 w-4" />
                    <component :is="linkIcons[link.type] || Globe" v-else class="h-4 w-4" :stroke-width="2" aria-hidden="true" />
                </a>
            </li>
        </ul>
    </article>
</template>
