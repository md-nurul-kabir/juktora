<script setup>
import CrudPage from '../../../components/admin/CrudPage.vue'
import { iconFor } from '../../../lib/icons'
import { useSiteStore } from '../../../stores/site'

const site = useSiteStore()
const fields = [
    { key: 'type', type: 'select', label: 'Type', default: 'service', options: [{ value: 'service', label: 'Service' }, { value: 'sector', label: 'Sector platform (own or rent)' }], help: 'Sectors appear in the home page sector section and at the top of Services.' },
    { key: 'title', type: 'ltext', label: 'Title', required: true, maxlength: 150 },
    { key: 'short_description', type: 'ltextarea', label: 'Short description', maxlength: 300, rows: 2, help: 'One or two lines shown on cards and in the Services menu.' },
    { key: 'description', type: 'lrich', label: 'Description' },
    { key: 'features', type: 'llist', label: 'Features', max: 8, itemMaxlength: 100 },
    { key: 'audience', type: 'ltext', label: 'Sector: headline question', maxlength: 200, help: 'Sectors only. e.g. Do you run a hotel or restaurant?' },
    { key: 'own_offer', type: 'ltextarea', label: 'Sector: own it (one-time fee)', maxlength: 400, rows: 2 },
    { key: 'rent_offer', type: 'ltextarea', label: 'Sector: rent it (monthly or commission)', maxlength: 400, rows: 2 },
    { key: 'subdomain', type: 'text', label: 'Sector: example subdomain', maxlength: 40, help: `e.g. yourhotel — shown as yourhotel.${site.domain || 'juktora.tech'}` },
    { key: 'icon', type: 'icon', label: 'Icon', placeholder: 'Default icon' },
    { key: 'slug', type: 'text', label: 'Slug', maxlength: 160, help: 'Optional. Generated from the English title and kept stable on rename.' },
    { key: 'is_featured', type: 'boolean', label: 'Featured on the home page' },
    { key: 'is_active', type: 'boolean', label: 'Active', default: true },
]
</script>

<template>
    <CrudPage endpoint="/api/v1/admin/services" title="Services" subtitle="Shown on Services, the home page, the navigation menu and the brief form." singular="service" :fields="fields">
        <template #row="{ item }">
            <div class="flex items-center gap-3">
                <span class="icon-tile h-9 w-9"><component :is="iconFor(item.icon)" class="h-4 w-4" :stroke-width="1.75" /></span>
                <div class="min-w-0">
                    <p class="truncate font-medium text-ink-900">{{ item.title.en }}</p>
                    <p class="truncate text-sm text-ink-500">/{{ item.slug }}<span v-if="item.type === 'sector'" class="ml-2 badge-brand">Sector</span><span v-if="item.is_featured" class="ml-2 badge-brand">Featured</span></p>
                </div>
            </div>
        </template>
    </CrudPage>
</template>
