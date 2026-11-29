<script setup>
import {ref,onMounted} from 'vue'
import {MailOpen,Trash2} from 'lucide-vue-next'
import api from '../../lib/api'
import Pagination from '../../components/ui/Pagination.vue'
import EmptyState from '../../components/ui/EmptyState.vue'
import {confirmDelete,toastSuccess,toastError,firstApiError} from '../../lib/alert'
const rows=ref([]),meta=ref(null),loading=ref(true)
async function load(page=1){loading.value=true;try{const {data}=await api.get('/api/v1/admin/contact-messages',{params:{page}});rows.value=data.data.data;meta.value=data.data.meta}catch(e){toastError(firstApiError(e))}finally{loading.value=false}}
onMounted(()=>load())
async function read(row){try{const {data}=await api.post(`/api/v1/admin/contact-messages/${row.id}/read`);Object.assign(row,data.data);toastSuccess('Marked as read.')}catch(e){toastError(firstApiError(e))}}
async function remove(row){if(!await confirmDelete({title:'Delete this message?'}))return;try{await api.delete(`/api/v1/admin/contact-messages/${row.id}`);toastSuccess('Message deleted.');await load(meta.value?.current_page??1)}catch(e){toastError(firstApiError(e))}}
</script>
<template><div><header class="mb-6"><h1 class="font-display text-2xl font-semibold">Messages</h1><p class="text-sm text-ink-500">Contact enquiries from the website.</p></header><EmptyState v-if="!loading&&!rows.length" message="No contact messages yet."/><div class="space-y-3"><article v-for="row in rows" :key="row.id" class="card p-5" :class="{'border-l-4 border-l-brand-600':!row.is_read}"><div class="flex flex-wrap items-start justify-between gap-4"><div><div class="flex items-center gap-2"><h2 class="font-semibold">{{row.subject||'Website enquiry'}}</h2><span v-if="!row.is_read" class="badge badge-green">Unread</span></div><p class="mt-1 text-sm text-ink-500">{{row.name}} · <a :href="`mailto:${row.email}`" class="text-brand-700">{{row.email}}</a><span v-if="row.phone"> · {{row.phone}}</span></p></div><time class="text-xs text-ink-500">{{new Date(row.created_at).toLocaleString()}}</time></div><p class="mt-4 whitespace-pre-wrap text-sm">{{row.message}}</p><div class="mt-4 flex gap-2"><button v-if="!row.is_read" class="btn-secondary btn-sm" @click="read(row)"><MailOpen class="h-4 w-4"/>Mark read</button><a class="btn-secondary btn-sm" :href="`mailto:${row.email}?subject=${encodeURIComponent(row.subject||'Website enquiry')}`">Reply by email</a><button class="btn-ghost btn-sm text-red-600" @click="remove(row)"><Trash2 class="h-4 w-4"/>Delete</button></div></article></div><Pagination :meta="meta" @change="load"/></div></template>
