import { describe, it, expect, vi, beforeEach } from 'vitest'
import { createMemoryHistory } from 'vue-router'
import { createPinia, setActivePinia } from 'pinia'

vi.mock('../../../resources/js/lib/api', () => ({ default: { get: vi.fn(), post: vi.fn(), put: vi.fn(), delete: vi.fn() } }))
vi.mock('../../../resources/js/lib/alert', () => ({ toastError: vi.fn(), toastSuccess: vi.fn(), confirmDelete: vi.fn(), firstApiError: () => 'error' }))

import api from '../../../resources/js/lib/api'
import { useResource, showingText } from '../../../resources/js/composables/useResource'
import { useAuthStore } from '../../../resources/js/stores/auth'
import { makeRouter } from '../../../resources/js/router'
import adminRoutes from '../../../resources/js/router/admin.routes'

describe('useResource', () => {
    beforeEach(() => vi.clearAllMocks())

    it('parses paginated responses', async () => {
        api.get.mockResolvedValue({ data: { data: { data: [{ id: 1 }, { id: 2 }], meta: { current_page: 2, last_page: 3, per_page: 2, total: 6 } } } })
        const r = useResource('/api/v1/admin/services')
        await r.fetchAll({ page: 2 })
        expect(api.get).toHaveBeenCalledWith('/api/v1/admin/services', { params: { page: 2 } })
        expect(r.items.value).toHaveLength(2)
        expect(r.meta.value.total).toBe(6)
        expect(showingText(r.meta.value, r.items.value.length)).toBe('Showing 3 to 4 of 6 results')
    })

    it('parses plain arrays and collects 422 errors', async () => {
        api.get.mockResolvedValue({ data: { data: [{ id: 1 }] } })
        const r = useResource('/x')
        await r.fetchAll()
        expect(r.items.value).toEqual([{ id: 1 }])
        expect(r.meta.value).toBeNull()
        api.post.mockRejectedValue({ response: { status: 422, data: { errors: { 'title.en': ['Required'] } } } })
        await expect(r.create({})).rejects.toBeTruthy()
        expect(r.errors.value).toEqual({ 'title.en': ['Required'] })
    })

    it('sends multipart updates as POST with _method=PUT and reorders', async () => {
        api.post.mockResolvedValue({ data: { data: { id: 3 } } })
        const r = useResource('/api/v1/admin/team')
        const body = new FormData()
        await r.updateWithFile(3, body)
        expect(api.post.mock.calls[0][0]).toBe('/api/v1/admin/team/3')
        expect(api.post.mock.calls[0][1].get('_method')).toBe('PUT')
        await r.reorder([3, 1])
        expect(api.post).toHaveBeenLastCalledWith('/api/v1/admin/team/reorder', { ids: [3, 1] })
    })
})

describe('auth store', () => {
    beforeEach(() => setActivePinia(createPinia()))

    it('lets admins do everything and checks editor permissions', () => {
        const auth = useAuthStore()
        auth.setUser({ id: 1, roles: ['admin'], permissions: [] })
        expect(auth.can('settings.manage')).toBe(true)
        auth.setUser({ id: 2, roles: ['editor'], permissions: ['projects.manage'] })
        expect(auth.can('projects.manage')).toBe(true)
        expect(auth.can('settings.manage')).toBe(false)
    })
})

describe('admin router guard', () => {
    beforeEach(() => {
        setActivePinia(createPinia())
        vi.clearAllMocks()
    })

    const respond = (user) => api.get.mockImplementation((url) => {
        if (url === '/api/me') return user ? Promise.resolve({ data: { data: user } }) : Promise.reject({ response: { status: 401 } })
        return Promise.resolve({ data: { data: {} } })
    })

    it('sends guests to the login page with a redirect', async () => {
        respond(null)
        const router = makeRouter(createMemoryHistory())
        await router.push('/admin/projects')
        expect(router.currentRoute.value.name).toBe('login')
        expect(router.currentRoute.value.query.redirect).toBe('/admin/projects')
    })

    it('sends users without the permission back to the dashboard', async () => {
        respond({ id: 2, name: 'Ed', roles: ['editor'], permissions: ['projects.manage'] })
        const router = makeRouter(createMemoryHistory())
        await router.push('/admin/settings')
        expect(router.currentRoute.value.name).toBe('admin.dashboard')
        await router.push('/admin/projects')
        expect(router.currentRoute.value.name).toBe('admin.projects')
    })

    it('gates every admin route behind auth and the expected permissions', () => {
        const byName = Object.fromEntries(adminRoutes.filter((r) => r.name).map((r) => [r.name, r.meta]))
        expect(Object.values(byName).every((m) => m.requiresAuth)).toBe(true)
        expect(byName['admin.settings'].permission).toBe('settings.manage')
        expect(byName['admin.appearance'].permission).toBe('settings.manage')
        expect(byName['admin.users'].permission).toBe('users.manage')
        expect(byName['admin.inquiries'].permission).toBe('inquiries.manage')
        expect(byName['admin.stats'].permission).toBe('pages.manage')
    })
})
