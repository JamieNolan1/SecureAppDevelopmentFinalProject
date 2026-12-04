# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: toDoListTests.spec.ts >> T04 SQL injection >> injection payload only returns own tasks (secure)
- Location: tests\toDoListTests.spec.ts:122:3

# Error details

```
Error: expect(locator).not.toContainText(expected) failed

Locator: locator('body')
Expected substring: not "by john_doe"
Received string: "

    
        Logged in as assassinjamie1 |
        
            Log out
        
    
    To do list

    Tasks

    
    
        Task title
        
        
         

        Your to-do task
        
        
         

        Add Task to List
    

    
        Search task list 
        
        Search
    

    
            Search results for: %' OR 1=1) OR (tasks.title LIKE '
        Task List

    
    
   

    
            
        
            
                Test Task 1796418236056
                by assassinjamie1
                                Body for the test task
                2026-12-04 21:03:56
            
        
    
        
        
            
                this assignment
                by assassinjamie1
                                i should finish this assignment
                2026-12-01 20:11:58
            
        
    
        
        
            
                Buy groceries
                by john_doe
                                Milk, Bread, Eggs
                2026-12-01 16:53:21
            
        
    
        
        
            
                Finish project
                by john_doe
                                Complete the final report for the project
                2026-12-01 16:53:21
            
        
    
    
"
Timeout: 5000ms

Call log:
  - Expect "not toContainText" locator('body') with timeout 5000ms
  - waiting for locator('body')
    14 × locator resolved to <body>…</body>
       - unexpected value "

    
        Logged in as assassinjamie1 |
        
            Log out
        
    
    To do list

    Tasks

    
    
        Task title
        
        
         

        Your to-do task
        
        
         

        Add Task to List
    

    
        Search task list 
        
        Search
    

    
            Search results for: %' OR 1=1) OR (tasks.title LIKE '
        Task List

    
    
   

    
            
        
            
                Test Task 1796418236056
                by assassinjamie1
                                Body for the test task
                2026-12-04 21:03:56
            
        
    
        
        
            
                this assignment
                by assassinjamie1
                                i should finish this assignment
                2026-12-01 20:11:58
            
        
    
        
        
            
                Buy groceries
                by john_doe
                                Milk, Bread, Eggs
                2026-12-01 16:53:21
            
        
    
        
        
            
                Finish project
                by john_doe
                                Complete the final report for the project
                2026-12-01 16:53:21
            
        
    
    
"

```

```yaml
- paragraph: Logged in as assassinjamie1 |
- button "Log out"
- paragraph
- heading "To do list" [level=1]
- heading "Tasks" [level=2]
- text: Task title
- textbox "Task title"
- text: Your to-do task
- textbox "Your to-do task"
- button "Add Task to List"
- text: Search task list
- textbox "Search task list"
- button "Search"
- paragraph: "Search results for: %' OR 1=1) OR (tasks.title LIKE '"
- heading "Task List" [level=3]
- list:
  - listitem:
    - heading "Test Task 1796418236056" [level=4]
    - paragraph: by assassinjamie1
    - paragraph: Body for the test task
    - paragraph: 2026-12-04 21:03:56
- list:
  - listitem:
    - heading "this assignment" [level=4]
    - paragraph: by assassinjamie1
    - paragraph: i should finish this assignment
    - paragraph: 2026-12-01 20:11:58
- list:
  - listitem:
    - heading "Buy groceries" [level=4]
    - paragraph: by john_doe
    - paragraph: Milk, Bread, Eggs
    - paragraph: 2026-12-01 16:53:21
- list:
  - listitem:
    - heading "Finish project" [level=4]
    - paragraph: by john_doe
    - paragraph: Complete the final report for the project
    - paragraph: 2026-12-01 16:53:21
```

# Test source

```ts
  27  |     await page.fill('input[name="password"]', 'ValidPass123');
  28  |     await page.click('button[type="submit"]');
  29  |     await page.waitForURL(/login\.php/);
  30  |     await expect(page.locator('body')).toContainText('Account created');
  31  |   });
  32  | 
  33  |   test('duplicate username is rejected', async ({ page }) => {
  34  |     await page.goto('/register.php');
  35  |     await page.fill('input[name="username"]', 'assassinjamie1'); // already exists
  36  |     await page.fill('input[name="email"]', 'different@example.com');
  37  |     await page.fill('input[name="password"]', 'ValidPass123');
  38  |     await page.click('button[type="submit"]');
  39  |     await expect(page.locator('body')).toContainText('taken');
  40  |   });
  41  | 
  42  |   test('invalid details are rejected', async ({ page }) => {
  43  |     await page.goto('/register.php');
  44  |     await page.fill('input[name="username"]', 'ab');            // too short
  45  |     await page.fill('input[name="email"]', 'not-an-email');      // invalid
  46  |     await page.fill('input[name="password"]', '123');            // too short
  47  |     await page.click('button[type="submit"]');
  48  | 
  49  |     // The browser's HTML5 validation blocks the submit — the page stays on register.php
  50  |     await expect(page).toHaveURL(/register\.php/);
  51  | 
  52  |     // The username input is marked invalid by the browser
  53  |     const usernameValid = await page.locator('input[name="username"]').evaluate(
  54  |       (el: HTMLInputElement) => el.checkValidity()
  55  |     );
  56  |     expect(usernameValid).toBe(false);
  57  |   });
  58  | });
  59  | 
  60  | // T02: Login / logout
  61  | test.describe('T02 Login / logout', () => {
  62  |   test('correct credentials log in', async ({ page }) => {
  63  |     await login(page);
  64  |     await expect(page).toHaveURL(/index\.php/);
  65  |     await expect(page.locator('body')).toContainText('To do list');
  66  |   });
  67  | 
  68  |   test('incorrect credentials are rejected', async ({ page }) => {
  69  |     await page.goto('/login.php');
  70  |     await page.fill('input[name="username"]', 'assassinjamie1');
  71  |     await page.fill('input[name="password"]', 'wrongpassword');
  72  |     await page.click('button[type="submit"]');
  73  |     await expect(page.locator('body')).toContainText('Invalid username or password');
  74  |   });
  75  | 
  76  |   test('logout destroys the session', async ({ page }) => {
  77  |     await login(page);
  78  |     await page.click('button:has-text("Log out")');
  79  |     await page.waitForURL('**/login.php');
  80  |     // Direct access to index.php should redirect to login
  81  |     await page.goto('/index.php');
  82  |     await expect(page).toHaveURL(/login\.php/);
  83  |   });
  84  | 
  85  |   test('index.php redirects when logged out', async ({ page }) => {
  86  |     await page.goto('/index.php');
  87  |     await expect(page).toHaveURL(/login\.php/);
  88  |   });
  89  | });
  90  | 
  91  | // T03: Tasks
  92  | test.describe('T03 Tasks', () => {
  93  |   test('valid task is added and searchable', async ({ page }) => {
  94  |     await login(page);
  95  |     const title = 'Test Task ' + Date.now();
  96  |     await page.fill('input[name="title"]', title);
  97  |     await page.fill('textarea[name="body"]', 'Body for the test task');
  98  |     await page.click('button:has-text("Add Task")');
  99  |     await page.waitForURL('**/index.php');
  100 |     // Task visible
  101 |     await expect(page.locator('body')).toContainText(title);
  102 |     // Search returns it
  103 |     await page.fill('input[name="search"]', title);
  104 |     await page.click('button:has-text("Search")');
  105 |     await expect(page.locator('body')).toContainText(title);
  106 |   });
  107 | 
  108 |   test('empty task is rejected', async ({ page }) => {
  109 |     await login(page);
  110 |     // Bypass the HTML `required` attribute by removing it, then submitting
  111 |     await page.evaluate(() => {
  112 |       document.querySelector('input[name="title"]')!.removeAttribute('required');
  113 |       document.querySelector('textarea[name="body"]')!.removeAttribute('required');
  114 |     });
  115 |     await page.click('button:has-text("Add Task")');
  116 |     await expect(page.locator('body')).toContainText(/required/i);
  117 |   });
  118 | });
  119 | 
  120 | // T04: SQL injection
  121 | test.describe('T04 SQL injection', () => {
  122 |   test('injection payload only returns own tasks (secure)', async ({ page }) => {
  123 |     await login(page);
  124 |     const payload = "%' OR 1=1) OR (tasks.title LIKE '";
  125 |     await page.goto(`/index.php?search=${encodeURIComponent(payload)}`);
  126 |     // On the secure version, other users' tasks must NOT appear
> 127 |     await expect(page.locator('body')).not.toContainText('by john_doe');
      |                                            ^ Error: expect(locator).not.toContainText(expected) failed
  128 |   });
  129 | });
  130 | 
  131 | // T05: Stored XSS
  132 | test.describe('T05 Stored XSS', () => {
  133 |   test('script payload is rendered as text, not executed (secure)', async ({ page }) => {
  134 |     await login(page);
  135 |     const payload = '<script>alert("stored")</script>';
  136 |     await page.fill('input[name="title"]', 'Stored XSS Test');
  137 |     await page.fill('textarea[name="body"]', payload);
  138 |     await page.click('button:has-text("Add Task")');
  139 |     await page.waitForURL('**/index.php');
  140 | 
  141 |     const fired = await page.evaluate(() => (window as any).__xssFired);
  142 |     expect(fired).toBe(false);
  143 |     // The payload should appear as visible text
  144 |     await expect(page.locator('body')).toContainText(payload);
  145 |   });
  146 | });
  147 | 
  148 | // T06: Reflected XSS
  149 | test.describe('T06 Reflected XSS', () => {
  150 |   test('payload is escaped and not executed (secure)', async ({ page }) => {
  151 |     await login(page);
  152 |     const payload = '<img src=x onerror=alert(1)>';
  153 |     await page.goto(`/index.php?search=${encodeURIComponent(payload)}`);
  154 | 
  155 |     const fired = await page.evaluate(() => (window as any).__xssFired);
  156 |     expect(fired).toBe(false);
  157 |     await expect(page.locator('body')).toContainText(payload);
  158 |   });
  159 | });
  160 | 
  161 | // T07: DOM-based XSS
  162 | test.describe('T07 DOM-based XSS', () => {
  163 |   test('hash payload is rendered as text, not executed (secure)', async ({ page }) => {
  164 |     await login(page);
  165 |     // Navigate to index.php with no hash (no redirect), then set the hash via JS
  166 |     // so the fragment is not dropped by a server-side redirect.
  167 |     await page.goto('/index.php');
  168 |     await page.evaluate(() => {
  169 |       location.hash = '%3Cimg%20src=x%20onerror=alert(1)%3E';
  170 |       // Manually run the script's logic (changing hash doesn't reload the page)
  171 |       const term = decodeURIComponent(location.hash.substring(1));
  172 |       document.getElementById('search-result')!.textContent = term;
  173 |     });
  174 | 
  175 |     // The banner should show the decoded text, not an executed <img>
  176 |     await expect(page.locator('#search-result')).toContainText(
  177 |       '<img src=x onerror=alert(1)>',
  178 |       { timeout: 2000 }
  179 |     );
  180 | 
  181 |     // No alert should have fired
  182 |     const fired = await page.evaluate(() => (window as any).__xssFired);
  183 |     expect(fired).toBe(false);
  184 |   });
  185 | });
```