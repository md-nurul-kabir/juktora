<script setup>
import { ref, onMounted } from 'vue'
import { FileText, ShoppingBag, Building2, Layers3, Images, Mail, ArrowUpRight, FolderOpen } from 'lucide-vue-next'
import { useAuthStore } from '../../stores/auth'
import api from '../../lib/api'

const auth = useAuthStore()
const data = ref({})
const cards = [
  { label: 'Products', key: 'products', to: '/admin/products', permission: 'products.manage', icon: ShoppingBag },
  { label: 'Product categories', key: 'categories', to: '/admin/product-categories', permission: 'product-categories.manage', icon: FolderOpen },
  { label: 'Posts', key: 'posts', to: '/admin/posts', permission: 'posts.create', icon: FileText },
  { label: 'Clients', key: 'clients', to: '/admin/clients', permission: 'clients.manage', icon: Building2 },
  { label: 'Active slides', key: 'active_slides', to: '/admin/carousel', permission: 'carousel.manage', icon: Images },
  { label: 'Unread messages', key: 'unread_messages', to: '/admin/messages', permission: 'messages.manage', icon: Mail },
]
onMounted(async () => { try { const { data: response } = await api.get('/api/v1/admin/dashboard'); data.value = response.data } catch { data.value = {} } })
</script>

<template>
  <div>
    <h1 class="mb-1 font-display text-2xl font-semibold">Welcome, {{ auth.user?.name }}</h1>
    <p class="mb-7 text-ink-500">Manage sourcing content, product information, and site enquiries.</p>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
      <RouterLink v-for="card in cards.filter((item) => auth.can(item.permission))" :key="card.key" :to="card.to" class="card-hover flex items-center gap-4 p-5">
        <span class="rounded-xl bg-brand-50 p-3 text-brand-700"><component :is="card.icon" class="h-5 w-5" /></span>
        <span class="min-w-0"><span class="block text-2xl font-semibold">{{ data[card.key] ?? '—' }}</span><span class="text-sm text-ink-500">{{ card.label }}</span></span>
        <ArrowUpRight class="ml-auto h-4 w-4 text-ink-400" />
      </RouterLink>
    </div>
    <section v-if="auth.can('messages.manage')" class="card mt-8 p-5">
      <h2 class="font-display text-lg font-semibold">Recent messages</h2>
      <ul v-if="data.recent_messages?.length" class="mt-3 divide-y divide-cream-200"><li v-for="message in data.recent_messages" :key="message.id" class="flex justify-between py-3 text-sm"><span>{{ message.name }}<small class="ml-2 text-ink-500">{{ message.subject }}</small></span><span class="text-ink-400">{{ new Date(message.created_at).toLocaleDateString() }}</span></li></ul>
      <p v-else class="mt-3 text-sm text-ink-500">No messages received yet.</p>
    </section>
  </div>
</template>
