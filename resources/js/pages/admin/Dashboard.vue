<script setup>
import { computed, onMounted, ref } from 'vue'
import { ArrowRight, Briefcase, FolderKanban, Inbox, Languages, Plus, Tags, Users } from 'lucide-vue-next'
import api from '../../lib/api'
import { useAuthStore } from '../../stores/auth'
import { firstApiError, toastError } from '../../lib/alert'
import { formatDateTime } from '../../lib/format'
import PageHeader from '../../components/admin/PageHeader.vue'
import InquiryStatusBadge from '../../components/admin/InquiryStatusBadge.vue'
import Skeleton from '../../components/ui/Skeleton.vue'

const auth = useAuthStore()
const data = ref(null)
const loading = ref(true)

onMounted(async () => {
    try {
        const response = await api.get('/api/v1/admin/dashboard')
        data.value = response.data.data
    } catch (error) {
        toastError(firstApiError(error, 'Could not load the dashboard.'))
    } finally {
        loading.value = false
    }
})

const cards = computed(() => [
    { label: 'Projects', value: data.value?.counts.projects, to: { name: 'admin.projects' }, icon: FolderKanban, permission: 'projects.manage' },
    { label: 'Services', value: data.value?.counts.services, to: { name: 'admin.services' }, icon: Briefcase, permission: 'services.manage' },
    { label: 'Team members', value: data.value?.counts.team, to: { name: 'admin.team' }, icon: Users, permission: 'team.manage' },
    { label: 'Pricing plans', value: data.value?.counts.pricing_plans, to: { name: 'admin.pricing' }, icon: Tags, permission: 'pricing.manage' },
    { label: 'New inquiries', value: data.value?.counts.new_inquiries, to: { name: 'admin.inquiries', query: { status: 'new' } }, icon: Inbox, permission: 'inquiries.manage' },
].filter((c) => auth.can(c.permission)))

const missing = computed(() => {
    const m = data.value?.missing_bn || {}
    return [
        ['Services', m.services, 'admin.services', 'services.manage'],
        ['Projects', m.projects, 'admin.projects', 'projects.manage'],
        ['Team', m.team, 'admin.team', 'team.manage'],
        ['Pricing plans', m.pricing_plans, 'admin.pricing', 'pricing.manage'],
        ['FAQs', m.faqs, 'admin.faqs', 'faqs.manage'],
        ['Pages', m.pages, 'admin.pages', 'pages.manage'],
    ].filter(([, count, , permission]) => count && auth.can(permission))
})
const missingTotal = computed(() => missing.value.reduce((sum, [, count]) => sum + count, 0))

const quick = computed(() => [
    { label: 'Add a project', to: { name: 'admin.projects.create' }, permission: 'projects.manage' },
    { label: 'Edit the home page', to: { name: 'admin.pages.edit', params: { slug: 'home' } }, permission: 'pages.manage' },
    { label: 'Change the theme colour', to: { name: 'admin.appearance' }, permission: 'settings.manage' },
    { label: 'Update contact details', to: { name: 'admin.settings' }, permission: 'settings.manage' },
].filter((q) => auth.can(q.permission)))
</script>

<template>
    <div>
        <PageHeader :title="`Welcome, ${auth.user?.name?.split(' ')[0] || 'there'}`" subtitle="An overview of your website content and new inquiries." />

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <template v-if="loading"><Skeleton v-for="n in 5" :key="n" class="h-28" /></template>
            <RouterLink v-for="card in cards" v-else :key="card.label" :to="card.to" class="card-link card-pad flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm text-ink-500">{{ card.label }}</p>
                    <p class="mt-1 font-display text-3xl font-semibold tabular-nums text-ink-900">{{ card.value ?? 0 }}</p>
                </div>
                <span class="icon-tile h-10 w-10"><component :is="card.icon" class="h-5 w-5" :stroke-width="1.75" /></span>
            </RouterLink>
        </div>

        <div class="mt-6 grid items-start gap-6 lg:grid-cols-3">
            <section v-if="auth.can('inquiries.manage')" class="card overflow-hidden lg:col-span-2">
                <div class="flex items-center justify-between border-b border-line px-5 py-4">
                    <h2 class="font-display text-base font-semibold text-ink-900">Latest inquiries</h2>
                    <RouterLink :to="{ name: 'admin.inquiries' }" class="inline-flex items-center gap-1 text-sm font-medium text-brand-text hover:underline">View all <ArrowRight class="h-4 w-4" :stroke-width="1.75" /></RouterLink>
                </div>
                <div v-if="loading" class="space-y-3 p-5"><Skeleton v-for="n in 3" :key="n" class="h-10" /></div>
                <p v-else-if="!data?.latest_inquiries?.length" class="px-5 py-8 text-center text-sm text-ink-500">No inquiries yet.</p>
                <ul v-else class="divide-y divide-line">
                    <li v-for="item in data.latest_inquiries" :key="item.id">
                        <RouterLink :to="{ name: 'admin.inquiries.show', params: { id: item.id } }" class="flex items-center gap-3 px-5 py-3 hover:bg-bg">
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-medium text-ink-900">{{ item.name }} <span class="font-mono text-xs font-normal text-ink-500">{{ item.reference }}</span></p>
                                <p class="truncate text-sm text-ink-500">{{ item.message }}</p>
                            </div>
                            <span class="hidden text-xs text-ink-500 sm:block">{{ formatDateTime(item.created_at) }}</span>
                            <InquiryStatusBadge :status="item.status" />
                        </RouterLink>
                    </li>
                </ul>
            </section>

            <div class="space-y-6">
                <section class="card card-pad">
                    <h2 class="flex items-center gap-2 font-display text-base font-semibold text-ink-900"><Languages class="h-4 w-4 text-brand-text" :stroke-width="1.75" />Content missing Bengali ({{ missingTotal }})</h2>
                    <p v-if="!loading && !missing.length" class="mt-2 text-sm text-ink-500">All major content has a Bengali version.</p>
                    <ul v-else class="mt-3 space-y-1.5 text-sm">
                        <li v-for="[label, count, name] in missing" :key="label">
                            <RouterLink :to="name === 'admin.pages' ? { name } : { name, query: { missing_bn: 1 } }" class="flex items-center justify-between rounded-lg px-2 py-1.5 hover:bg-bg">
                                <span class="text-ink-700">{{ label }}</span><span class="badge-warning tabular-nums">{{ count }}</span>
                            </RouterLink>
                        </li>
                    </ul>
                </section>
                <section v-if="quick.length" class="card card-pad">
                    <h2 class="font-display text-base font-semibold text-ink-900">Quick links</h2>
                    <ul class="mt-3 space-y-1.5 text-sm">
                        <li v-for="q in quick" :key="q.label">
                            <RouterLink :to="q.to" class="flex items-center gap-2 rounded-lg px-2 py-1.5 font-medium text-ink-700 hover:bg-bg hover:text-ink-900"><Plus class="h-4 w-4 text-brand-text" :stroke-width="1.75" />{{ q.label }}</RouterLink>
                        </li>
                    </ul>
                </section>
            </div>
        </div>
    </div>
</template>
