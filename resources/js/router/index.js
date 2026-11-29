import { createRouter, createWebHistory } from "vue-router";
import publicRoutes from "./public.routes";
import adminRoutes from "./admin.routes";
import { useAuthStore } from "../stores/auth";

const router = createRouter({
    history: createWebHistory(),
    routes: [
        ...publicRoutes,
        ...adminRoutes,
        {
            path: "/:pathMatch(.*)*",
            name: "not-found",
            component: () => import("../pages/public/NotFound.vue"),
            meta: { layout: "public" },
        },
    ],
    scrollBehavior() {
        return { top: 0 };
    },
});

router.beforeEach(async (to) => {
    const auth = useAuthStore();

    if (!auth.ready) {
        await auth.fetchUser();
    }

    if (to.meta.requiresAuth && !auth.isAuthenticated) {
        return { name: "admin.login", query: { redirect: to.fullPath } };
    }

    if (to.meta.permission && !auth.can(to.meta.permission)) {
        return { name: "admin.dashboard" };
    }

    if (to.name === "admin.login" && auth.isAuthenticated) {
        return { name: "admin.dashboard" };
    }

    return true;
});

export default router;
