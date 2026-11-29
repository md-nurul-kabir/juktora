// Admin routes (English UI). Every route requires a session; `permission` is checked by the guard.
const pages = import.meta.glob('../pages/admin/**/*.vue')
const page = (path) => pages[`../pages/admin/${path}.vue`]
const admin = (path, name, component, permission = null, extra = {}) => ({
    path: `/admin${path}`,
    name,
    component: page(component),
    meta: { layout: 'admin', requiresAuth: true, permission, ...extra },
    props: true,
})

export default [
    admin('', 'admin.dashboard', 'Dashboard', null, { title: 'Dashboard' }),
    admin('/services', 'admin.services', 'services/Index', 'services.manage', { title: 'Services' }),
    admin('/projects', 'admin.projects', 'projects/Index', 'projects.manage', { title: 'Projects' }),
    admin('/projects/create', 'admin.projects.create', 'projects/Form', 'projects.manage', { title: 'New project' }),
    admin('/projects/:id/edit', 'admin.projects.edit', 'projects/Form', 'projects.manage', { title: 'Edit project' }),
    admin('/project-categories', 'admin.project-categories', 'project-categories/Index', 'project-categories.manage', { title: 'Project categories' }),
    admin('/team', 'admin.team', 'team/Index', 'team.manage', { title: 'Team' }),
    admin('/pricing', 'admin.pricing', 'pricing/Index', 'pricing.manage', { title: 'Pricing' }),
    admin('/pages', 'admin.pages', 'pages/Index', 'pages.manage', { title: 'Pages' }),
    admin('/pages/:slug', 'admin.pages.edit', 'pages/Edit', 'pages.manage', { title: 'Edit page' }),
    admin('/stats', 'admin.stats', 'stats/Index', 'pages.manage', { title: 'Stats' }),
    admin('/faqs', 'admin.faqs', 'faqs/Index', 'faqs.manage', { title: 'FAQs' }),
    admin('/clients', 'admin.clients', 'clients/Index', 'clients.manage', { title: 'Clients' }),
    admin('/inquiries', 'admin.inquiries', 'inquiries/Index', 'inquiries.manage', { title: 'Inquiries' }),
    admin('/inquiries/:id', 'admin.inquiries.show', 'inquiries/Show', 'inquiries.manage', { title: 'Inquiry' }),
    admin('/posts', 'admin.posts', 'posts/Index', 'posts.create', { title: 'Insights' }),
    admin('/posts/create', 'admin.posts.create', 'posts/Form', 'posts.create', { title: 'New post' }),
    admin('/posts/:id/edit', 'admin.posts.edit', 'posts/Form', 'posts.update', { title: 'Edit post' }),
    admin('/appearance', 'admin.appearance', 'appearance/Index', 'settings.manage', { title: 'Appearance' }),
    admin('/settings', 'admin.settings', 'settings/Index', 'settings.manage', { title: 'Settings' }),
    admin('/users', 'admin.users', 'users/Index', 'users.manage', { title: 'Users' }),
    { path: '/admin/:pathMatch(.*)*', redirect: { name: 'admin.dashboard' } },
]
