const fs = require('node:fs'), path = require('node:path');
const { chromium } = require(path.resolve('.tools/node_modules/playwright'));
const out = 'docs/ui-ux/qa/cash-history-05/final-validation';
const result = { scope: 'Real Blade fixtures, mocked browser requests, simulated Livewire DOM/effects; backend event covered separately by Livewire PHP tests. No operational SQL or financial writes.', states: [], modalChecks: [], errors: [] };
const assert = (condition, message) => { if (!condition) throw new Error(message); };
const closedHTML = fs.readFileSync('.tools/cash-history-fixtures/after-closed.html', 'utf8');
(async () => {
 for (const [engine, executablePath] of [['chrome', 'C:/Program Files/Google/Chrome/Application/chrome.exe'], ['edge', 'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe']]) {
  const browser = await chromium.launch({ executablePath, headless: true });
  try {
   const context = await browser.newContext();
   await context.route('**/*', async route => {
    const url = new URL(route.request().url());
    if (url.origin !== 'http://127.0.0.1:8113' || route.request().method() !== 'GET') return route.abort();
    const relative = url.pathname.slice(1);
    const fixture = relative.endsWith('.html') || relative === 'cash';
    const file = fixture ? path.resolve('.tools/cash-history-fixtures', relative === 'cash' ? 'after-open.html' : relative) : path.resolve('public', relative);
    if (!file.startsWith(path.resolve('public') + path.sep) && !file.startsWith(path.resolve('.tools/cash-history-fixtures') + path.sep)) return route.abort();
    if (!fs.existsSync(file) || !fs.statSync(file).isFile()) return route.fulfill({ status: 404, body: '' });
    const types = { '.html': 'text/html; charset=utf-8', '.css': 'text/css', '.js': 'application/javascript', '.woff2': 'font/woff2' };
    await route.fulfill({ body: fs.readFileSync(file), contentType: types[path.extname(file)] || 'application/octet-stream' });
   });
   const page = await context.newPage();
   page.on('pageerror', error => result.errors.push({ engine, message: error.message }));
   for (const width of [320, 1366]) for (const theme of ['light', 'dark']) for (const state of ['open', 'closed', 'blind', 'pending', 'empty', 'read-only']) {
    await page.setViewportSize({ width, height: 1000 });
    await page.goto(`http://127.0.0.1:8113/after-${state}.html`);
    await page.selectOption('[data-ui-theme-select]', theme);
    const directCash = page.locator('#ui-navigation a[href$="/cash"]');
    assert(await directCash.count() === 1, 'Cash destination exists once');
    assert(await directCash.locator('xpath=ancestor::details').count() === 0, 'Cash has no submenu');
    if (state === 'open') {
     if (width < 1024) await page.locator('[data-ui-menu-toggle]').click();
     await directCash.click();
     await page.waitForURL('http://127.0.0.1:8113/cash');
     assert(new URL(page.url()).pathname === '/cash', 'Cash click navigates directly');
    }
    const closingTab = page.getByRole('tablist', { name: 'Operaciones de caja' }).getByRole('tab', { name: 'Arqueo y cierre de caja' });
    if (state === 'read-only') {
     assert(await closingTab.count() === 0, 'No closing tab without permission');
     assert(await page.locator('.ui-cash-history-table').count() === 0, 'No historical data without closing panel');
    } else {
     await closingTab.click();
     const table = page.locator('.ui-cash-history-table');
     assert(await table.isVisible(), 'History uses a visible table');
     assert(await table.locator('thead th').count() === 7, 'Seven history columns');
     assert(await page.locator('.ui-cash-history-card').count() === 0, 'No history cards');
     const summary = table.locator('tbody tr').first().locator('td').last().locator('[data-cash-history-summary]');
     if (['pending', 'empty'].includes(state)) {
      assert(await table.locator('td[colspan="7"]').count() === 1, 'Empty state spans all columns');
      assert(await summary.count() === 0, 'Empty history has no action');
     } else {
      assert(await summary.count() === 1, 'Summary icon in last column');
      assert(await summary.locator('svg').count() === 1, 'Summary action is an icon');
     }
     if (state === 'blind') assert(await page.locator('[data-cash-summary-dialog]').count() === 0, 'No receipt dialog during blind count');
     if (state === 'closed') assert(!await page.locator('[data-cash-summary-dialog]').evaluate(dialog => dialog.open), 'Stored receipt does not open without a ready event');
     if (state === 'open') {
      await summary.click();
      await page.waitForTimeout(30);
      assert(await page.locator('dialog[open]').count() === 0, 'No stale dialog before successful response');
      const session = await summary.getAttribute('data-cash-history-summary');
      await page.evaluate(({ html, session }) => {
       const template = new DOMParser().parseFromString(html, 'text/html');
       const dialog = template.querySelector('[data-cash-summary-dialog]');
       dialog.innerHTML = dialog.innerHTML.replaceAll('01ARZ3NDEKTSV4RRFFQ69G5FAV', session);
       const panel = document.querySelector('.cash-closing');
       panel.dispatchEvent(new CustomEvent('cash-closing-summary-ready', { bubbles: true }));
       queueMicrotask(() => panel.append(dialog));
      }, { html: closedHTML, session });
      const dialog = page.locator('[data-cash-summary-dialog]');
      await dialog.waitFor({ state: 'visible' });
      assert(await dialog.evaluate(node => node.open && node.matches(':modal')), 'Summary opens as native modal');
      assert((await dialog.innerText()).includes(session), 'Summary belongs to selected session');
      assert(await dialog.getByRole('button', { name: 'Cerrar', exact: true }).count() === 1, 'Close button exists');
      assert(await dialog.evaluate(node => node.contains(document.activeElement)), 'Initial focus inside modal');
      const closeControlsVisible = () => dialog.locator('[data-cash-summary-close]').evaluateAll(nodes => nodes.every(node => { const rect = node.getBoundingClientRect();return rect.top >= 0 && rect.bottom <= innerHeight; }));
      assert(await closeControlsVisible(), 'Both close controls remain inside viewport');
      await dialog.locator('[data-closing-receipt]').evaluate(node => { node.scrollTop = node.scrollHeight; });
      assert(await closeControlsVisible(), 'Close controls stay visible while receipt scrolls');
      await dialog.locator('[data-closing-receipt]').evaluate(node => { node.scrollTop = 0; });
      for (let step = 0; step < 3; step++) {
       await page.keyboard.press('Tab');
       assert(await dialog.evaluate(node => node.contains(document.activeElement)), 'Focus remains inside modal');
      }
      assert(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1), 'Modal causes no page overflow');
      if (engine === 'chrome') await page.screenshot({ path: `${out}/modal-${width}-${theme}.png`, fullPage: false });
      await dialog.getByRole('button', { name: 'Cerrar', exact: true }).click();
      assert(!await dialog.evaluate(node => node.open), 'Close button dismisses modal');
      assert(await summary.evaluate(node => node === document.activeElement), 'Focus returns to original row button');
      await summary.click();
      await page.waitForTimeout(30);
      assert(!await dialog.evaluate(node => node.open), 'Failed or missing response does not reopen stale summary');
      await page.locator('.cash-closing').evaluate(node => node.dispatchEvent(new CustomEvent('cash-closing-summary-ready', { bubbles: true })));
      await dialog.waitFor({ state: 'visible' });
      await dialog.getByRole('button', { name: 'Cerrar resumen', exact: true }).click();
      assert(!await dialog.evaluate(node => node.open), 'Header close icon dismisses modal');
      await summary.click();
      await page.locator('.cash-closing').evaluate(node => node.dispatchEvent(new CustomEvent('cash-session-closed', { bubbles: true })));
      await dialog.waitFor({ state: 'visible' });
      await page.keyboard.press('Escape');
      assert(!await dialog.evaluate(node => node.open), 'Escape dismisses modal');
      assert(await summary.evaluate(node => node === document.activeElement), 'Escape restores row focus');
      assert(await page.locator('html').getAttribute('data-cash-summary-open') === null, 'Page scroll unlocks');
      if (engine === 'chrome') {
       await page.locator('.ui-cash-history-scroll').evaluate(node => { node.scrollLeft = 0; });
       await page.evaluate(() => scrollTo(0, 0));
       await page.screenshot({ path: `${out}/table-${width}-${theme}.png`, fullPage: true });
      }
      result.modalChecks.push({ engine, width, theme, pass: true });
     }
     assert(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1), 'Table scroll remains inside its region');
    }
    result.states.push({ engine, width, theme, state, pass: true });
   }
   await context.close();
  } finally { await browser.close(); }
 }
 assert(result.errors.length === 0, 'No JavaScript errors');
})().catch(error => { result.failure = error.stack;process.exitCode = 1; }).finally(() => { fs.writeFileSync(out + '/browser-results.json', JSON.stringify(result, null, 2));console.log(JSON.stringify({ states: result.states.length, modals: result.modalChecks.length, errors: result.errors, failure: result.failure })); });