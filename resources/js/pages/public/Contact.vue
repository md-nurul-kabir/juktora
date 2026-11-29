<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { MapPin, Phone, Mail } from 'lucide-vue-next'
import api from '../../lib/api'
import { toastSuccess, toastError, firstApiError } from '../../lib/alert'
import { useSeo } from '../../composables/useSeo'

const route = useRoute()
const settings = ref({})
const saving = ref(false)
const errors = ref({})
const form = ref({ name: '', email: '', phone: '', subject: '', message: '' })
function prefill() {
  const slug = String(route.query.product || '')
  if (slug) { form.value.subject = `Quote request: ${slug}`; form.value.message = `I would like a quote for ${slug}.\n\nQuantity:\nSpecifications:\nTarget delivery date:` }
}
watch(() => route.query.product, prefill, { immediate: true })
onMounted(async () => { try { const { data } = await api.get('/api/v1/settings'); settings.value = data.data } catch { settings.value = {} } })
useSeo('Contact', 'Contact our team about product sourcing, development, and quality coordination.')
async function submit() {
  saving.value = true; errors.value = {}
  try { await api.post('/api/v1/contact', form.value); toastSuccess('Your message has been sent.'); form.value = { name: '', email: '', phone: '', subject: '', message: '' } }
  catch (error) { errors.value = error.response?.data?.errors || {}; toastError(firstApiError(error, 'Could not send your message.')) }
  finally { saving.value = false }
}
</script>

<template>
  <header class="bg-brand-950 text-white"><div class="section py-12"><p class="text-sm font-semibold uppercase tracking-widest text-brand-300">Contact</p><h1 class="mt-2 font-display text-3xl font-semibold md:text-4xl">Tell us what you’re sourcing</h1><p class="mt-2 text-white/75">Share product details, quantities, and target dates for our team to review.</p></div></header>
  <section class="section grid gap-8 py-10 lg:grid-cols-[1fr_1.2fr]">
    <aside class="rounded-2xl bg-brand-950 p-7 text-white"><h2 class="font-display text-2xl font-semibold">Contact information</h2><div class="mt-6 space-y-5 text-sm">
      <p v-if="settings.address" class="flex gap-3"><MapPin class="h-5 w-5 shrink-0 text-brand-300" />{{ settings.address }}</p>
      <a v-if="settings.phone" :href="`tel:${settings.phone}`" class="flex gap-3"><Phone class="h-5 w-5 shrink-0 text-brand-300" />{{ settings.phone }}</a>
      <a v-if="settings.email" :href="`mailto:${settings.email}`" class="flex gap-3"><Mail class="h-5 w-5 shrink-0 text-brand-300" />{{ settings.email }}</a>
      <a v-if="settings.secondary_email" :href="`mailto:${settings.secondary_email}`" class="flex gap-3"><Mail class="h-5 w-5 shrink-0 text-brand-300" />{{ settings.secondary_email }}</a>
      <p v-if="settings.business_hours" class="text-white/70">{{ settings.business_hours }}</p>
    </div></aside>
    <form class="card space-y-4 p-6" @submit.prevent="submit"><h2 class="font-display text-2xl font-semibold">Send an enquiry</h2>
      <div class="grid gap-4 sm:grid-cols-2"><label class="label">Name<input v-model="form.name" class="input mt-1" required maxlength="255" /><span v-if="errors.name" class="field-error">{{ errors.name[0] }}</span></label><label class="label">Email<input v-model="form.email" class="input mt-1" type="email" required maxlength="255" /><span v-if="errors.email" class="field-error">{{ errors.email[0] }}</span></label></div>
      <div class="grid gap-4 sm:grid-cols-2"><label class="label">Phone<input v-model="form.phone" class="input mt-1" maxlength="30" /></label><label class="label">Subject<input v-model="form.subject" class="input mt-1" maxlength="255" /></label></div>
      <label class="label">Message<textarea v-model="form.message" class="input mt-1" rows="6" required maxlength="5000" /><span v-if="errors.message" class="field-error">{{ errors.message[0] }}</span></label>
      <button class="btn-primary" :disabled="saving">{{ saving ? 'Sending…' : 'Send message' }}</button>
    </form>
  </section>
</template>
