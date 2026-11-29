import { Baby, BadgeCheck, Factory, Globe2, HeartHandshake, Layers, MapPin, Mail, PackageCheck, Phone, Shirt, Sparkles, Trophy, Truck, ClipboardCheck } from 'lucide-vue-next'

export const iconNames = ['Baby', 'BadgeCheck', 'ClipboardCheck', 'Factory', 'Globe2', 'HeartHandshake', 'Layers', 'Mail', 'MapPin', 'PackageCheck', 'Phone', 'Shirt', 'Sparkles', 'Trophy', 'Truck']
export const icons = { Baby, BadgeCheck, ClipboardCheck, Factory, Globe2, HeartHandshake, Layers, Mail, MapPin, PackageCheck, Phone, Shirt, Sparkles, Trophy, Truck }
export function iconFor(name) { return icons[name] || null }
