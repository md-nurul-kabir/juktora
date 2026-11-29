export default [
    ...[
        ['carousel','Carousel','admin.carousel','carousel.manage'],['banners','Banners','admin.banners','banners.manage'],['stats','Stats','admin.stats','stats.manage']
    ].map(([path,title,name,permission])=>({path:`/admin/${path}`,name,component:()=>import('../pages/admin/ContentEditor.vue'),props:{module:path==='carousel'?'carousel-slides':path,title},meta:{layout:'admin',requiresAuth:true,permission}})),
    { path:'/admin/homepage', name:'admin.homepage', component:()=>import('../pages/admin/Homepage.vue'), meta:{layout:'admin',requiresAuth:true,permission:'homepage.manage'} },
    { path:'/admin/messages', name:'admin.messages', component:()=>import('../pages/admin/Messages.vue'), meta:{layout:'admin',requiresAuth:true,permission:'messages.manage'} },
    ...['about','quality','clients'].map(slug=>({path:`/admin/pages/${slug}`,name:`admin.pages.${slug}`,component:()=>import('../pages/admin/PageEditor.vue'),props:{slug},meta:{layout:'admin',requiresAuth:true,permission:'pages.manage'}})),
    {
        path: "/admin",
        name: "admin.dashboard",
        component: () => import("../pages/admin/dashboard.vue"),
        meta: { layout: "admin", requiresAuth: true },
    },
    {
        path: "/admin/posts",
        name: "admin.posts.index",
        component: () => import("../pages/admin/posts/Index.vue"),
        meta: { layout: "admin", requiresAuth: true, permission: "posts.create" },
    },
    {
        path: "/admin/posts/create",
        name: "admin.posts.create",
        component: () => import("../pages/admin/posts/Form.vue"),
        meta: { layout: "admin", requiresAuth: true, permission: "posts.create" },
    },
    {
        path: "/admin/posts/:id/edit",
        name: "admin.posts.edit",
        component: () => import("../pages/admin/posts/Form.vue"),
        meta: { layout: "admin", requiresAuth: true, permission: "posts.update" },
    },
    {
        path: "/admin/products",
        name: "admin.products.index",
        component: () => import("../pages/admin/products/Index.vue"),
        meta: { layout: "admin", requiresAuth: true, permission: "products.manage" },
    },
    {
        path: "/admin/product-categories",
        name: "admin.product-categories.index",
        component: () => import("../pages/admin/product-categories/Index.vue"),
        meta: { layout: "admin", requiresAuth: true, permission: "product-categories.manage" },
    },
    {
        path: "/admin/post-categories",
        name: "admin.post-categories.index",
        component: () => import("../pages/admin/post-categories/Index.vue"),
        meta: { layout: "admin", requiresAuth: true, permission: "post-categories.manage" },
    },
    {
        path: "/admin/clients",
        name: "admin.clients.index",
        component: () => import("../pages/admin/clients/Index.vue"),
        meta: { layout: "admin", requiresAuth: true, permission: "clients.manage" },
    },
    {
        path: "/admin/faqs",
        name: "admin.faqs.index",
        component: () => import("../pages/admin/faqs/Index.vue"),
        meta: { layout: "admin", requiresAuth: true, permission: "faqs.manage" },
    },
    {
        path: "/admin/settings",
        name: "admin.settings.index",
        component: () => import("../pages/admin/settings/Index.vue"),
        meta: { layout: "admin", requiresAuth: true, permission: "settings.manage" },
    },
    {
        path: "/admin/users",
        name: "admin.users.index",
        component: () => import("../pages/admin/users/Index.vue"),
        meta: { layout: "admin", requiresAuth: true, permission: "users.manage" },
    },
    {
        path: "/admin/login",
        name: "admin.login",
        component: () => import("../pages/admin/auth/Login.vue"),
        meta: { layout: "blank" },
    },
];
