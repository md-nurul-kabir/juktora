<script setup>
import CrudPage from '../../../components/admin/CrudPage.vue'
import ImagePlaceholder from '../../../components/ui/ImagePlaceholder.vue'

const fields = [
    { key: 'name', type: 'text', label: 'Client name', required: true, maxlength: 150 },
    { key: 'website', type: 'url', label: 'Website', maxlength: 500, placeholder: 'https://' },
    { key: 'logo', type: 'image', label: 'Logo', button: 'Choose logo', contain: true },
    { key: 'is_active', type: 'boolean', label: 'Active', default: true },
]
</script>

<template>
    <CrudPage endpoint="/api/v1/admin/clients" title="Clients" subtitle="Logos for the “Trusted by” strip on the home page (hidden while empty). Only add clients you have permission to show." singular="client" :fields="fields" :translatable="false" multipart :title-of="(item) => item.name">
        <template #row="{ item }">
            <div class="flex items-center gap-3">
                <div class="h-10 w-16 shrink-0 overflow-hidden rounded-lg border border-line bg-surface">
                    <img v-if="item.logo" :src="item.logo" :alt="item.name" class="h-full w-full object-contain p-1" />
                    <ImagePlaceholder v-else />
                </div>
                <div class="min-w-0">
                    <p class="truncate font-medium text-ink-900">{{ item.name }}</p>
                    <p v-if="item.website" class="truncate text-sm text-ink-500">{{ item.website }}</p>
                </div>
            </div>
        </template>
    </CrudPage>
</template>
