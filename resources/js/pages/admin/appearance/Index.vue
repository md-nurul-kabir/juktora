<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue'
import { ArrowRight, RotateCcw } from 'lucide-vue-next'
import api from '../../../lib/api'
import { applyTheme } from '../../../lib/theme'
import { firstApiError, toastError, toastSuccess } from '../../../lib/alert'
import { useSiteStore } from '../../../stores/site'
import PageHeader from '../../../components/admin/PageHeader.vue'
import ThemePicker from '../../../components/admin/ThemePicker.vue'
import Skeleton from '../../../components/ui/Skeleton.vue'

const site = useSiteStore()
const loading = ref(true)
const saving = ref(false)
const presets = ref({})
const saved = reactive({ mode: 'preset', preset: 'teal', custom_color: null })
const theme = reactive({ mode: 'preset', preset: 'teal', custom_color: null })
const palette = ref(null)
const preview = ref(null)
const dirty = computed(() => theme.mode !== saved.mode || theme.preset !== saved.preset || (theme.mode === 'custom' && theme.custom_color !== saved.custom_color))

watch([palette, preview], () => palette.value && preview.value && applyTheme(palette.value, preview.value))

onMounted(async () => {
    try {
        const { data } = await api.get('/api/v1/admin/settings')
        presets.value = data.data.presets
        const v = data.data.values
        Object.assign(saved, { mode: v.theme_mode || 'preset', preset: v.theme_preset || 'teal', custom_color: v.theme_custom_color || null })
        Object.assign(theme, saved)
    } catch (error) {
        toastError(firstApiError(error, 'Could not load appearance settings.'))
    } finally {
        loading.value = false
    }
})

async function save() {
    saving.value = true
    try {
        const values = { theme_mode: theme.mode, theme_preset: theme.preset }
        if (theme.custom_color) values.theme_custom_color = theme.custom_color
        const { data } = await api.put('/api/v1/admin/settings', { values })
        site.setTheme(data.data.theme)
        Object.assign(saved, theme)
        toastSuccess('Theme saved — the whole site uses the new colour.')
    } catch (error) {
        toastError(firstApiError(error))
    } finally {
        saving.value = false
    }
}

function reset() {
    Object.assign(theme, { mode: 'preset', preset: 'teal' })
}
</script>

<template>
    <div>
        <PageHeader title="Appearance" subtitle="Choose the primary colour for the public site and this admin panel.">
            <button type="button" class="btn-secondary" :disabled="loading" @click="reset"><RotateCcw class="h-4 w-4" :stroke-width="1.75" />Reset to default</button>
            <button type="button" class="btn-primary" :disabled="saving || loading || !dirty" @click="save">{{ saving ? 'Saving…' : 'Save theme' }}</button>
        </PageHeader>

        <div v-if="loading" class="grid gap-6 lg:grid-cols-2"><Skeleton class="h-80" /><Skeleton class="h-80" /></div>
        <div v-else class="grid items-start gap-6 lg:grid-cols-2">
            <section class="card card-pad">
                <ThemePicker :model-value="theme" :presets="presets" @update:model-value="Object.assign(theme, $event)" @palette="palette = $event" />
                <p v-if="dirty" class="mt-5 text-sm text-ink-500">Unsaved changes — the preview shows how it will look.</p>
            </section>

            <section ref="preview" class="card card-pad space-y-5" aria-label="Live preview" data-preview>
                <p class="eyebrow">Live preview</p>
                <h2 class="h3">Built on Logic. Driven by <span class="text-brand-text">Progress</span>.</h2>
                <div class="flex flex-wrap gap-2">
                    <button type="button" class="btn-primary">Start a project <ArrowRight class="h-4 w-4" :stroke-width="1.75" /></button>
                    <button type="button" class="btn-secondary">View our work</button>
                </div>
                <p class="text-[15px] text-ink-700">Read more in our <a href="#preview" class="font-medium text-brand-text underline underline-offset-2" @click.prevent>services overview</a>.</p>
                <div class="flex flex-wrap gap-2"><span class="chip">Web apps</span><span class="chip-outline">Most popular</span></div>
                <div class="rounded-2xl border border-brand-200 bg-brand-50 p-5">
                    <p class="font-display font-semibold text-ink-900">Highlighted card</p>
                    <p class="mt-1 text-sm text-ink-500">Used for the popular pricing plan and the call-to-action band.</p>
                </div>
                <label class="block">
                    <span class="label">Input focus</span>
                    <input class="input" placeholder="Click to see the focus ring" />
                </label>
                <div v-if="palette" class="flex overflow-hidden rounded-xl border border-line">
                    <span v-for="(hex, shade) in palette.scale" :key="shade" class="h-8 flex-1" :style="{ backgroundColor: hex }" :title="`${shade} ${hex}`" />
                </div>
            </section>
        </div>
    </div>
</template>
