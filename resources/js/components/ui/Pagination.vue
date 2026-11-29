<script setup>
const props = defineProps({ meta: { type: Object, default: null } });
const emit = defineEmits(["change"]);

function pages() {
    if (!props.meta) return [];
    const total = props.meta.last_page;
    const current = props.meta.current_page;
    const range = 2;
    const start = Math.max(1, current - range);
    const end = Math.min(total, current + range);
    const result = [];
    for (let i = start; i <= end; i++) result.push(i);
    return result;
}
</script>

<template>
    <div v-if="meta && meta.last_page >= 1" class="flex flex-col sm:flex-row items-center justify-between gap-3 mt-4 text-sm">
        <p class="text-gray-500">
            Showing {{ (meta.current_page - 1) * meta.per_page + 1 }}
            to {{ Math.min(meta.current_page * meta.per_page, meta.total) }}
            of {{ meta.total }} results
        </p>
        <div v-if="meta.last_page > 1" class="flex items-center gap-1">
            <button
                class="btn-secondary btn-sm"
                :disabled="meta.current_page <= 1"
                @click="emit('change', meta.current_page - 1)"
            >
                Prev
            </button>
            <button
                v-for="page in pages()"
                :key="page"
                class="w-8 h-8 rounded-lg text-sm font-medium transition-colors"
                :class="page === meta.current_page ? 'bg-brand-600 text-white' : 'text-gray-600 hover:bg-gray-100'"
                @click="emit('change', page)"
            >
                {{ page }}
            </button>
            <button
                class="btn-secondary btn-sm"
                :disabled="meta.current_page >= meta.last_page"
                @click="emit('change', meta.current_page + 1)"
            >
                Next
            </button>
        </div>
    </div>
</template>
