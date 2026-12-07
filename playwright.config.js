import { defineConfig } from '@playwright/test';

export default defineConfig({
  testDir: './tests/e2e',
  use: { baseURL: 'http://127.0.0.1:8017', browserName: 'chromium' },
  webServer: {
    command: 'php artisan migrate:fresh --seed --force && php artisan serve --host=127.0.0.1 --port=8017',
    url: 'http://127.0.0.1:8017',
    reuseExistingServer: !process.env.CI,
    timeout: 30_000,
  },
});
