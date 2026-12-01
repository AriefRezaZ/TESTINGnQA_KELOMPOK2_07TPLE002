
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 15)

try:
    # Login sebagai Manager
    driver.get("http://127.0.0.1:8000/portal/login")

    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("manager@continuum.co.id")

    driver.find_element(By.ID, "form.password").send_keys("Continuum1@")
    driver.find_element(By.CSS_SELECTOR, "button[type='submit']").click()

    wait.until(EC.url_to_be("http://127.0.0.1:8000/admin"))

    # Buka halaman Edit Ticket
    driver.get(
        "http://127.0.0.1:8000/admin/tickets/734b2e99-366c-44b8-8d28-e58e8801c452/edit"
    )

    wait.until(EC.url_contains("/admin/tickets/"))
    wait.until(EC.visibility_of_element_located(
        (By.TAG_NAME, "body")
    ))

    # Ambil teks halaman
    page_text = driver.find_element(By.TAG_NAME, "body").text.lower()

    # Periksa form penugasan Staff
    staff_found = (
        "persons in charge" in page_text
        and "staff" in page_text
    )

    # Periksa form pengaturan timeline
    timeline_found = (
        "target closing date" in page_text
        and "mandays" in page_text
    )

    # Hasil pengujian
    if staff_found and timeline_found:
        print("TC-MNG-BB-07: PASS")
        print("Halaman Edit Ticket berhasil ditampilkan.")
        print("Form penugasan Staff ditemukan.")
        print("Form pengaturan timeline ditemukan.")

    else:
        print("TC-MNG-BB-07: FAIL")
        print("Form Staff ditemukan:", staff_found)
        print("Form Timeline ditemukan:", timeline_found)

except Exception as e:
    print("TC-MNG-BB-07: FAIL")
    print("Jenis error:", type(e).__name__)
    print("Keterangan:", e)

finally:
    driver.quit()
