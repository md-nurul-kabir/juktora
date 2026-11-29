import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount, flushPromises } from '@vue/test-utils'

vi.mock('../../../resources/js/lib/api', () => ({ default: { get: vi.fn(), post: vi.fn(), put: vi.fn(), delete: vi.fn() } }))
vi.mock('../../../resources/js/lib/alert', () => ({
    confirmDelete: vi.fn(() => Promise.resolve(true)),
    toastSuccess: vi.fn(),
    toastError: vi.fn(),
    firstApiError: (e, f = 'Something went wrong.') => e?.response?.data?.message || f,
}))

import api from '../../../resources/js/lib/api'
import { confirmDelete } from '../../../resources/js/lib/alert'
import MultiImageUploader from '../../../resources/js/components/admin/MultiImageUploader.vue'

const file = (name, type = 'image/jpeg', size = 1000) => {
    const f = new File(['x'], name, { type })
    Object.defineProperty(f, 'size', { value: size })
    return f
}
const image = (id) => ({ id, url: `/storage/${id}.jpg`, thumb_url: `/storage/thumbs/${id}.jpg`, alt: { en: null, bn: null }, caption: { en: null, bn: null } })
const deferred = () => {
    let resolve, reject
    const promise = new Promise((res, rej) => ((resolve = res), (reject = rej)))
    return { promise, resolve, reject }
}
const mountUploader = (props = {}) => mount(MultiImageUploader, { props: { projectId: 7, images: [], coverImageId: null, ...props } })

describe('MultiImageUploader', () => {
    beforeEach(() => vi.clearAllMocks())

    it('rejects wrong types, files over 5 MB and files beyond the 12-image limit', async () => {
        const wrapper = mountUploader({ images: Array.from({ length: 11 }, (_, i) => image(i + 1)) })
        api.post.mockResolvedValue({ data: { data: { image: image(99), cover_image_id: 1 } } })
        wrapper.vm.addFiles([file('doc.pdf', 'application/pdf'), file('huge.png', 'image/png', 6 * 1024 * 1024), file('ok.jpg'), file('extra.webp', 'image/webp')])
        await flushPromises()
        const rejected = wrapper.find('[data-rejected]').text()
        expect(rejected).toContain('doc.pdf: only JPG, PNG or WebP')
        expect(rejected).toContain('huge.png: larger than 5 MB')
        expect(rejected).toContain('extra.webp: a project can have at most 12 images')
        expect(api.post).toHaveBeenCalledTimes(1)
    })

    it('uploads files sequentially, one request per file, in order', async () => {
        const first = deferred()
        const second = deferred()
        api.post.mockReturnValueOnce(first.promise).mockReturnValueOnce(second.promise)
        const wrapper = mountUploader()
        wrapper.vm.addFiles([file('a.jpg'), file('b.png', 'image/png')])
        await flushPromises()
        expect(api.post).toHaveBeenCalledTimes(1)
        expect(api.post.mock.calls[0][0]).toBe('/api/v1/admin/projects/7/images')
        expect(api.post.mock.calls[0][1].get('image').name).toBe('a.jpg')

        first.resolve({ data: { data: { image: image(1), cover_image_id: 1 } } })
        await flushPromises()
        expect(api.post).toHaveBeenCalledTimes(2)
        expect(api.post.mock.calls[1][1].get('image').name).toBe('b.png')

        second.resolve({ data: { data: { image: image(2), cover_image_id: 1 } } })
        await flushPromises()
        const updates = wrapper.emitted('update')
        expect(updates).toHaveLength(2)
        expect(updates[1][0].images.map((i) => i.id)).toEqual([1, 2])
        expect(updates[1][0].cover_image_id).toBe(1)
    })

    it('shows per-file progress and retries a failed upload', async () => {
        const pending = deferred()
        api.post.mockImplementationOnce((url, body, config) => {
            config.onUploadProgress({ loaded: 50, total: 100 })
            return pending.promise
        })
        const wrapper = mountUploader()
        wrapper.vm.addFiles([file('a.jpg')])
        await flushPromises()
        expect(wrapper.find('[role="progressbar"]').attributes('aria-valuenow')).toBe('50')
        expect(wrapper.text()).toContain('Uploading 50%')

        pending.reject({ response: { status: 422, data: { message: 'The image is too large.' } } })
        await flushPromises()
        expect(wrapper.find('[data-status="error"]').exists()).toBe(true)
        expect(wrapper.text()).toContain('The image is too large.')

        api.post.mockResolvedValueOnce({ data: { data: { image: image(5), cover_image_id: 5 } } })
        await wrapper.find('[data-retry]').trigger('click')
        await flushPromises()
        expect(api.post).toHaveBeenCalledTimes(2)
        expect(wrapper.emitted('update')[0][0].images[0].id).toBe(5)
    })

    it('reorders, sets the cover and deletes images through the API', async () => {
        const project = { images: [image(2), image(1)], cover_image_id: 2 }
        api.post.mockResolvedValue({ data: { data: project } })
        api.delete.mockResolvedValue({ data: { data: { images: [image(1)], cover_image_id: 1 } } })
        const wrapper = mountUploader({ images: [image(1), image(2)], coverImageId: 1 })

        await wrapper.findAll('[aria-label="Move right"]')[0].trigger('click')
        await flushPromises()
        expect(api.post).toHaveBeenCalledWith('/api/v1/admin/projects/7/images/reorder', { ids: [2, 1] })

        await wrapper.findAll('[data-cover]')[1].trigger('click')
        await flushPromises()
        expect(api.post).toHaveBeenCalledWith('/api/v1/admin/projects/7/images/2/cover')

        await wrapper.findAll('[data-delete]')[0].trigger('click')
        await flushPromises()
        expect(confirmDelete).toHaveBeenCalled()
        expect(api.delete).toHaveBeenCalledWith('/api/v1/admin/projects/7/images/1')
        expect(wrapper.emitted('update').at(-1)[0]).toEqual({ images: [image(1)], cover_image_id: 1 })
    })

    it('does not delete when the confirmation is cancelled', async () => {
        confirmDelete.mockResolvedValueOnce(false)
        const wrapper = mountUploader({ images: [image(1)], coverImageId: 1 })
        await wrapper.find('[data-delete]').trigger('click')
        await flushPromises()
        expect(api.delete).not.toHaveBeenCalled()
    })

    it('saves alt text and caption in both languages', async () => {
        api.put.mockResolvedValue({ data: { data: { ...image(1), alt: { en: 'Dashboard', bn: 'ড্যাশবোর্ড' } } } })
        const wrapper = mountUploader({ images: [image(1)], coverImageId: 1 })
        await wrapper.find('[aria-label="Edit alt text and caption"]').trigger('click')
        await wrapper.find('input[maxlength="200"]').setValue('Dashboard')
        await wrapper.findAll('button').find((b) => b.text() === 'Save').trigger('click')
        await flushPromises()
        expect(api.put).toHaveBeenCalledWith('/api/v1/admin/projects/7/images/1', { alt: { en: 'Dashboard', bn: '' }, caption: { en: '', bn: '' } })
    })
})
