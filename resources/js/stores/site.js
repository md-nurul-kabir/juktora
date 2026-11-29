import { defineStore } from 'pinia'
import api from '../lib/api'

export const useSiteStore = defineStore('site', {
    state: () => ({
        settings: {},
        themes: {},
        categories: [],
        footer: {},
        social: [],
        loaded: false,
        loading: false,
    }),
    actions: {
        async fetchLayout(force = false) {
            if (this.loaded && !force) return
            this.loading = true
            try {
                const { data } = await api.get('/api/v1/layout')
                const payload = data?.data || {}
                this.settings = payload.settings || {}
                this.themes = payload.themes || {}
                this.categories = payload.nav_categories || []
                this.footer = payload.footer || {}
                this.social = payload.social || []
                this.loaded = true
            } finally {
                this.loading = false
            }
        },
    },
})
