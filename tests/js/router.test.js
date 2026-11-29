import { beforeEach, describe, expect, it } from 'vitest'
import { createPinia, setActivePinia } from 'pinia'
import router from '../../resources/js/router'
import { useAuthStore } from '../../resources/js/stores/auth'

describe('router permissions', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    const auth = useAuthStore()
    auth.ready = true
    auth.user = null
  })

  it('redirects guests away from protected admin routes', async () => {
    await router.push('/admin/products')
    expect(router.currentRoute.value.name).toBe('admin.login')
  })

  it('redirects signed-in users who lack the required permission', async () => {
    const auth = useAuthStore()
    auth.ready = true
    auth.user = { id: 2, name: 'Editor' }
    auth.roles = ['editor']
    auth.permissions = ['posts.create']
    await router.push('/admin/products')
    expect(router.currentRoute.value.name).toBe('admin.dashboard')
  })
})
