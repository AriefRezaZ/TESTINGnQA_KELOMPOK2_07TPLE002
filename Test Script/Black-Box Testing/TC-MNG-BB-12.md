from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 15)

view_url = "http://127.0.0.1:8000/admin/tickets/941b2399-072c-410b-ab95-c23f8ccc8ff3"

try:
    # 1. Login sebagai Manager
    driver.get("http://127.0.0.1:8000/portal/login")

    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("manager@continuum.co.id")

    driver.find_element(
        By.ID, "form.password"
    ).send_keys("Continuum1@")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    wait.until(EC.url_to_be("http://127.0.0.1:8000/admin"))

    # 2. Buka halaman View Ticket
    driver.get(view_url)

    wait.until(EC.visibility_of_element_located(
        (By.TAG_NAME, "body")
    ))

    # 3. Periksa informasi yang ditampilkan
    page_text = driver.find_element(
        By.TAG_NAME, "body"
    ).text.lower()

    checks = {
        "Status Ticket": "status" in page_text,
        "Staff": "staff" in page_text,
        "Date Started": "date started" in page_text,
        "Target Closing Date": "target closing date" in page_text,
        "Mandays": "mandays" in page_text
    }

    if all(checks.values()):
        print("TC-MNG-BB-12: PASS")
        print("Sistem menampilkan informasi status Ticket, Staff, dan SLA.")
    else:
        print("TC-MNG-BB-12: FAIL")
        print("Sistem belum menampilkan seluruh informasi yang diharapkan.")

finally:
    driver.quit()