// Builds the mark SVGs and exports transparent PNGs from the vector logos.
// Run: node docs/brand/tools/export-logos.mjs   (needs @playwright/test's Chromium)
import { chromium } from '@playwright/test'
import { pathToFileURL } from 'node:url'
import fs from 'node:fs'
import path from 'node:path'

const dir = path.resolve('docs/brand')
const outPng = path.join(dir, 'png')
fs.mkdirSync(outPng, { recursive: true })

// J mark: x 48–864, y 46–926 in the logo viewBox → square viewBox with breathing room.
for (const name of ['logo-colour', 'logo-white']) {
    const svg = fs.readFileSync(path.join(dir, `${name}.svg`), 'utf8')
    const mark = svg
        .replace(/viewBox="[^"]+"/, 'viewBox="-34 -4 980 980"')
        .replace(/ width="[^"]+" height="[^"]+"/, ' width="980" height="980"')
        // clip to the J (x ≤ 880) so the edge of the wordmark's first letter can't leak into the square
        .replace(/(<title[^>]*>[^<]*<\/title>)/, '$1\n  <defs><clipPath id="j"><rect x="0" y="0" width="880" height="980"/></clipPath></defs>\n  <g clip-path="url(#j)">')
        .replace('</svg>', '</g>\n</svg>')
    fs.writeFileSync(path.join(dir, name.replace('logo-', 'mark-') + '.svg'), mark)
}

const exports = [
    ['logo-colour.svg', 'juktora-logo', [600, 1200, 2400, 4000]],
    ['logo-white.svg', 'juktora-logo-white', [600, 1200, 2400, 4000]],
    ['mark-colour.svg', 'juktora-mark', [256, 512, 1024]],
    ['mark-white.svg', 'juktora-mark-white', [256, 512, 1024]],
]

const browser = await chromium.launch()
const page = await browser.newPage()
for (const [file, base, widths] of exports) {
    const svg = fs.readFileSync(path.join(dir, file), 'utf8')
    const vb = svg.match(/viewBox="([^"]+)"/)[1].split(' ').map(Number)
    for (const width of widths) {
        const height = Math.round((width * vb[3]) / vb[2])
        await page.setViewportSize({ width, height })
        await page.setContent(`<html><body style="margin:0;background:transparent"><img src="data:image/svg+xml;base64,${Buffer.from(svg).toString('base64')}" style="display:block;width:${width}px;height:${height}px"></body></html>`)
        await page.evaluate(() => document.images[0].decode())
        await page.screenshot({ path: path.join(outPng, `${base}-${width}.png`), omitBackground: true })
    }
}

// Facebook profile picture: colour mark on white, padded for the circular crop.
const mark = fs.readFileSync(path.join(dir, 'mark-colour.svg'), 'utf8')
await page.setViewportSize({ width: 1024, height: 1024 })
await page.setContent(`<html><body style="margin:0;width:1024px;height:1024px;background:#FFFFFF;display:flex;align-items:center;justify-content:center"><img src="data:image/svg+xml;base64,${Buffer.from(mark).toString('base64')}" style="width:600px;height:600px"></body></html>`)
await page.evaluate(() => document.images[0].decode())
await page.screenshot({ path: path.join(dir, 'facebook-profile.png') })
await browser.close()

for (const f of fs.readdirSync(outPng)) console.log('png/' + f)
console.log('facebook-profile.png')
