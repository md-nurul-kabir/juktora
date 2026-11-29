<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import PublicLayout from './layouts/PublicLayout.vue'
import AdminLayout from './layouts/AdminLayout.vue'
import BlankLayout from './layouts/BlankLayout.vue'

const layouts = { public: PublicLayout, admin: AdminLayout, blank: BlankLayout }
const route = useRoute()
const layout = computed(() => layouts[route.meta.layout] ?? PublicLayout)
</script>

<template>
    <component :is="layout">
        <router-view v-slot="{ Component }">
            <component :is="Component" :key="route.path" />
        </router-view>
    </component>
</template>
