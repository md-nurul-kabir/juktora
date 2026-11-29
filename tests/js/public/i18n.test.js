import { beforeEach, describe, expect, it } from 'vitest'
import en from '../../../resources/js/locales/en.json'
import bn from '../../../resources/js/locales/bn.json'
import { localizeLocation, localizePath, stripLocale } from '../../../resources/js/i18n/useLocalePath'
import { i18n, setLocale, storedPreference, STORAGE_KEY } from '../../../resources/js/i18n'

const flat = (obj, prefix = '') => Object.entries(obj).flatMap(([k, v]) => (v && typeof v === 'object' ? flat(v, `${prefix}${k}.`) : [[`${prefix}${k}`, v]]))
const placeholders = (s) => [...String(s).matchAll(/\{(\w+)\}/g)].map((m) => m[1]).sort()

describe('locale files', () => {
    const enMap = Object.fromEntries(flat(en))
    const bnMap = Object.fromEntries(flat(bn))

    it('have identical keys', () => {
        expect(Object.keys(bnMap).sort()).toEqual(Object.keys(enMap).sort())
    })

    it('have no empty Bengali values', () => {
        for (const [key, value] of Object.entries(bnMap)) expect(String(value).trim(), key).not.toBe('')
    })

    it('keep the same {placeholders}', () => {
        for (const key of Object.keys(enMap)) expect(placeholders(bnMap[key]), key).toEqual(placeholders(enMap[key]))
    })

    it('use the agreed Bengali terminology', () => {
        expect(bn.nav.services).toBe('সেবাসমূহ')
        expect(bn.nav.work).toBe('আমাদের কাজ')
        expect(bn.nav.pricing).toBe('মূল্য')
        expect(bn.nav.team).toBe('আমাদের টিম')
        expect(bn.nav.about).toBe('আমাদের সম্পর্কে')
        expect(bn.nav.start_project).toBe('প্রজেক্ট শুরু করুন')
        expect(bn.nav.contact).toBe('যোগাযোগ')
        expect(bn.buttons.send_brief).toBe('ব্রিফ পাঠান')
    })

    it('use Latin digits in Bengali', () => {
        for (const [key, value] of Object.entries(bnMap)) expect(/[০-৯]/.test(String(value)), key).toBe(false)
    })
})

describe('locale paths', () => {
    it('adds and strips the /bn prefix, keeping query and hash', () => {
        expect(localizePath('/services', 'bn')).toBe('/bn/services')
        expect(localizePath('/', 'bn')).toBe('/bn')
        expect(localizePath('/?a=1#x', 'bn')).toBe('/bn?a=1#x')
        expect(localizePath('/bn/work/x?y=1#g', 'en')).toBe('/work/x?y=1#g')
        expect(localizePath('/bn', 'en')).toBe('/')
        expect(stripLocale('/bnx')).toBe('/bnx')
        expect(localizePath('/work?category=erp#top', 'bn')).toBe('/bn/work?category=erp#top')
    })

    it('localises named routes and leaves external links alone', () => {
        expect(localizeLocation({ name: 'service', params: { slug: 'erp' } }, 'bn')).toEqual({ name: 'service', params: { slug: 'erp', locale: 'bn' } })
        expect(localizeLocation({ name: 'work', params: { locale: 'bn' } }, 'en')).toEqual({ name: 'work', params: {} })
        expect(localizeLocation('https://x.test', 'bn')).toBe('https://x.test')
        expect(localizeLocation('mailto:a@b.c', 'bn')).toBe('mailto:a@b.c')
    })
})

describe('setLocale', () => {
    beforeEach(() => localStorage.clear())

    it('lazy-loads Bengali, sets <html lang> and stores the preference', async () => {
        await setLocale('bn', { persist: true })
        expect(i18n.global.locale.value).toBe('bn')
        expect(document.documentElement.getAttribute('lang')).toBe('bn')
        expect(localStorage.getItem(STORAGE_KEY)).toBe('bn')
        expect(storedPreference()).toBe('bn')
        expect(i18n.global.t('nav.services')).toBe('সেবাসমূহ')
        expect(document.getElementById('font-bn')).not.toBeNull()
        await setLocale('xx')
        expect(i18n.global.locale.value).toBe('en')
    })
})
