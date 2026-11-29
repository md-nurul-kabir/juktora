import { defineConfig, devices } from '@playwright/test'
import path from 'node:path'

const ROOT = path.resolve('.')

// E2E against a real PHP server with its own SQLite database and log mailer.
// Prepare once with: npm run e2e:prepare  (migrate:fresh --seed on database/e2e.sqlite + build)
const PORT = 8010
export const BASE_URL = `http://127.0.0.1:${PORT}`

export default defineConfig({
    testDir: 'tests/e2e',
    timeout: 90_000,
    expect: { timeout: 10_000 },
    fullyParallel: false,
    workers: 1,
    retries: 0,
    reporter: [['list']],
    use: { baseURL: BASE_URL, trace: 'retain-on-failure', screenshot: 'only-on-failure' },
    projects: [{ name: 'chromium', use: { ...devices['Desktop Chrome'] } }],
    webServer: {
        // server.php resolves index.php from the working directory, so run it from public/.
        command: `php -S 127.0.0.1:${PORT} -t . ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php`,
        cwd: path.join(ROOT, 'public'),
        url: `${BASE_URL}/up`,
        reuseExistingServer: false,
        timeout: 60_000,
        env: {
            APP_ENV: 'local',
            APP_DEBUG: 'false',
            APP_URL: BASE_URL,
            DB_CONNECTION: 'sqlite',
            DB_DATABASE: path.join(ROOT, 'database/e2e.sqlite'),
            SESSION_DRIVER: 'file',
            CACHE_STORE: 'file',
            QUEUE_CONNECTION: 'sync',
            MAIL_MAILER: 'log',
            MAIL_LOG_CHANNEL: 'mail',
            MAIL_LOG_PATH: path.join(ROOT, 'storage/logs/e2e-mail.log'),
            SANCTUM_STATEFUL_DOMAINS: `127.0.0.1:${PORT}`,
        },
    },
})
