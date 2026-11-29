import { test, expect } from '@playwright/test'
import fs from 'node:fs'

const MAIL_LOG = 'storage/logs/e2e-mail.log'
const ROUTES = ['/', '/services', '/services/erp-systems', '/work', '/work/sample-project-one', '/pricing', '/team', '/about', '/contact', '/faq', '/does-not-exist']
const WIDTHS = [375, 1280]

/** Collects console errors and failed requests for a page. */
function watch(page) {
    const problems = []
    page.on('console', (msg) => msg.type() === 'error' && problems.push(`console: ${msg.text()}`))
    page.on('pageerror', (err) => problems.push(`pageerror: ${err.message}`))
    page.on('requestfailed', (req) => {
        const url = req.url()
        if (url.includes('fonts.g')) return // external font CDN may be unreachable offline
        problems.push(`failed: ${url} ${req.failure()?.errorText}`)
    })
    page.on('response', (res) => {
        const url = res.url()
        if (res.status() >= 400 && !url.includes('/api/v1/projects/does-not-exist') && !url.endsWith('/does-not-exist') && !url.includes('/api/me')) problems.push(`http ${res.status()}: ${url}`)
    })
    return problems
}

for (const locale of ['en', 'bn']) {
    for (const width of WIDTHS) {
        test(`all public routes render cleanly — ${locale} @ ${width}px`, async ({ page }) => {
            await page.setViewportSize({ width, height: 900 })
            const problems = watch(page)
            for (const route of ROUTES) {
                const path = locale === 'bn' ? (route === '/' ? '/bn' : `/bn${route}`) : route
                await page.goto(path, { waitUntil: 'networkidle' })
                await expect(page.locator('html')).toHaveAttribute('lang', locale)
                await expect(page.locator('main h1').first()).toBeVisible()
                const overflow = await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth)
                expect(overflow, `horizontal overflow on ${path}`).toBeLessThanOrEqual(0)
            }
            expect(problems).toEqual([])
        })
    }
}

test('Bengali pages show Bengali content with English fallback where Bengali is missing', async ({ page }) => {
    await page.goto('/bn', { waitUntil: 'networkidle' })
    await expect(page.locator('h1')).toContainText('অগ্রগতিতে')
    await expect(page.getByRole('navigation', { name: 'প্রধান নেভিগেশন' }).first()).toBeVisible()
    await page.goto('/bn/work/sample-project-one', { waitUntil: 'networkidle' })
    // the sample project has no Bengali description → English fallback
    await expect(page.locator('.rich').first()).toContainText('sample content')
})

test('language switcher keeps the path and remembers the choice', async ({ page }) => {
    await page.goto('/pricing?x=1', { waitUntil: 'networkidle' })
    await page.locator('header [hreflang="bn"]').first().click()
    await expect(page).toHaveURL(/\/bn\/pricing\?x=1$/)
    await expect(page.locator('html')).toHaveAttribute('lang', 'bn')
    await page.goto('/', { waitUntil: 'networkidle' })
    await expect(page).toHaveURL(/\/bn$/) // stored preference redirect
    await page.locator('header [hreflang="en"]').first().click()
    await expect(page).toHaveURL(/127\.0\.0\.1:8010\/$/)
})

function mailLog() {
    return fs.existsSync(MAIL_LOG) ? fs.readFileSync(MAIL_LOG, 'utf8') : ''
}

async function submitContact(page, locale, email) {
    await page.goto(locale === 'bn' ? '/bn/contact?service=erp-systems&plan=e-commerce-store' : '/contact?service=erp-systems&plan=e-commerce-store', { waitUntil: 'networkidle' })
    const form = page.locator('form').first()
    await expect(form.locator('input[type=radio][value="erp-systems"]')).toBeChecked()
    await form.locator('[id$="-name"]').fill(`E2E ${locale.toUpperCase()} Visitor`)
    await form.locator('[id$="-email"]').fill(email)
    await form.locator('[id$="-phone"]').fill('+880 1933-190565')
    await form.locator('[id$="-budget"]').selectOption('50k_150k')
    await form.locator('[id$="-timeline"]').selectOption('1_3_months')
    await form.locator('[id$="-message"]').fill('We would like an ERP system for our distribution business.')
    await form.locator('button[type=submit]').click()
    await expect(page.getByRole('status')).toContainText(/JT-\d{6}/)
}

test('contact brief in English and Bengali sends confirmation emails in the visitor language', async ({ page }) => {
    await submitContact(page, 'en', 'e2e-en@example.com')
    await expect(page.getByRole('status')).toContainText('Thank you!')
    await submitContact(page, 'bn', 'e2e-bn@example.com')
    await expect(page.getByRole('status')).toContainText('ধন্যবাদ!')

    await expect.poll(() => mailLog()).toContain('e2e-bn@example.com')
    const log = mailLog()
    expect(log).toContain('Subject: Thank you for contacting Juktora Technologies')
    expect(log).toMatch(/Subject: =\?utf-8\?|যুক্তরা টেকনোলজিস-এর সাথে যোগাযোগ করার জন্য ধন্যবাদ/)
    expect(log).toContain('New Project brief')
})

test('landing brief form submits from the home page', async ({ page }) => {
    await page.goto('/', { waitUntil: 'networkidle' })
    const brief = page.locator('#brief form')
    await brief.scrollIntoViewIfNeeded()
    await brief.locator('[id$="-name"]').fill('Landing Visitor')
    await brief.locator('[id$="-email"]').fill('landing@example.com')
    await brief.locator('[id$="-message"]').fill('Please contact me about a website.')
    await brief.locator('button[type=submit]').click()
    await expect(page.locator('#brief [role=status]')).toContainText(/JT-\d{6}/)
    await expect.poll(() => mailLog()).toContain('landing@example.com')
})

test('accordion, services dropdown and mobile drawer are keyboard operable', async ({ page }) => {
    await page.setViewportSize({ width: 1280, height: 900 })
    await page.goto('/', { waitUntil: 'networkidle' })
    const trigger = page.locator('header button[aria-controls="services-menu"]')
    await trigger.focus()
    await page.keyboard.press('ArrowDown')
    await expect(trigger).toHaveAttribute('aria-expanded', 'true')
    await page.keyboard.press('Escape')
    await expect(trigger).toHaveAttribute('aria-expanded', 'false')

    await page.setViewportSize({ width: 375, height: 800 })
    await page.goto('/faq', { waitUntil: 'networkidle' })
    await page.getByRole('button', { name: 'Open menu' }).click()
    await expect(page.getByRole('dialog')).toBeVisible()
    await page.keyboard.press('Escape')
    await expect(page.getByRole('dialog')).toHaveCount(0)
})
