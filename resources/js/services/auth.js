import api from '../lib/api'

export default {
    login(data) {
        return api.get('/sanctum/csrf-cookie').then(() => api.post('/api/login', data))
    },
    logout() {
        return api.post('/api/logout')
    },
    me() {
        return api.get('/api/me')
    },
}
