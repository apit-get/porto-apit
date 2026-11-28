import { chromium } from 'playwright';

const browser = await chromium.launch({ headless: true });
const cases = [
  { name: 'mobile', width: 390, height: 844 },
  { name: 'desktop', width: 1365, height: 900 },
];

try {
  for (const viewport of cases) {
    const page = await browser.newPage({ viewport: { width: viewport.width, height: viewport.height } });
    const errors = [];
    page.on('pageerror', error => errors.push(error.message));

    const response = await page.goto('http://127.0.0.1:8000/', { waitUntil: 'networkidle' });
    if (!response || !response.ok()) throw new Error(`${viewport.name}: HTTP response not OK`);

    await page.getByRole('heading', { name: 'Sistem Pakar Diagnosa Penyakit Bebek' }).waitFor();
    const checkbox = page.locator('input[type="checkbox"][name="symptoms[]"]').first();
    if (await checkbox.count() !== 1) throw new Error(`${viewport.name}: symptom checkbox missing`);
    await checkbox.check();
    if (!(await checkbox.isChecked())) throw new Error(`${viewport.name}: checkbox did not become checked`);

    const dimensions = await page.evaluate(() => ({
      viewport: document.documentElement.clientWidth,
      content: document.documentElement.scrollWidth,
      cssLoaded: [...document.styleSheets].some(sheet => sheet.href && sheet.href.includes('style.css')),
    }));
    if (dimensions.content > dimensions.viewport + 1) {
      throw new Error(`${viewport.name}: horizontal overflow (${dimensions.content}px > ${dimensions.viewport}px)`);
    }
    if (!dimensions.cssLoaded) throw new Error(`${viewport.name}: stylesheet did not load`);
    if (errors.length) throw new Error(`${viewport.name}: browser errors: ${errors.join('; ')}`);

    await page.getByRole('button', { name: 'Analisis gejala' }).click();
    await page.getByRole('heading', { name: 'Hasil pencocokan aturan' }).waitFor();
    console.log(`PASS ${viewport.name}: layout, stylesheet, checkbox, and form submission`);
    await page.close();
  }
} finally {
  await browser.close();
}
