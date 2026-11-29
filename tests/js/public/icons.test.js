import { expect, it } from 'vitest'
import expected from '../../fixtures/icons.json'
import { iconFor, iconNames } from '../../../resources/js/lib/icons'

it('keeps the frontend icon allow-list in sync with config(site.icons)', () => {
    expect([...iconNames].sort()).toEqual([...expected].sort())
    expect(iconFor('Globe')).toBeTruthy()
    expect(iconFor('Unknown')).toBeTruthy() // falls back
})
