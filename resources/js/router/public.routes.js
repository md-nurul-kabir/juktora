// Every route component is dynamically imported so Vite code-splits
// each page into its own chunk — the browser only downloads the JS
// for the page the visitor actually opens.
export default [
    {
        path: "/",
        name: "home",
        component: () => import("../pages/public/Home.vue"),
        meta: { layout: "public" },
    },
    {
        path: "/about",
        name: "about",
        component: () => import("../pages/public/About.vue"),
        meta: { layout: "public" },
    },
    {
        path: "/quality",
        name: "quality",
        component: () => import("../pages/public/Quality.vue"),
        meta: { layout: "public" },
    },
    {
        path: "/products",
        name: "products",
        component: () => import("../pages/public/Products.vue"),
        meta: { layout: "public" },
    },
    {
        path: "/products/:slug",
        name: "product-detail",
        component: () => import("../pages/public/ProductDetail.vue"),
        meta: { layout: "public" },
    },
    {
        path: "/clients",
        name: "clients",
        component: () => import("../pages/public/Clients.vue"),
        meta: { layout: "public" },
    },
    {
        path: "/posts",
        name: "posts",
        component: () => import("../pages/public/Posts.vue"),
        meta: { layout: "public" },
    },
    {
        path: "/posts/:slug",
        name: "post-detail",
        component: () => import("../pages/public/PostDetail.vue"),
        meta: { layout: "public" },
    },
    {
        path: "/faq",
        name: "faq",
        component: () => import("../pages/public/Faq.vue"),
        meta: { layout: "public" },
    },
    {
        path: "/contact",
        name: "contact",
        component: () => import("../pages/public/Contact.vue"),
        meta: { layout: "public" },
    },
    {
        path: "/search",
        name: "search",
        component: () => import("../pages/public/Search.vue"),
        meta: { layout: "public" },
    },
    {
        path: "/login",
        name: "login",
        component: () => import("../pages/public/Login.vue"),
        meta: { layout: "blank" },
    },
];
