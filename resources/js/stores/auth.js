import { defineStore } from 'pinia'
import AuthService from '../services/auth'

export const useAuthStore = defineStore('auth', {
    state: () => ({ user: null, ready: false, roles: [], permissions: [] }),
    getters: {
        isAuthenticated: (state) => !!state.user,
        isAdmin: (state) => state.roles.includes('admin'),
    },
    actions: {
        setUser(user) {
            this.user = user || null
            this.roles = user?.roles || []
            this.permissions = user?.permissions || []
        },
        async login(credentials) {
            const { data } = await AuthService.login(credentials)
            this.setUser(data.data)
            this.ready = true
        },
        async fetchUser() {
            try {
                const { data } = await AuthService.me()
                this.setUser(data.data)
            } catch {
                this.setUser(null)
            } finally {
                this.ready = true
            }
            return this.user
        },
        async logout() {
            try {
                await AuthService.logout()
            } catch {
                /* still clear local state */
            }
            this.setUser(null)
            this.ready = true
        },
        can(permission) {
            return this.roles.includes('admin') || this.permissions.includes(permission)
        },
    },
})
