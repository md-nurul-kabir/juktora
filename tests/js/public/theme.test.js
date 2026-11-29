import { describe, expect, it } from 'vitest'
import fixture from '../../fixtures/theme-palettes.json'
import { applyTheme, contrast, cssVariables, isValidHex, paletteFromHex, BACKGROUND } from '../../../resources/js/lib/theme'

describe('theme palette (JS port of ThemePalette)', () => {
    it.each(fixture.map((c) => [c.input, c]))('matches the shared fixture for %s', (_, c) => {
        const p = paletteFromHex(c.input)
        expect(p.scale).toEqual(c.scale)
        expect(p.on_brand).toBe(c.on_brand)
        expect(p.brand_text).toBe(c.brand_text)
    })

    it('switches to dark button text for very light colours', () => {
        expect(paletteFromHex('#FDE047').on_brand).toBe('#0B1220')
        expect(paletteFromHex('#2563EB').on_brand).toBe('#FFFFFF')
    })

    it('always picks an AA brand text shade', () => {
        for (const hex of ['#0D9488', '#FDE047', '#FFFFFF', '#F97316']) expect(contrast(paletteFromHex(hex).brand_text, BACKGROUND)).toBeGreaterThanOrEqual(4.5)
    })

    it('validates hex input', () => {
        expect(isValidHex('#12ab9f')).toBe(true)
        expect(isValidHex('red')).toBe(false)
        expect(isValidHex('#fff')).toBe(false)
        expect(() => paletteFromHex('#12ab9')).toThrow()
    })

    it('builds channel css variables incl. a hover shade that keeps contrast', () => {
        const teal = cssVariables(paletteFromHex('#0D9488'))
        expect(teal['--brand-600']).toBe('13 148 136')
        expect(teal['--brand-hover']).toBe(teal['--brand-500']) // dark text → lighter hover
        const blue = cssVariables(paletteFromHex('#2563EB'))
        expect(blue['--brand-hover']).toBe(blue['--brand-700'])
    })

    it('applies variables and theme-color to the document', () => {
        document.head.innerHTML = '<meta name="theme-color" content="#000000">'
        applyTheme(paletteFromHex('#4F46E5'))
        expect(document.documentElement.style.getPropertyValue('--brand-600')).toBe('79 70 229')
        expect(document.querySelector('meta[name="theme-color"]').getAttribute('content')).toBe('#4F46E5')
    })
})
