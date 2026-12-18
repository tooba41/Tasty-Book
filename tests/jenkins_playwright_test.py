from playwright.sync_api import sync_playwright

with sync_playwright() as p:
    browser = p.chromium.launch(
        headless=True,
        executable_path="/usr/bin/google-chrome",
        args=["--no-sandbox"]
    )

    page = browser.new_page()
    page.goto("http://localhost:8081")

    print("Page title:", page.title())

    assert page.locator("body").inner_text().strip()

    print("SUCCESS: Tasty Book Playwright test passed!")

    browser.close()
