<script setup>
/**
 * Hero product illustration (vector, theme-aware): a business dashboard, an AI assistant on a phone
 * and an automation notification. All data is illustrative demo UI — no real clients or results.
 */
defineProps({ label: { type: String, default: '' } })

const nav = [
    { y: 116, label: 'Dashboard', active: true },
    { y: 142, label: 'Orders' },
    { y: 168, label: 'Inventory' },
    { y: 194, label: 'Customers' },
    { y: 220, label: 'Reports' },
    { y: 246, label: 'Automation' },
]
const kpis = [
    { x: 150, label: 'Revenue', value: '৳ 12.4L', delta: '▲ 8.2%' },
    { x: 270, label: 'Orders', value: '1,284', delta: '▲ 5.1%' },
    { x: 390, label: 'On-time delivery', value: '98.6%', delta: '▲ 1.4%' },
]
// sales trend (chart area: x 162–496, y 196–262)
const trend = [[162, 248], [218, 236], [274, 240], [330, 220], [386, 214], [442, 200], [496, 190]]
const line = trend.map(([x, y], i) => `${i ? 'L' : 'M'}${x} ${y}`).join(' ')
const area = `${line} L496 262 L162 262 Z`
const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul']
const orders = [
    { y: 324, id: '#1042', place: 'Dhanmondi store', amount: '৳ 48,500', status: 'Paid', brand: true },
    { y: 344, id: '#1041', place: 'Online order', amount: '৳ 22,300', status: 'Packed', brand: false },
    { y: 364, id: '#1040', place: 'Uttara branch', amount: '৳ 9,750', status: 'Paid', brand: true },
]
</script>

<template>
    <svg viewBox="-20 -6 640 500" overflow="visible" class="h-auto w-full select-none" role="img" :aria-label="label" font-family="Inter, ui-sans-serif, system-ui, sans-serif">
        <defs>
            <filter id="hero-shadow" x="-30%" y="-30%" width="160%" height="180%">
                <feDropShadow dx="0" dy="10" stdDeviation="14" flood-color="#14181F" flood-opacity="0.08" />
            </filter>
            <clipPath id="hero-phone"><rect x="404" y="168" width="176" height="292" rx="22" /></clipPath>
        </defs>

        <!-- ===== browser / dashboard ===== -->
        <g filter="url(#hero-shadow)">
            <rect x="0.5" y="14.5" width="520" height="374" rx="16" class="fill-surface stroke-line" />
        </g>
        <path d="M16.5 14.5h488a16 16 0 0 1 16 16v16H.5v-16a16 16 0 0 1 16-16z" class="fill-bg" />
        <line x1="0.5" y1="46.5" x2="520.5" y2="46.5" class="stroke-line" />
        <circle cx="20" cy="30.5" r="4.5" class="fill-line" /><circle cx="35" cy="30.5" r="4.5" class="fill-line" /><circle cx="50" cy="30.5" r="4.5" class="fill-line" />
        <rect x="72" y="22" width="170" height="17" rx="8.5" class="fill-surface stroke-line" />
        <text x="84" y="34" font-size="9" class="fill-ink-400">app.yourbusiness.com/dashboard</text>

        <!-- sidebar -->
        <rect x="12" y="58" width="124" height="318" rx="10" class="fill-bg" />
        <rect x="24" y="70" width="20" height="20" rx="6" class="fill-brand-600" />
        <path d="M30 80.5l3 3 5.5-6" class="stroke-on-brand" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round" />
        <text x="51" y="84" font-size="10.5" font-weight="600" class="fill-ink-900">Business Suite</text>
        <g v-for="item in nav" :key="item.label">
            <rect v-if="item.active" x="20" :y="item.y - 13" width="108" height="22" rx="6" class="fill-brand-100" />
            <rect x="30" :y="item.y - 6" width="8" height="8" rx="2.5" :class="item.active ? 'fill-brand-600' : 'fill-ink-400/50'" />
            <text x="46" :y="item.y + 1.5" font-size="10.5" :font-weight="item.active ? 600 : 500" :class="item.active ? 'fill-brand-text' : 'fill-ink-500'">{{ item.label }}</text>
        </g>
        <rect x="20" y="320" width="108" height="44" rx="8" class="fill-surface stroke-line" />
        <circle cx="36" cy="342" r="9" class="fill-brand-50" />
        <text x="36" y="345.5" font-size="9" font-weight="600" text-anchor="middle" class="fill-brand-text">A</text>
        <text x="51" y="339" font-size="9.5" font-weight="600" class="fill-ink-900">Admin</text>
        <text x="51" y="351" font-size="8.5" class="fill-ink-400">Head office</text>

        <!-- header -->
        <text x="150" y="76" font-size="14" font-weight="700" class="fill-ink-900">Overview</text>
        <text x="150" y="90" font-size="9" class="fill-ink-400">Updated just now</text>
        <rect x="428" y="64" width="78" height="20" rx="10" class="fill-surface stroke-line" />
        <text x="440" y="77.5" font-size="9" font-weight="500" class="fill-ink-700">This month ▾</text>

        <!-- KPI cards -->
        <g v-for="kpi in kpis" :key="kpi.label">
            <rect :x="kpi.x" y="100" width="112" height="62" rx="10" class="fill-surface stroke-line" />
            <text :x="kpi.x + 12" y="118" font-size="9" class="fill-ink-500">{{ kpi.label }}</text>
            <text :x="kpi.x + 12" y="138" font-size="16" font-weight="700" class="fill-ink-900">{{ kpi.value }}</text>
            <text :x="kpi.x + 12" y="153" font-size="8.5" font-weight="600" class="fill-brand-text">{{ kpi.delta }}</text>
        </g>

        <!-- sales trend -->
        <rect x="150" y="172" width="356" height="108" rx="10" class="fill-surface stroke-line" />
        <text x="162" y="190" font-size="10" font-weight="600" class="fill-ink-900">Sales trend</text>
        <g class="stroke-line" stroke-width="1" stroke-dasharray="3 4">
            <line x1="162" y1="208" x2="496" y2="208" /><line x1="162" y1="230" x2="496" y2="230" /><line x1="162" y1="252" x2="496" y2="252" />
        </g>
        <path :d="area" class="fill-brand-600" fill-opacity="0.08" />
        <path :d="line" class="stroke-brand-600" stroke-width="2.2" fill="none" stroke-linejoin="round" stroke-linecap="round" />
        <circle v-for="([x, y], i) in trend" :key="i" :cx="x" :cy="y" :r="i === trend.length - 1 ? 4 : 2.6" class="fill-surface stroke-brand-600" stroke-width="2" />
        <text v-for="(m, i) in months" :key="m" :x="trend[i][0] - 7" y="274" font-size="8" class="fill-ink-400">{{ m }}</text>

        <!-- recent orders -->
        <rect x="150" y="290" width="356" height="86" rx="10" class="fill-surface stroke-line" />
        <text x="162" y="305" font-size="10" font-weight="600" class="fill-ink-900">Recent orders</text>
        <g v-for="o in orders" :key="o.id">
            <line v-if="o.id !== '#1042'" x1="162" :x2="494" :y1="o.y - 12.5" :y2="o.y - 12.5" class="stroke-line" />
            <text x="162" :y="o.y" font-size="9" font-weight="600" class="fill-ink-900">{{ o.id }}</text>
            <text x="196" :y="o.y" font-size="9" class="fill-ink-500">{{ o.place }}</text>
            <text x="330" :y="o.y" font-size="9" font-weight="500" class="fill-ink-700">{{ o.amount }}</text>
            <rect x="440" :y="o.y - 9.5" width="46" height="13" rx="6.5" :class="o.brand ? 'fill-brand-50' : 'fill-surface-alt'" />
            <text x="463" :y="o.y" font-size="8" font-weight="600" text-anchor="middle" :class="o.brand ? 'fill-brand-text' : 'fill-ink-700'">{{ o.status }}</text>
        </g>

        <!-- ===== automation notification ===== -->
        <g filter="url(#hero-shadow)">
            <rect x="24.5" y="398.5" width="214" height="52" rx="12" class="fill-surface stroke-line" />
        </g>
        <circle cx="50" cy="424.5" r="13" class="fill-brand-50" />
        <path d="M44.5 424.5l3.6 3.6 6.4-7" class="stroke-brand-600" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" />
        <text x="72" y="420" font-size="10" font-weight="600" class="fill-ink-900">Invoice INV-2207 sent</text>
        <text x="72" y="434" font-size="9" class="fill-ink-500">Automated · to customer by email</text>

        <!-- ===== phone / AI assistant ===== -->
        <g filter="url(#hero-shadow)">
            <rect x="404.5" y="168.5" width="176" height="292" rx="22" class="fill-surface stroke-line" />
        </g>
        <g clip-path="url(#hero-phone)">
            <rect x="404" y="168" width="176" height="44" class="fill-bg" />
            <rect x="470" y="176" width="44" height="5" rx="2.5" class="fill-line" />
            <circle cx="424" cy="198" r="9" class="fill-brand-600" />
            <path d="M424 192.5l1.4 3.6 3.6 1.4-3.6 1.4-1.4 3.6-1.4-3.6-3.6-1.4 3.6-1.4z" class="fill-on-brand" />
            <text x="439" y="196" font-size="10" font-weight="600" class="fill-ink-900">AI Assistant</text>
            <text x="439" y="207" font-size="8" class="fill-brand-text">● Online</text>
            <line x1="404" y1="212.5" x2="580" y2="212.5" class="stroke-line" />

            <!-- assistant message -->
            <rect x="414" y="224" width="140" height="54" rx="12" class="fill-brand-50" />
            <text x="424" y="240" font-size="8.8" class="fill-ink-900">Stock for <tspan font-weight="600">SKU-204</tspan> runs</text>
            <text x="424" y="253" font-size="8.8" class="fill-ink-900">out in about 5 days.</text>
            <text x="424" y="266" font-size="8.8" class="fill-ink-900">Create a purchase order?</text>
            <!-- user reply -->
            <rect x="476" y="288" width="94" height="26" rx="12" class="fill-brand-600" />
            <text x="523" y="305" font-size="8.8" font-weight="500" text-anchor="middle" class="fill-on-brand">Yes, 120 units</text>
            <!-- confirmation card -->
            <rect x="414" y="324" width="156" height="58" rx="12" class="fill-surface stroke-line" />
            <text x="424" y="340" font-size="8.5" class="fill-ink-500">Purchase order</text>
            <text x="424" y="355" font-size="11" font-weight="700" class="fill-ink-900">PO-318</text>
            <rect x="503" y="345" width="57" height="14" rx="7" class="fill-brand-50" />
            <text x="531.5" y="355" font-size="8" font-weight="600" text-anchor="middle" class="fill-brand-text">Sent ✓</text>
            <text x="424" y="372" font-size="8.5" class="fill-ink-500">120 × SKU-204 · Supplier A</text>
            <!-- input -->
            <rect x="414" y="420" width="156" height="28" rx="14" class="fill-bg stroke-line" />
            <text x="428" y="437.5" font-size="8.8" class="fill-ink-400">Ask anything…</text>
            <circle cx="556" cy="434" r="10" class="fill-brand-600" />
            <path d="M552 434h8m-3-3.5l3.5 3.5-3.5 3.5" class="stroke-on-brand" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round" />
        </g>
    </svg>
</template>
