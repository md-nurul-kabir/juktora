<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useHead } from '@vueuse/head'
import {
    Briefcase, ExternalLink, FileText, FolderKanban, HelpCircle, Inbox, LayoutDashboard, LogOut, Menu, Newspaper,
    Palette, Settings2, Tags, UserCog, Users, X, Building2, Layers,
} from 'lucide-vue-next'
import api from '../lib/api'
import { useAuthStore } from '../stores/auth'
import { useSiteStore } from '../stores/site'
import { toastSuccess } from '../lib/alert'
import BrandMark from '../components/ui/BrandMark.vue'
import Avatar from '../components/ui/Avatar.vue'

const auth = useAuthStore()
const site = useSiteStore()
const route = useRoute()
const router = useRouter()
const drawer = ref(false)
const newInquiries = ref(0)

useHead(() => ({ title: `${route.meta.title || 'Admin'} · ${site.settings.site_name || 'Juktora'} admin`, meta: [{ name: 'robots', content: 'noindex,nofollow' }], htmlAttrs: { lang: 'en' } }))

const groups = computed(() => [
    { label: null, items: [{ to: { name: 'admin.dashboard' }, label: 'Dashboard', icon: LayoutDashboard, permission: null, exact: true }] },
    {
        label: 'Content',
        items: [
            { to: { name: 'admin.services' }, label: 'Services', icon: Briefcase, permission: 'services.manage' },
            { to: { name: 'admin.projects' }, label: 'Projects', icon: FolderKanban, permission: 'projects.manage' },
            { to: { name: 'admin.project-categories' }, label: 'Project categories', icon: Layers, permission: 'project-categories.manage' },
            { to: { name: 'admin.team' }, label: 'Team', icon: Users, permission: 'team.manage' },
            { to: { name: 'admin.pricing' }, label: 'Pricing', icon: Tags, permission: 'pricing.manage' },
            { to: { name: 'admin.pages' }, label: 'Pages', icon: FileText, permission: 'pages.manage' },
            { to: { name: 'admin.faqs' }, label: 'FAQs', icon: HelpCircle, permission: 'faqs.manage' },
            { to: { name: 'admin.clients' }, label: 'Clients', icon: Building2, permission: 'clients.manage' },
            // Insights is optional: listed when the feature is on, and always for admins (so they can prepare posts).
            ...(site.features.insights || auth.isAdmin ? [{ to: { name: 'admin.posts' }, label: 'Insights', icon: Newspaper, permission: 'posts.create' }] : []),
        ],
    },
    { label: 'Leads', items: [{ to: { name: 'admin.inquiries' }, label: 'Inquiries', icon: Inbox, permission: 'inquiries.manage', badge: newInquiries.value }] },
    {
        label: 'System',
        items: [
            { to: { name: 'admin.appearance' }, label: 'Appearance', icon: Palette, permission: 'settings.manage' },
            { to: { name: 'admin.settings' }, label: 'Settings', icon: Settings2, permission: 'settings.manage' },
            { to: { name: 'admin.users' }, label: 'Users', icon: UserCog, permission: 'users.manage' },
        ],
    },
].map((g) => ({ ...g, items: g.items.filter((i) => !i.permission || auth.can(i.permission)) })).filter((g) => g.items.length))

function isActive(item) {
    const name = String(route.name || '')
    const target = item.to.name
    return item.exact ? name === target : name === target || name.startsWith(`${target}.`)
}

async function refreshBadge() {
    if (!auth.can('inquiries.manage')) return
    try {
        const { data } = await api.get('/api/v1/admin/dashboard')
        newInquiries.value = data.data.counts.new_inquiries || 0
    } catch {
        newInquiries.value = 0
    }
}

onMounted(refreshBadge)
watch(() => route.fullPath, () => {
    drawer.value = false
    if (String(route.name).startsWith('admin.inquiries')) refreshBadge()
})

async function logout() {
    await auth.logout()
    toastSuccess('Signed out.')
    router.push({ name: 'login' })
}
</script>

<template>
    <div class="min-h-screen bg-bg font-sans">
        <aside class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-line bg-surface transition-transform duration-150 lg:translate-x-0" :class="drawer ? 'translate-x-0 shadow-pop' : '-translate-x-full'" aria-label="Admin navigation">
            <div class="flex h-16 shrink-0 items-center justify-between gap-2 border-b border-line px-5">
                <RouterLink :to="{ name: 'admin.dashboard' }" class="inline-flex items-center gap-2"><BrandMark label="Admin" /></RouterLink>
                <button type="button" class="icon-btn lg:hidden" aria-label="Close menu" @click="drawer = false"><X class="h-5 w-5" :stroke-width="1.75" /></button>
            </div>
            <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-5">
                <div v-for="group in groups" :key="group.label || 'main'">
                    <p v-if="group.label" class="mb-1.5 px-3 text-xs font-semibold uppercase tracking-[0.08em] text-ink-400">{{ group.label }}</p>
                    <RouterLink
                        v-for="item in group.items"
                        :key="item.label"
                        :to="item.to"
                        class="flex items-center gap-3 rounded-xl px-3 py-2 text-[15px] font-medium transition-colors duration-150"
                        :class="isActive(item) ? 'bg-brand-200/60 font-semibold text-brand-text' : 'text-ink-700 hover:bg-bg hover:text-ink-900'"
                        :aria-current="isActive(item) ? 'page' : undefined"
                    >
                        <component :is="item.icon" class="h-[18px] w-[18px] shrink-0" :stroke-width="1.75" aria-hidden="true" />
                        <span class="flex-1">{{ item.label }}</span>
                        <span v-if="item.badge" class="rounded-full bg-brand-600 px-2 py-0.5 text-xs font-semibold tabular-nums text-on-brand" :aria-label="`${item.badge} new`">{{ item.badge }}</span>
                    </RouterLink>
                </div>
            </nav>
            <div class="border-t border-line p-3">
                <div class="flex items-center gap-3 px-2 py-2">
                    <Avatar :name="auth.user?.name || '?'" size="h-9 w-9 text-sm" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-ink-900">{{ auth.user?.name }}</p>
                        <p class="truncate text-xs capitalize text-ink-500">{{ auth.roles.join(', ') }}</p>
                    </div>
                    <button type="button" class="icon-btn" aria-label="Sign out" title="Sign out" @click="logout"><LogOut class="h-4 w-4" :stroke-width="1.75" /></button>
                </div>
            </div>
        </aside>
        <div v-if="drawer" class="fixed inset-0 z-30 bg-ink-900/30 lg:hidden" aria-hidden="true" @click="drawer = false" />

        <div class="lg:pl-64">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-line bg-surface px-4 sm:px-6">
                <div class="flex items-center gap-2">
                    <button type="button" class="icon-btn lg:hidden" aria-label="Open menu" :aria-expanded="drawer ? 'true' : 'false'" @click="drawer = true"><Menu class="h-5 w-5" :stroke-width="1.75" /></button>
                    <p class="font-display text-base font-semibold text-ink-900">{{ route.meta.title || 'Admin' }}</p>
                </div>
                <RouterLink to="/" class="btn-secondary btn-sm" target="_blank"><ExternalLink class="h-4 w-4" :stroke-width="1.75" />View site</RouterLink>
            </header>
            <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-8"><slot /></main>
        </div>
    </div>
</template>
