import { defineStore } from 'pinia'
import AuthService from '../services/auth'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    ready: false,
    roles: [],
    permissions: [],
  }),

  getters: {
    isAuthenticated: (state) => !!state.user,
  },

  actions: {
    async login(credentials) {
      const { data } = await AuthService.login(credentials)

      this.user = data.data
      this.roles = data.data?.roles || []
      this.permissions = data.data?.permissions || []
      this.ready = true
    },

    async restore() {
      try {
        const { data } = await AuthService.me()
        this.user = data.data
        this.roles = data.data?.roles || []
        this.permissions = data.data?.permissions || []

      } catch (error) {
        this.user = null
        this.roles = []
        this.permissions = []

      } finally {
        this.ready = true;

      }
    },
    

    async logout() {
      try {
        await AuthService.logout()
      } catch {
        // Ignore logout failures and still clear local state.
      }

      this.user = null
      this.roles = []
      this.permissions = []
      this.ready = true
    },

    async fetchUser() {
      try {
        const { data } = await AuthService.me()
        this.user = data.data
        this.roles = data.data?.roles || []
        this.permissions = data.data?.permissions || []
      } catch {
        this.user = null
      } finally {
        this.ready = true
      }

      return this.user
    },

    can(permission) {
      return this.permissions.includes(permission) || this.roles.includes('admin')
    },
  },
})
