from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 10)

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
    category = wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//div[contains(@x-data, 'data.category_id')]//button"
    )))
    category.click()

    wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//div[contains(@x-data, 'data.category_id')]//*[@role='option' and .//span[normalize-space()='Issue']]"
    ))).click()

    # 4. Memilih Priority: Medium
    priority = wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//div[contains(@x-data, 'data.priority_id')]//button"
    )))
    priority.click()

    wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//div[contains(@x-data, 'data.priority_id')]//*[@role='option' and .//span[normalize-space()='Medium']]"
    ))).click()

    # 5. Mengisi Subject
    subject = wait.until(EC.visibility_of_element_located((
        By.ID,
        "form.general-details::data::section.subject"
    )))
    subject.send_keys("Pengujian Selenium TC-CL-BB-03")

    # 6. Mengisi Description
    description = wait.until(EC.visibility_of_element_located((
        By.CSS_SELECTOR,
        "div[contenteditable='true']"
    )))
    description.send_keys(
        "Pengujian otomatis pengisian Form Ticket menggunakan Selenium."
    )

    # 7. Memeriksa hasil pengisian
    category_value = driver.find_element(
        By.XPATH,
        "//div[contains(@x-data, 'data.category_id')]//button"
    ).text

    priority_value = driver.find_element(
        By.XPATH,
        "//div[contains(@x-data, 'data.priority_id')]//button"
    ).text

    subject_value = subject.get_attribute("value")
    description_value = description.text

    if (
        "Issue" in category_value
        and "Medium" in priority_value
        and subject_value == "Pengujian Selenium TC-CL-BB-03"
        and description_value == "Pengujian otomatis pengisian Form Ticket menggunakan Selenium."
    ):
        print("TC-CL-BB-03: PASS")
        print("Seluruh field berhasil diisi.")
    else:
        print("TC-CL-BB-03: FAIL")
        print("Ada field yang belum terisi sesuai data pengujian.")

except Exception as e:
    print("TC-CL-BB-03: FAIL")
    print("Keterangan:", e)

finally:
    driver.quit()
