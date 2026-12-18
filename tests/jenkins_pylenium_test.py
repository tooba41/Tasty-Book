def test_tastybook_homepage(py):
    py.visit("http://localhost:8081")

    print("Page title:", py.title())

    assert "TastyBook" in py.title()

    print("SUCCESS: Tasty Book Pylenium test passed!")
