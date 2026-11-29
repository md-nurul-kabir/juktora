import { describe, it, expect } from 'vitest'
import { mount } from '@vue/test-utils'
import ImageUploader from '../../../resources/js/components/admin/ImageUploader.vue'
import LocalizedInput from '../../../resources/js/components/admin/LocalizedInput.vue'
import LocalizedTextarea from '../../../resources/js/components/admin/LocalizedTextarea.vue'
import LocalizedRepeater from '../../../resources/js/components/admin/LocalizedRepeater.vue'
import RepeaterField from '../../../resources/js/components/admin/RepeaterField.vue'
import TagInput from '../../../resources/js/components/admin/TagInput.vue'
import { toFormData, fieldErrors } from '../../../resources/js/components/admin/formData'

const pick = async (wrapper, file) => {
    const input = wrapper.find('input[type=file]')
    Object.defineProperty(input.element, 'files', { value: [file], configurable: true })
    await input.trigger('change')
}
const sized = (name, type, size) => {
    const f = new File(['x'], name, { type })
    Object.defineProperty(f, 'size', { value: size })
    return f
}

describe('ImageUploader', () => {
    it('emits a valid file', async () => {
        const wrapper = mount(ImageUploader)
        const file = sized('a.png', 'image/png', 1000)
        await pick(wrapper, file)
        expect(wrapper.emitted('update:modelValue')[0][0]).toBe(file)
    })

    it('rejects files over the size limit and wrong types', async () => {
        const wrapper = mount(ImageUploader, { props: { maxSize: 1 } })
        await pick(wrapper, sized('big.png', 'image/png', 2 * 1024 * 1024))
        expect(wrapper.text()).toContain('smaller than 1 MB')
        await pick(wrapper, sized('notes.txt', 'text/plain', 10))
        expect(wrapper.text()).toContain('not supported')
        expect(wrapper.emitted('update:modelValue')).toBeUndefined()
    })

    it('accepts SVG only when allowed and offers removal of the current image', async () => {
        const wrapper = mount(ImageUploader, { props: { accept: 'image/svg+xml,image/png', current: '/storage/logo.png' } })
        await pick(wrapper, sized('logo.svg', 'image/svg+xml', 500))
        expect(wrapper.emitted('update:modelValue')).toHaveLength(1)
        const plain = mount(ImageUploader, { props: { current: '/storage/x.png' } })
        await plain.findAll('button').find((b) => b.text().includes('Remove')).trigger('click')
        expect(plain.emitted('remove')).toHaveLength(1)
    })
})

describe('Localized fields', () => {
    it('switches tabs, edits each locale and copies from English', async () => {
        const wrapper = mount(LocalizedInput, { props: { modelValue: { en: 'Web apps', bn: '' }, label: 'Title', required: true } })
        expect(wrapper.find('input').element.value).toBe('Web apps')
        expect(wrapper.find('[data-missing]').exists()).toBe(true)
        await wrapper.find('[data-locale="bn"]').trigger('click')
        expect(wrapper.find('input').attributes('lang')).toBe('bn')
        await wrapper.find('input').setValue('ওয়েব অ্যাপ')
        expect(wrapper.emitted('update:modelValue').at(-1)[0]).toEqual({ en: 'Web apps', bn: 'ওয়েব অ্যাপ' })
        await wrapper.findAll('button').find((b) => b.text().includes('Copy from English')).trigger('click')
        expect(wrapper.emitted('update:modelValue').at(-1)[0]).toEqual({ en: 'Web apps', bn: 'Web apps' })
    })

    it('hides the missing indicator when Bengali exists and shows errors per locale', async () => {
        const wrapper = mount(LocalizedTextarea, { props: { modelValue: { en: 'A', bn: 'আ' }, label: 'Bio', errors: { en: 'Required.', bn: 'Too long.' } } })
        expect(wrapper.find('[data-missing]').exists()).toBe(false)
        expect(wrapper.text()).toContain('Required.')
        expect(wrapper.text()).toContain('বাংলা: Too long.')
    })

    it('copies a whole list from English in LocalizedRepeater', async () => {
        const wrapper = mount(LocalizedRepeater, { props: { modelValue: { en: ['Fast', 'Secure'], bn: [] }, label: 'Features' } })
        expect(wrapper.find('[data-missing]').exists()).toBe(true)
        await wrapper.find('[data-locale="bn"]').trigger('click')
        await wrapper.findAll('button').find((b) => b.text().includes('Copy from English')).trigger('click')
        expect(wrapper.emitted('update:modelValue').at(-1)[0]).toEqual({ en: ['Fast', 'Secure'], bn: ['Fast', 'Secure'] })
    })

    it('maps Laravel errors to locales', () => {
        expect(fieldErrors({ 'title.en': ['EN required'], 'title.bn': ['BN long'] }, 'title')).toEqual({ en: 'EN required', bn: 'BN long' })
        expect(fieldErrors({ title: ['Bad'] }, 'title')).toEqual({ en: 'Bad', bn: '' })
    })
})

describe('RepeaterField', () => {
    it('adds, edits, reorders and removes object rows', async () => {
        const fields = [{ key: 'type', type: 'select', options: ['website', 'github'], default: 'website' }, { key: 'url', type: 'url' }]
        const wrapper = mount(RepeaterField, { props: { modelValue: [{ type: 'github', url: 'https://a' }, { type: 'website', url: 'https://b' }], fields, label: 'Links', max: 3 } })
        await wrapper.findAll('[aria-label="Move up"]')[1].trigger('click')
        expect(wrapper.emitted('update:modelValue').at(-1)[0].map((r) => r.url)).toEqual(['https://b', 'https://a'])
        await wrapper.find('[data-add]').trigger('click')
        expect(wrapper.emitted('update:modelValue').at(-1)[0][2]).toEqual({ type: 'website', url: '' })
        await wrapper.findAll('[aria-label="Remove item"]')[0].trigger('click')
        expect(wrapper.emitted('update:modelValue').at(-1)[0]).toHaveLength(1)
        await wrapper.findAll('input')[0].setValue('https://c')
        expect(wrapper.emitted('update:modelValue').at(-1)[0][0].url).toBe('https://c')
    })

    it('supports string rows and respects the maximum', async () => {
        const wrapper = mount(RepeaterField, { props: { modelValue: ['One', 'Two'], max: 2, label: 'Features' } })
        expect(wrapper.find('[data-add]').attributes('disabled')).toBeDefined()
        await wrapper.findAll('input')[1].setValue('Three')
        expect(wrapper.emitted('update:modelValue').at(-1)[0]).toEqual(['One', 'Three'])
    })
})

describe('TagInput', () => {
    it('adds trimmed, de-duplicated tags on Enter/comma and removes with Backspace', async () => {
        const wrapper = mount(TagInput, { props: { modelValue: ['Laravel'], max: 3 } })
        const input = wrapper.find('input')
        await input.setValue('  laravel ')
        await input.trigger('keydown', { key: 'Enter' })
        expect(wrapper.emitted('update:modelValue')).toBeUndefined()
        await input.setValue('Vue, MySQL, Redis')
        await input.trigger('keydown', { key: 'Enter' })
        expect(wrapper.emitted('update:modelValue').at(-1)[0]).toEqual(['Laravel', 'Vue', 'MySQL'])
        await wrapper.setProps({ modelValue: ['Laravel', 'Vue'] })
        await input.setValue('')
        await input.trigger('keydown', { key: 'Backspace' })
        expect(wrapper.emitted('update:modelValue').at(-1)[0]).toEqual(['Laravel'])
    })
})

describe('toFormData', () => {
    it('encodes booleans as 1/0, nested locales, arrays and files', () => {
        const photo = new File(['x'], 'p.jpg', { type: 'image/jpeg' })
        const form = toFormData({ name: { en: 'Rana', bn: '' }, is_active: true, remove_photo: false, links: [{ type: 'website', url: 'https://x' }], tags: [], photo, note: null })
        expect(form.get('name[en]')).toBe('Rana')
        expect(form.get('name[bn]')).toBe('')
        expect(form.get('is_active')).toBe('1')
        expect(form.get('remove_photo')).toBe('0')
        expect(form.get('links[0][type]')).toBe('website')
        expect(form.get('tags')).toBe('')
        expect(form.get('photo')).toBeInstanceOf(File)
        expect(form.get('note')).toBe('')
    })
})
