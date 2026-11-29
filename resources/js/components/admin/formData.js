/**
 * Builds multipart FormData from a plain object the way Laravel expects it:
 * booleans → 1/0, nested objects → key[sub], arrays → key[0], File/Blob as-is,
 * null/undefined → '' (Laravel turns '' into null).
 */
export function toFormData(values, form = new FormData(), prefix = '') {
    for (const [key, value] of Object.entries(values || {})) {
        const name = prefix ? `${prefix}[${key}]` : key
        appendValue(form, name, value)
    }
    return form
}

function appendValue(form, name, value) {
    if (value instanceof Blob) {
        form.append(name, value)
    } else if (typeof value === 'boolean') {
        form.append(name, value ? '1' : '0')
    } else if (value === null || value === undefined) {
        form.append(name, '')
    } else if (Array.isArray(value)) {
        if (!value.length) form.append(name, '')
        value.forEach((item, index) => appendValue(form, `${name}[${index}]`, item))
    } else if (typeof value === 'object') {
        toFormData(value, form, name)
    } else {
        form.append(name, String(value))
    }
}

/** Empty {en, bn} value. */
export const emptyLocalized = (en = '', bn = '') => ({ en, bn })

/** Normalises an API {en, bn} value for v-model use (null → ''). */
export function localized(value, fallback = '') {
    return { en: value?.en ?? fallback, bn: value?.bn ?? fallback }
}

export function localizedList(value) {
    return { en: Array.isArray(value?.en) ? [...value.en] : [], bn: Array.isArray(value?.bn) ? [...value.bn] : [] }
}

/** Laravel 422 errors for a localized field → { en, bn } first messages. */
export function fieldErrors(errors, field) {
    const first = (key) => (errors?.[key] ? [].concat(errors[key])[0] : '')
    return { en: first(`${field}.en`) || first(field), bn: first(`${field}.bn`) }
}

/** First message for a plain field (also matches nested keys like links.0.url). */
export function fieldError(errors, field) {
    if (!errors) return ''
    if (errors[field]) return [].concat(errors[field])[0]
    const key = Object.keys(errors).find((k) => k.startsWith(`${field}.`))
    return key ? [].concat(errors[key])[0] : ''
}
