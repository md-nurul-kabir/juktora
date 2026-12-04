// Updates images of existing Juktora projects through the admin API.
//   JUKTORA_URL=http://localhost:8000 JUKTORA_EMAIL=.. JUKTORA_PASSWORD=.. node docs/brand/tools/update-project-images.cjs jobs.json
// jobs.json: [{ slug, cover: "abs/path.jpg" }]               → uploads it, makes it the cover and moves it first
//            [{ slug, replace: ["abs/a.jpg", ...] | "folder" }] → deletes every current image, uploads these (first = cover)
const { request } = require('D:/Projects/juktora/node_modules/@playwright/test')
const fs = require('fs')
const path = require('path')

const BASE = (process.env.JUKTORA_URL || 'http://localhost:8000').replace(/\/$/, '')
const jobsPath = process.argv[2]
if (!jobsPath || !process.env.JUKTORA_EMAIL || !process.env.JUKTORA_PASSWORD) {
    console.error('usage: JUKTORA_EMAIL=.. JUKTORA_PASSWORD=.. node update-project-images.cjs jobs.json')
    process.exit(1)
}

;(async () => {
    const jobs = JSON.parse(fs.readFileSync(jobsPath, 'utf8'))
    const api = await request.newContext({ baseURL: BASE, extraHTTPHeaders: { Accept: 'application/json', Referer: `${BASE}/admin`, Origin: BASE } })
    const xsrf = async () => decodeURIComponent((await api.storageState()).cookies.find((c) => c.name === 'XSRF-TOKEN')?.value || '')
    const send = async (method, url, opts = {}) => {
        const res = await api[method](url, { ...opts, headers: { 'X-XSRF-TOKEN': await xsrf() } })
        if (!res.ok()) throw new Error(`${method.toUpperCase()} ${url}: ${res.status()} ${await res.text()}`)
        return (await res.json()).data
    }
    const upload = (id, file) => send('post', `/api/v1/admin/projects/${id}/images`, {
        multipart: { image: { name: path.basename(file), mimeType: file.endsWith('.png') ? 'image/png' : 'image/jpeg', buffer: fs.readFileSync(file) } },
    })

    await api.get('/sanctum/csrf-cookie')
    await send('post', '/api/login', { data: { email: process.env.JUKTORA_EMAIL, password: process.env.JUKTORA_PASSWORD } })
    const projects = (await send('get', '/api/v1/admin/projects?per_page=100')).data

    for (const job of jobs) {
        const summary = projects.find((p) => p.slug === job.slug)
        if (!summary) throw new Error(`no project ${job.slug}`)
        const project = await send('get', `/api/v1/admin/projects/${summary.id}`)
        let files = job.replace
        if (typeof files === 'string') {
            const dir = path.resolve(path.dirname(jobsPath), files)
            files = fs.readdirSync(dir).filter((f) => /\.(jpe?g|png)$/i.test(f)).sort().map((f) => path.join(dir, f))
        }
        for (const f of [job.cover, ...(files || [])].filter(Boolean)) if (!fs.existsSync(f)) throw new Error(`missing ${f}`)

        if (files) {
            for (const img of project.images) await send('delete', `/api/v1/admin/projects/${project.id}/images/${img.id}`)
            const ids = []
            for (const f of files) ids.push((await upload(project.id, f)).image.id)
            await send('post', `/api/v1/admin/projects/${project.id}/images/${ids[0]}/cover`)
            console.log(`${job.slug}: replaced ${project.images.length} image(s) with ${ids.length}`)
        } else {
            const id = (await upload(project.id, job.cover)).image.id
            await send('post', `/api/v1/admin/projects/${project.id}/images/${id}/cover`)
            await send('post', `/api/v1/admin/projects/${project.id}/images/reorder`, { data: { ids: [id, ...project.images.map((i) => i.id)] } })
            console.log(`${job.slug}: new cover #${id}, ${project.images.length + 1} image(s)`)
        }
    }
    await api.dispose()
})().catch((e) => {
    console.error(e.message)
    process.exit(1)
})
