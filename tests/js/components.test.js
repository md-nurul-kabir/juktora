import { describe, it, expect, beforeEach, afterEach, vi } from 'vitest'
import { mount } from '@vue/test-utils'
import { createPinia, setActivePinia } from 'pinia'
import SectionHeading from '../../resources/js/components/ui/SectionHeading.vue'
import Carousel from '../../resources/js/components/ui/Carousel.vue'
import ProductCard from '../../resources/js/components/ui/ProductCard.vue'
import PostCard from '../../resources/js/components/ui/PostCard.vue'
import PostListItem from '../../resources/js/components/ui/PostListItem.vue'
import CategoryChips from '../../resources/js/components/ui/CategoryChips.vue'
import ImageUploader from '../../resources/js/components/admin/ImageUploader.vue'
import RepeaterField from '../../resources/js/components/admin/RepeaterField.vue'
import NavDropdown from '../../resources/js/components/layout/NavDropdown.vue'
import SiteHeader from '../../resources/js/components/layout/SiteHeader.vue'
import { useSiteStore } from '../../resources/js/stores/site'
import { useAuthStore } from '../../resources/js/stores/auth'
import { iconNames } from '../../resources/js/lib/icons.js'
import expectedIcons from '../fixtures/icons.json'

const routerStub = { RouterLink: { template: '<a><slot /></a>' } }

describe('shared public components', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    window.matchMedia = vi.fn().mockReturnValue({ matches: false, addEventListener: vi.fn(), removeEventListener: vi.fn() })
  })
  afterEach(() => vi.useRealTimers())

  it('highlights a title word and renders its optional link', () => {
    const wrapper = mount(SectionHeading, { props: { title: 'Garments Showcase', highlight: 'Showcase', to: '/products' }, global: { stubs: routerStub } })
    expect(wrapper.text()).toContain('Garments Showcase')
    expect(wrapper.find('.text-brand-600').text()).toBe('Showcase')
    expect(wrapper.find('a').exists()).toBe(true)
  })

  it('renders carousel controls, pauses on hover, and hides them for one slide', async () => {
    vi.useFakeTimers()
    const slides = [{ id: 1, name: 'one' }, { id: 2, name: 'two' }, { id: 3, name: 'three' }]
    const wrapper = mount(Carousel, { props: { slides, autoplay: true, interval: 1000 }, slots: { default: ({ slide }) => slide.name } })
    await wrapper.trigger('mouseenter')
    vi.advanceTimersByTime(1200)
    expect(wrapper.text()).toContain('one')
    expect(wrapper.attributes('aria-roledescription')).toBe('carousel')
    await wrapper.setProps({ slides: [slides[0]] })
    expect(wrapper.findAll('button')).toHaveLength(0)
  })

  it('moves the carousel with arrows and keyboard and exposes pause and resume controls', async () => {
    const wrapper = mount(Carousel, { props: { slides: [{ id: 1 }, { id: 2 }, { id: 3 }], autoplay: true, loop: false } })
    await wrapper.find('[aria-label="Next Featured content"]').trigger('click')
    expect(wrapper.find('.flex').attributes('style')).toContain('translateX(-100%)')
    await wrapper.trigger('keydown', { key: 'ArrowLeft' })
    expect(wrapper.find('.flex').attributes('style')).toContain('translateX(0%)')
    await wrapper.find('[aria-label="Pause autoplay"]').trigger('click')
    expect(wrapper.find('[aria-label="Resume autoplay"]').exists()).toBe(true)
    await wrapper.find('[aria-label="Go to Featured content page 2"]').trigger('click')
    expect(wrapper.find('[aria-label="Go to Featured content page 2"]').attributes('aria-current')).toBe('true')
  })

  it('shows image placeholders on product and post cards without images', () => {
    const product = mount(ProductCard, { props: { product: { name: 'Sample knit', slug: 'sample-knit', category: { name: 'Knitwear' } } }, global: { stubs: routerStub } })
    const post = mount(PostCard, { props: { post: { title: 'Sample article', slug: 'sample-article', categories: [] } }, global: { stubs: routerStub } })
    expect(product.find('[role="img"]').exists()).toBe(true)
    expect(post.find('[role="img"]').exists()).toBe(true)
  })

  it('renders category chips and a horizontal post list with a fallback image', () => {
    const chips = mount(CategoryChips, { props: { categories: ['Clothing', { name: 'Denim', slug: 'denim' }] }, global: { stubs: routerStub } })
    const row = mount(PostListItem, { props: { post: { title: 'Sample note', slug: 'sample-note', categories: [] } }, global: { stubs: routerStub } })
    expect(chips.text()).toContain('Clothing')
    expect(chips.text()).toContain('Denim')
    expect(row.find('[role="img"]').exists()).toBe(true)
  })
})

describe('admin UI helpers', () => {
  beforeEach(() => setActivePinia(createPinia()))

  it('rejects image files larger than the configured maximum', async () => {
    const wrapper = mount(ImageUploader, { props: { maxSize: 1 } })
    const file = new File(['x'.repeat(1100 * 1024)], 'large.png', { type: 'image/png' })
    Object.defineProperty(wrapper.find('input[type=file]').element, 'files', { value: [file] })
    await wrapper.find('input[type=file]').trigger('change')
    expect(wrapper.text()).toContain('smaller than 1 MB')
    expect(wrapper.emitted('update:modelValue')).toBeUndefined()
  })

  it('adds, removes, and reorders repeater rows', async () => {
    const wrapper = mount(RepeaterField, { props: { modelValue: [{ title: 'First' }, { title: 'Second' }] } })
    await wrapper.findAll('[aria-label="Move up"]')[1].trigger('click')
    expect(wrapper.emitted('update:modelValue').at(-1)[0][0].title).toBe('Second')
    await wrapper.setProps({ modelValue: wrapper.emitted('update:modelValue').at(-1)[0] })
    await wrapper.find('[aria-label="Remove item"]').trigger('click')
    expect(wrapper.emitted('update:modelValue').at(-1)[0]).toHaveLength(1)
    await wrapper.setProps({ modelValue: wrapper.emitted('update:modelValue').at(-1)[0] })
    await wrapper.findAll('button').find((button) => button.text().includes('Add items')).trigger('click')
    expect(wrapper.emitted('update:modelValue').at(-1)[0]).toHaveLength(2)
  })

  it('shows categories from the site store and supports click and keyboard operation', async () => {
    const store = useSiteStore()
    const wrapper = mount(NavDropdown, { props: { categories: [{ id: 1, name: 'Knitwear', slug: 'knitwear' }] }, global: { stubs: routerStub } })
    await wrapper.find('button').trigger('click')
    expect(wrapper.text()).toContain('Knitwear')
    await wrapper.find('button').trigger('keydown', { key: 'Escape' })
    expect(wrapper.find('[role="menu"]').exists()).toBe(false)
    expect(store.categories).toEqual([])
  })

  it('renders site categories in the mobile drawer and opens the product accordion', async () => {
    const site = useSiteStore()
    site.categories = [{ id: 1, name: 'Denim', slug: 'denim' }]
    const wrapper = mount(SiteHeader, { global: { stubs: routerStub } })
    await wrapper.find('[aria-label="Open menu"]').trigger('click')
    await wrapper.find('nav button').trigger('click')
    expect(wrapper.text()).toContain('Denim')
    expect(wrapper.text()).toContain('All products')
  })

  it('lets admins bypass individual permissions', () => {
    const auth = useAuthStore()
    auth.roles = ['admin']
    auth.permissions = []
    expect(auth.can('products.manage')).toBe(true)
    auth.roles = ['editor']
    auth.permissions = ['posts.create']
    expect(auth.can('products.manage')).toBe(false)
    expect(auth.can('posts.create')).toBe(true)
  })

  it('keeps the backend and frontend icon allowlists aligned', () => {
    expect(iconNames).toEqual(expectedIcons)
  })
})
