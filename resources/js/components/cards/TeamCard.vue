<script setup>
import { useI18n } from 'vue-i18n'
import { Github, Globe, Linkedin, Mail, Twitter, Facebook } from 'lucide-vue-next'
import Avatar from '../ui/Avatar.vue'

defineProps({ member: { type: Object, required: true } })
const { t } = useI18n()
const linkIcons = { website: Globe, linkedin: Linkedin, github: Github, x: Twitter, facebook: Facebook, email: Mail }
const linkNames = { website: 'Website', linkedin: 'LinkedIn', github: 'GitHub', x: 'X', facebook: 'Facebook', email: 'Email' }
</script>

<template>
    <article class="card flex h-full flex-col overflow-hidden">
        <div class="aspect-[4/3] border-b border-line bg-surface-alt">
            <img v-if="member.photo" :src="member.photo" :alt="member.name" loading="lazy" width="600" height="450" class="h-full w-full object-cover" />
            <div v-else class="flex h-full items-center justify-center"><Avatar :name="member.name" size="h-20 w-20 text-2xl" /></div>
        </div>
        <div class="flex flex-1 flex-col p-6">
            <h3 class="h3">{{ member.name }}</h3>
            <p v-if="member.position" class="mt-1 text-[15px] font-medium text-brand-text">{{ member.position }}</p>
            <p v-if="member.bio" class="mt-3 line-clamp-3 text-[15px] text-ink-500">{{ member.bio }}</p>
            <ul v-if="member.links?.length" class="mt-auto flex gap-1.5 pt-5" :aria-label="t('team.links', { name: member.name })">
                <li v-for="link in member.links" :key="link.type + link.url">
                    <a :href="link.url" :target="link.type === 'email' ? undefined : '_blank'" rel="noopener noreferrer" class="icon-btn h-9 w-9 border border-line" :aria-label="`${linkNames[link.type] || link.type} — ${member.name}`">
                        <component :is="linkIcons[link.type] || Globe" class="h-4 w-4" :stroke-width="1.75" aria-hidden="true" />
                    </a>
                </li>
            </ul>
        </div>
    </article>
</template>
