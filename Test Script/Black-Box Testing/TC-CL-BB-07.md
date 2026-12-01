
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
driver.maximize_window()
wait = WebDriverWait(driver, 20)

try:
    driver.get("http://127.0.0.1:8000/portal/login")

    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("psasri19@gmail.com")

    driver.find_element(By.ID, "form.password").send_keys("Continuum1@")
    driver.find_element(By.CSS_SELECTOR, "button[type='submit']").click()

    wait.until(EC.url_contains("/portal"))

    # Buka halaman Ratings
    wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//a[.//span[normalize-space()='Ratings'] or normalize-space()='Ratings']"
    ))).click()

    # Cari Ticket ID26-000040
    row = wait.until(EC.presence_of_element_located((
        By.XPATH,
        "//tr[.//*[normalize-space()='ID26-000040']]"
    )))

    # Klik Ratings
    button = row.find_element(
        By.CSS_SELECTOR,
        "button[wire\\:click*=\"mountAction('ratings'\"]"
    )
    button.click()

    # Pastikan form Ticket Ratings muncul
    wait.until(EC.visibility_of_element_located((
        By.XPATH,
        "//*[normalize-space()='Ticket Ratings']"
    )))

    # Pastikan field Rating Description muncul
    wait.until(EC.visibility_of_element_located((
        By.XPATH,
        "//textarea"
    )))

    print("TC-CL-BB-07: PASS")
    print("Form Rating dan Feedback berhasil dibuka.")

except Exception as e:
    print("TC-CL-BB-07: FAIL")
    print("Form Rating tidak berhasil dibuka.")

finally:
    driver.quit()
