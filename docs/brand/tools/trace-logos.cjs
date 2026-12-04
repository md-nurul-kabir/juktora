// Traces the two colour masks and writes colour + white SVG logos.
// usage: node trace.cjs <outDir>
const potrace = require('potrace')
const fs = require('fs')
const path = require('path')

const out = process.argv[2]
const W = 3186, H = 982, SCALE = 2 // masks are 2× the 1593×491 PNG

const trace = (file) => new Promise((resolve, reject) => {
    potrace.trace(path.join(__dirname, file), { turdSize: 40, alphaMax: 1.1, optCurve: true, optTolerance: 0.6, threshold: 128, blackOnWhite: true }, (err, svg) => {
        if (err) return reject(err)
        resolve([...svg.matchAll(/ d="([^"]+)"/g)].map((m) => m[1]).join(' '))
    })
})

;(async () => {
    const primary = await trace('mask-primary.png')
    const accent = await trace('mask-accent.png')
    const doc = (primaryFill, accentFill, title) => `<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${W} ${H}" width="${W / SCALE}" height="${H / SCALE}" role="img" aria-labelledby="t">
  <title id="t">${title}</title>
  <path fill="${primaryFill}" fill-rule="evenodd" d="${primary}"/>
  <path fill="${accentFill}" fill-rule="evenodd" d="${accent}"/>
</svg>
`
    fs.writeFileSync(path.join(out, 'logo-colour.svg'), doc('#005564', '#009999', 'Juktora Technologies'))
    fs.writeFileSync(path.join(out, 'logo-white.svg'), doc('#FFFFFF', '#0AAAB7', 'Juktora Technologies'))
    console.log('primary path chars', primary.length, 'accent path chars', accent.length)
})()
