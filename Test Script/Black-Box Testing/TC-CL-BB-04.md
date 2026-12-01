
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 15)

try:
    # 1. Login sebagai Client
    driver.get("http://127.0.0.1:8000/portal/login")

    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("psasri19@gmail.com")

    driver.find_element(
        By.ID, "form.password"
    ).send_keys("Continuum1@")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    wait.until(EC.url_changes(
        "http://127.0.0.1:8000/portal/login"
    ))

    # 2. Membuka Form Ticket
    driver.get("http://127.0.0.1:8000/portal/tickets/create")

    # 3. Memilih Category: Issue
    driver.find_element(
        By.XPATH,
        "//div[contains(@x-data, 'data.category_id')]//button"
    ).click()

    wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//div[contains(@x-data, 'data.category_id')]//*[@role='option' and .//span[normalize-space()='Issue']]"
    ))).click()

    # 4. Memilih Priority: Medium
    driver.find_element(
        By.XPATH,
        "//div[contains(@x-data, 'data.priority_id')]//button"
    ).click()

    wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//div[contains(@x-data, 'data.priority_id')]//*[@role='option' and .//span[normalize-space()='Medium']]"
    ))).click()

    # 5. Mengisi Subject
    driver.find_element(
        By.ID,
        "form.general-details::data::section.subject"
    ).send_keys("Pengujian Selenium TC-CL-BB-04")

    # 6. Mengisi Description
    driver.find_element(
        By.CSS_SELECTOR,
        "div[contenteditable='true']"
    ).send_keys(
        "Pengujian otomatis submit Ticket menggunakan Selenium."
    )

    # 7. Klik tombol Create
    driver.find_element(
        By.XPATH,
        "//button[@type='submit' and .//span[normalize-space()='Create']]"
    ).click()

    # 8. Memastikan diarahkan ke halaman View Ticket
    wait.until(EC.url_changes(
        "http://127.0.0.1:8000/portal/tickets/create"
    ))

    if "/portal/tickets/create" not in driver.current_url:
        print("TC-CL-BB-04: PASS")
        print("Ticket berhasil disimpan.")
        print("URL setelah submit:", driver.current_url)
    else:
        print("TC-CL-BB-04: FAIL")

except Exception as e:
    print("TC-CL-BB-04: FAIL")
    print("Keterangan:", e)

finally:
    driver.quit()
