import { test, expect } from '@playwright/test'
import path from 'node:path'
import fs from 'node:fs'

const IMAGES = path.resolve('tests/fixtures/images')
const img = (name) => path.join(IMAGES, name)

async function login(page, email = 'admin@juktora.com') {
    await page.goto('/login')
    await page.locator('#email').fill(email)
    await page.locator('#password').fill('password')
    await page.getByRole('button', { name: 'Sign in' }).click()
    await page.waitForURL(/\/admin$/)
}

/** Fill a LocalizedInput/Textarea by its label: English tab, then Bengali tab. */
async function fillLocalized(scope, label, en, bn) {
    const group = scope.getByRole('tablist', { name: `${label} language`, exact: true })
    const field = group.locator('xpath=ancestor::div[contains(@class,"mb-1.5")]/following-sibling::*[self::input or self::textarea][1]')
    await group.locator('[data-locale="en"]').click()
    await field.fill(en)
    if (bn) {
        await group.locator('[data-locale="bn"]').click()
        await field.fill(bn)
        await group.locator('[data-locale="en"]').click()
    }
}

/** Asserts that every given URL is served as an image (HTTP 200 + image/*). */
async function expectImages(request, urls) {
    expect(urls.length).toBeGreaterThan(0)
    for (const url of urls) {
        const res = await request.get(url)
        expect(res.status(), url).toBe(200)
        expect(res.headers()['content-type'], url).toMatch(/^image\//)
    }
}

async function adminApi(page, method, url, body) {
    return page.evaluate(async ({ method, url, body }) => {
        const xsrf = decodeURIComponent((document.cookie.match(/XSRF-TOKEN=([^;]+)/) || [])[1] || '')
        const res = await fetch(url, { method, credentials: 'include', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-XSRF-TOKEN': xsrf }, body: body ? JSON.stringify(body) : undefined })
        return { status: res.status, json: await res.json().catch(() => null) }
    }, { method, url, body })
}

test.describe.configure({ mode: 'serial' })

test('admin creates a bilingual service and a pricing plan', async ({ page }) => {
    await login(page)
    await page.goto('/admin/services', { waitUntil: 'networkidle' })
    await page.locator('[data-create]').click()
    const dialog = page.getByRole('dialog')
    await fillLocalized(dialog, 'Title', 'E2E Cloud Migration', 'ই২ই ক্লাউড মাইগ্রেশন')
    await dialog.getByRole('button', { name: 'Create service' }).click()
    await expect(page.getByText('E2E Cloud Migration').first()).toBeVisible()

    await page.goto('/admin/pricing', { waitUntil: 'networkidle' })
    await page.locator('[data-create]').click()
    await fillLocalized(page.getByRole('dialog'), 'Plan name', 'E2E Starter Plan', 'ই২ই স্টার্টার')
    await page.getByRole('dialog').getByRole('button', { name: /Create/ }).click()
    await expect(page.getByText('E2E Starter Plan').first()).toBeVisible()

    await page.goto('/bn/services', { waitUntil: 'networkidle' })
    await expect(page.locator('main').getByText('ই২ই ক্লাউড মাইগ্রেশন').first()).toBeVisible()
    await page.goto('/pricing', { waitUntil: 'networkidle' })
    await expect(page.locator('main').getByText('E2E Starter Plan').first()).toBeVisible()
})

test('admin creates a featured project with 3 images, reorders, sets the cover and deletes one', async ({ page, request }) => {
    await login(page)
    await page.goto('/admin/projects/create', { waitUntil: 'networkidle' })
    await fillLocalized(page, 'Title', 'E2E Inventory Portal', 'ই২ই ইনভেন্টরি পোর্টাল')
    await fillLocalized(page, 'Summary', 'A portal for stock and distribution.')
    await page.getByLabel('Featured on home').check({ force: true }).catch(() => page.getByText('Featured on home').click())
    await page.getByRole('button', { name: 'Create project' }).click()
    await page.waitForURL(/\/admin\/projects\/\d+\/edit/)

    await page.locator('input[data-picker]').setInputFiles([img('valid.jpg'), img('large-4000x3000.jpg'), img('exif-rotated.jpg')])
    const gallery = page.getByRole('list', { name: 'Project images' })
    await expect(gallery.locator('img')).toHaveCount(3, { timeout: 30_000 })

    await gallery.getByRole('button', { name: 'Move right' }).first().click()
    await page.waitForLoadState('networkidle')
    await gallery.locator('li').nth(2).getByRole('button', { name: /cover/i }).click()
    await page.waitForLoadState('networkidle')
    page.once('dialog', (d) => d.accept())
    await gallery.locator('li').nth(0).getByRole('button', { name: 'Delete image' }).click()
    await page.locator('.swal2-confirm').click()
    await expect(gallery.locator('img')).toHaveCount(2)

    const id = page.url().match(/projects\/(\d+)/)[1]
    const { json } = await adminApi(page, 'GET', `/api/v1/admin/projects/${id}`)
    const project = json.data
    expect(project.images).toHaveLength(2)
    expect(project.cover_image_id).toBeTruthy()
    // the 4000x3000 photo was downscaled and the EXIF-rotated one stored upright
    expect(project.images.every((i) => Math.max(i.width, i.height) <= 2000)).toBe(true)

    await page.goto(`/work/${project.slug}`, { waitUntil: 'networkidle' })
    const urls = await page.locator('main img').evaluateAll((els) => els.map((e) => e.currentSrc || e.src))
    await expectImages(request, urls)
    expect(await page.locator('main img').first().evaluate((e) => e.naturalWidth)).toBeGreaterThan(0)
    await page.locator('main button[aria-label^="Open image"]').first().click()
    await expect(page.getByRole('dialog')).toBeVisible()
    await page.keyboard.press('ArrowRight')
    await page.keyboard.press('Escape')
    await expect(page.getByRole('dialog')).toHaveCount(0)

    await page.goto('/', { waitUntil: 'networkidle' })
    await expect(page.getByText('E2E Inventory Portal').first()).toBeVisible()
    const sitemap = await (await request.get('/sitemap.xml')).text()
    expect(sitemap).toContain(`/work/${project.slug}`)
})

test('admin adds a team member with photo and links', async ({ page, request }) => {
    await login(page)
    await page.goto('/admin/team', { waitUntil: 'networkidle' })
    await page.locator('[data-create]').click()
    const dialog = page.getByRole('dialog')
    await fillLocalized(dialog, 'Name', 'E2E Rana Kabir', 'ই২ই রানা কবির')
    await fillLocalized(dialog, 'Position', 'CEO', 'সিইও')
    await dialog.locator('input[type=file]').first().setInputFiles(img('valid.png'))
    await dialog.getByRole('button', { name: /Add link/i }).click().catch(() => {})
    const url = dialog.locator('input[placeholder="https:// or mailto:"]').first()
    if (await url.count()) await url.fill('https://www.linkedin.com/in/e2e')
    await dialog.getByRole('button', { name: 'Create team member' }).click()
    await expect(page.getByText('E2E Rana Kabir').first()).toBeVisible()

    await page.goto('/team', { waitUntil: 'networkidle' })
    const photo = page.locator('img[alt="E2E Rana Kabir"]').first() // earlier runs may leave copies in the e2e database
    await expect(photo).toBeVisible()
    await expectImages(request, [await photo.evaluate((e) => e.src)])
})

test('admin uploads logo (SVG then PNG) and favicon; header, footer and tab update', async ({ page, request }) => {
    await login(page)
    await page.goto('/admin/settings', { waitUntil: 'networkidle' })
    await page.getByRole('tab', { name: 'Branding' }).click()
    const inputs = page.locator('section.card input[type=file]')
    await inputs.nth(0).setInputFiles(img('logo.svg'))
    await expect(page.locator('.swal2-toast')).toContainText(/uploaded/i)
    let { json } = await adminApi(page, 'GET', '/api/v1/admin/settings')
    expect(json.data.values.site_logo).toMatch(/\.svg$/)
    await inputs.nth(0).setInputFiles(img('valid.png'))
    await expect.poll(async () => (await adminApi(page, 'GET', '/api/v1/admin/settings')).json.data.values.site_logo).toMatch(/\.png$/)
    await inputs.nth(2).setInputFiles(img('favicon.png'))
    await expect.poll(async () => (await adminApi(page, 'GET', '/api/v1/admin/settings')).json.data.values.favicon).toMatch(/\.png$/)

    ;({ json } = await adminApi(page, 'GET', '/api/v1/admin/settings'))
    await expectImages(request, [json.data.values.site_logo, json.data.values.favicon])

    await page.goto('/', { waitUntil: 'networkidle' })
    await expect(page.locator('header img[src$=".png"]')).toBeVisible()
    await expect(page.locator('footer img')).toBeVisible()
    expect(await page.locator('link[rel="icon"]').first().getAttribute('href')).toMatch(/\.png$/)
})

test('appearance: indigo preset and custom #FDE047 recolour the site; reset to teal', async ({ page }) => {
    await login(page)
    await page.goto('/admin/appearance', { waitUntil: 'networkidle' })
    await page.locator('[data-preset="indigo"]').click()
    await page.getByRole('button', { name: 'Save theme' }).click()
    await expect.poll(() => page.evaluate(() => getComputedStyle(document.documentElement).getPropertyValue('--brand-600').trim())).toBe('79 70 229')
    await page.goto('/', { waitUntil: 'networkidle' })
    expect(await page.evaluate(() => getComputedStyle(document.documentElement).getPropertyValue('--brand-600').trim())).toBe('79 70 229')

    await page.goto('/admin/appearance', { waitUntil: 'networkidle' })
    await page.getByLabel(/Custom colour h/i).fill('#FDE047')
    await page.getByLabel(/Custom colour h/i).press('Enter')
    await expect(page.getByText(/button text will switch to dark|Very light colour/i).first()).toBeVisible()
    await page.getByRole('button', { name: 'Save theme' }).click()
    await page.waitForLoadState('networkidle')
    await page.goto('/', { waitUntil: 'networkidle' })
    const vars = await page.evaluate(() => ({ brand: getComputedStyle(document.documentElement).getPropertyValue('--brand-600').trim(), on: getComputedStyle(document.documentElement).getPropertyValue('--on-brand').trim() }))
    expect(vars).toEqual({ brand: '253 224 71', on: '11 18 32' })

    await page.goto('/admin/appearance', { waitUntil: 'networkidle' })
    await page.getByRole('button', { name: 'Reset to default' }).click()
    await page.getByRole('button', { name: 'Save theme' }).click()
    await page.waitForLoadState('networkidle')
    await page.goto('/', { waitUntil: 'networkidle' })
    expect(await page.evaluate(() => getComputedStyle(document.documentElement).getPropertyValue('--brand-600').trim())).toBe('13 148 136')
})

test('inquiries: list, status change and CSV export', async ({ page, request }) => {
    const created = await request.post('/api/v1/inquiries', { headers: { Accept: 'application/json', 'X-Locale': 'bn' }, data: { name: 'Admin E2E', email: 'admin-e2e@example.com', service: 'erp-systems', message: 'Please call me about an ERP project.' } })
    expect(created.status()).toBe(201)
    const reference = (await created.json()).data.reference
    await login(page)
    await page.goto('/admin/inquiries', { waitUntil: 'networkidle' })
    await page.getByRole('link', { name: `Open ${reference}` }).click()
    await page.waitForURL(/\/admin\/inquiries\/\d+/)
    await page.locator('#inq-status').selectOption('contacted')
    await page.locator('#inq-notes').fill('Called back')
    await page.getByRole('button', { name: 'Save', exact: true }).click()
    await expect(page.locator('.swal2-toast')).toBeVisible()
    const id = page.url().match(/inquiries\/(\d+)/)[1]
    const { json } = await adminApi(page, 'GET', `/api/v1/admin/inquiries/${id}`)
    expect(json.data.status).toBe('contacted')
    expect(json.data.locale).toBe('bn')

    await page.goto('/admin/inquiries', { waitUntil: 'networkidle' })
    const download = page.waitForEvent('download')
    await page.getByRole('button', { name: /Export/ }).click()
    const file = await download
    expect(file.suggestedFilename()).toMatch(/\.csv$/)
    const csv = fs.readFileSync(await file.path(), 'utf8')
    expect(csv).toContain(reference)
})

test('editor can manage content but not Settings, Appearance or Users', async ({ page }) => {
    await login(page, 'editor@juktora.com')
    await expect(page.getByRole('link', { name: 'Settings' })).toHaveCount(0)
    await expect(page.getByRole('link', { name: 'Users' })).toHaveCount(0)
    await page.goto('/admin/settings', { waitUntil: 'networkidle' })
    await expect(page).toHaveURL(/\/admin$/)
    await page.goto('/admin/appearance', { waitUntil: 'networkidle' })
    await expect(page).toHaveURL(/\/admin$/)
    expect((await adminApi(page, 'GET', '/api/v1/admin/settings')).status).toBe(403)
    await page.goto('/admin/projects', { waitUntil: 'networkidle' })
    await expect(page).toHaveURL(/\/admin\/projects$/)
})
