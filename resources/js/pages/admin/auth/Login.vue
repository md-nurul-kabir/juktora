<script setup>
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useHead } from '@vueuse/head'
import { Eye, EyeOff, LogIn } from 'lucide-vue-next'
import { useAuthStore } from '../../../stores/auth'
import BrandMark from '../../../components/ui/BrandMark.vue'

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()
const form = reactive({ email: '', password: '', remember: true })
const error = ref('')
const loading = ref(false)
const show = ref(false)
useHead({ title: 'Sign in · Juktora admin', meta: [{ name: 'robots', content: 'noindex,nofollow' }] })

async function submit() {
    error.value = ''
    loading.value = true
    try {
        await auth.login(form)
        const redirect = typeof route.query.redirect === 'string' && route.query.redirect.startsWith('/admin') ? route.query.redirect : null
        router.push(redirect || { name: 'admin.dashboard' })
    } catch (e) {
        error.value = e?.response?.status === 429 ? 'Too many attempts. Please wait a minute and try again.' : e?.response?.data?.errors?.email?.[0] || e?.response?.data?.message || 'Could not sign in. Please try again.'
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <div class="flex min-h-screen items-center justify-center px-4 py-12">
        <div class="w-full max-w-sm">
            <div class="mb-8 flex justify-center"><BrandMark /></div>
            <div class="card card-pad shadow-soft">
                <h1 class="font-display text-xl font-semibold text-ink-900">Sign in to the admin</h1>
                <p class="mt-1 text-sm text-ink-500">Manage content, inquiries and settings.</p>
                <form class="mt-6 space-y-4" novalidate @submit.prevent="submit">
                    <div>
                        <label for="email" class="label">Email</label>
                        <input id="email" v-model="form.email" type="email" class="input" autocomplete="username" required autofocus />
                    </div>
                    <div>
                        <label for="password" class="label">Password</label>
                        <div class="relative">
                            <input id="password" v-model="form.password" :type="show ? 'text' : 'password'" class="input pr-12" autocomplete="current-password" required />
                            <button type="button" class="icon-btn absolute right-0.5 top-0.5" :aria-label="show ? 'Hide password' : 'Show password'" @click="show = !show"><component :is="show ? EyeOff : Eye" class="h-4 w-4" :stroke-width="1.75" /></button>
                        </div>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-ink-700"><input v-model="form.remember" type="checkbox" class="checkbox" />Keep me signed in</label>
                    <p v-if="error" class="rounded-xl bg-red-50 px-3.5 py-2.5 text-sm text-red-700" role="alert">{{ error }}</p>
                    <button type="submit" class="btn-primary w-full" :disabled="loading || !form.email || !form.password"><LogIn class="h-4 w-4" :stroke-width="1.75" />{{ loading ? 'Signing in…' : 'Sign in' }}</button>
                </form>
            </div>
            <p class="mt-6 text-center text-sm"><a href="/" class="text-ink-500 hover:text-ink-900">← Back to the website</a></p>
        </div>
    </div>
</template>
