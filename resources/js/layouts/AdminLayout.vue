<script setup>
import { useRouter } from "vue-router";
import {
    LayoutDashboard,
    FileText,
    ShoppingBag,
    FolderOpen,
    Tags,
    Building2,
    HelpCircle,
    Settings2,
    Users,
    ArrowLeft,
    LogOut,
    PanelsTopLeft, Images, BarChart3, Inbox, BookOpen,
} from "lucide-vue-next";
import { useAuthStore } from "../stores/auth";
import { useSiteStore } from "../stores/site";
import { useHead } from "@vueuse/head";
import { toastSuccess } from "../lib/alert";
import { ref, onMounted } from 'vue';
import api from '../lib/api';

const auth = useAuthStore();
const router = useRouter();
const site = useSiteStore();
const unreadMessages = ref(0);
useHead({ meta: [{ name: 'robots', content: 'noindex,nofollow' }] });
onMounted(async () => { if (auth.can('messages.manage')) { try { const {data}=await api.get('/api/v1/admin/dashboard'); unreadMessages.value=data.data.unread_messages || 0 } catch { unreadMessages.value=0 } } });

const links = [
    { to: { name: "admin.dashboard" }, label: "Dashboard", icon: LayoutDashboard, permission: null },
    { to: { name: "admin.homepage" }, label: "Homepage", icon: PanelsTopLeft, permission: "homepage.manage" },
    { to: { name: "admin.carousel" }, label: "Carousel", icon: Images, permission: "carousel.manage" },
    { to: { name: "admin.banners" }, label: "Banners", icon: Images, permission: "banners.manage" },
    { to: { name: "admin.posts.index" }, label: "Posts", icon: FileText, permission: "posts.create" },
    { to: { name: "admin.post-categories.index" }, label: "Post categories", icon: Tags, permission: "post-categories.manage" },
    { to: { name: "admin.products.index" }, label: "Products", icon: ShoppingBag, permission: "products.manage" },
    { to: { name: "admin.product-categories.index" }, label: "Product categories", icon: FolderOpen, permission: "product-categories.manage" },
    { to: { name: "admin.clients.index" }, label: "Clients", icon: Building2, permission: "clients.manage" },
    { to: { name: "admin.stats" }, label: "Stats", icon: BarChart3, permission: "stats.manage" },
    { to: { name: "admin.pages.about" }, label: "Pages · About", icon: BookOpen, permission: "pages.manage" },
    { to: { name: "admin.pages.quality" }, label: "Pages · Quality", icon: BookOpen, permission: "pages.manage" },
    { to: { name: "admin.pages.clients" }, label: "Pages · Clients", icon: BookOpen, permission: "pages.manage" },
    { to: { name: "admin.faqs.index" }, label: "FAQs", icon: HelpCircle, permission: "faqs.manage" },
    { to: { name: "admin.messages" }, label: "Messages", icon: Inbox, permission: "messages.manage" },
    { to: { name: "admin.settings.index" }, label: "Settings", icon: Settings2, permission: "settings.manage" },
    { to: { name: "admin.users.index" }, label: "Users", icon: Users, permission: "users.manage" },
];

async function handleLogout() {
    await auth.logout();
    toastSuccess("Logged out.");
    router.push({ name: "admin.login" });
}
</script>

<template>
    <div class="min-h-screen flex bg-gray-50 font-sans">
        <aside class="w-64 shrink-0 bg-ink-900 text-gray-300 flex flex-col">
            <div class="h-16 flex items-center gap-2.5 px-6 border-b border-white/10">
                <img :src="site.settings.site_logo || '/images/bd-knitwears-logo.svg'" :alt="site.settings.site_name || 'BD Knitwears'" class="h-8 w-32 shrink-0 object-contain object-left" />
                <span class="truncate font-display font-semibold text-white tracking-tight">{{ site.settings.site_name || 'Site' }} admin</span>
            </div>

            <nav class="flex-1 px-3 py-5 space-y-0.5 text-sm overflow-y-auto">
                <router-link
                    v-for="link in links"
                    :key="link.label"
                    v-show="!link.permission || auth.can(link.permission)"
                    :to="link.to"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-gray-300 hover:bg-white/5 hover:text-white transition-colors"
                    active-class="!bg-brand-600/15 !text-brand-400 font-medium"
                >
                    <component :is="link.icon" class="w-4 h-4 shrink-0" />
                    {{ link.label }}<span v-if="link.label === 'Messages' && unreadMessages" class="ml-auto rounded-full bg-brand-600 px-2 py-0.5 text-[10px] font-semibold text-white">{{ unreadMessages }}</span>
                </router-link>
            </nav>

            <div class="p-3 border-t border-white/10">
                <div class="flex items-center gap-2.5 px-2 py-2 mb-1">
                    <div class="w-8 h-8 rounded-full bg-brand-500/20 text-brand-400 flex items-center justify-center text-xs font-semibold shrink-0">
                        {{ auth.user?.name?.charAt(0) ?? "?" }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm text-white truncate">{{ auth.user?.name }}</p>
                        <p class="text-xs text-gray-500 truncate capitalize">{{ auth.roles.join(", ") }}</p>
                    </div>
                </div>
                <button
                    class="w-full flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-gray-300 hover:bg-white/5 hover:text-white transition-colors"
                    @click="handleLogout"
                >
                    <LogOut class="w-4 h-4" /> Log out
                </button>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 shrink-0 gap-4">
                <router-link :to="{ name: 'home' }" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-brand-700 transition-colors shrink-0">
                    <ArrowLeft class="w-4 h-4" /> Back to site
                </router-link>

                <span class="text-sm text-ink-500">{{ auth.user?.name }}</span>
            </header>
            <main class="flex-1 p-6 md:p-8 overflow-y-auto">
                <slot />
            </main>
        </div>
    </div>
</template>
