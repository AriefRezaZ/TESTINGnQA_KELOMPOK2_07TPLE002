
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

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

    # 2. Buka halaman Tickets
    tahap = "Membuka halaman Tickets"

    wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//a[.//span[normalize-space()='Tickets'] or normalize-space()='Tickets']"
    ))).click()

    # 3. Cari Ticket ID26-000041
    tahap = "Mencari Ticket ID26-000041"

    row = wait.until(EC.presence_of_element_located((
        By.XPATH,
        "//tr[.//*[normalize-space()='ID26-000041']]"
    )))

    # 4. Periksa informasi Ticket
    tahap = "Memeriksa informasi Ticket"

    row_text = row.text

    if "ID26-000041" not in row_text:
        raise Exception("Ticket tidak ditemukan")

    if "Open" in row_text:
        print("TC-CL-BB-06: PASS")
        print("Client berhasil melihat Ticket berstatus Open.")
    else:
        print("TC-CL-BB-06: FAIL")
        print("Status Ticket:", row_text)

except Exception as e:
    print("TC-CL-BB-06: ERROR")
    print("Tahap terakhir:", tahap)
    print("Penyebab:", str(e).splitlines()[0])

finally:
    driver.quit()
