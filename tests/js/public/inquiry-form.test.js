import { beforeEach, describe, expect, it, vi } from 'vitest'
import { flushPromises, mount } from '@vue/test-utils'
import { setup } from './helpers'
import api from '../../../resources/js/lib/api'
import { setLocale } from '../../../resources/js/i18n'
import InquiryForm from '../../../resources/js/components/forms/InquiryForm.vue'

vi.mock('../../../resources/js/lib/alert', () => ({ toastSuccess: vi.fn(), toastError: vi.fn() }))

const services = [{ id: 1, title: 'ERP Systems', slug: 'erp-systems', icon: 'Boxes', short_description: 'Connected ERP', features: ['Accounts', 'Inventory'] }]
const plans = [{ id: 1, name: 'E-commerce Store', slug: 'e-commerce-store' }]

async function mountForm(props = {}) {
    const { pinia, router } = await setup()
    return mount(InquiryForm, { props: { services, plans, ...props }, global: { plugins: [pinia, router] }, attachTo: document.body })
}

async function fill(wrapper, values) {
    for (const [name, value] of Object.entries(values)) {
        const el = wrapper.find(`[id$="-${name}"]`)
        await el.setValue(value)
    }
}

beforeEach(async () => {
    await setLocale('en')
    document.body.innerHTML = ''
})

describe('InquiryForm', () => {
    it('validates required fields, email, phone and message length on the client', async () => {
        const post = vi.spyOn(api, 'post')
        const wrapper = await mountForm()
        await wrapper.find('form').trigger('submit')
        expect(post).not.toHaveBeenCalled()
        expect(wrapper.text()).toContain('Full name is required.')
        expect(wrapper.text()).toContain('Email address is required.')
        expect(wrapper.text()).toContain('Message is required.')
        await fill(wrapper, { name: 'Karim', email: 'bad', phone: 'abc', message: 'short' })
        await wrapper.find('form').trigger('submit')
        expect(wrapper.text()).toContain('Enter a valid email address.')
        expect(wrapper.text()).toContain('Enter a valid phone number')
        expect(wrapper.text()).toContain('Message must be at least 10 characters.')
        expect(wrapper.find('[id$="-email"]').attributes('aria-invalid')).toBe('true')
    })

    it('preselects service and plan from the query and submits the brief', async () => {
        const post = vi.spyOn(api, 'post').mockResolvedValue({ data: { message: 'Thank you', data: { reference: 'JT-000042' } } })
        const wrapper = await mountForm({ initialService: 'erp-systems', initialPlan: 'e-commerce-store' })
        expect(wrapper.find('input[type="radio"][value="erp-systems"]').element.checked).toBe(true)
        expect(wrapper.text()).toContain('Selected plan')
        expect(wrapper.text()).toContain('E-commerce Store')
        expect(wrapper.text()).toContain('Connected ERP') // selected-service summary
        await fill(wrapper, { name: 'Karim', email: 'karim@example.com', phone: '+880 1933-190565', message: 'We need an ERP for distribution.' })
        await wrapper.find('[id$="-budget"]').setValue('50k_150k')
        await wrapper.find('form').trigger('submit')
        await flushPromises()
        expect(post).toHaveBeenCalledWith('/api/v1/inquiries', expect.objectContaining({ name: 'Karim', service: 'erp-systems', plan: 'e-commerce-store', budget: '50k_150k', website: '' }))
        expect(wrapper.text()).toContain('Thank you!')
        expect(wrapper.text()).toContain('JT-000042')
        expect(wrapper.text()).toContain("We've emailed you a confirmation.")
    })

    it('ignores unknown query values', async () => {
        const wrapper = await mountForm({ initialService: 'hacked', initialPlan: 'gold' })
        expect(wrapper.find('input[type="radio"]:checked').exists()).toBe(false)
        expect(wrapper.text()).not.toContain('Selected plan')
    })

    it('includes a hidden honeypot field that is sent to the server', async () => {
        const post = vi.spyOn(api, 'post').mockResolvedValue({ data: { data: { reference: null } } })
        const wrapper = await mountForm()
        const honeypot = wrapper.find('input[name="website"]')
        expect(honeypot.attributes('tabindex')).toBe('-1')
        expect(honeypot.element.closest('[aria-hidden="true"]')).not.toBeNull()
        await fill(wrapper, { name: 'Bot', email: 'bot@example.com', message: 'Buy cheap things now!!' })
        await honeypot.setValue('http://spam.example')
        await wrapper.find('form').trigger('submit')
        await flushPromises()
        expect(post.mock.calls[0][1].website).toBe('http://spam.example')
    })

    it('shows server validation errors and keeps the data for retry', async () => {
        vi.spyOn(api, 'post').mockRejectedValueOnce({ response: { status: 422, data: { message: 'Invalid', errors: { email: ['The email must be valid.'] } } } })
        const wrapper = await mountForm()
        await fill(wrapper, { name: 'Karim', email: 'karim@example.com', message: 'A long enough message.' })
        await wrapper.find('form').trigger('submit')
        await flushPromises()
        expect(wrapper.text()).toContain('The email must be valid.')
        expect(wrapper.find('[id$="-name"]').element.value).toBe('Karim')
    })

    it('shows a retry state on network failure and succeeds on retry', async () => {
        const post = vi.spyOn(api, 'post').mockRejectedValueOnce(new Error('Network')).mockResolvedValueOnce({ data: { data: { reference: 'JT-000002' } } })
        const wrapper = await mountForm()
        await fill(wrapper, { name: 'Karim', email: 'karim@example.com', message: 'A long enough message.' })
        await wrapper.find('form').trigger('submit')
        await flushPromises()
        expect(wrapper.find('[role="alert"]').text()).toContain('could not be sent')
        expect(wrapper.find('button[type="submit"]').text()).toContain('Try again')
        await wrapper.find('form').trigger('submit')
        await flushPromises()
        expect(post).toHaveBeenCalledTimes(2)
        expect(wrapper.text()).toContain('JT-000002')
    })

    it('renders Bengali labels and validation messages', async () => {
        await setLocale('bn')
        const wrapper = await mountForm()
        expect(wrapper.text()).toContain('আপনার কী প্রয়োজন?')
        expect(wrapper.text()).toContain('ব্রিফ পাঠান')
        await wrapper.find('form').trigger('submit')
        expect(wrapper.text()).toContain('পুরো নাম আবশ্যক।')
    })

    it('compact variant has a service select instead of tiles and no budget/timeline', async () => {
        const wrapper = await mountForm({ compact: true })
        expect(wrapper.find('input[type="radio"]').exists()).toBe(false)
        expect(wrapper.find('select[id$="-service"]').exists()).toBe(true)
        expect(wrapper.find('[id$="-budget"]').exists()).toBe(false)
    })
})
