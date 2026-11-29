// One-time fade-up on scroll (≤ 250 ms). Respects prefers-reduced-motion.
let observer = null

function getObserver() {
    if (observer || typeof IntersectionObserver === 'undefined') return observer
    observer = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible')
                    observer.unobserve(entry.target)
                }
            }
        },
        { rootMargin: '0px 0px -8% 0px', threshold: 0.05 },
    )
    return observer
}

export const reveal = {
    mounted(el) {
        const reduced = typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches
        const io = getObserver()
        if (reduced || !io) return
        el.classList.add('reveal')
        io.observe(el)
    },
    unmounted(el) {
        observer?.unobserve(el)
    },
}
