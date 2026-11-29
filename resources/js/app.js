import { createApp } from 'vue'
import { createHead } from '@vueuse/head'
import App from './App.vue'
import router from './router'
import pinia from './stores'
import { i18n } from './i18n'
import { reveal } from './composables/useReveal'

const app = createApp(App)
app.use(pinia)
app.use(i18n)
app.use(createHead())
app.use(router)
app.directive('reveal', reveal)

router.isReady().then(() => app.mount('#app'))
