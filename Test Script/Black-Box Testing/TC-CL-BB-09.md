
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import time

driver = webdriver.Chrome()
driver.maximize_window()
wait = WebDriverWait(driver, 20)

tahap = "Login Client"

try:
    # 1. Login Client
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

    wait.until(EC.url_contains("/portal"))

    # 2. Buka halaman Ratings
    tahap = "Membuka halaman Ratings"

    wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//a[.//span[normalize-space()='Ratings'] or normalize-space()='Ratings']"
    ))).click()

    # 3. Cari Ticket ID26-000033
    tahap = "Mencari Ticket ID26-000033"

    row = wait.until(EC.presence_of_element_located((
        By.XPATH,
        "//tr[.//*[normalize-space()='ID26-000033']]"
    )))

    # 4. Buka form Rating
    tahap = "Membuka form Rating"

    button_rating = row.find_element(
        By.CSS_SELECTOR,
        "button[wire\\:click*=\"mountAction('ratings'\"]"
    )

    driver.execute_script(
        "arguments[0].click();",
        button_rating
    )

    time.sleep(2)

    # 5. Pilih modal yang terlihat
    tahap = "Mencari modal Rating"

    visible_modals = [
        element for element in driver.find_elements(
            By.CSS_SELECTOR, ".fi-modal"
        )
        if element.is_displayed()
    ]

    if not visible_modals:
        raise Exception("Modal Rating tidak ditemukan")

    modal = visible_modals[-1]

    # 6. Pastikan Description kosong
    tahap = "Memeriksa Description kosong"

    feedback = modal.find_element(
        By.ID,
        "mountedActionSchema0.rate_desc"
    )

    feedback.clear()

    if feedback.get_attribute("value").strip():
        raise Exception("Description tidak kosong")

    # 7. Klik Submit tanpa mengisi Description
    tahap = "Menguji validasi Description"

    submit_button = modal.find_element(
        By.XPATH,
        ".//button[@type='submit' and normalize-space()='Submit']"
    )

    driver.execute_script(
        "arguments[0].click();",
        submit_button
    )

    time.sleep(2)

    # 8. Periksa validasi
    tahap = "Memeriksa penolakan penyimpanan"

    modal_still_open = modal.is_displayed()

    description_invalid = driver.execute_script(
        "return arguments[0].validity.valid === false;",
        feedback
    )

    if modal_still_open and description_invalid:
        print("TC-CL-BB-09: PASS")
        print("Sistem menolak Description kosong.")
        print("Form Rating tetap terbuka.")
    else:
        print("TC-CL-BB-09: FAIL")
        print("Modal tetap terbuka:", modal_still_open)
        print("Description invalid:", description_invalid)

except Exception as e:
    print("TC-CL-BB-09: ERROR")
    print("Tahap terakhir:", tahap)
    print("Penyebab:", str(e).splitlines()[0])

finally:
    driver.quit()
