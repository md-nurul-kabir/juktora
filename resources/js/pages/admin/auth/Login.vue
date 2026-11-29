<script setup>
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../../../stores/auth'

const router = useRouter()
const route = useRoute()
const auth = useAuthStore()

const form = reactive({
    email: '',
    password: '',
})

const loading = ref(false)
const error = ref('')

const login = async () => {
    loading.value = true
    error.value = ''

    try {
        await auth.login(form)

        router.push(route.query.redirect || { name: "admin.dashboard" });
    } catch (e) {
        error.value = e.response?.data?.message ?? e.message ?? 'Login failed.'
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden bg-cream-100 px-4 py-12">
        <div class="pointer-events-none absolute -left-24 -top-28 h-96 w-96 rounded-full bg-brand-100/70 blur-3xl" />
        <div class="pointer-events-none absolute -bottom-40 -right-20 h-[30rem] w-[30rem] rounded-full bg-cream-200 blur-3xl" />
        <section class="relative grid w-full max-w-5xl overflow-hidden rounded-3xl border border-white bg-white shadow-2xl shadow-brand-950/10 md:grid-cols-[1.05fr_.95fr]">
            <div class="hidden flex-col justify-between bg-brand-950 p-10 text-white md:flex">
                <RouterLink to="/" class="inline-flex w-fit items-center rounded-xl bg-white px-4 py-2"><img src="/images/bd-knitwears-logo.svg" alt="BD Knitwears" class="h-12 w-52 object-contain object-left" /></RouterLink>
                <div><p class="text-xs font-semibold uppercase tracking-[.24em] text-brand-300">Administration</p><h1 class="mt-4 max-w-md font-display text-4xl font-semibold leading-tight">Manage your sourcing website with clarity.</h1><p class="mt-4 max-w-md text-sm leading-6 text-white/65">Update products, stories, homepage content, and buyer enquiries from one place.</p></div>
                <p class="text-xs text-white/45">BD Knitwears · Bangladesh</p>
            </div>

            <div class="p-7 sm:p-10 md:p-12">
                <RouterLink to="/" class="mb-8 inline-flex md:hidden"><img src="/images/bd-knitwears-logo.svg" alt="BD Knitwears" class="h-12 w-52 object-contain object-left" /></RouterLink>
                <p class="text-xs font-semibold uppercase tracking-[.2em] text-brand-700">Welcome back</p>
                <h2 class="mt-2 font-display text-3xl font-semibold text-ink-950">Sign in to your dashboard</h2>
                <p class="mt-2 text-sm text-ink-500">Use your administrator or editor account to continue.</p>

                <form class="mt-8 space-y-5" @submit.prevent="login">
                    <label class="block"><span class="label">Email address</span><input v-model="form.email" type="email" class="input mt-1" placeholder="name@company.com" autocomplete="username" required autofocus /></label>
                    <label class="block"><span class="label">Password</span><input v-model="form.password" type="password" class="input mt-1" placeholder="Enter your password" autocomplete="current-password" required /></label>
                    <p v-if="error" role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ error }}</p>
                    <button :disabled="loading" class="btn-primary w-full justify-center py-3">{{ loading ? 'Signing in…' : 'Sign in to dashboard' }}</button>
                </form>
                <RouterLink to="/" class="mt-6 inline-flex text-sm font-medium text-ink-500 hover:text-brand-700">← Return to website</RouterLink>
            </div>
        </section>
    </main>
</template>
