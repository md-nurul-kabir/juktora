/** Formatting helpers (Latin digits in both locales — see docs/DECISIONS.md). */
export function formatDate(value, locale = 'en') {
    if (!value) return ''
    const date = new Date(value)
    if (Number.isNaN(date.getTime())) return ''
    return new Intl.DateTimeFormat(locale === 'bn' ? 'bn-BD-u-nu-latn' : 'en-GB', { day: 'numeric', month: 'short', year: 'numeric' }).format(date)
}

export function formatDateTime(value) {
    if (!value) return ''
    const date = new Date(value)
    return new Intl.DateTimeFormat('en-GB', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }).format(date)
}

export function initials(name = '') {
    return String(name).trim().split(/\s+/).filter(Boolean).slice(0, 2).map((p) => [...p][0]).join('').toUpperCase() || '?'
}

/** Splits a title around the highlighted phrase: [{text, highlight}] */
export function splitHighlight(title = '', highlight = '') {
    if (!highlight || !title.includes(highlight)) return [{ text: title, highlight: false }]
    const index = title.indexOf(highlight)
    return [
        { text: title.slice(0, index), highlight: false },
        { text: highlight, highlight: true },
        { text: title.slice(index + highlight.length), highlight: false },
    ].filter((part) => part.text)
}

export function lines(text = '') {
    return String(text || '').split(/\r?\n/).map((l) => l.trim()).filter(Boolean)
}
