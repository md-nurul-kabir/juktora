import { test, expect } from '@playwright/test'
import fs from 'node:fs'

/**
 * Design QA screenshots → docs/design-qa/<theme>/<locale>-<page>-<width>.png
 * Run with: npx playwright test design-qa --grep @screens
 * Themes are switched through the admin API between runs.
 */
const OUT = 'docs/design-qa'
const PAGES = {
    home: '/',
    services: '/services',
    'service-detail': '/services/erp-systems',
    work: '/work',
    'project-detail': '/work/sample-project-one',
    pricing: '/pricing',
    team: '/team',
    about: '/about',
    contact: '/contact',
}
const WIDTHS = [375, 768, 1280, 1536]
const THEMES = [
    { name: 'teal', values: { theme_mode: 'preset', theme_preset: 'teal' } },
    { name: 'indigo', values: { theme_mode: 'preset', theme_preset: 'indigo' } },
    { name: 'custom-FDE047', values: { theme_mode: 'custom', theme_custom_color: '#FDE047' } },
]

async function adminRequest(page) {
    await page.goto('/login')
    await page.locator('input[type=email]').fill('admin@juktora.com')
    await page.locator('input[type=password]').fill('password')
    await page.locator('button[type=submit]').click()
    await page.waitForURL(/\/admin/)
}

async function setTheme(page, values) {
    const res = await page.evaluate(async (vals) => {
        const xsrf = decodeURIComponent((document.cookie.match(/XSRF-TOKEN=([^;]+)/) || [])[1] || '')
        const r = await fetch('/api/v1/admin/settings', { method: 'PUT', credentials: 'include', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-XSRF-TOKEN': xsrf }, body: JSON.stringify({ values: vals }) })
        return r.status
    }, values)
    expect(res).toBe(200)
}

test.describe('@screens design QA', () => {
    test.setTimeout(600_000)

    test('capture public pages for every theme, locale and width', async ({ page }) => {
        await adminRequest(page)
        for (const theme of THEMES) {
            await setTheme(page, theme.values)
            const dir = `${OUT}/${theme.name}`
            fs.mkdirSync(dir, { recursive: true })
            const locales = theme.name === 'teal' ? ['en', 'bn'] : ['en']
            const widths = theme.name === 'teal' ? WIDTHS : [375, 1280]
            for (const locale of locales) {
                for (const [name, path] of Object.entries(PAGES)) {
                    for (const width of widths) {
                        await page.setViewportSize({ width, height: 900 })
                        await page.goto(locale === 'bn' ? (path === '/' ? '/bn' : `/bn${path}`) : path, { waitUntil: 'networkidle' })
                        await page.evaluate(() => document.querySelectorAll('.reveal').forEach((el) => el.classList.add('is-visible')))
                        await page.waitForTimeout(350) // let the 250 ms reveal transition finish
                        await page.screenshot({ path: `${dir}/${locale}-${name}-${width}.png`, fullPage: true })
                    }
                }
            }
        }
        await setTheme(page, THEMES[0].values)
    })

    test('capture login and admin screens', async ({ page }) => {
        fs.mkdirSync(`${OUT}/admin`, { recursive: true })
        for (const width of [375, 1280]) {
            await page.setViewportSize({ width, height: 900 })
            await page.context().clearCookies()
            await page.goto('/login', { waitUntil: 'networkidle' })
            await page.screenshot({ path: `${OUT}/admin/login-${width}.png`, fullPage: true })
        }
        await adminRequest(page)
        const screens = { dashboard: '/admin', projects: '/admin/projects', 'project-edit': null, appearance: '/admin/appearance', settings: '/admin/settings', inquiries: '/admin/inquiries' }
        for (const width of [768, 1280, 1536]) {
            await page.setViewportSize({ width, height: 900 })
            for (const [name, path] of Object.entries(screens)) {
                if (!path) continue
                await page.goto(path, { waitUntil: 'networkidle' })
                await page.screenshot({ path: `${OUT}/admin/${name}-${width}.png`, fullPage: true })
            }
        }
    })
})
