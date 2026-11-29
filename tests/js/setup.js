import { config } from '@vue/test-utils'
import { vi } from 'vitest'
import { i18n } from '../../resources/js/i18n'

// Global i18n for every mounted component (English by default).
config.global.plugins = [i18n]

// Plain functions (not vi.fn) so `restoreMocks` doesn't wipe their behaviour between tests.
window.matchMedia = (query) => ({ matches: false, media: query, addEventListener() {}, removeEventListener() {}, addListener() {}, removeListener() {} })
window.scrollTo = vi.fn()
if (!window.IntersectionObserver) {
    window.IntersectionObserver = class {
        observe() {}
        unobserve() {}
        disconnect() {}
    }
}
if (!URL.createObjectURL) URL.createObjectURL = () => 'blob:preview'
if (!URL.revokeObjectURL) URL.revokeObjectURL = () => {}
