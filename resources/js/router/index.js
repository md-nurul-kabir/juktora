import { createRouter, createWebHistory } from 'vue-router'
import publicRoutes from './public.routes'
import adminRoutes from './admin.routes'
import { useAuthStore } from '../stores/auth'
import { useSiteStore } from '../stores/site'
import { setLocale, storedPreference, DEFAULT_LOCALE } from '../i18n'

export const routes = [
    ...adminRoutes,
    { path: '/login', name: 'login', component: () => import('../pages/admin/auth/Login.vue'), meta: { layout: 'blank', title: 'Sign in' } },
    ...publicRoutes,
    {
        path: '/:pathMatch(.*)*',
        name: 'not-found',
        component: () => import('../pages/public/NotFound.vue'),
        meta: { layout: 'public', public: true },
    },
]

/** Locale from route params or (for the catch-all) the /bn path prefix. */
export function localeFor(to) {
    if (to.params?.locale) return to.params.locale
    return /^\/bn(\/|$)/.test(to.path) ? 'bn' : DEFAULT_LOCALE
}

export function installGuards(router) {
    let firstNavigation = true

    router.beforeEach(async (to) => {
        const auth = useAuthStore()
        const site = useSiteStore()

        if (to.meta.public) {
            const locale = localeFor(to)
            // Stored Bengali preference: "/" → "/bn" once per page load (no browser-language sniffing).
            if (firstNavigation && to.name === 'home' && locale === DEFAULT_LOCALE && storedPreference() === 'bn') {
                firstNavigation = false
                return { path: '/bn', query: to.query, hash: to.hash, replace: true }
            }
            firstNavigation = false
            await setLocale(locale)
            await site.fetchLayout(locale).catch(() => {})
            if (to.meta.insights && !site.features.insights) {
                return { name: 'not-found', params: { pathMatch: to.path.substring(1).split('/') }, query: to.query }
            }

            return true
        }

        firstNavigation = false
        await setLocale(DEFAULT_LOCALE)
        if (!site.loaded) await site.fetchLayout(DEFAULT_LOCALE).catch(() => {})
        if (!auth.ready) await auth.fetchUser()

        if (to.meta.requiresAuth && !auth.isAuthenticated) return { name: 'login', query: { redirect: to.fullPath } }
        if (to.meta.permission && !auth.can(to.meta.permission)) return { name: 'admin.dashboard' }
        if (to.name === 'login' && auth.isAuthenticated) return { name: 'admin.dashboard' }

        return true
    })

    return router
}

export function makeRouter(history = createWebHistory()) {
    const router = createRouter({
        history,
        routes,
        scrollBehavior(to, from, saved) {
            if (saved) return saved
            if (to.hash) return { el: to.hash, top: 96 }
            if (to.path === from.path) return false
            return { top: 0 }
        },
    })

    return installGuards(router)
}

export default makeRouter()
