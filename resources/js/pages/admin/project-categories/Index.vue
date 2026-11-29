<script setup>
import CrudPage from '../../../components/admin/CrudPage.vue'

const fields = [
    { key: 'name', type: 'ltext', label: 'Name', required: true, maxlength: 100 },
    { key: 'slug', type: 'text', label: 'Slug', maxlength: 120, help: 'Optional. Used in the Our Work filter URL.' },
    { key: 'is_active', type: 'boolean', label: 'Active', default: true },
]
</script>

<template>
    <CrudPage endpoint="/api/v1/admin/project-categories" title="Project categories" subtitle="Filters on the Our Work page. Deleting a category keeps its projects (uncategorised)." singular="category" :fields="fields">
        <template #row="{ item }">
            <p class="truncate font-medium text-ink-900">{{ item.name.en }}</p>
            <p class="text-sm text-ink-500">{{ item.projects_count }} project{{ item.projects_count === 1 ? '' : 's' }} · /{{ item.slug }}</p>
        </template>
    </CrudPage>
</template>
