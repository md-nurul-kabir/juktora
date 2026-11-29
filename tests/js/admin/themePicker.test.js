import { describe, it, expect } from 'vitest'
import { mount } from '@vue/test-utils'
import ThemePicker from '../../../resources/js/components/admin/ThemePicker.vue'

const presets = { teal: { name: 'Teal', primary: '#0D9488' }, indigo: { name: 'Indigo', primary: '#4F46E5' } }
const mountPicker = (modelValue = { mode: 'preset', preset: 'indigo', custom_color: null }) => mount(ThemePicker, { props: { modelValue, presets } })

describe('ThemePicker', () => {
    it('selects a preset', async () => {
        const wrapper = mountPicker()
        expect(wrapper.find('[data-preset="indigo"]').attributes('aria-checked')).toBe('true')
        await wrapper.find('[data-preset="teal"]').trigger('click')
        expect(wrapper.emitted('update:modelValue').at(-1)[0]).toEqual({ mode: 'preset', preset: 'teal', custom_color: null })
    })

    it('validates the hex field and switches to custom mode for valid colours', async () => {
        const wrapper = mountPicker()
        const hex = wrapper.find('[data-hex]')
        await hex.setValue('red')
        await hex.trigger('change')
        expect(wrapper.find('[data-hex-error]').exists()).toBe(true)
        expect(wrapper.emitted('update:modelValue')).toBeUndefined()
        await hex.setValue('#fde047')
        await hex.trigger('change')
        expect(wrapper.find('[data-hex-error]').exists()).toBe(false)
        expect(wrapper.emitted('update:modelValue').at(-1)[0]).toEqual({ mode: 'custom', preset: 'indigo', custom_color: '#FDE047' })
    })

    it('warns when button text switches to dark and emits the palette', async () => {
        const wrapper = mountPicker()
        expect(wrapper.find('[data-contrast-warning]').exists()).toBe(false)
        expect(wrapper.emitted('palette')[0][0].scale['600']).toBe('#4F46E5')
        await wrapper.setProps({ modelValue: { mode: 'custom', preset: 'indigo', custom_color: '#FDE047' } })
        expect(wrapper.find('[data-contrast-warning]').text()).toContain('Very light colour')
        expect(wrapper.emitted('palette').at(-1)[0].on_brand).toBe('#0B1220')
    })
})
