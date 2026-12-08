from selenium import webdriver
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.common.by import By

options = Options()
options.binary_location = "/usr/bin/google-chrome"
options.add_argument("--headless=new")
options.add_argument("--no-sandbox")
options.add_argument("--disable-dev-shm-usage")
options.add_argument("--disable-gpu")

driver = webdriver.Chrome(options=options)

try:
    driver.get("http://localhost:8081")
    print("Page title:", driver.title)

    assert driver.find_element(By.TAG_NAME, "body").text.strip()

    print("SUCCESS: Tasty Book Selenium test passed!")
finally:
    driver.quit()
