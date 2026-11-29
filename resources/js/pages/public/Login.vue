<script setup>
import { ref } from "vue";
import { useRouter, useRoute } from "vue-router";
import { LogIn } from "lucide-vue-next";
import { useAuthStore } from "../../stores/auth";
import { toastSuccess, toastError } from "../../lib/alert";

const auth = useAuthStore();
const router = useRouter();
const route = useRoute();

const form = ref({ email: "", password: "" });
const submitting = ref(false);

async function submit() {
    submitting.value = true;
    try {
        await auth.login(form.value);
        toastSuccess("Welcome back!");
        router.push(route.query.redirect || { name: "admin.dashboard" });
    } catch {
        toastError("Invalid email or password.");
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <div class="w-full max-w-sm">
        <div class="text-center mb-6">
            <div class="w-12 h-12 rounded-xl bg-brand-600 text-white flex items-center justify-center mx-auto mb-3 font-display font-bold text-lg">
                B
            </div>
            <h1 class="font-display text-xl font-semibold text-ink-900">BD Knitwears Admin</h1>
            <p class="text-sm text-gray-500 mt-1">Sign in to manage the site</p>
        </div>

        <form class="card p-8 space-y-4" @submit.prevent="submit">
            <div>
                <label class="label">Email</label>
                <input v-model="form.email" type="email" class="input" required autofocus />
            </div>
            <div>
                <label class="label">Password</label>
                <input v-model="form.password" type="password" class="input" required />
            </div>
            <button type="submit" class="btn-primary w-full" :disabled="submitting">
                <LogIn class="w-4 h-4" /> {{ submitting ? "Signing in..." : "Sign in" }}
            </button>
        </form>
    </div>
</template>
