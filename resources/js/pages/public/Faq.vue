<script setup>
import { ref, onMounted } from "vue";
import { Plus, Minus } from "lucide-vue-next";
import api from "../../lib/api";

const faqs = ref([]);
const openId = ref(null);

onMounted(async () => {
    try {
        const { data } = await api.get("/api/v1/faqs");
        faqs.value = data.data;
    } catch {
        faqs.value = [];
    }
});

function toggle(id) {
    openId.value = openId.value === id ? null : id;
}
</script>

<template>
    <section class="bg-brand-950 relative overflow-hidden">
        <div class="absolute inset-0 bg-grid opacity-30"></div>
        <div class="section relative py-14">
            <h1 class="font-display text-3xl md:text-4xl font-bold text-white">Frequently Asked Questions</h1>
        </div>
    </section>

    <section class="section max-w-3xl py-16">
        <div class="space-y-3">
            <div v-for="faq in faqs" :key="faq.id" class="card overflow-hidden">
                <button class="w-full flex justify-between items-center gap-4 text-left px-5 py-4 font-medium text-ink-900" @click="toggle(faq.id)">
                    {{ faq.question }}
                    <component :is="openId === faq.id ? Minus : Plus" class="w-4 h-4 text-brand-600 shrink-0" />
                </button>
                <p v-if="openId === faq.id" class="text-sm text-gray-500 px-5 pb-4">{{ faq.answer }}</p>
            </div>
        </div>
    </section>
</template>
