import { createMemoryHistory, createRouter } from 'vue-router'
import { createPinia, setActivePinia } from 'pinia'
import { publicChildren } from '../../../resources/js/router/public.routes'

const Stub = { template: '<div />' }

export function testRouter() {
    return createRouter({
        history: createMemoryHistory(),
        routes: [{ path: '/:locale(bn)?', component: { template: '<router-view />' }, children: publicChildren.map((r) => ({ ...r, component: Stub })) }],
    })
}

export async function setup(path = '/') {
    const pinia = createPinia()
    setActivePinia(pinia)
    const router = testRouter()
    router.push(path)
    await router.isReady()
    return { pinia, router }
}
