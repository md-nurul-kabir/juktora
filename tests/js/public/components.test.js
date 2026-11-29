import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest'
import { flushPromises, mount } from '@vue/test-utils'
import { nextTick } from 'vue'
import { setup } from './helpers'
import { setLocale } from '../../../resources/js/i18n'
import { useSiteStore } from '../../../resources/js/stores/site'
import AppButton from '../../../resources/js/components/ui/AppButton.vue'
import Chip from '../../../resources/js/components/ui/Chip.vue'
import Accordion from '../../../resources/js/components/ui/Accordion.vue'
import Modal from '../../../resources/js/components/ui/Modal.vue'
import Lightbox from '../../../resources/js/components/ui/Lightbox.vue'
import Pagination from '../../../resources/js/components/ui/Pagination.vue'
import SiteHeader from '../../../resources/js/components/layout/SiteHeader.vue'
import ServicesDropdown from '../../../resources/js/components/layout/ServicesDropdown.vue'
import LanguageSwitcher from '../../../resources/js/components/layout/LanguageSwitcher.vue'
import LocalizedLink from '../../../resources/js/components/ui/LocalizedLink.vue'
import SiteFooter from '../../../resources/js/components/layout/SiteFooter.vue'
import Hero from '../../../resources/js/components/home/Hero.vue'
import PricingCard from '../../../resources/js/components/cards/PricingCard.vue'

const services = [
    { id: 1, title: 'Web Application Development', slug: 'web-application-development', short_description: 'Fast web apps', icon: 'Globe' },
    { id: 2, title: 'ERP Systems', slug: 'erp-systems', short_description: 'Connected ERP', icon: 'Boxes' },
]

async function mountWith(component, options = {}, path = '/') {
    const { pinia, router } = await setup(path)
    const wrapper = mount(component, { attachTo: document.body, ...options, global: { plugins: [pinia, router], ...(options.global || {}) } })
    return { wrapper, router, pinia }
}

beforeEach(async () => {
    await setLocale('en')
    document.body.innerHTML = ''
})
afterEach(() => vi.useRealTimers())

describe('AppButton & Chip', () => {
    it('renders the variant/size classes and as a localized link', async () => {
        await setLocale('bn')
        const { wrapper } = await mountWith(AppButton, { props: { to: { name: 'contact' }, size: 'lg', arrow: true }, slots: { default: 'Go' } }, '/bn')
        const a = wrapper.find('a')
        expect(a.classes()).toContain('btn-primary')
        expect(a.classes()).toContain('btn-lg')
        expect(a.attributes('href')).toBe('/bn/contact')
        expect(a.find('svg').exists()).toBe(true)
    })

    it('renders a disabled loading button and external links', async () => {
        const { wrapper } = await mountWith(AppButton, { props: { loading: true, variant: 'secondary' }, slots: { default: 'Save' } })
        expect(wrapper.find('button').attributes('disabled')).toBeDefined()
        expect(wrapper.find('button').attributes('aria-busy')).toBe('true')
        const ext = mount(AppButton, { props: { href: 'https://juktora.com', external: true } })
        expect(ext.find('a').attributes('target')).toBe('_blank')
        expect(ext.find('a').attributes('rel')).toContain('noopener')
    })

    it('renders chip variants', () => {
        expect(mount(Chip, { slots: { default: 'x' } }).classes()).toContain('chip')
        expect(mount(Chip, { props: { variant: 'outline' } }).classes()).toContain('chip-outline')
    })
})

describe('LocalizedLink', () => {
    it('keeps the current locale', async () => {
        await setLocale('bn')
        const { wrapper } = await mountWith(LocalizedLink, { props: { to: '/pricing' }, slots: { default: 'x' } }, '/bn')
        expect(wrapper.find('a').attributes('href')).toBe('/bn/pricing')
    })
})

describe('Accordion', () => {
    const items = [{ id: 1, question: 'Q1', answer: 'A1' }, { id: 2, question: 'Q2', answer: 'A2' }, { id: 3, question: 'Q3', answer: 'A3' }]

    it('toggles panels with aria-expanded', async () => {
        const wrapper = mount(Accordion, { props: { items }, attachTo: document.body })
        const buttons = wrapper.findAll('button')
        expect(buttons[0].attributes('aria-expanded')).toBe('true')
        await buttons[1].trigger('click')
        expect(buttons[1].attributes('aria-expanded')).toBe('true')
        expect(buttons[0].attributes('aria-expanded')).toBe('false')
        expect(wrapper.find(`#${buttons[1].attributes('aria-controls')}`).isVisible()).toBe(true)
    })

    it('moves focus with arrow keys, Home and End', async () => {
        const wrapper = mount(Accordion, { props: { items }, attachTo: document.body })
        const buttons = wrapper.findAll('button')
        buttons[0].element.focus()
        await buttons[0].trigger('keydown', { key: 'ArrowDown' })
        expect(document.activeElement).toBe(buttons[1].element)
        await buttons[1].trigger('keydown', { key: 'End' })
        expect(document.activeElement).toBe(buttons[2].element)
        await buttons[2].trigger('keydown', { key: 'ArrowDown' })
        expect(document.activeElement).toBe(buttons[0].element)
        await buttons[0].trigger('keydown', { key: 'ArrowUp' })
        expect(document.activeElement).toBe(buttons[2].element)
        await buttons[2].trigger('keydown', { key: 'Home' })
        expect(document.activeElement).toBe(buttons[0].element)
    })
})

describe('Modal & Lightbox', () => {
    it('closes on Escape, traps focus and restores it', async () => {
        const opener = document.createElement('button')
        document.body.appendChild(opener)
        opener.focus()
        const wrapper = mount(Modal, { props: { open: false, title: 'Dialog' }, slots: { default: '<a href="#a" id="first">a</a><button id="last">b</button>' }, attachTo: document.body })
        await wrapper.setProps({ open: true })
        await nextTick()
        const dialog = document.querySelector('[role="dialog"]')
        expect(dialog.getAttribute('aria-modal')).toBe('true')
        const focusables = dialog.querySelectorAll('a, button')
        const last = focusables[focusables.length - 1]
        last.focus()
        document.dispatchEvent(new KeyboardEvent('keydown', { key: 'Tab' }))
        expect(document.activeElement).toBe(focusables[0])
        document.dispatchEvent(new KeyboardEvent('keydown', { key: 'Tab', shiftKey: true }))
        expect(document.activeElement).toBe(last)
        document.dispatchEvent(new KeyboardEvent('keydown', { key: 'Escape' }))
        expect(wrapper.emitted('close')).toBeTruthy()
        await wrapper.setProps({ open: false })
        expect(document.activeElement).toBe(opener)
    })

    it('navigates images with arrow keys and buttons', async () => {
        const images = [{ url: '/1.jpg', alt: 'one' }, { url: '/2.jpg', alt: 'two' }, { url: '/3.jpg', alt: 'three' }]
        const wrapper = mount(Lightbox, { props: { images, index: 0, open: true }, attachTo: document.body })
        await nextTick()
        document.dispatchEvent(new KeyboardEvent('keydown', { key: 'ArrowRight' }))
        expect(wrapper.emitted('update:index')[0]).toEqual([1])
        document.dispatchEvent(new KeyboardEvent('keydown', { key: 'ArrowLeft' }))
        expect(wrapper.emitted('update:index')[1]).toEqual([2]) // wraps around from 0
        document.querySelector('[aria-label="Next image"]').click()
        expect(wrapper.emitted('update:index')[2]).toEqual([1])
        expect(document.querySelector('[role="dialog"] img').getAttribute('src')).toBe('/1.jpg')
        document.dispatchEvent(new KeyboardEvent('keydown', { key: 'Escape' }))
        expect(wrapper.emitted('close')).toBeTruthy()
    })
})

describe('Pagination', () => {
    it('emits the selected page and marks the current one', async () => {
        const wrapper = mount(Pagination, { props: { meta: { current_page: 2, last_page: 5, per_page: 9, total: 40 } } })
        expect(wrapper.find('[aria-current="page"]').text()).toBe('2')
        await wrapper.find('[aria-label="Page 3"]').trigger('click')
        expect(wrapper.emitted('change')[0]).toEqual([3])
        expect(mount(Pagination, { props: { meta: { current_page: 1, last_page: 1 } } }).find('nav').exists()).toBe(false)
    })
})

describe('Header, Services dropdown and mobile menu', () => {
    it('opens the dropdown on hover after the intent delay and lists services', async () => {
        vi.useFakeTimers()
        const { wrapper } = await mountWith(ServicesDropdown, { props: { services } })
        const trigger = wrapper.find('button')
        expect(trigger.attributes('aria-expanded')).toBe('false')
        await wrapper.trigger('mouseenter')
        vi.advanceTimersByTime(160)
        await nextTick()
        expect(trigger.attributes('aria-expanded')).toBe('true')
        expect(wrapper.text()).toContain('ERP Systems')
        expect(wrapper.text()).toContain('View all services')
        expect(wrapper.text()).toContain('Free consultation')
        await wrapper.trigger('mouseleave')
        vi.advanceTimersByTime(160)
        await nextTick()
        expect(trigger.attributes('aria-expanded')).toBe('false')
    })

    it('is keyboard operable: ArrowDown opens and focuses, Escape closes and returns focus', async () => {
        const { wrapper } = await mountWith(ServicesDropdown, { props: { services } })
        const trigger = wrapper.find('button')
        await trigger.trigger('keydown', { key: 'ArrowDown' })
        await flushPromises()
        expect(trigger.attributes('aria-expanded')).toBe('true')
        const links = wrapper.findAll('#services-menu a')
        expect(document.activeElement).toBe(links[0].element)
        await wrapper.find('#services-menu').trigger('keydown', { key: 'ArrowDown' })
        expect(document.activeElement).toBe(links[1].element)
        await wrapper.find('#services-menu').trigger('keydown', { key: 'Escape' })
        expect(trigger.attributes('aria-expanded')).toBe('false')
        expect(document.activeElement).toBe(trigger.element)
    })

    it('opens on click/touch and links services in the current locale', async () => {
        await setLocale('bn')
        const { wrapper } = await mountWith(ServicesDropdown, { props: { services } }, '/bn')
        await wrapper.find('button').trigger('click')
        expect(wrapper.find('#services-menu a').attributes('href')).toBe('/bn/services/web-application-development')
    })

    it('renders nav links, CTA and a mobile drawer with a services accordion', async () => {
        const { wrapper, pinia } = await mountWith(SiteHeader)
        const site = useSiteStore(pinia)
        site.navServices = services
        site.settings = { header_cta_label: 'Start a project', header_cta_link: '/contact', site_name: 'Juktora Technologies' }
        await nextTick()
        expect(wrapper.text()).toContain('Our Work')
        expect(wrapper.text()).toContain('Pricing')
        expect(wrapper.text()).toContain('Start a project')
        expect(wrapper.text()).toContain('JUKTORA')
        await wrapper.find('[aria-label="Open menu"]').trigger('click')
        await nextTick()
        const accordion = document.querySelector('[aria-controls="mobile-services"]')
        expect(accordion.getAttribute('aria-expanded')).toBe('false')
        accordion.click()
        await nextTick()
        expect(accordion.getAttribute('aria-expanded')).toBe('true')
        expect(document.getElementById('mobile-services').textContent).toContain('ERP Systems')
    })

    it('shows the uploaded logo instead of the wordmark', async () => {
        const { wrapper, pinia } = await mountWith(SiteHeader)
        useSiteStore(pinia).settings = { site_logo: 'http://localhost/storage/branding/logo.svg', site_name: 'Juktora Technologies' }
        await nextTick()
        expect(wrapper.find('img[src$="logo.svg"]').exists()).toBe(true)
    })
})

describe('LanguageSwitcher', () => {
    beforeEach(() => localStorage.clear())

    it('swaps the prefix keeping path, query and hash, and stores the choice', async () => {
        const { wrapper } = await mountWith(LanguageSwitcher, {}, '/work?category=erp#grid')
        const [en, bn] = wrapper.findAll('a')
        expect(en.attributes('href')).toBe('/work?category=erp#grid')
        expect(bn.attributes('href')).toBe('/bn/work?category=erp#grid')
        expect(bn.attributes('lang')).toBe('bn')
        expect(en.attributes('aria-current')).toBe('true')
        await bn.trigger('click')
        await flushPromises()
        expect(localStorage.getItem('juktora.locale')).toBe('bn')
        expect(document.documentElement.getAttribute('lang')).toBe('bn')
    })
})

describe('Footer, hero and pricing card', () => {
    it('renders footer contact details and links in the current locale', async () => {
        await setLocale('bn')
        const { wrapper, pinia } = await mountWith(SiteFooter, {}, '/bn')
        const site = useSiteStore(pinia)
        site.settings = { email: 'rana.nurul.kabir66@gmail.com', phone: '+880 1408512395', whatsapp: '01933190565', address: 'Monoara Housing, Pallabi, Dhaka, Bangladesh', footer_copyright: 'যুক্তরা টেকনোলজিস।' }
        site.whatsappUrl = 'https://wa.me/8801933190565'
        site.phoneHref = 'tel:+8801408512395'
        site.footer = { services: services }
        await nextTick()
        expect(wrapper.text()).toContain('rana.nurul.kabir66@gmail.com')
        expect(wrapper.text()).toContain('Monoara Housing')
        expect(wrapper.find('a[href="https://wa.me/8801933190565"]').exists()).toBe(true)
        expect(wrapper.find('a[href="/bn/about"]').exists()).toBe(true)
        expect(wrapper.text()).toContain(String(new Date().getFullYear()))
    })

    it('highlights the configured hero phrase and shows the trust row', async () => {
        const { wrapper } = await mountWith(Hero, { props: { hero: { title: 'Built on Logic. Driven by Progress.', highlight: 'Progress', lead: 'Lead', points: ['A', 'B', 'C', 'D'], eyebrow: 'Eyebrow' } } })
        expect(wrapper.find('h1 .text-brand-text').text()).toBe('Progress')
        expect(wrapper.find('h1').text()).toBe('Built on Logic. Driven by Progress.')
        expect(wrapper.findAll('ul li')).toHaveLength(4)
        expect(wrapper.find('svg[role="img"]').exists()).toBe(true) // wireframe without featured covers
    })

    it('renders a highlighted plan with quote and WhatsApp actions', async () => {
        const { wrapper, pinia } = await mountWith(PricingCard, { props: { plan: { id: 1, name: 'E-commerce Store', slug: 'e-commerce-store', badge: 'Most popular', is_highlighted: true, price_label: 'Custom quote', features: ['Cart'], audience: 'Shops' } } })
        useSiteStore(pinia).whatsappUrl = 'https://wa.me/8801933190565'
        await nextTick()
        expect(wrapper.classes()).toContain('bg-brand-50')
        expect(wrapper.find('a[href="/contact?plan=e-commerce-store"]').exists()).toBe(true)
        expect(wrapper.find('a[href^="https://wa.me/8801933190565?text="]').exists()).toBe(true)
        expect(wrapper.text()).toContain('Custom quote')
    })
})
