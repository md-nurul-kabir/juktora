// Creates portfolio projects in Juktora through the admin API (same calls as the admin panel).
//
//   JUKTORA_URL=http://localhost:8000 JUKTORA_EMAIL=admin@juktora.com JUKTORA_PASSWORD=... \
//     node docs/brand/tools/upload-projects.cjs path/to/manifest.json [--dry-run]
//
// manifest.json: [{ slug, title:{en,bn}, summary:{en,bn}, description:{en,bn} (HTML), category: "<category slug>",
//                   services: ["<service slug>", ...], tech_stack: [...], year, client_name, link_url,
//                   is_featured, images: ["abs/path/cover.jpg", ...] | "folder/relative/to/manifest" }]
// Existing projects with the same slug are skipped (never overwritten).
const { request } = require('D:/Projects/juktora/node_modules/@playwright/test')
const fs = require('fs')
const path = require('path')

const BASE = (process.env.JUKTORA_URL || 'http://localhost:8000').replace(/\/$/, '')
const EMAIL = process.env.JUKTORA_EMAIL
const PASSWORD = process.env.JUKTORA_PASSWORD
const manifestPath = process.argv[2]
const dryRun = process.argv.includes('--dry-run')

if (!manifestPath || !EMAIL || !PASSWORD) {
    console.error('usage: JUKTORA_EMAIL=.. JUKTORA_PASSWORD=.. node upload-projects.cjs manifest.json [--dry-run]')
    process.exit(1)
}

;(async () => {
    const projects = JSON.parse(fs.readFileSync(manifestPath, 'utf8'))
    const api = await request.newContext({ baseURL: BASE, extraHTTPHeaders: { Accept: 'application/json', Referer: `${BASE}/admin`, Origin: BASE } })
    const xsrf = async () => decodeURIComponent((await api.storageState()).cookies.find((c) => c.name === 'XSRF-TOKEN')?.value || '')

    await api.get('/sanctum/csrf-cookie')
    const login = await api.post('/api/login', { headers: { 'X-XSRF-TOKEN': await xsrf() }, data: { email: EMAIL, password: PASSWORD } })
    if (!login.ok()) throw new Error(`login failed: ${login.status()} ${await login.text()}`)
    console.log('signed in as', (await login.json()).data.email)

    const meta = (await (await api.get('/api/v1/admin/meta')).json()).data
    const categoryId = (slug) => meta.project_categories.find((c) => c.slug === slug)?.id ?? null
    const serviceIds = (slugs) => slugs.map((s) => meta.services.find((x) => x.slug === s)?.id).filter(Boolean)
    const existing = new Set((await (await api.get('/api/v1/admin/projects?per_page=100')).json()).data.data.map((p) => p.slug))

    for (const p of projects) {
        if (existing.has(p.slug)) {
            console.log(`skip ${p.slug} (already exists)`)
            continue
        }
        // "images" may also be a folder (relative to the manifest): its .jpg/.png files in name order, first = cover
        if (typeof p.images === 'string') {
            const dir = path.resolve(path.dirname(manifestPath), p.images)
            p.images = fs.readdirSync(dir).filter((f) => /\.(jpe?g|png)$/i.test(f)).sort().map((f) => path.join(dir, f))
        }
        for (const img of p.images) if (!fs.existsSync(img)) throw new Error(`missing image ${img}`)
        const body = {
            title: p.title, slug: p.slug, summary: p.summary, description: p.description,
            project_category_id: categoryId(p.category), service_ids: serviceIds(p.services || []),
            tech_stack: p.tech_stack || [], year: p.year || null, client_name: p.client_name || null,
            link_url: p.link_url || null, is_featured: !!p.is_featured, is_active: true,
        }
        if (dryRun) {
            console.log('[dry-run]', p.slug, JSON.stringify({ category: body.project_category_id, services: body.service_ids, images: p.images.length }))
            continue
        }
        const res = await api.post('/api/v1/admin/projects', { headers: { 'X-XSRF-TOKEN': await xsrf() }, data: body })
        if (!res.ok()) throw new Error(`create ${p.slug} failed: ${res.status()} ${await res.text()}`)
        const id = (await res.json()).data.id
        for (const img of p.images) {
            const up = await api.post(`/api/v1/admin/projects/${id}/images`, {
                headers: { 'X-XSRF-TOKEN': await xsrf() },
                multipart: { image: { name: path.basename(img), mimeType: img.endsWith('.png') ? 'image/png' : 'image/jpeg', buffer: fs.readFileSync(img) } },
            })
            if (!up.ok()) throw new Error(`image ${img} failed: ${up.status()} ${await up.text()}`)
        }
        console.log(`created ${p.slug} (#${id}) with ${p.images.length} image(s)`)
    }
    await api.dispose()
})().catch((e) => {
    console.error(e.message)
    process.exit(1)
})
