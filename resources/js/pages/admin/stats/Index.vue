<script setup>
import CrudPage from '../../../components/admin/CrudPage.vue'

const fields = [
    { key: 'label', type: 'ltext', label: 'Label', required: true, maxlength: 60 },
    { key: 'value', type: 'text', label: 'Value', required: true, maxlength: 40, help: 'Only publish numbers you can verify.' },
    { key: 'icon', type: 'icon', label: 'Icon', placeholder: 'No icon' },
    { key: 'is_active', type: 'boolean', label: 'Active', default: true },
]
</script>

<template>
    <CrudPage endpoint="/api/v1/admin/stats" title="Stats" subtitle="Optional “At a glance” strip on the About page — hidden while there are no active stats." singular="stat" :fields="fields">
        <template #row="{ item }">
            <p class="truncate font-medium text-ink-900"><span class="tabular-nums">{{ item.value }}</span> · {{ item.label.en }}</p>
        </template>
    </CrudPage>
</template>
