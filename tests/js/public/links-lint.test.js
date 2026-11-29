import { describe, expect, it } from 'vitest'
import { readdirSync, readFileSync, statSync } from 'node:fs'
import { join, relative } from 'node:path'

const root = join(__dirname, '../../../resources/js')
const PUBLIC_DIRS = ['components/layout', 'components/ui', 'components/home', 'components/cards', 'components/forms', 'pages/public']
// These two implement locale handling themselves.
const ALLOWED = ['components/ui/LocalizedLink.vue', 'components/layout/LanguageSwitcher.vue']

const files = (dir) => readdirSync(dir).flatMap((name) => {
    const path = join(dir, name)
    return statSync(path).isDirectory() ? files(path) : path.endsWith('.vue') ? [path] : []
})

describe('public components keep the current locale in internal links', () => {
    const vueFiles = PUBLIC_DIRS.flatMap((d) => files(join(root, d))).filter((f) => !ALLOWED.includes(relative(root, f).replaceAll('\\', '/')))

    it('found public files to check', () => expect(vueFiles.length).toBeGreaterThan(20))

    it.each(vueFiles.map((f) => [relative(root, f).replaceAll('\\', '/'), f]))('%s uses LocalizedLink instead of RouterLink / internal href', (_, file) => {
        const source = readFileSync(file, 'utf8')
        expect(source).not.toMatch(/<router-link|<RouterLink/)
        expect(source).not.toMatch(/\shref="\/(?!\/)/) // internal hard-coded href
        expect(source).not.toMatch(/router\.push\(\s*['"`]\//) // raw string navigation
    })
})
