<script setup>
import CrudPage from '../../../components/admin/CrudPage.vue'

const fields = [
    { key: 'name', type: 'ltext', label: 'Plan name', required: true, maxlength: 100 },
    { key: 'badge', type: 'ltext', label: 'Badge', maxlength: 40, help: 'Small outlined pill, e.g. “Most popular”.' },
    { key: 'audience', type: 'ltextarea', label: 'Who it is for', maxlength: 200, rows: 2 },
    { key: 'price_label', type: 'ltext', label: 'Price label', maxlength: 60, help: 'Defaults to “Custom quote”.' },
    { key: 'price_note', type: 'ltext', label: 'Price note', maxlength: 120 },
    { key: 'duration_label', type: 'ltext', label: 'Duration', maxlength: 60, help: 'e.g. “Typically 2–4 weeks”.' },
    { key: 'features', type: 'llist', label: 'Features', max: 12, itemMaxlength: 120 },
    { key: 'cta_label', type: 'ltext', label: 'Button label', maxlength: 40, help: 'Defaults to “Get a quote”.' },
    { key: 'group', type: 'ltext', label: 'Group name', maxlength: 60, help: 'Shown on the Pricing page tabs.' },
    { key: 'group_key', type: 'text', label: 'Group key', maxlength: 60, help: 'Stable key for grouping, e.g. websites, software, support. Tabs appear when two or more keys exist.' },
    { key: 'slug', type: 'text', label: 'Slug', maxlength: 120, help: 'Optional. Used in “Get a quote” links (/contact?plan=…).' },
    { key: 'is_highlighted', type: 'boolean', label: 'Highlight this plan' },
    { key: 'is_active', type: 'boolean', label: 'Active', default: true },
]
</script>

<template>
    <CrudPage endpoint="/api/v1/admin/pricing-plans" title="Pricing" subtitle="Plans on the Pricing page; the first three active plans appear on the home page." singular="plan" :fields="fields">
        <template #row="{ item }">
            <p class="truncate font-medium text-ink-900">{{ item.name.en }} <span v-if="item.is_highlighted" class="ml-1 badge-brand">Highlighted</span></p>
            <p class="truncate text-sm text-ink-500">{{ item.price_label?.en || 'Custom quote' }}<span v-if="item.group_key"> · {{ item.group_key }}</span></p>
        </template>
    </CrudPage>
</template>
