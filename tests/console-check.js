const puppeteer = require('puppeteer');

const pages = [
  'http://localhost/Golden%20Technology%20Corporate/',
  'http://localhost/Golden%20Technology%20Corporate/index.php',
  'http://localhost/Golden%20Technology%20Corporate/about.php',
  'http://localhost/Golden%20Technology%20Corporate/contact.php',
  'http://localhost/Golden%20Technology%20Corporate/login.php',
  'http://localhost/Golden%20Technology%20Corporate/register.php',
  'http://localhost/Golden%20Technology%20Corporate/blog/index.php',
  'http://localhost/Golden%20Technology%20Corporate/golden-technology/index.php',
  'http://localhost/Golden%20Technology%20Corporate/golden-academy/index.php',
  'http://localhost/Golden%20Technology%20Corporate/golden-webtv/index.php',
  'http://localhost/Golden%20Technology%20Corporate/admin/dashboard.php',
];

(async () => {
  const browser = await puppeteer.launch({ headless: 'new' });
  const results = [];

  for (const url of pages) {
    try {
      const page = await browser.newPage();
      let consoleMessages = [];
      let errors = [];

      page.on('console', (msg) => {
        if (msg.type() === 'error' || msg.type() === 'warning') {
          consoleMessages.push(`[${msg.type().toUpperCase()}] ${msg.text()}`);
        }
      });

      page.on('pageerror', (err) => {
        errors.push(err.message);
      });

      const response = await page.goto(url, { waitUntil: 'networkidle2' });
      const statusCode = response.status();

      results.push({
        url,
        status: statusCode,
        consoleMessages,
        errors,
        ok: statusCode === 200 && errors.length === 0,
      });

      await page.close();
    } catch (err) {
      results.push({
        url,
        status: 'ERROR',
        error: err.message,
        ok: false,
      });
    }
  }

  await browser.close();

  console.log('\n=== CONSOLE & ERROR CHECK ===\n');
  let passCount = 0;
  for (const result of results) {
    const status = result.ok ? '✅' : '❌';
    console.log(`${status} ${result.url}`);
    if (result.status !== 'ERROR') {
      console.log(`   Status: ${result.status}`);
    }
    if (result.errors && result.errors.length > 0) {
      console.log(`   JS Errors: ${result.errors.join(', ')}`);
    }
    if (result.consoleMessages && result.consoleMessages.length > 0) {
      console.log(`   Console: ${result.consoleMessages.join(', ')}`);
    }
    if (result.error) {
      console.log(`   Error: ${result.error}`);
    }
    if (result.ok) passCount++;
    console.log();
  }

  console.log(`\nSummary: ${passCount}/${results.length} pages OK\n`);
  process.exit(passCount === results.length ? 0 : 1);
})();
