from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 15)

try:
    # 1. Login sebagai Staff
    driver.get("http://127.0.0.1:8000/portal/login")

    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("staff@continuum.co.id")

    driver.find_element(
        By.ID, "form.password"
    ).send_keys("Continuum1@")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    wait.until(EC.url_to_be("http://127.0.0.1:8000/admin"))

    # 2. Buka Ticket Board
    driver.get("http://127.0.0.1:8000/admin/ticket-board")

    wait.until(EC.visibility_of_element_located(
        (By.TAG_NAME, "body")
    ))

    # 3. Periksa daftar Ticket dan informasinya
    page_text = driver.find_element(
        By.TAG_NAME, "body"
    ).text.lower()

    checks = {
        "Daftar Ticket": "open" in page_text and "ongoing" in page_text,
        "Subject Ticket": "pengujian selenium" in page_text,
        "Priority": "high" in page_text or "medium" in page_text or "low" in page_text,
        "Tanggal Ticket": "nov" in page_text or "jun" in page_text,
        "Informasi Staff": "staff" in page_text
    }

    if all(checks.values()):
        print("TC-ST-BB-04: PASS")
        print("Sistem menampilkan daftar permohonan Ticket beserta informasi detailnya.")
    else:
        print("TC-ST-BB-04: FAIL")
        print("Sistem belum menampilkan seluruh informasi yang diharapkan.")

finally:
    driver.quit()