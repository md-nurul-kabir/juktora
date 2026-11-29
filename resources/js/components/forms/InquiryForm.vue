<script setup>
import { computed, reactive, ref, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import { CheckCircle2, X, Check } from 'lucide-vue-next'
import api from '../../lib/api'
import { toastSuccess } from '../../lib/alert'
import AppButton from '../ui/AppButton.vue'
import ServiceTiles from './ServiceTiles.vue'

/**
 * "Tell us what you want to build" form → POST /api/v1/inquiries.
 * Full: three numbered steps with service tiles. Compact: single card (landing page).
 */
const props = defineProps({
    compact: { type: Boolean, default: false },
    services: { type: Array, default: () => [] },
    plans: { type: Array, default: () => [] },
    initialService: { type: String, default: '' },
    initialPlan: { type: String, default: '' },
    sourcePage: { type: String, default: '' },
})
const { t } = useI18n()

const BUDGETS = ['not_sure', 'under_50k', '50k_150k', '150k_500k', 'above_500k']
const TIMELINES = ['asap', 'within_1_month', '1_3_months', 'flexible']
const uid = Math.random().toString(36).slice(2, 7)

const blank = () => ({ service: '', plan: '', name: '', email: '', phone: '', company: '', budget: '', timeline: '', message: '', website: '' })
const form = reactive(blank())
const errors = ref({})
const status = ref('idle') // idle | sending | success | error
const failure = ref('')
const reference = ref(null)

function applyInitial() {
    const service = props.initialService
    form.service = service && (service === 'other' || props.services.some((s) => s.slug === service)) ? service : form.service
    form.plan = props.initialPlan && props.plans.some((p) => p.slug === props.initialPlan) ? props.initialPlan : form.plan
}
watch(() => [props.initialService, props.initialPlan, props.services.length, props.plans.length], applyInitial, { immediate: true })

const selectedPlan = computed(() => props.plans.find((p) => p.slug === form.plan) || null)
const selectedService = computed(() => props.services.find((s) => s.slug === form.service) || null)

/** Mirrors the server rules (StoreInquiryRequest). */
function validate() {
    const e = {}
    const req = (key, label) => !String(form[key] || '').trim() && (e[key] = t('form.validation.required', { field: label }))
    req('name', t('form.name'))
    if (form.name.length > 100) e.name = t('form.validation.max', { field: t('form.name'), max: 100 })
    req('email', t('form.email'))
    if (!e.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim())) e.email = t('form.validation.email')
    if (form.phone.trim() && !/^[0-9+\-\s()]{7,20}$/.test(form.phone.trim())) e.phone = t('form.validation.phone')
    const message = form.message.trim()
    if (!message) e.message = t('form.validation.required', { field: t('form.message_short') })
    else if (message.length < 10) e.message = t('form.validation.min', { field: t('form.message_short'), min: 10 })
    else if (message.length > 5000) e.message = t('form.validation.max', { field: t('form.message_short'), max: 5000 })
    errors.value = e
    return Object.keys(e).length === 0
}

async function submit() {
    failure.value = ''
    if (!validate()) {
        const first = document.getElementById(`${uid}-${Object.keys(errors.value)[0]}`)
        first?.focus?.()
        return
    }
    status.value = 'sending'
    try {
        const payload = { ...form, source_page: props.sourcePage || (typeof window !== 'undefined' ? window.location.pathname : '') }
        Object.keys(payload).forEach((k) => payload[k] === '' && k !== 'website' && delete payload[k])
        const { data } = await api.post('/api/v1/inquiries', payload)
        reference.value = data?.data?.reference || null
        status.value = 'success'
        toastSuccess(data?.message || t('form.success_text'))
    } catch (error) {
        status.value = 'error'
        if (error?.response?.status === 422) {
            const serverErrors = error.response.data?.errors || {}
            errors.value = Object.fromEntries(Object.entries(serverErrors).map(([k, v]) => [k, Array.isArray(v) ? v[0] : v]))
            failure.value = error.response.data?.message || ''
        } else if (error?.response?.status === 429) {
            failure.value = t('form.too_many')
        } else {
            failure.value = t('form.error_generic')
        }
    }
}

function reset() {
    Object.assign(form, blank())
    errors.value = {}
    status.value = 'idle'
    reference.value = null
    failure.value = ''
}

const fieldClass = (key) => ['input', errors.value[key] ? 'input-error' : '']
const describedBy = (key, help = false) => [errors.value[key] ? `${uid}-${key}-error` : '', help ? `${uid}-${key}-help` : ''].filter(Boolean).join(' ') || undefined

defineExpose({ form, errors, status, validate, submit })
</script>

<template>
    <div class="card overflow-hidden shadow-soft">
        <!-- success -->
        <div v-if="status === 'success'" class="flex flex-col items-center px-6 py-14 text-center sm:px-10" role="status" aria-live="polite">
            <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-brand-50 text-brand-text"><CheckCircle2 class="h-7 w-7" :stroke-width="1.75" aria-hidden="true" /></span>
            <h3 class="h2 mt-6 text-[1.75rem]">{{ t('form.success_title') }}</h3>
            <p class="mt-3 max-w-md text-ink-500">{{ t('form.success_text') }}</p>
            <p v-if="reference" class="mt-6 rounded-xl bg-bg px-5 py-3 text-sm text-ink-700">
                {{ t('form.success_reference') }}: <strong class="font-semibold tabular-nums text-ink-900">{{ reference }}</strong>
            </p>
            <p class="mt-4 text-sm text-ink-500">{{ t('form.success_email') }}</p>
            <AppButton variant="secondary" class="mt-8" @click="reset">{{ t('buttons.send_another') }}</AppButton>
        </div>

        <form v-else novalidate class="p-6 sm:p-8" :aria-busy="status === 'sending'" @submit.prevent="submit">
            <!-- honeypot (hidden from people and assistive tech) -->
            <div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
                <label :for="`${uid}-website`">Website</label>
                <input :id="`${uid}-website`" v-model="form.website" type="text" name="website" tabindex="-1" autocomplete="off" />
            </div>

            <!-- step 1 -->
            <fieldset v-if="!compact" class="mb-8">
                <legend class="mb-4 flex items-center gap-3 font-display text-base font-semibold text-ink-900">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-sm text-on-brand">1</span>{{ t('form.step_service') }}
                </legend>
                <ServiceTiles v-model="form.service" :services="services" :name="`${uid}-service`" />
                <div v-if="selectedService?.short_description || selectedService?.features?.length" class="mt-4 rounded-xl bg-bg p-4 text-sm">
                    <p v-if="selectedService.short_description" class="text-ink-700">{{ selectedService.short_description }}</p>
                    <ul v-if="selectedService.features?.length" class="mt-3 grid gap-1.5 sm:grid-cols-2">
                        <li v-for="feature in selectedService.features.slice(0, 4)" :key="feature" class="flex gap-2 text-ink-500"><Check class="mt-0.5 h-4 w-4 shrink-0 text-brand-text" :stroke-width="2" aria-hidden="true" />{{ feature }}</li>
                    </ul>
                </div>
                <p v-if="selectedPlan" class="mt-4 flex flex-wrap items-center gap-2 text-sm text-ink-500">
                    {{ t('form.selected_plan') }}:
                    <span class="chip">
                        {{ selectedPlan.name }}
                        <button type="button" class="-mr-1 rounded-full p-0.5 hover:bg-brand-100" :aria-label="t('form.remove_plan')" @click="form.plan = ''"><X class="h-3.5 w-3.5" :stroke-width="2" /></button>
                    </span>
                </p>
                <p v-if="errors.service" :id="`${uid}-service-error`" class="field-error">{{ errors.service }}</p>
            </fieldset>

            <!-- step 2 -->
            <fieldset class="mb-8">
                <legend v-if="!compact" class="mb-4 flex items-center gap-3 font-display text-base font-semibold text-ink-900">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-sm text-on-brand">2</span>{{ t('form.step_details') }}
                </legend>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="label" :for="`${uid}-name`">{{ t('form.name') }} <span class="text-red-600" aria-hidden="true">*</span></label>
                        <input :id="`${uid}-name`" v-model="form.name" :class="fieldClass('name')" type="text" autocomplete="name" maxlength="100" required :placeholder="t('form.name_placeholder')" :aria-invalid="!!errors.name" :aria-describedby="describedBy('name')" />
                        <p v-if="errors.name" :id="`${uid}-name-error`" class="field-error">{{ errors.name }}</p>
                    </div>
                    <div>
                        <label class="label" :for="`${uid}-email`">{{ t('form.email') }} <span class="text-red-600" aria-hidden="true">*</span></label>
                        <input :id="`${uid}-email`" v-model="form.email" :class="fieldClass('email')" type="email" autocomplete="email" required :placeholder="t('form.email_placeholder')" :aria-invalid="!!errors.email" :aria-describedby="describedBy('email', !compact)" />
                        <p v-if="errors.email" :id="`${uid}-email-error`" class="field-error">{{ errors.email }}</p>
                        <p v-else-if="!compact" :id="`${uid}-email-help`" class="help">{{ t('form.email_help') }}</p>
                    </div>
                    <div>
                        <label class="label" :for="`${uid}-phone`">{{ t('form.phone') }} <span class="font-normal text-ink-400">({{ t('form.optional') }})</span></label>
                        <input :id="`${uid}-phone`" v-model="form.phone" :class="fieldClass('phone')" type="tel" autocomplete="tel" inputmode="tel" :placeholder="t('form.phone_placeholder')" :aria-invalid="!!errors.phone" :aria-describedby="describedBy('phone')" />
                        <p v-if="errors.phone" :id="`${uid}-phone-error`" class="field-error">{{ errors.phone }}</p>
                    </div>
                    <div v-if="!compact">
                        <label class="label" :for="`${uid}-company`">{{ t('form.company') }} <span class="font-normal text-ink-400">({{ t('form.optional') }})</span></label>
                        <input :id="`${uid}-company`" v-model="form.company" :class="fieldClass('company')" type="text" autocomplete="organization" maxlength="150" :aria-invalid="!!errors.company" :aria-describedby="describedBy('company')" />
                        <p v-if="errors.company" :id="`${uid}-company-error`" class="field-error">{{ errors.company }}</p>
                    </div>
                    <div v-else>
                        <label class="label" :for="`${uid}-service`">{{ t('form.step_service') }} <span class="font-normal text-ink-400">({{ t('form.optional') }})</span></label>
                        <select :id="`${uid}-service`" v-model="form.service" :class="fieldClass('service')">
                            <option value="">{{ t('form.choose') }}</option>
                            <option v-for="service in services" :key="service.slug" :value="service.slug">{{ service.title }}</option>
                            <option value="other">{{ t('form.something_else') }}</option>
                        </select>
                        <p v-if="errors.service" class="field-error">{{ errors.service }}</p>
                    </div>
                </div>
            </fieldset>

            <!-- step 3 -->
            <fieldset>
                <legend v-if="!compact" class="mb-4 flex items-center gap-3 font-display text-base font-semibold text-ink-900">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-sm text-on-brand">3</span>{{ t('form.step_project') }}
                </legend>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div v-if="!compact">
                        <label class="label" :for="`${uid}-budget`">{{ t('form.budget') }} <span class="font-normal text-ink-400">({{ t('form.optional') }})</span></label>
                        <select :id="`${uid}-budget`" v-model="form.budget" :class="fieldClass('budget')">
                            <option value="">{{ t('form.choose') }}</option>
                            <option v-for="key in BUDGETS" :key="key" :value="key">{{ t(`form.budgets.${key}`) }}</option>
                        </select>
                        <p v-if="errors.budget" class="field-error">{{ errors.budget }}</p>
                    </div>
                    <div v-if="!compact">
                        <label class="label" :for="`${uid}-timeline`">{{ t('form.timeline') }} <span class="font-normal text-ink-400">({{ t('form.optional') }})</span></label>
                        <select :id="`${uid}-timeline`" v-model="form.timeline" :class="fieldClass('timeline')">
                            <option value="">{{ t('form.choose') }}</option>
                            <option v-for="key in TIMELINES" :key="key" :value="key">{{ t(`form.timelines.${key}`) }}</option>
                        </select>
                        <p v-if="errors.timeline" class="field-error">{{ errors.timeline }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label" :for="`${uid}-message`">{{ t('form.message') }} <span class="text-red-600" aria-hidden="true">*</span></label>
                        <textarea :id="`${uid}-message`" v-model="form.message" :class="fieldClass('message')" rows="5" maxlength="5000" required :placeholder="t('form.message_placeholder')" :aria-invalid="!!errors.message" :aria-describedby="describedBy('message')" />
                        <p v-if="errors.message" :id="`${uid}-message-error`" class="field-error">{{ errors.message }}</p>
                    </div>
                </div>
            </fieldset>

            <p v-if="failure" class="mt-6 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">{{ failure }}</p>

            <div class="mt-8 flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-ink-500"><span class="text-red-600">*</span> {{ t('form.required_note') }}</p>
                <AppButton type="submit" size="lg" :loading="status === 'sending'" :arrow="status !== 'sending'">
                    {{ status === 'sending' ? t('buttons.sending') : status === 'error' && failure ? t('buttons.retry') : t('buttons.send_brief') }}
                </AppButton>
            </div>
        </form>
    </div>
</template>
