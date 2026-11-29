<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { Github, Facebook, Linkedin, Youtube, Twitter, Mail, Phone, MessageCircle, Clock, MapPin } from 'lucide-vue-next'
import { useSiteStore } from '../../stores/site'
import LocalizedLink from '../ui/LocalizedLink.vue'
import BrandMark from '../ui/BrandMark.vue'
import LanguageSwitcher from './LanguageSwitcher.vue'

const site = useSiteStore()
const { t } = useI18n()
const socialIcons = { linkedin: Linkedin, github: Github, facebook: Facebook, x: Twitter, youtube: Youtube }
const socialNames = { linkedin: 'LinkedIn', github: 'GitHub', facebook: 'Facebook', x: 'X', youtube: 'YouTube' }
const company = computed(() => [
    { label: t('nav.about'), to: { name: 'about' } },
    { label: t('nav.work'), to: { name: 'work' } },
    { label: t('nav.pricing'), to: { name: 'pricing' } },
    { label: t('nav.team'), to: { name: 'team' } },
    { label: t('nav.faq'), to: { name: 'faq' } },
    { label: t('nav.contact'), to: { name: 'contact' } },
    ...(site.features.insights ? [{ label: t('nav.insights'), to: { name: 'insights' } }] : []),
])
const year = new Date().getFullYear()
const copyright = computed(() => site.settings.footer_copyright || site.settings.site_name || 'Juktora Technologies')
</script>

<template>
    <footer class="bg-ink-footer text-white/70">
        <div class="container-site grid gap-10 py-16 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.2fr] lg:gap-12">
            <div>
                <LocalizedLink to="/" class="inline-flex"><BrandMark dark :label="t('footer.technologies')" /></LocalizedLink>
                <p v-if="site.settings.footer_about_text" class="mt-5 max-w-xs text-[15px] leading-relaxed">{{ site.settings.footer_about_text }}</p>
                <ul v-if="site.social.length" class="mt-6 flex gap-2" :aria-label="t('footer.follow')">
                    <li v-for="item in site.social" :key="item.name">
                        <a :href="item.url" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 text-white/70 transition-colors duration-150 hover:border-white/30 hover:text-white" :aria-label="socialNames[item.name]">
                            <component :is="socialIcons[item.name]" class="h-[18px] w-[18px]" :stroke-width="1.75" aria-hidden="true" />
                        </a>
                    </li>
                </ul>
            </div>

            <nav :aria-label="t('footer.services')">
                <h2 class="font-display text-sm font-semibold text-white">{{ t('footer.services') }}</h2>
                <ul class="mt-4 space-y-2.5 text-[15px]">
                    <li v-for="service in site.footer.services" :key="service.id">
                        <LocalizedLink :to="{ name: 'service', params: { slug: service.slug } }" class="transition-colors duration-150 hover:text-white">{{ service.title }}</LocalizedLink>
                    </li>
                </ul>
            </nav>

            <nav :aria-label="t('footer.company')">
                <h2 class="font-display text-sm font-semibold text-white">{{ t('footer.company') }}</h2>
                <ul class="mt-4 space-y-2.5 text-[15px]">
                    <li v-for="link in company" :key="link.label"><LocalizedLink :to="link.to" class="transition-colors duration-150 hover:text-white">{{ link.label }}</LocalizedLink></li>
                </ul>
            </nav>

            <div>
                <h2 class="font-display text-sm font-semibold text-white">{{ t('footer.contact') }}</h2>
                <ul class="mt-4 space-y-3 text-[15px]">
                    <li v-if="site.settings.email" class="flex gap-3"><Mail class="mt-1 h-4 w-4 shrink-0" :stroke-width="1.75" aria-hidden="true" /><a :href="`mailto:${site.settings.email}`" class="break-all transition-colors duration-150 hover:text-white">{{ site.settings.email }}</a></li>
                    <li v-if="site.settings.phone" class="flex gap-3"><Phone class="mt-1 h-4 w-4 shrink-0" :stroke-width="1.75" aria-hidden="true" /><a :href="site.phoneHref" class="transition-colors duration-150 hover:text-white">{{ site.settings.phone }}</a></li>
                    <li v-if="site.whatsappUrl" class="flex gap-3"><MessageCircle class="mt-1 h-4 w-4 shrink-0" :stroke-width="1.75" aria-hidden="true" /><a :href="site.whatsappUrl" target="_blank" rel="noopener noreferrer" class="transition-colors duration-150 hover:text-white">WhatsApp · {{ site.settings.whatsapp }}</a></li>
                    <li v-if="site.settings.business_hours" class="flex gap-3"><Clock class="mt-1 h-4 w-4 shrink-0" :stroke-width="1.75" aria-hidden="true" /><span>{{ site.settings.business_hours }}</span></li>
                    <li v-if="site.settings.address" class="flex gap-3"><MapPin class="mt-1 h-4 w-4 shrink-0" :stroke-width="1.75" aria-hidden="true" /><span class="whitespace-pre-line">{{ site.settings.address }}</span></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="container-site flex flex-col items-start justify-between gap-4 py-6 text-sm sm:flex-row sm:items-center">
                <p>© {{ year }} {{ copyright }}</p>
                <LanguageSwitcher dark />
            </div>
        </div>
    </footer>
</template>
