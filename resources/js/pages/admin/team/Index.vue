<script setup>
import CrudPage from '../../../components/admin/CrudPage.vue'
import Avatar from '../../../components/ui/Avatar.vue'

const linkTypes = ['website', 'linkedin', 'github', 'x', 'facebook', 'email', 'fiverr'].map((value) => ({ value, label: { website: 'Website', linkedin: 'LinkedIn', github: 'GitHub', x: 'X', facebook: 'Facebook', email: 'Email', fiverr: 'Fiverr' }[value] }))
const fields = [
    { key: 'name', type: 'ltext', label: 'Name', required: true, maxlength: 100 },
    { key: 'position', type: 'ltext', label: 'Position', required: true, maxlength: 100, help: 'e.g. CEO, Software Engineer, Frontend, Backend, QA.' },
    { key: 'bio', type: 'ltextarea', label: 'Short bio', maxlength: 1000, rows: 3 },
    { key: 'photo', type: 'image', label: 'Photo', button: 'Choose photo' },
    {
        key: 'links',
        type: 'repeater',
        label: 'Links',
        max: 5,
        fields: [
            { key: 'type', label: 'Type', type: 'select', options: linkTypes, required: true, default: 'linkedin' },
            { key: 'url', label: 'URL', type: 'url', maxlength: 500, placeholder: 'https:// or mailto:' },
        ],
    },
    { key: 'is_active', type: 'boolean', label: 'Active', default: true },
]
</script>

<template>
    <CrudPage endpoint="/api/v1/admin/team" title="Team" subtitle="Team page and the home page teaser (first four active members)." singular="team member" :fields="fields" multipart :title-of="(item) => item.name?.en">
        <template #row="{ item }">
            <div class="flex items-center gap-3">
                <Avatar :src="item.photo" :name="item.name.en" size="h-10 w-10 text-sm" />
                <div class="min-w-0">
                    <p class="truncate font-medium text-ink-900">{{ item.name.en }}</p>
                    <p class="truncate text-sm text-ink-500">{{ item.position.en }}<span v-if="item.links.length"> · {{ item.links.length }} link{{ item.links.length === 1 ? '' : 's' }}</span></p>
                </div>
            </div>
        </template>
    </CrudPage>
</template>
