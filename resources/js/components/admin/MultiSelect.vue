<script setup>
import { ref, computed } from "vue";
import { X, ChevronDown, Search } from "lucide-vue-next";

const props = defineProps({
    modelValue: { type: Array, default: () => [] },
    options: { type: Array, default: () => [] }, // [{ id, name }]
    placeholder: { type: String, default: "Search..." },
});
const emit = defineEmits(["update:modelValue"]);

const open = ref(false);
const query = ref("");
const searchInput = ref(null);

const selected = computed(() =>
    props.options.filter((o) => props.modelValue.includes(o.id))
);

const filtered = computed(() =>
    props.options.filter(
        (o) =>
            !props.modelValue.includes(o.id) &&
            o.name.toLowerCase().includes(query.value.toLowerCase())
    )
);

function add(id) {
    emit("update:modelValue", [...props.modelValue, id]);
    query.value = "";
}

function remove(id) {
    emit("update:modelValue", props.modelValue.filter((v) => v !== id));
}

function closeSoon() {
    setTimeout(() => (open.value = false), 150);
}
</script>

<template>
    <div class="relative">
        <div
            class="input flex flex-wrap items-center gap-1.5 min-h-[42px] cursor-text py-1.5"
            @click="open = true; searchInput?.focus()"
        >
            <span
                v-for="item in selected"
                :key="item.id"
                class="inline-flex items-center gap-1 bg-brand-100 text-brand-800 text-xs font-medium pl-2.5 pr-1.5 py-1 rounded-full"
            >
                {{ item.name }}
                <button type="button" class="hover:bg-brand-200 rounded-full p-0.5" @click.stop="remove(item.id)">
                    <X class="w-3 h-3" />
                </button>
            </span>

            <div class="flex-1 min-w-[100px] flex items-center gap-1.5">
                <Search v-if="!selected.length" class="w-3.5 h-3.5 text-gray-400 shrink-0" />
                <input
                    ref="searchInput"
                    v-model="query"
                    type="text"
                    :placeholder="selected.length ? '' : placeholder"
                    class="flex-1 min-w-0 outline-none text-sm bg-transparent"
                    @focus="open = true"
                    @blur="closeSoon"
                />
            </div>
            <ChevronDown class="w-4 h-4 text-gray-400 shrink-0" />
        </div>

        <div
            v-if="open && filtered.length"
            class="absolute z-20 mt-1 w-full max-h-48 overflow-auto bg-white border border-gray-200 rounded-lg shadow-lg py-1"
        >
            <button
                v-for="option in filtered"
                :key="option.id"
                type="button"
                class="w-full text-left px-3 py-2 text-sm hover:bg-brand-50 hover:text-brand-700"
                @mousedown.prevent="add(option.id)"
            >
                {{ option.name }}
            </button>
        </div>
        <div
            v-else-if="open && options.length === 0"
            class="absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-lg shadow-lg py-2 px-3 text-sm text-gray-400"
        >
            No clients yet — add one from the Clients page first.
        </div>
    </div>
</template>
