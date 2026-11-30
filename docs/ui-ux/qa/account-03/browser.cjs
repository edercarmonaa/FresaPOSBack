const fs = require('node:fs');
const path = require('node:path');
const { chromium } = require(path.resolve('.tools/node_modules/playwright'));
const out = 'docs/ui-ux/qa/account-03';
fs.mkdirSync(out, { recursive: true });
const result = { scope: 'Real Blade layout, in-memory identity and permissions, static content; no SQL or financial operations.', states: [], errors: [] };
const assert = (value, message) => { if (!value) throw new Error(message); };
(async () => {
 for (const [engine, executablePath] of [['chrome', 'C:/Program Files/Google/Chrome/Application/chrome.exe'], ['edge', 'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe']]) {
  const browser = await chromium.launch({ executablePath, headless: true });
  try {
   const context = await browser.newContext();
   await context.route('**/*', async route => {
    const url = new URL(route.request().url());
    if (url.origin !== 'http://127.0.0.1:8110') return route.abort();
    const relative = url.pathname.slice(1);
    const file = ['admin.html', 'pos.html', 'reports.html'].includes(relative) ? path.resolve('.tools/navbar-fixtures', relative) : path.resolve('public', relative);
    if (!file.startsWith(path.resolve('public') + path.sep) && !file.startsWith(path.resolve('.tools/navbar-fixtures') + path.sep)) return route.abort();
    if (!fs.existsSync(file) || !fs.statSync(file).isFile()) return route.fulfill({ status: 404, body: '' });
    const types = { '.html': 'text/html; charset=utf-8', '.css': 'text/css', '.js': 'application/javascript', '.woff2': 'font/woff2' };
    await route.fulfill({ body: fs.readFileSync(file), contentType: types[path.extname(file)] || 'application/octet-stream' });
   });
   const page = await context.newPage();
   page.on('pageerror', error => result.errors.push({ engine, message: error.message }));
   for (const width of [320, 768, 1366]) for (const theme of ['light', 'dark']) for (const screen of ['admin', 'pos', 'reports']) {
    await page.setViewportSize({ width, height: 900 });
    await page.goto(`http://127.0.0.1:8110/${screen}.html`);
    await page.selectOption('[data-ui-theme-select]', theme);
    if (width < 1024) {
     assert(!await page.locator('#ui-navigation').isVisible(), 'Mobile navigation initially closed');
     await page.locator('[data-ui-menu-toggle]').click();
     assert(await page.locator('#ui-navigation').isVisible(), 'Mobile navigation opens');
    }
    assert(await page.locator('.ui-header-user').innerText() === 'UI fixture', 'Authenticated name visible');
    const logout = page.locator('.ui-header-logout');
    assert(await logout.getAttribute('method') === 'POST', 'Logout uses POST');
    assert(new URL(await logout.getAttribute('action')).pathname === '/logout', 'Existing logout endpoint');
    assert(await logout.locator('input[name="_token"]').count() === 1, 'CSRF token present');
    assert(await logout.locator('button').isVisible(), 'Logout button visible');
    const account = page.locator('a[href$="/account"]');
    assert(await account.count() === 1, 'Only one account destination');
    assert(await page.locator('#ui-nav-administration a[href$="/account"]').count() === 1, 'Account is inside Administration');
    const groups = page.locator('.ui-nav-group');
    const count = await groups.count();
    assert(count === (screen === 'pos' ? 3 : 5), 'Expected authorized groups');
    for (let i = 0; i < count; i++) {
     const group = groups.nth(i);
     await group.locator('summary').click();
     await page.waitForTimeout(40);
     assert(await page.locator('.ui-nav-group[open]').count() === 1, 'Only one submenu open');
     assert(await group.locator('a').first().isVisible(), 'Submenu destination visible');
     if (await group.locator('#ui-nav-administration').count() === 1 && engine === 'chrome' && screen === 'admin') {
      await page.evaluate(() => window.scrollTo(0, 0));
      await page.waitForTimeout(200);
      assert(await group.getAttribute('open') !== null, 'Submenu stays open');
      await page.screenshot({ path: `${out}/${engine}-${screen}-${width}-${theme}.png`, fullPage: false });
     }
     assert(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1), 'No horizontal overflow');
     await group.locator('a').first().focus();
     await page.keyboard.press('Escape');
     assert(await group.getAttribute('open') === null, 'Escape closes submenu');
     assert(await group.locator('summary').evaluate(node => node === document.activeElement), 'Escape restores focus');
    }
    await groups.first().locator('summary').focus();
    await page.keyboard.press('Enter');
    assert(await groups.first().getAttribute('open') !== null, 'Enter opens submenu');
    await page.keyboard.press('Tab');
    assert(await groups.first().locator('a').first().evaluate(node => node === document.activeElement), 'Tab reaches first destination');
    await page.locator('#ui-main').click();
    assert(await page.locator('.ui-nav-group[open]').count() === 0, 'Outside click closes submenus');
    await groups.first().locator('summary').click();
    if (width < 1024) {
     await page.keyboard.press('Escape');
     await page.keyboard.press('Escape');
     assert(!await page.locator('#ui-navigation').isVisible(), 'Escape closes mobile navigation');
     assert(await page.locator('[data-ui-menu-toggle]').evaluate(node => node === document.activeElement), 'Mobile focus restored');
    }
    result.states.push({ engine, width, theme, screen, groups: count, pass: true });
   }
   await context.close();
  } finally { await browser.close(); }
 }
 assert(result.errors.length === 0, 'No JavaScript errors');
})().catch(error => { result.failure = error.stack; process.exitCode = 1; }).finally(() => { fs.writeFileSync(out + '/browser-results.json', JSON.stringify(result, null, 2)); console.log(JSON.stringify({ states: result.states.length, errors: result.errors, failure: result.failure })); });