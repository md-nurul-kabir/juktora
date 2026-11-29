import axios from 'axios'
import { currentLocale } from '../i18n'

const api = axios.create({
    baseURL: import.meta.env.VITE_API_URL || '',
    withCredentials: true,
    withXSRFToken: true,
    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
})

// Every request carries the visitor's locale (the API also accepts ?lang=).
api.interceptors.request.use((config) => {
    config.headers = config.headers || {}
    if (!config.headers['X-Locale']) config.headers['X-Locale'] = currentLocale()
    return config
})

export default api
