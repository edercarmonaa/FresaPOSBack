const fs = require('node:fs'), path = require('node:path');
const { chromium } = require(path.resolve('.tools/node_modules/playwright'));
const out = 'docs/ui-ux/qa/cash-tabs-04';
const result = { scope: 'Real Blade with fictitious fixture data, no operational Livewire or SQL. DOM replacement checks simulate morph updates.', states: [], transitions: [], errors: [] };
const assert = (condition, message) => { if (!condition) throw new Error(message); };
(async () => {
 for (const [engine, executablePath] of [['chrome', 'C:/Program Files/Google/Chrome/Application/chrome.exe'], ['edge', 'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe']]) {
  const browser = await chromium.launch({ executablePath, headless: true });
  try {
   const context = await browser.newContext();
   await context.route('**/*', async route => {
    const url = new URL(route.request().url());
    if (url.origin !== 'http://127.0.0.1:8112' || route.request().method() !== 'GET') return route.abort();
    const relative = url.pathname.slice(1);
    const file = relative.endsWith('.html') ? path.resolve('.tools/cash-tabs-fixtures', relative) : path.resolve('public', relative);
    if (!file.startsWith(path.resolve('public') + path.sep) && !file.startsWith(path.resolve('.tools/cash-tabs-fixtures') + path.sep)) return route.abort();
    if (!fs.existsSync(file) || !fs.statSync(file).isFile()) return route.fulfill({ status: 404, body: '' });
    const types = { '.html': 'text/html; charset=utf-8', '.css': 'text/css', '.js': 'application/javascript', '.woff2': 'font/woff2' };
    await route.fulfill({ body: fs.readFileSync(file), contentType: types[path.extname(file)] || 'application/octet-stream' });
   });
   const page = await context.newPage();
   page.on('pageerror', error => result.errors.push({ engine, message: error.message }));
   for (const width of [320, 1366]) for (const theme of ['light', 'dark']) for (const state of ['open', 'blind', 'pending', 'read-only', 'closed', 'unprovisioned']) {
    await page.setViewportSize({ width, height: 1000 });
    await page.goto(`http://127.0.0.1:8112/after-${state}.html`);
    await page.selectOption('[data-ui-theme-select]', theme);
    const tabs = page.getByRole('tablist', { name: 'Operaciones de caja' });
    await tabs.waitFor();
    const count = state === 'read-only' || ['blind', 'pending'].includes(state) ? 1 : 2;
    assert(await tabs.getByRole('tab').count() === count, 'Only authorized and server-rendered panels get tabs');
    assert(await page.locator('.ui-cash-module [role="tabpanel"]:visible').count() === 1, 'Exactly one panel visible');
    if (['blind', 'pending'].includes(state)) {
     assert(await page.locator('.cash-movements').count() === 0, 'Blind count has no movement data in DOM');
     assert(await tabs.getByRole('tab', { selected: true }).getAttribute('aria-controls') === await page.locator('.cash-closing').getAttribute('id'), 'Blind count selects closing');
     assert(!await page.locator('.ui-cash-module').innerText().then(text => text.includes('Efectivo esperado')), 'Expected cash is absent during blind count');
    }
    for (let i = 0; i < count; i++) {
     const tab = tabs.getByRole('tab').nth(i);
     await tab.click();
     assert(await tab.getAttribute('aria-selected') === 'true', 'Click selects tab');
     const panelId = await tab.getAttribute('aria-controls');
     assert(await page.locator('#' + panelId).isVisible(), 'Selected panel visible');
     assert(await page.locator('#' + panelId).getAttribute('aria-labelledby') === await tab.getAttribute('id'), 'ARIA relationship valid');
     assert(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1), 'No horizontal overflow');
    }
    if (count === 2) {
     await tabs.getByRole('tab').first().focus();
     await page.keyboard.press('ArrowRight');
     assert(await tabs.getByRole('tab').last().evaluate(node => document.activeElement === node && node.getAttribute('aria-selected') === 'true'), 'ArrowRight activates and focuses next tab');
     await page.keyboard.press('Home');
     assert(await tabs.getByRole('tab').first().getAttribute('aria-selected') === 'true', 'Home selects first tab');
     await page.keyboard.press('End');
     assert(await tabs.getByRole('tab').last().getAttribute('aria-selected') === 'true', 'End selects last tab');
     await page.keyboard.press('ArrowLeft');
     assert(await tabs.getByRole('tab').first().getAttribute('aria-selected') === 'true', 'ArrowLeft selects previous tab');
    }
    if (state === 'open') {
     const movementTab = tabs.getByRole('tab').first(), closingTab = tabs.getByRole('tab').last();
     await movementTab.click();
     await page.locator('#cash-movement-amount').fill('123.4500');
     await page.locator('#cash-movement-concept').fill('Draft retained across tabs');
     await closingTab.click();
     await movementTab.click();
     assert(await page.locator('#cash-movement-amount').inputValue() === '123.4500', 'Amount retained');
     assert(await page.locator('#cash-movement-concept').inputValue() === 'Draft retained across tabs', 'Concept retained');
     await closingTab.click();
     await page.evaluate(() => {
      document.querySelector('.ui-cash-tabs').remove();
      const closing = document.querySelector('.cash-closing');
      closing.replaceWith(closing.cloneNode(true));
     });
     await page.waitForTimeout(50);
     assert(await page.locator('.ui-cash-tabs').count() === 1, 'Tablist rebuilt after simulated morph');
     assert(await page.locator('.cash-closing').isVisible(), 'Active tab retained after panel replacement');
     await page.getByRole('tablist', { name: 'Operaciones de caja' }).getByRole('tab').first().click();
     await page.evaluate(() => { window.qaRemovedMovements = document.querySelector('.cash-movements');window.qaRemovedMovements.remove(); });
     await page.waitForTimeout(50);
     assert(await page.getByRole('tablist', { name: 'Operaciones de caja' }).getByRole('tab').count() === 1, 'Removed movement tab during blind transition');
     assert(await page.locator('.cash-closing').isVisible(), 'Closing selected when movements removed');
     await page.evaluate(() => { const closing = document.querySelector('.cash-closing');closing.before(window.qaRemovedMovements);delete window.qaRemovedMovements; });
     await page.waitForTimeout(50);
     assert(await page.getByRole('tablist', { name: 'Operaciones de caja' }).getByRole('tab').count() === 2, 'Movement tab restored after transition');
     assert(await page.locator('.cash-closing').isVisible(), 'Restoring movements does not switch the active tab');
     await page.getByRole('tablist', { name: 'Operaciones de caja' }).getByRole('tab').first().click();
     assert(await page.locator('#cash-movement-amount').inputValue() === '123.4500', 'Draft retained through simulated transitions');
     result.transitions.push({ engine, width, theme, pass: true });
     if (engine === 'chrome') {
      await page.evaluate(() => scrollTo(0, 0));
      await page.screenshot({ path: `${out}/movements-${width}-${theme}.png`, fullPage: true });
      await page.getByRole('tablist', { name: 'Operaciones de caja' }).getByRole('tab').last().click();
      await page.evaluate(() => scrollTo(0, 0));
      await page.screenshot({ path: `${out}/closing-${width}-${theme}.png`, fullPage: true });
     }
    }
    result.states.push({ engine, width, theme, state, tabs: count, pass: true });
   }
   await context.close();
  } finally { await browser.close(); }
 }
 assert(result.errors.length === 0, 'No JavaScript errors');
})().catch(error => { result.failure = error.stack;process.exitCode = 1; }).finally(() => { fs.writeFileSync(out + '/browser-results.json', JSON.stringify(result, null, 2));console.log(JSON.stringify({ states: result.states.length, transitions: result.transitions.length, errors: result.errors, failure: result.failure })); });