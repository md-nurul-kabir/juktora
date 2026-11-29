<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ArrowLeft, Mail, MessageCircle, Phone, Trash2 } from 'lucide-vue-next'
import api from '../../../lib/api'
import { confirmDelete, firstApiError, toastError, toastSuccess } from '../../../lib/alert'
import { formatDateTime } from '../../../lib/format'
import PageHeader from '../../../components/admin/PageHeader.vue'
import Skeleton from '../../../components/ui/Skeleton.vue'
import InquiryStatusBadge from '../../../components/admin/InquiryStatusBadge.vue'

const route = useRoute()
const router = useRouter()
const inquiry = ref(null)
const status = ref('new')
const notes = ref('')
const saving = ref(false)
const endpoint = computed(() => `/api/v1/admin/inquiries/${route.params.id}`)

const rows = computed(() => {
    const i = inquiry.value
    if (!i) return []
    return [
        ['Type', i.type === 'project_brief' ? 'Project brief' : 'Contact message'],
        ['Email', i.email],
        ['Phone / WhatsApp', i.phone],
        ['Company', i.company],
        ['Service', i.service_slug === 'other' ? 'Something else' : i.service_slug],
        ['Plan', i.plan_slug],
        ['Budget', i.budget_label],
        ['Timeline', i.timeline_label],
        ['Language', i.locale === 'bn' ? 'বাংলা (Bengali)' : 'English'],
        ['Source page', i.source_page],
        ['Received', formatDateTime(i.created_at)],
        ['Thank-you email', { sent: 'Sent', failed: 'Failed — check mail settings', skipped: 'Not sent (disabled)' }[i.auto_reply_status] || i.auto_reply_status],
        ['Admin notified', i.admin_notified_at ? formatDateTime(i.admin_notified_at) : 'No'],
        ['IP address', i.ip_address],
    ].filter(([, v]) => v)
})
const replyUrl = computed(() => inquiry.value && `mailto:${inquiry.value.email}?subject=${encodeURIComponent(`Re: your inquiry ${inquiry.value.reference}`)}`)

onMounted(async () => {
    try {
        const { data } = await api.get(endpoint.value)
        inquiry.value = data.data
        status.value = data.data.status
        notes.value = data.data.admin_notes || ''
    } catch (error) {
        toastError(firstApiError(error, 'Inquiry not found.'))
        router.replace({ name: 'admin.inquiries' })
    }
})

async function save() {
    saving.value = true
    try {
        const { data } = await api.put(endpoint.value, { status: status.value, admin_notes: notes.value || null })
        inquiry.value = data.data
        toastSuccess('Inquiry updated.')
    } catch (error) {
        toastError(firstApiError(error))
    } finally {
        saving.value = false
    }
}

async function destroy() {
    if (!(await confirmDelete({ title: `Delete inquiry ${inquiry.value.reference}?` }))) return
    try {
        await api.delete(endpoint.value)
        toastSuccess('Inquiry deleted.')
        router.push({ name: 'admin.inquiries' })
    } catch (error) {
        toastError(firstApiError(error))
    }
}
</script>

<template>
    <div>
        <div v-if="!inquiry" class="space-y-4"><Skeleton class="h-12 w-1/2" /><Skeleton class="h-80" /></div>
        <template v-else>
            <PageHeader :title="inquiry.name" :subtitle="`${inquiry.reference} · ${formatDateTime(inquiry.created_at)}`">
                <template #before>
                    <RouterLink :to="{ name: 'admin.inquiries' }" class="mb-2 inline-flex items-center gap-1.5 text-sm text-ink-500 hover:text-ink-900"><ArrowLeft class="h-4 w-4" :stroke-width="1.75" />Inquiries</RouterLink>
                </template>
                <InquiryStatusBadge :status="inquiry.status" />
                <a :href="replyUrl" class="btn-primary"><Mail class="h-4 w-4" :stroke-width="1.75" />Reply by email</a>
                <a v-if="inquiry.whatsapp_url" :href="inquiry.whatsapp_url" target="_blank" rel="noopener noreferrer" class="btn-secondary"><MessageCircle class="h-4 w-4" :stroke-width="1.75" />Open WhatsApp</a>
                <a v-if="inquiry.phone" :href="`tel:${inquiry.phone.replace(/[^\d+]/g, '')}`" class="btn-secondary"><Phone class="h-4 w-4" :stroke-width="1.75" />Call</a>
            </PageHeader>

            <div class="grid items-start gap-6 lg:grid-cols-3">
                <section class="card card-pad lg:col-span-2">
                    <h2 class="mb-3 font-display text-lg font-semibold text-ink-900">Message</h2>
                    <p class="whitespace-pre-line text-[15px] leading-relaxed text-ink-700" :lang="inquiry.locale">{{ inquiry.message }}</p>
                    <dl class="mt-6 grid gap-x-6 gap-y-3 border-t border-line pt-6 text-sm sm:grid-cols-2">
                        <div v-for="[label, value] in rows" :key="label">
                            <dt class="text-ink-500">{{ label }}</dt>
                            <dd class="mt-0.5 break-words font-medium text-ink-900">{{ value }}</dd>
                        </div>
                    </dl>
                </section>
                <aside class="card card-pad space-y-4">
                    <div>
                        <label for="inq-status" class="label">Status</label>
                        <select id="inq-status" v-model="status" class="input">
                            <option value="new">New</option>
                            <option value="contacted">Contacted</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                    <div>
                        <label for="inq-notes" class="label">Internal notes</label>
                        <textarea id="inq-notes" v-model="notes" class="input" rows="6" maxlength="5000" placeholder="Only visible to the team" />
                    </div>
                    <button type="button" class="btn-primary w-full" :disabled="saving" @click="save">{{ saving ? 'Saving…' : 'Save' }}</button>
                    <button type="button" class="btn-ghost w-full text-red-600" @click="destroy"><Trash2 class="h-4 w-4" :stroke-width="1.75" />Delete inquiry</button>
                </aside>
            </div>
        </template>
    </div>
</template>
