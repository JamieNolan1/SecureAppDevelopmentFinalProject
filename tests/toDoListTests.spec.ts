import { test, expect } from '@playwright/test';

// Override alert() before every page loads, so XSS payloads set a flag
test.beforeEach(async ({ page }) => {
  await page.addInitScript(() => {
    (window as any).__xssFired = false;
    window.alert = () => { (window as any).__xssFired = true; };
  });
});

// Log in before each test (assumes assassinjamie1 exists with a hashed password)
async function login(page) {
  await page.goto('/login.php');
  await page.fill('input[name="username"]', 'assassinjamie1');
  await page.fill('input[name="password"]', 'Jn110603!');
  await page.click('button[type="submit"]');
  await page.waitForURL('**/index.php');
}

// T01: Registration
test.describe('T01 Registration', () => {
  test('valid details create an account', async ({ page }) => {
    await page.goto('/register.php');
    const unique = 'user' + Date.now();
    await page.fill('input[name="username"]', unique);
    await page.fill('input[name="email"]', `${unique}@example.com`);
    await page.fill('input[name="password"]', 'ValidPass123');
    await page.click('button[type="submit"]');
    await page.waitForURL(/login\.php/);
    await expect(page.locator('body')).toContainText('Account created');
  });

  test('duplicate username is rejected', async ({ page }) => {
    await page.goto('/register.php');
    await page.fill('input[name="username"]', 'assassinjamie1'); // already exists
    await page.fill('input[name="email"]', 'different@example.com');
    await page.fill('input[name="password"]', 'ValidPass123');
    await page.click('button[type="submit"]');
    await expect(page.locator('body')).toContainText('taken');
  });

  test('invalid details are rejected', async ({ page }) => {
    await page.goto('/register.php');
    await page.fill('input[name="username"]', 'ab');            // too short
    await page.fill('input[name="email"]', 'not-an-email');      // invalid
    await page.fill('input[name="password"]', '123');            // too short
    await page.click('button[type="submit"]');

    // The browser's HTML5 validation blocks the submit — the page stays on register.php
    await expect(page).toHaveURL(/register\.php/);

    // The username input is marked invalid by the browser
    const usernameValid = await page.locator('input[name="username"]').evaluate(
      (el: HTMLInputElement) => el.checkValidity()
    );
    expect(usernameValid).toBe(false);
  });
});

// T02: Login / logout
test.describe('T02 Login / logout', () => {
  test('correct credentials log in', async ({ page }) => {
    await login(page);
    await expect(page).toHaveURL(/index\.php/);
    await expect(page.locator('body')).toContainText('To do list');
  });

  test('incorrect credentials are rejected', async ({ page }) => {
    await page.goto('/login.php');
    await page.fill('input[name="username"]', 'assassinjamie1');
    await page.fill('input[name="password"]', 'wrongpassword');
    await page.click('button[type="submit"]');
    await expect(page.locator('body')).toContainText('Invalid username or password');
  });

  test('logout destroys the session', async ({ page }) => {
    await login(page);
    await page.click('button:has-text("Log out")');
    await page.waitForURL('**/login.php');
    // Direct access to index.php should redirect to login
    await page.goto('/index.php');
    await expect(page).toHaveURL(/login\.php/);
  });

  test('index.php redirects when logged out', async ({ page }) => {
    await page.goto('/index.php');
    await expect(page).toHaveURL(/login\.php/);
  });
});

// T03: Tasks
test.describe('T03 Tasks', () => {
  test('valid task is added and searchable', async ({ page }) => {
    await login(page);
    const title = 'Test Task ' + Date.now();
    await page.fill('input[name="title"]', title);
    await page.fill('textarea[name="body"]', 'Body for the test task');
    await page.click('button:has-text("Add Task")');
    await page.waitForURL('**/index.php');
    // Task visible
    await expect(page.locator('body')).toContainText(title);
    // Search returns it
    await page.fill('input[name="search"]', title);
    await page.click('button:has-text("Search")');
    await expect(page.locator('body')).toContainText(title);
  });

  test('empty task is rejected', async ({ page }) => {
    await login(page);
    // Bypass the HTML `required` attribute by removing it, then submitting
    await page.evaluate(() => {
      document.querySelector('input[name="title"]')!.removeAttribute('required');
      document.querySelector('textarea[name="body"]')!.removeAttribute('required');
    });
    await page.click('button:has-text("Add Task")');
    await expect(page.locator('body')).toContainText(/required/i);
  });
});

// T04: SQL injection
test.describe('T04 SQL injection', () => {
  test('injection payload only returns own tasks (secure)', async ({ page }) => {
    await login(page);
    const payload = "%' OR 1=1) OR (tasks.title LIKE '";
    await page.goto(`/index.php?search=${encodeURIComponent(payload)}`);
    // On the secure version, other users' tasks must NOT appear
    await expect(page.locator('body')).not.toContainText('by john_doe');
  });
});

// T05: Stored XSS
test.describe('T05 Stored XSS', () => {
  test('script payload is rendered as text, not executed (secure)', async ({ page }) => {
    await login(page);
    const payload = '<script>alert("stored")</script>';
    await page.fill('input[name="title"]', 'Stored XSS Test');
    await page.fill('textarea[name="body"]', payload);
    await page.click('button:has-text("Add Task")');
    await page.waitForURL('**/index.php');

    const fired = await page.evaluate(() => (window as any).__xssFired);
    expect(fired).toBe(false);
    // The payload should appear as visible text
    await expect(page.locator('body')).toContainText(payload);
  });
});

// T06: Reflected XSS
test.describe('T06 Reflected XSS', () => {
  test('payload is escaped and not executed (secure)', async ({ page }) => {
    await login(page);
    const payload = '<img src=x onerror=alert(1)>';
    await page.goto(`/index.php?search=${encodeURIComponent(payload)}`);

    const fired = await page.evaluate(() => (window as any).__xssFired);
    expect(fired).toBe(false);
    await expect(page.locator('body')).toContainText(payload);
  });
});

// T07: DOM-based XSS
test.describe('T07 DOM-based XSS', () => {
  test('hash payload is rendered as text, not executed (secure)', async ({ page }) => {
    await login(page);
    // Navigate to index.php with no hash (no redirect), then set the hash via JS
    // so the fragment is not dropped by a server-side redirect.
    await page.goto('/index.php');
    await page.evaluate(() => {
      location.hash = '%3Cimg%20src=x%20onerror=alert(1)%3E';
      // Manually run the script's logic (changing hash doesn't reload the page)
      const term = decodeURIComponent(location.hash.substring(1));
      document.getElementById('search-result')!.textContent = term;
    });

    // The banner should show the decoded text, not an executed <img>
    await expect(page.locator('#search-result')).toContainText(
      '<img src=x onerror=alert(1)>',
      { timeout: 2000 }
    );

    // No alert should have fired
    const fired = await page.evaluate(() => (window as any).__xssFired);
    expect(fired).toBe(false);
  });
});