import {
    BarChart3, Bot, Boxes, Briefcase, Building2, Cloud, Code2, Compass, Cpu, Database, Dumbbell, Factory, Hotel, Gauge, Globe, GraduationCap,
    Handshake, Layers, LayoutDashboard, LayoutTemplate, LifeBuoy, Lightbulb, MessageSquare, Monitor, MonitorSmartphone,
    Package, Palette, PenTool, Rocket, Search, Server, ShieldCheck, Shirt, ShoppingCart, Smartphone, Sparkles, Store,
    Target, Truck, Users, UtensilsCrossed, Workflow, Wrench, Zap,
} from 'lucide-vue-next'

// Mirrors config('site.icons') — kept in sync by tests/fixtures/icons.json (Pest + Vitest).
export const icons = {
    BarChart3, Bot, Boxes, Briefcase, Building2, Cloud, Code2, Compass, Cpu, Database, Dumbbell, Factory, Hotel, Gauge, Globe, GraduationCap,
    Handshake, Layers, LayoutDashboard, LayoutTemplate, LifeBuoy, Lightbulb, MessageSquare, Monitor, MonitorSmartphone,
    Package, Palette, PenTool, Rocket, Search, Server, ShieldCheck, Shirt, ShoppingCart, Smartphone, Sparkles, Store,
    Target, Truck, Users, UtensilsCrossed, Workflow, Wrench, Zap,
}
export const iconNames = Object.keys(icons)

export function iconFor(name, fallback = Sparkles) {
    return icons[name] || fallback
}
