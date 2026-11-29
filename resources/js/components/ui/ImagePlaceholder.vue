<script setup>
/** Neutral placeholder for a missing image (keeps the aspect ratio of its container). */
defineProps({ label: { type: String, default: '' } })
</script>

<template>
    <div class="flex h-full w-full items-center justify-center bg-surface-alt" role="img" :aria-label="label || undefined">
        <svg viewBox="0 0 64 48" class="h-10 w-14 text-ink-400/50" fill="none" aria-hidden="true">
            <rect x="1.5" y="1.5" width="61" height="45" rx="7" stroke="currentColor" stroke-width="2" />
            <circle cx="20" cy="17" r="5" fill="currentColor" />
            <path d="M6 40l15-14 10 9 9-7 18 12" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
        </svg>
    </div>
</template>
