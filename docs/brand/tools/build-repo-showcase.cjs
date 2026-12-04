// Builds portfolio images for the cloned GitHub projects:
//   <out>/<slug>/00-cover.jpg   showcase cover (docs/brand/portfolio/showcase.html)
//   <out>/<slug>/NN-*.jpg        gallery screenshots, 2000×1250 PNG → 1600×1000 JPG
//   node docs/brand/tools/build-repo-showcase.cjs "<screens root>" "<out root>"
const { chromium } = require('D:/Projects/juktora/node_modules/@playwright/test')
const fs = require('fs')
const path = require('path')

const [root, out] = process.argv.slice(2)
const url = (p) => 'file:///' + p.split(path.sep).join('/')
const showcase = url(path.resolve(__dirname, '../portfolio/showcase.html'))

const projects = [
    { slug: 'gesc', dir: 'gesc', accent: '02784e', a: '01-admin-dashboard', b: '02-agency-portal-home',
      gallery: ['01-admin-dashboard', '02-agency-portal-home', '03-equipment-catalogue', '04-admin-equipment-inventory', '05-admin-contract-detail', '06-inventory-breakdown'] },
    { slug: 'monitoring', dir: 'emr', accent: '3f9d3a', a: '02-project-detail-360-viewer', b: '03-admin-due-diligence',
      gallery: ['02-project-detail-360-viewer', '01-project-gallery', '03-admin-due-diligence', '04-client-due-diligence', '05-admin-vip-request-detail', '06-admin-users'] },
    { slug: 'weeventit', dir: 'weeventit', accent: 'd92332', a: '02-events-listing', b: '03-service-search-results',
      gallery: ['02-events-listing', '03-service-search-results', '01-home-search', '04-service-detail', '05-booking-request', '06-create-service'] },
    { slug: 'ebooks', dir: 'ebooks', accent: 'e0a100', a: '02-shop', b: '05-admin-books',
      gallery: ['02-shop', '05-admin-books', '06-admin-edit-book', '07-admin-users', '04-checkout'] },
    { slug: 'emailvalidator', dir: 'emailvalidator', accent: '3fa34d', a: '01-single-verify-result', b: '06-admin-users',
      gallery: ['01-single-verify-result', '02-bulk-verify-results', '04-emails-from-text', '05-verification-history', '03-bulk-verify-upload', '06-admin-users'] },
    { slug: 'ecommerce', dir: 'ecommerce', accent: '2563eb', a: '04-admin-products', b: '01-storefront-home',
      gallery: ['04-admin-products', '01-storefront-home', '02-product-catalog', '05-admin-categories', '03-product-detail'] },
]

;(async () => {
    const browser = await chromium.launch()
    const page = await browser.newPage({ viewport: { width: 1600, height: 1000 } })
    for (const p of projects) {
        const src = (name) => path.join(root, p.dir, name + '.png')
        const dest = path.join(out, p.slug)
        fs.mkdirSync(dest, { recursive: true })

        await page.goto(`${showcase}?accent=${p.accent}&a=${encodeURIComponent(url(src(p.a)))}&b=${encodeURIComponent(url(src(p.b)))}`)
        await page.evaluate(() => Promise.all([...document.images].filter((i) => i.src).map((i) => i.decode())))
        await page.screenshot({ path: path.join(dest, '00-cover.jpg'), type: 'jpeg', quality: 90 })

        for (const [i, name] of p.gallery.entries()) {
            // stay on the file:// origin so the local screenshot may load
            await page.evaluate((s) => { document.body.innerHTML = `<img src="${s}" style="position:fixed;inset:0;width:1600px;height:1000px">` }, url(src(name)))
            await page.evaluate(() => document.images[0].decode())
            await page.screenshot({ path: path.join(dest, `${String(i + 1).padStart(2, '0')}-${name}.jpg`), type: 'jpeg', quality: 88 })
        }
        console.log(p.slug, 1 + p.gallery.length, 'images')
    }
    await browser.close()
})()
