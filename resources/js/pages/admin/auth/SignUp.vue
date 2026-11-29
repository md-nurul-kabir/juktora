<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../../stores/auth'

const router = useRouter()
const auth = useAuthStore()

const form = reactive({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
})

const loading = ref(false)
const error = ref('')

const register = async () => {
    loading.value = true
    error.value = ''

    try {
        await auth.register(form)

        router.push('/admin/dashboard')
    } catch (e) {
        error.value = e.response?.data?.message ?? 'Registration failed.'
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <div class="flex min-h-screen items-center justify-center bg-slate-100">
        <div class="w-full max-w-md rounded-lg bg-white p-8 shadow-lg">

            <h1 class="mb-6 text-center text-3xl font-bold">
                Register
            </h1>

            <form @submit.prevent="register" class="space-y-4">

                <input
                    v-model="form.name"
                    type="text"
                    placeholder="Full Name"
                    class="w-full rounded border p-3"
                />

                <input
                    v-model="form.email"
                    type="email"
                    placeholder="Email"
                    class="w-full rounded border p-3"
                />

                <input
                    v-model="form.password"
                    type="password"
                    placeholder="Password"
                    class="w-full rounded border p-3"
                />

                <input
                    v-model="form.password_confirmation"
                    type="password"
                    placeholder="Confirm Password"
                    class="w-full rounded border p-3"
                />

                <p v-if="error" class="text-red-600 text-sm">
                    {{ error }}
                </p>

                <button
                    :disabled="loading"
                    class="w-full rounded bg-slate-900 p-3 text-white"
                >
                    {{ loading ? 'Creating Account...' : 'Register' }}
                </button>

            </form>

        </div>
    </div>
</template>