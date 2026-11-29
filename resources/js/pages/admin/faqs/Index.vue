<script setup>
import CrudPage from '../../../components/admin/CrudPage.vue'

const fields = [
    { key: 'question', type: 'ltext', label: 'Question', required: true, maxlength: 255 },
    { key: 'answer', type: 'ltextarea', label: 'Answer', required: true, maxlength: 3000, rows: 5 },
    { key: 'is_active', type: 'boolean', label: 'Active', default: true },
]
</script>

<template>
    <CrudPage endpoint="/api/v1/admin/faqs" title="FAQs" subtitle="The first six active questions also appear on the home page." singular="question" :fields="fields">
        <template #row="{ item }">
            <p class="truncate font-medium text-ink-900">{{ item.question.en }}</p>
            <p class="truncate text-sm text-ink-500">{{ item.answer.en }}</p>
        </template>
    </CrudPage>
</template>
