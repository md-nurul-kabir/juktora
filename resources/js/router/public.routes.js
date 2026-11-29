// Public routes live under an optional locale prefix: /services and /bn/services.
const page = (name) => () => import(`../pages/public/${name}.vue`)

export const publicChildren = [
    { path: '', name: 'home', component: page('Home') },
    { path: 'services', name: 'services', component: page('Services') },
    { path: 'services/:slug', name: 'service', component: page('ServiceDetail') },
    { path: 'work', name: 'work', component: page('Work') },
    { path: 'work/:slug', name: 'project', component: page('ProjectDetail') },
    { path: 'pricing', name: 'pricing', component: page('Pricing') },
    { path: 'team', name: 'team', component: page('Team') },
    { path: 'about', name: 'about', component: page('About') },
    { path: 'contact', name: 'contact', component: page('Contact') },
    { path: 'faq', name: 'faq', component: page('Faq') },
    { path: 'insights', name: 'insights', component: page('Insights'), meta: { insights: true } },
    { path: 'insights/:slug', name: 'insight', component: page('InsightDetail'), meta: { insights: true } },
]

export default [
    {
        path: '/:locale(bn)?',
        component: () => import('../pages/public/PublicRoot.vue'),
        meta: { layout: 'public', public: true },
        children: publicChildren.map((route) => ({ ...route, meta: { layout: 'public', public: true, ...(route.meta || {}) } })),
    },
]
