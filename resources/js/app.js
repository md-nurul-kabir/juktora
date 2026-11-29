import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import pinia from './stores'
import { createHead } from '@vueuse/head'
import { useAuthStore } from './stores/auth'
import { useSiteStore } from './stores/site'
// Importing the store dynamically to avoid possible ESM interop issues during
// startup in the built bundle.

const app = createApp(App)

app.use(pinia)
app.use(createHead())
app.use(router)

const auth = useAuthStore()
const site = useSiteStore()
;(async () => {
	await auth.restore()
	await site.fetchLayout().catch(() => {})
	await router.isReady()
	app.mount('#app')
})()

