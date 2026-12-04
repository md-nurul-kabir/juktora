// Renders showcase covers (docs/brand/portfolio/showcase.html) from any two image URLs.
//   node docs/brand/tools/render-showcase.cjs jobs.json
// jobs.json: [{ out: "abs/path/cover.jpg", a: "<url>", b: "<url>", accent: "086778", fit: "natural" | "cover" }]
const { chromium } = require('D:/Projects/juktora/node_modules/@playwright/test')
const fs = require('fs')
const path = require('path')

const showcase = 'file:///' + path.resolve(__dirname, '../portfolio/showcase.html').split(path.sep).join('/')
const jobs = JSON.parse(fs.readFileSync(process.argv[2], 'utf8'))

;(async () => {
    const browser = await chromium.launch()
    const page = await browser.newPage({ viewport: { width: 1600, height: 1000 } })
    for (const j of jobs) {
        const q = new URLSearchParams({ a: j.a, b: j.b, accent: j.accent || '086778', fit: j.fit || 'cover' })
        await page.goto(`${showcase}?${q}`)
        await page.evaluate(() => Promise.all([...document.images].filter((i) => i.src).map((i) => i.decode())))
        await page.evaluate(() => window.layout && window.layout())
        fs.mkdirSync(path.dirname(j.out), { recursive: true })
        await page.screenshot({ path: j.out, type: 'jpeg', quality: 90 })
        console.log('wrote', j.out)
    }
    await browser.close()
})()
