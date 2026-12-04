import { beforeEach, describe, expect, it, vi } from 'vitest'
import { flushPromises, mount } from '@vue/test-utils'
import { nextTick } from 'vue'
import { setup } from './helpers'
import { setLocale } from '../../../resources/js/i18n'
import { useSiteStore } from '../../../resources/js/stores/site'
import api from '../../../resources/js/lib/api'
import { formatDate, formatDateTime, initials, lines, splitHighlight } from '../../../resources/js/lib/format'
import { useApi } from '../../../resources/js/composables/useApi'
import { reveal } from '../../../resources/js/composables/useReveal'
import ServiceGrid from '../../../resources/js/components/home/ServiceGrid.vue'
import FeaturedWork from '../../../resources/js/components/home/FeaturedWork.vue'
import IndustriesGrid from '../../../resources/js/components/home/IndustriesGrid.vue'
import ProcessSteps from '../../../resources/js/components/home/ProcessSteps.vue'
import PricingTeaser from '../../../resources/js/components/home/PricingTeaser.vue'
import TeamTeaser from '../../../resources/js/components/home/TeamTeaser.vue'
import FaqSection from '../../../resources/js/components/home/FaqSection.vue'
import CtaBand from '../../../resources/js/components/home/CtaBand.vue'
import BriefSection from '../../../resources/js/components/home/BriefSection.vue'
import ClientsStrip from '../../../resources/js/components/home/ClientsStrip.vue'
import HeroVisual from '../../../resources/js/components/home/HeroVisual.vue'
import TeamCard from '../../../resources/js/components/cards/TeamCard.vue'
import ProjectCard from '../../../resources/js/components/cards/ProjectCard.vue'
import ServiceCard from '../../../resources/js/components/cards/ServiceCard.vue'
import ServiceTiles from '../../../resources/js/components/forms/ServiceTiles.vue'
import EmptyState from '../../../resources/js/components/ui/EmptyState.vue'
import Avatar from '../../../resources/js/components/ui/Avatar.vue'
import Breadcrumbs from '../../../resources/js/components/ui/Breadcrumbs.vue'
import PageHero from '../../../resources/js/components/ui/PageHero.vue'
import SectionHeader from '../../../resources/js/components/ui/SectionHeader.vue'
import ImagePlaceholder from '../../../resources/js/components/ui/ImagePlaceholder.vue'
import Skeleton from '../../../resources/js/components/ui/Skeleton.vue'
import BrandMark from '../../../resources/js/components/ui/BrandMark.vue'
import WhatsAppFab from '../../../resources/js/components/layout/WhatsAppFab.vue'
import BackToTop from '../../../resources/js/components/layout/BackToTop.vue'
import PublicLayout from '../../../resources/js/layouts/PublicLayout.vue'
import SectorOffers from '../../../resources/js/components/home/SectorOffers.vue'

const service = { id: 1, title: 'ERP Systems', slug: 'erp-systems', short_description: 'Connected ERP', icon: 'Boxes', features: ['Accounts', 'Inventory', 'HR', 'Payroll', 'Extra'] }
const project = { id: 1, title: 'Acme ERP', slug: 'acme-erp', summary: 'ERP rollout', category: { id: 1, name: 'ERP', slug: 'erp' }, tech_stack: ['Laravel', 'Vue', 'MySQL', 'Redis', 'Docker'], cover: { url: '/c.jpg', thumb_url: '/c-t.jpg' } }
const member = { id: 1, name: 'Rana Kabir', position: 'CEO', bio: 'Founder', photo: null, links: [{ type: 'linkedin', url: 'https://linkedin.com/in/x' }, { type: 'email', url: 'mailto:a@b.c' }] }
const plan = { id: 1, name: 'Business Website', slug: 'business-website', price_label: 'Custom quote', features: ['A'], is_highlighted: false }

async function render(component, props = {}, path = '/') {
    const { pinia, router } = await setup(path)
    const wrapper = mount(component, { props, global: { plugins: [pinia, router], directives: { reveal } }, attachTo: document.body })
    return { wrapper, pinia }
}

beforeEach(() => setLocale('en'))

describe('home sections', () => {
    it('hide themselves when they have no data', async () => {
        for (const component of [ServiceGrid, FeaturedWork, IndustriesGrid, ProcessSteps, PricingTeaser, TeamTeaser, FaqSection, ClientsStrip]) {
            const { wrapper } = await render(component)
            expect(wrapper.find('section').exists(), component.__name).toBe(false)
        }
    })

    it('render services, projects, plans and team with section headers and links', async () => {
        expect((await render(ServiceGrid, { services: [service] })).wrapper.find('a[href="/services"]').exists()).toBe(true)
        const work = (await render(FeaturedWork, { projects: [project] })).wrapper
        expect(work.text()).toContain('Acme ERP')
        expect(work.text()).toContain('View project') // compact card: no tech chips
        expect((await render(PricingTeaser, { plans: [plan] })).wrapper.find('a[href="/pricing"]').exists()).toBe(true)
        expect((await render(TeamTeaser, { members: [member] })).wrapper.find('a[href="/team"]').exists()).toBe(true)
    })

    it('links industries to their service and numbers process steps', async () => {
        const industries = (await render(IndustriesGrid, { industries: [{ title: 'Schools', text: 'Systems', icon: 'GraduationCap', service_slug: 'school-education-management' }, { title: 'Other', text: 'x' }] })).wrapper
        expect(industries.find('a[href="/services/school-education-management"]').exists()).toBe(true)
        expect(industries.findAll('a')).toHaveLength(1)
        const steps = (await render(ProcessSteps, { steps: [{ title: 'Discover', text: 'Learn' }, { title: 'Design', text: 'Plan' }] })).wrapper
        expect(steps.text()).toContain('01')
        expect(steps.find('[aria-label="Step 2"]').exists()).toBe(true)
    })

    it('renders the FAQ section, CTA band and clients strip', async () => {
        const faq = (await render(FaqSection, { faqs: [{ id: 1, question: 'Why?', answer: 'Because.' }] })).wrapper
        expect(faq.text()).toContain('More questions?')
        expect(faq.find('a[href="/contact"]').exists()).toBe(true)
        expect((await render(CtaBand)).wrapper.text()).toContain('Have a project in mind?')
        const clients = (await render(ClientsStrip, { clients: [{ id: 1, name: 'Acme', logo: '/a.png', website: 'https://acme.test' }, { id: 2, name: 'Beta', logo: null, website: null }] })).wrapper
        expect(clients.find('img[alt="Acme"]').exists()).toBe(true)
        expect(clients.text()).toContain('Beta')
    })

    it('renders the landing brief with the direct-contact card', async () => {
        const { wrapper, pinia } = await render(BriefSection, { title: 'Tell us', lead: 'Lead' })
        const site = useSiteStore(pinia)
        site.whatsappUrl = 'https://wa.me/8801933190565'
        site.settings = { phone: '+880 1408512395', email: 'rana.nurul.kabir66@gmail.com', business_hours: 'Sat–Thu' }
        site.phoneHref = 'tel:+8801408512395'
        await nextTick()
        expect(wrapper.find('a[href="https://wa.me/8801933190565"]').exists()).toBe(true)
        expect(wrapper.find('a[href="tel:+8801408512395"]').exists()).toBe(true)
        expect(wrapper.text()).toContain('Sat–Thu')
        expect(wrapper.find('form').exists()).toBe(true)
    })

    it('shows two real product screens', async () => {
        const { wrapper } = await render(HeroVisual, { projects: [project, { ...project, id: 2, cover: { url: '/d.jpg', thumb_url: '/d-t.jpg' } }] })
        expect(wrapper.findAll('img')).toHaveLength(2)
    })
})

describe('cards', () => {
    it('service card links to detail and shows up to 4 features when detailed', async () => {
        const { wrapper } = await render(ServiceCard, { service, detailed: true })
        expect(wrapper.find('a[href="/services/erp-systems"]').exists()).toBe(true)
        expect(wrapper.find('a[href="/contact?service=erp-systems"]').exists()).toBe(true)
        expect(wrapper.findAll('li')).toHaveLength(4)
    })

    it('project card shows a placeholder without a cover', async () => {
        const { wrapper } = await render(ProjectCard, { project: { ...project, cover: null } })
        expect(wrapper.find('[role="img"]').exists()).toBe(true)
        await setLocale('bn')
        const bn = (await render(ProjectCard, { project }, '/bn')).wrapper
        expect(bn.find('a').attributes('href')).toBe('/bn/work/acme-erp')
        expect(bn.find('img').attributes('loading')).toBe('lazy')
    })

    it('team card shows initials and accessible profile links', async () => {
        const { wrapper } = await render(TeamCard, { member })
        expect(wrapper.text()).toContain('RK')
        expect(wrapper.find('a[aria-label="LinkedIn — Rana Kabir"]').attributes('target')).toBe('_blank')
        expect(wrapper.find('a[aria-label="Email — Rana Kabir"]').attributes('target')).toBeUndefined()
    })

    it('service tiles behave as a radio group including "Something else"', async () => {
        const wrapper = mount(ServiceTiles, { props: { services: [service], modelValue: '' } })
        expect(wrapper.attributes('role')).toBe('radiogroup')
        const radios = wrapper.findAll('input[type="radio"]')
        expect(radios).toHaveLength(2)
        await radios[1].trigger('change')
        expect(wrapper.emitted('update:modelValue')[0]).toEqual(['other'])
    })
})

describe('ui primitives', () => {
    it('render empty state, avatar, breadcrumbs, page hero, section header, placeholder and skeleton', async () => {
        expect(mount(EmptyState, { props: { title: 'Nothing', text: 'Yet' } }).text()).toContain('Nothing')
        expect(mount(Avatar, { props: { name: 'Juktora Tech' } }).text()).toBe('JT')
        expect(mount(Avatar, { props: { name: 'X', src: '/x.jpg' } }).find('img').attributes('src')).toBe('/x.jpg')
        const crumbs = (await render(Breadcrumbs, { items: [{ label: 'Home', to: '/' }, { label: 'Here' }] }, '/services')).wrapper
        expect(crumbs.find('[aria-current="page"]').text()).toBe('Here')
        expect(mount(PageHero, { props: { title: 'T', eyebrow: 'E', lead: 'L' } }).find('h1').text()).toBe('T')
        expect(mount(SectionHeader, { props: { title: 'T', eyebrow: 'E', center: true } }).find('h2').exists()).toBe(true)
        expect(mount(ImagePlaceholder, { props: { label: 'Missing' } }).attributes('aria-label')).toBe('Missing')
        expect(mount(Skeleton).attributes('aria-hidden')).toBe('true')
    })

    it('brand mark falls back to the dark/light logo and the wordmark', async () => {
        const { wrapper, pinia } = await render(BrandMark, { dark: true })
        expect(wrapper.text()).toContain('JUKTORA')
        useSiteStore(pinia).settings = { site_logo: '/logo.png', site_logo_dark: '/logo-dark.png' }
        await nextTick()
        expect(wrapper.find('img').attributes('src')).toBe('/logo-dark.png')
    })

    it('sector offers show the example address on the site domain', async () => {
        const { wrapper, pinia } = await render(SectorOffers, { sector: { own_offer: 'Own it', rent_offer: 'Rent it', subdomain: 'yourhotel' } })
        expect(wrapper.text()).not.toContain('yourhotel.') // no domain until the layout has loaded
        useSiteStore(pinia).domain = 'juktora.tech'
        await nextTick()
        expect(wrapper.text()).toContain('yourhotel.juktora.tech')
        useSiteStore(pinia).domain = 'juktora.com'
        await nextTick()
        expect(wrapper.text()).toContain('yourhotel.juktora.com')
    })

    it('floating buttons never overlap', async () => {
        const fab = mount(WhatsAppFab, { props: { href: 'https://wa.me/8801933190565' } })
        expect(fab.attributes('aria-label')).toBe('Chat with us on WhatsApp')
        const top = mount(BackToTop, { props: { raised: true } })
        expect(top.classes()).toContain('bottom-[88px]')
        window.scrollY = 1000
        window.dispatchEvent(new Event('scroll'))
        await nextTick()
        expect(top.isVisible()).toBe(true)
        const scrollTo = vi.spyOn(window, 'scrollTo').mockImplementation(() => {})
        await top.trigger('click')
        expect(scrollTo).toHaveBeenCalled()
    })

    it('public layout includes skip link, header, footer and the WhatsApp button when enabled', async () => {
        const { wrapper, pinia } = await render(PublicLayout)
        const site = useSiteStore(pinia)
        site.whatsappUrl = 'https://wa.me/8801933190565'
        site.features = { whatsapp_button: true, insights: false }
        await nextTick()
        expect(wrapper.find('a[href="#main"]').text()).toBe('Skip to content')
        expect(wrapper.find('footer').exists()).toBe(true)
        expect(wrapper.find('a[aria-label="Chat with us on WhatsApp"]').exists()).toBe(true)
        site.features = { whatsapp_button: false, insights: true }
        await nextTick()
        expect(wrapper.find('a[aria-label="Chat with us on WhatsApp"]').exists()).toBe(false)
        expect(wrapper.text()).toContain('Insights')
    })
})

describe('helpers and composables', () => {
    it('format helpers', () => {
        expect(splitHighlight('Built on Logic. Driven by Progress.', 'Progress')).toEqual([{ text: 'Built on Logic. Driven by ', highlight: false }, { text: 'Progress', highlight: true }, { text: '.', highlight: false }])
        expect(splitHighlight('Title', 'Missing')).toEqual([{ text: 'Title', highlight: false }])
        expect(initials('rana nurul kabir')).toBe('RN')
        expect(initials('')).toBe('?')
        expect(lines('a\n\n b \r\nc')).toEqual(['a', 'b', 'c'])
        expect(formatDate('2026-11-29T10:00:00Z', 'en')).toContain('2026')
        expect(formatDate('2026-11-29T10:00:00Z', 'bn')).toMatch(/2026/) // Latin digits in Bengali
        expect(formatDate('nope')).toBe('')
        expect(formatDateTime('2026-11-29T10:00:00Z')).toContain('2026')
    })

    it('useApi unwraps the envelope and flags 404s', async () => {
        vi.spyOn(api, 'get').mockResolvedValueOnce({ data: { data: { ok: true } } }).mockRejectedValueOnce({ response: { status: 404 } })
        const ok = useApi('/api/v1/x')
        await flushPromises()
        expect(ok.data.value).toEqual({ ok: true })
        const missing = useApi('/api/v1/y')
        await flushPromises()
        expect(missing.notFound.value).toBe(true)
        expect(missing.loading.value).toBe(false)
    })

    it('v-reveal marks elements visible once they intersect', async () => {
        const observed = []
        let callback
        window.IntersectionObserver = class {
            constructor(cb) { callback = cb }
            observe(el) { observed.push(el) }
            unobserve() {}
        }
        vi.resetModules()
        const fresh = (await import('../../../resources/js/composables/useReveal')).reveal
        const el = document.createElement('div')
        fresh.mounted(el)
        expect(el.classList.contains('reveal')).toBe(true)
        callback([{ isIntersecting: true, target: el }])
        expect(el.classList.contains('is-visible')).toBe(true)
        fresh.unmounted(el)
    })
})
