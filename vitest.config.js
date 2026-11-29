import { defineConfig } from 'vitest/config'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
    plugins: [vue()],
    test: {
        environment: 'jsdom',
        setupFiles: ['tests/js/setup.js'],
        restoreMocks: true,
        clearMocks: true,
        include: ['tests/js/**/*.test.js'],
        coverage: {
            provider: 'v8',
            // On Windows, all:true lists every file twice (drive-letter casing); report loaded files only.
            all: false,
            include: ['resources/js/components/**', 'resources/js/lib/**', 'resources/js/stores/**', 'resources/js/i18n/**', 'resources/js/composables/**'],
            reporter: ['text-summary', 'text'],
        },
    },
})
