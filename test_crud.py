from playwright.sync_api import sync_playwright

def test_crud():
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True)
        page = browser.new_page()

        # 1. Read (Dashboard load)
        page.goto("http://localhost:8000/index.php")
        assert "Pharmacy Dashboard" in page.title()

        # 2. Create
        page.get_by_role("link", name="Add Medicine").click()
        page.fill("input[name='item_id']", "TEST-001")
        page.fill("input[name='name']", "Test Medicine")
        page.fill("input[name='category']", "Test Category")
        page.fill("input[name='stockLevel']", "100")
        page.fill("input[name='price']", "9.99")
        page.fill("input[name='expirationDate']", "2026-12-31")
        page.get_by_role("button", name="Save Medicine").click()

        # Verify Create
        assert page.get_by_text("Test Medicine").is_visible()

        # 3. Update
        page.locator("tr:has-text('Test Medicine')").get_by_role("link", name="Edit").click()
        page.fill("input[name='name']", "Updated Test Medicine")
        page.get_by_role("button", name="Update Medicine").click()

        # Verify Update
        assert page.get_by_text("Updated Test Medicine").is_visible()

        # 4. Delete
        # We need to handle the confirm dialog for delete
        page.once("dialog", lambda dialog: dialog.accept())
        page.locator("tr:has-text('Updated Test Medicine')").get_by_role("button", name="Delete").click()

        # Wait a moment for redirect and verify it's gone
        page.wait_for_timeout(1000)
        assert not page.get_by_text("Updated Test Medicine").is_visible()

        print("CRUD Test Passed!")
        browser.close()

if __name__ == "__main__":
    test_crud()
