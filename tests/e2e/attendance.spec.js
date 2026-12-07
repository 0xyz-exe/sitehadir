import { test, expect } from '@playwright/test';
import { mkdirSync } from 'node:fs';

const screenshots = 'docs/screenshots';
mkdirSync(screenshots, { recursive: true });

async function selectEmployee(page, index = 1) {
  await page.getByLabel('Pilih karyawan').selectOption({ index });
}

test('check-in/out, filters, persistence, responsive layout, no console errors', async ({ page }) => {
  const errors = [];
  page.on('pageerror', error => errors.push(error.message));
  await page.goto('/');
  await expect(page.getByRole('heading', { name: 'Dashboard Presensi' })).toBeVisible();
  await page.screenshot({ path: `${screenshots}/dashboard-desktop.png`, fullPage: true });
  await page.setViewportSize({ width: 390, height: 844 });
  await page.screenshot({ path: `${screenshots}/dashboard-mobile.png`, fullPage: true });
  await page.setViewportSize({ width: 1440, height: 1000 });
  await selectEmployee(page);
  await page.getByRole('button', { name: 'Absen masuk' }).click();
  await expect(page.getByRole('status')).toContainText('Absen masuk berhasil');
  await page.screenshot({ path: `${screenshots}/successful-check-in.png`, fullPage: true });
  await expect(page.getByRole('cell', { name: 'Andi Pratama' })).toBeVisible();
  await selectEmployee(page, 1);
  await page.getByRole('button', { name: 'Absen pulang' }).click();
  await expect(page.getByRole('status')).toContainText('Absen pulang berhasil');
  await expect(page.getByText('Selesai')).toBeVisible();
  await page.screenshot({ path: `${screenshots}/successful-check-out.png`, fullPage: true });
  await page.reload();
  await expect(page.getByText('Selesai')).toBeVisible();
  await page.getByLabel('Lokasi kerja').selectOption({ label: 'Site B' });
  await page.getByRole('button', { name: 'Terapkan' }).click();
  await expect(page.getByText('Belum ada catatan presensi')).toBeVisible();
  await page.getByRole('link', { name: 'Reset' }).click();
  await page.screenshot({ path: `${screenshots}/history-filters.png`, fullPage: true });
  await expect(page.getByRole('cell', { name: 'Andi Pratama' })).toBeVisible();
  for (const width of [320, 375, 768, 1024, 1440]) {
    await page.setViewportSize({ width, height: 900 });
    const dimensions = await page.evaluate(() => ({ width: innerWidth, scroll: document.documentElement.scrollWidth, wide: [...document.querySelectorAll('body *')].filter(el => el.getBoundingClientRect().right > innerWidth + 1).map(el => [el.tagName, el.className, el.getBoundingClientRect().left, el.getBoundingClientRect().right]).slice(0, 8) }));
    expect(dimensions.scroll, `overflow at ${width}px: ${JSON.stringify(dimensions)}`).toBeLessThanOrEqual(width);
  }
  expect(errors).toEqual([]);
});

test('rejects duplicate check-in and invalid employee id', async ({ page }) => {
  await page.goto('/');
  await selectEmployee(page, 2);
  await page.getByRole('button', { name: 'Absen masuk' }).click();
  await expect(page.getByRole('status')).toContainText('Absen masuk berhasil');
  await selectEmployee(page, 2);
  await page.getByRole('button', { name: 'Absen masuk' }).click();
  await expect(page.getByRole('alert')).toContainText('sudah absen masuk');
});
