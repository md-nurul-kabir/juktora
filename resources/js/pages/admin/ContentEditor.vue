<script setup>
import { ref, onMounted } from 'vue'
import { Plus, Pencil, Trash2, ChevronUp, ChevronDown } from 'lucide-vue-next'
import api from '../../lib/api'
import ImageUploader from '../../components/admin/ImageUploader.vue'
import { confirmDelete, toastSuccess, toastError, firstApiError } from '../../lib/alert'
import Pagination from '../../components/ui/Pagination.vue'
import EmptyState from '../../components/ui/EmptyState.vue'

const props = defineProps({ module: { type: String, required: true }, title: { type: String, required: true } })
const endpoint = `/api/v1/admin/${props.module}`
const items = ref([]), meta = ref(null), loading = ref(false), formOpen = ref(false), editing = ref(null), image = ref(null), imageCurrent = ref(''), icons = ref([]), search = ref(''), activeFilter = ref('')
const fields = {
  'carousel-slides': { title:'', subtitle:'', link_url:'', button_label:'', sort_order:0, is_active:true },
  banners: { placement:'home_sidebar', title:'', link_url:'', open_in_new_tab:false, sort_order:0, is_active:true },
  stats: { label:'', value:'', icon:'', sort_order:0, is_active:true },
}
const form = ref({ ...fields[props.module] })
const wantsImage = props.module !== 'stats'
async function load(page=1) { loading.value=true; try { const {data}=await api.get(endpoint,{params:{page,per_page:15,search:search.value||undefined,is_active:activeFilter.value||undefined}}); items.value=data.data.data; meta.value=data.data.meta } catch(e) { items.value=[]; meta.value=null; toastError(firstApiError(e,`Could not load ${props.title.toLowerCase()}.`)) } finally { loading.value=false } }
onMounted(async()=>{await Promise.all([load(),api.get('/api/v1/admin/meta').then(({data})=>icons.value=data.data.icons||[]).catch(()=>{})])})
function open(row=null) { editing.value=row?.id??null; form.value=row?{...fields[props.module],...row,image:undefined}:{...fields[props.module]}; image.value=null; imageCurrent.value=row?.image??''; formOpen.value=true }
async function save() { try { const payload=new FormData(); Object.entries(form.value).forEach(([k,v])=>{if(v!==undefined&&v!==null)payload.append(k,typeof v==='boolean'?(v?'1':'0'):String(v))}); if(image.value)payload.append('image',image.value); if(editing.value)payload.append('_method','PUT'); await api.post(editing.value?`${endpoint}/${editing.value}`:endpoint,payload); toastSuccess(`${props.title} saved.`); formOpen.value=false; await load(meta.value?.current_page??1) } catch(e){toastError(firstApiError(e,`Could not save ${props.title.toLowerCase()}.`))} }
async function remove(row) { if(!await confirmDelete({title:`Delete ${row.title||row.label}?`}))return; try{await api.delete(`${endpoint}/${row.id}`);toastSuccess('Deleted.');await load(meta.value?.current_page??1)}catch(e){toastError(firstApiError(e))} }
async function move(i,delta){const a=[...items.value],n=i+delta;if(n<0||n>=a.length)return;[a[i],a[n]]=[a[n],a[i]];try{await api.post(`${endpoint}/reorder`,{ids:a.map(x=>x.id)});await load(meta.value?.current_page??1)}catch(e){toastError(firstApiError(e))}}
</script>
<template>
  <div><header class="mb-6 flex items-center justify-between"><div><h1 class="font-display text-2xl font-semibold">{{ title }}</h1><p class="text-sm text-ink-500">Manage the content shown on your website.</p></div><button class="btn-primary" @click="formOpen?formOpen=false:open()"><Plus class="h-4 w-4"/>{{formOpen?'Close':`Add ${title.toLowerCase().replace(/s$/,'')}`}}</button></header>
    <form v-if="formOpen" class="card mb-5 grid gap-4 p-5 md:grid-cols-2" @submit.prevent="save">
      <label v-if="module==='carousel-slides'||module==='banners'" class="label">Title<input v-model="form.title" class="input mt-1" :required="module==='carousel-slides'" maxlength="150"></label>
      <label v-if="module==='stats'" class="label">Label<input v-model="form.label" class="input mt-1" required maxlength="120"></label><label v-if="module==='stats'" class="label">Value<input v-model="form.value" class="input mt-1" required maxlength="40"></label><label v-if="module==='stats'" class="label">Icon<select v-model="form.icon" class="input mt-1"><option value="">No icon</option><option v-for="name in icons" :key="name" :value="name">{{name}}</option></select></label>
      <label v-if="module==='carousel-slides'" class="label">Subtitle<input v-model="form.subtitle" class="input mt-1" maxlength="255"></label><label v-if="module==='carousel-slides'" class="label">Button label<input v-model="form.button_label" class="input mt-1" maxlength="60"></label>
      <label v-if="module==='carousel-slides'||module==='banners'" class="label">Link URL<input v-model="form.link_url" class="input mt-1" placeholder="/contact or https://..."></label>
      <label v-if="module==='banners'" class="label">Placement<select v-model="form.placement" class="input mt-1"><option value="home_sidebar">Home sidebar</option><option value="posts_sidebar">Posts sidebar</option></select></label>
      <label v-if="wantsImage" class="label md:col-span-2">Image<ImageUploader v-model="image" :current="imageCurrent" class="mt-2"/></label>
      <label class="label">Sort order<input v-model.number="form.sort_order" type="number" min="0" class="input mt-1"></label><label class="flex items-center gap-2 text-sm"><input v-model="form.is_active" type="checkbox">Active</label>
      <label v-if="module==='banners'" class="flex items-center gap-2 text-sm"><input v-model="form.open_in_new_tab" type="checkbox">Open link in new tab</label><button class="btn-primary md:col-span-2">Save</button>
    </form>
    <div class="mb-4 flex flex-wrap gap-3"><input v-model="search" class="input max-w-sm" placeholder="Search" @input="load(1)"><select v-model="activeFilter" class="input max-w-40" @change="load(1)"><option value="">All status</option><option value="true">Active</option><option value="false">Hidden</option></select></div><p v-if="loading" class="py-4 text-sm text-ink-500">Loading…</p><EmptyState v-else-if="!items.length" :message="`No ${title.toLowerCase()} yet.`"/><div class="space-y-3"><article v-for="(row,i) in items" :key="row.id" class="card flex items-center gap-4 p-4"><img v-if="row.image" :src="row.image" :alt="row.title||''" class="h-14 w-20 rounded object-cover"><div class="min-w-0 flex-1"><h2 class="font-semibold">{{row.title||row.label}} <span v-if="row.value" class="text-ink-500">— {{row.value}}</span></h2><p class="truncate text-xs text-ink-500">{{row.subtitle||row.placement||row.link_url}}</p></div><span class="badge" :class="row.is_active?'badge-green':'badge-gray'">{{row.is_active?'Active':'Hidden'}}</span><button class="icon-btn" :aria-label="`Move ${row.title||row.label} up`" @click="move(i,-1)"><ChevronUp class="h-4 w-4"/></button><button class="icon-btn" :aria-label="`Move ${row.title||row.label} down`" @click="move(i,1)"><ChevronDown class="h-4 w-4"/></button><button class="icon-btn" aria-label="Edit" @click="open(row)"><Pencil class="h-4 w-4"/></button><button class="icon-btn text-red-600" aria-label="Delete" @click="remove(row)"><Trash2 class="h-4 w-4"/></button></article></div><Pagination :meta="meta" @change="load"/>
  </div>
</template>
