<script setup>
import { ref, computed, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { ArrowRight, CalendarDays, Image as ImageIcon, UserRound } from 'lucide-vue-next'
import { useSeo } from '../../composables/useSeo'
import { useSiteStore } from '../../stores/site'
import api from '../../lib/api'
import SectionHeading from '../../components/ui/SectionHeading.vue'
import ProductCard from '../../components/ui/ProductCard.vue'
import PostCard from '../../components/ui/PostCard.vue'
import PostListItem from '../../components/ui/PostListItem.vue'
import CategoryChips from '../../components/ui/CategoryChips.vue'
import ImagePlaceholder from '../../components/ui/ImagePlaceholder.vue'
import Carousel from '../../components/ui/Carousel.vue'
import Skeleton from '../../components/ui/Skeleton.vue'

const site = useSiteStore()
const home = ref(null)
const loading = ref(true)
const error = ref(false)
const tab = ref('latest')
const heroSlides = computed(() => home.value?.slides?.length ? home.value.slides : [{ id: 'fallback', title: site.settings.site_name || 'BD Knitwears', subtitle: site.settings.site_tagline || 'Sourcing and quality coordination for garment collections.' }])
const sidebarProducts = computed(() => home.value?.hero_sidebar?.[tab.value] || [])
const sections = computed(() => home.value?.sections || {})
async function load() {
  loading.value = true
  try { const { data } = await api.get('/api/v1/home'); home.value = data.data }
  catch { error.value = true }
  finally { loading.value = false }
}
onMounted(load)
useSeo()
</script>

<template>
  <div>
    <section v-if="loading" class="section grid gap-5 py-8 lg:grid-cols-[1.85fr_1fr]"><Skeleton variant="card" :rows="1" /><Skeleton :rows="5" /></section>
    <template v-else-if="home">
      <section v-if="sections.hero" class="bg-cream-100 py-9 md:py-12">
        <div class="section grid gap-5 lg:grid-cols-[1.85fr_1fr]">
          <Carousel :slides="heroSlides" autoplay :interval="3000" :loop="true" label="Garment sourcing highlights">
            <template #default="{ slide }">
              <a :href="slide.link_url || '#products'" class="relative block aspect-[16/10] overflow-hidden rounded-2xl bg-brand-950 text-white sm:aspect-[16/9]">
                <img v-if="slide.image" :src="slide.image" :alt="slide.title" class="absolute inset-0 h-full w-full object-cover" />
                <ImagePlaceholder v-else type="banner" :subject="slide.title" :label="`${slide.title} sample image`" class="absolute inset-0" sample />
                <div class="absolute inset-0 bg-gradient-to-t from-ink-900/90 via-ink-900/10 to-transparent" />
                <div class="absolute inset-x-0 bottom-0 p-5 sm:p-8"><h1 class="max-w-3xl font-display text-2xl font-semibold tracking-tight sm:text-4xl">{{ slide.title }}</h1><p v-if="slide.subtitle" class="mt-2 max-w-2xl text-sm text-white/85 sm:text-base">{{ slide.subtitle }}</p><span v-if="slide.button_label" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold">{{ slide.button_label }} <ArrowRight class="h-4 w-4" /></span></div>
              </a>
            </template>
          </Carousel>

          <aside class="rounded-2xl border border-cream-200 bg-white p-4 sm:p-5">
            <div class="mb-3 grid grid-cols-3 gap-1 rounded-xl bg-cream-100 p-1" role="tablist" aria-label="Product lists">
              <button v-for="name in ['latest','popular','featured']" :key="name" role="tab" :aria-selected="tab === name" class="rounded-lg px-2 py-2 text-xs font-semibold capitalize focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-600" :class="tab === name ? 'bg-brand-600 text-white' : 'text-ink-700 hover:bg-white'" @click="tab = name">{{ name }}</button>
            </div>
            <div class="divide-y divide-dashed divide-cream-200">
              <RouterLink v-for="product in sidebarProducts" :key="product.id" :to="`/products/${product.slug}`" class="grid grid-cols-[92px_1fr] gap-3 py-3 first:pt-1">
                <div class="h-[72px] overflow-hidden rounded-lg bg-cream-100"><img v-if="product.image" :src="product.image" :alt="product.name" class="h-full w-full object-cover" /><ImagePlaceholder v-else type="product" :subject="product.name" :label="`${product.name} sample image`" sample /></div>
                <div class="min-w-0 self-center"><p class="text-[10px] font-semibold uppercase tracking-wide text-brand-700">{{ product.category?.name }}<span v-if="product.created_at"> · {{ new Date(product.created_at).toLocaleDateString() }}</span></p><h2 class="mt-1 line-clamp-2 text-sm font-semibold leading-5">{{ product.name }}</h2></div>
              </RouterLink>
              <p v-if="!sidebarProducts.length" class="py-6 text-sm text-ink-500">Product highlights will appear here when published.</p>
            </div>
            <RouterLink to="/products" class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-brand-700 hover:text-brand-800">View all products <ArrowRight class="h-4 w-4" /></RouterLink>
          </aside>
        </div>
      </section>

      <section v-if="sections.featured && home.featured_items?.length" class="section py-14 md:py-18">
        <SectionHeading :title="sections.featured.title || 'Featured'" :highlight="sections.featured.highlight || 'content'" :subtitle="sections.featured.subtitle || 'Selected products and sourcing stories from our team.'" />
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
          <template v-for="item in home.featured_items" :key="`${item.item_type}-${item.id}`">
            <ProductCard v-if="item.item_type === 'product'" :product="item" />
            <PostCard v-else :post="item" />
          </template>
        </div>
      </section>

      <section v-if="sections.showcase && home.showcase_products?.length" id="products" class="section py-14 md:py-18">
        <SectionHeading :title="sections.showcase.title || 'Product showcase'" :highlight="sections.showcase.highlight || 'showcase'" to="/products" :subtitle="sections.showcase.subtitle" />
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"><ProductCard v-for="product in home.showcase_products" :key="product.id" :product="product" /></div>
      </section>

      <section v-if="(home.latest_read_posts?.length || home.banners?.length) && sections.latest_read" class="bg-cream-100 py-14 md:py-18">
        <div class="section grid gap-8 lg:grid-cols-[minmax(260px,1fr)_2fr]">
          <aside class="space-y-5">
            <div class="rounded-2xl border border-cream-200 bg-white p-6 text-center">
              <SectionHeading :title="home.about_widget?.title || 'About Us'" :highlight="home.about_widget?.highlight || 'Us'" />
              <div class="mx-auto h-28 w-28 overflow-hidden rounded-full bg-cream-100"> <img v-if="home.about_widget?.image" :src="home.about_widget.image" :alt="home.about_widget.name || 'Company contact'" class="h-full w-full object-cover" /><ImagePlaceholder v-else type="profile" :seed="home.about_widget?.name || 'contact'" label="Sample profile photo" sample /></div>
              <p class="mt-3 text-xs uppercase tracking-wide text-brand-700">Contact</p>
              <h2 class="mt-1 font-display text-lg font-semibold">{{ home.about_widget?.name || site.settings.site_name || 'Sourcing team' }}</h2>
              <p v-if="home.about_widget?.role" class="text-sm text-ink-500">{{ home.about_widget.role }}</p>
              <p v-if="home.about_widget?.bio" class="mt-3 line-clamp-5 text-sm leading-6 text-ink-600">{{ home.about_widget.bio }}</p>
              <a v-if="home.about_widget?.email" :href="`mailto:${home.about_widget.email}`" class="mt-2 block text-sm text-ink-500">{{ home.about_widget.email }}</a>
              <p v-if="home.about_widget?.phone" class="text-sm text-ink-500">{{ home.about_widget.phone }}</p>
              <RouterLink to="/about" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-700">Read more <ArrowRight class="h-4 w-4" /></RouterLink>
            </div>
            <a v-for="banner in home.banners" :key="banner.id" :href="banner.link_url || '#contact'" :target="banner.open_in_new_tab ? '_blank' : undefined" :rel="banner.open_in_new_tab ? 'noopener noreferrer' : undefined" class="block overflow-hidden rounded-2xl bg-white">
              <img v-if="banner.image" :src="banner.image" :alt="banner.title || 'Company banner'" class="w-full object-cover" loading="lazy" /><ImagePlaceholder v-else type="banner" :subject="banner.title" :label="banner.title || 'Sample banner image'" sample />
            </a>
          </aside>
          <div>
            <SectionHeading :title="sections.latest_read?.title || 'Latest Read'" :highlight="sections.latest_read?.highlight || 'Read'" to="/posts" :subtitle="sections.latest_read?.subtitle" />
            <PostListItem v-for="post in home.latest_read_posts" :key="post.id" :post="post" />
            <RouterLink to="/posts" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand-700">View all posts <ArrowRight class="h-4 w-4" /></RouterLink>
          </div>
        </div>
      </section>

      <section v-if="sections.latest_posts && home.latest_posts?.length" class="section py-14 md:py-18">
        <SectionHeading :title="sections.latest_posts.title || 'Latest posts'" :highlight="sections.latest_posts.highlight || 'posts'" :subtitle="sections.latest_posts.subtitle" to="/posts" />
        <Carousel :slides="home.latest_posts" autoplay :interval="3000" :items-per-view="4" label="Latest posts">
          <template #default="{ slide }"><div class="px-1"><PostCard :post="slide" /></div></template>
        </Carousel>
      </section>
    </template>
    <div v-else class="section py-16 text-center"><h1 class="font-display text-2xl font-semibold">{{ site.settings.site_name || 'BD Knitwears' }}</h1><p class="mt-2 text-ink-500">{{ site.settings.site_tagline }}</p><p v-if="error" class="mt-4 text-sm text-ink-500">The homepage content is temporarily unavailable.</p></div>
  </div>
</template>
