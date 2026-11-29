// Fresh E2E database + image fixtures + production build.
const { execSync } = require('node:child_process')
const fs = require('node:fs')

const env = { ...process.env, APP_ENV: 'local', DB_CONNECTION: 'sqlite', DB_DATABASE: 'database/e2e.sqlite' }
const run = (cmd) => execSync(cmd, { stdio: 'inherit', env })

fs.writeFileSync('database/e2e.sqlite', '')
fs.rmSync('storage/logs/e2e-mail.log', { force: true })
run('php artisan migrate:fresh --seed --force')
run('php artisan optimize:clear')
run('php tests/fixtures/images/make.php')
if (!process.argv.includes('--no-build')) run('npm run build')
