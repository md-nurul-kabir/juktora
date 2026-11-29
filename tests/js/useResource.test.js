import { describe, it, expect, vi } from 'vitest'
import { useResource } from '../../resources/js/composables/useResource'

vi.mock('../../resources/js/lib/api', () => ({ default: { get: vi.fn(), post: vi.fn(), put: vi.fn(), delete: vi.fn() } }))
import api from '../../resources/js/lib/api'

describe('useResource pagination', () => {
  it('reads the API envelope list and pagination meta', async () => {
    api.get.mockResolvedValue({ data: { data: { data: [{ id: 1 }], meta: { current_page: 2, last_page: 3, per_page: 15, total: 33 } } } })
    const resource = useResource('/api/v1/admin/products')
    await resource.fetchAll({ page: 2 })
    expect(resource.items.value).toEqual([{ id: 1 }])
    expect(resource.meta.value).toEqual({ current_page: 2, last_page: 3, per_page: 15, total: 33 })
  })
})
