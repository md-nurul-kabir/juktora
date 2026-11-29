<script setup>
import { RouterLink } from 'vue-router'
defineProps({ categories: { type: Array, default: () => [] } })
function normalize(item) { return typeof item === 'string' ? { name: item, slug: '' } : item }
</script>

<template>
  <div class="flex flex-wrap gap-1.5">
    <template v-for="(item, index) in categories" :key="item?.id || item?.slug || index">
      <RouterLink v-if="normalize(item).slug" :to="{ path: '/posts', query: { category: normalize(item).slug } }" class="rounded-full bg-brand-600 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-brand-700">{{ normalize(item).name }}</RouterLink>
      <span v-else class="rounded-full bg-brand-600 px-2.5 py-1 text-[11px] font-semibold text-white">{{ normalize(item).name }}</span>
    </template>
  </div>
</template>
