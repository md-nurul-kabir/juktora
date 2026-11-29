<script setup>
import { RouterLink } from "vue-router";
import { ArrowLeft } from "lucide-vue-next";
</script>

<template>
    <div class="section py-32 text-center">
        <p class="font-display text-6xl font-bold text-brand-600">404</p>
        <p class="text-gray-500 mt-3">The page you're looking for doesn't exist.</p>
        <router-link :to="{ name: 'home' }" class="btn-primary inline-flex mt-8">
            <ArrowLeft class="w-4 h-4" /> Back to home
        </router-link>
    </div>
</template>
