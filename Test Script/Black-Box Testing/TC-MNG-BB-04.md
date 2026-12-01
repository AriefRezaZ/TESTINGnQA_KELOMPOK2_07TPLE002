
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 15)

try:
    # Membuka halaman Login
    driver.get("http://127.0.0.1:8000/portal/login")

    # Login Manager
    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("manager@continuum.co.id")

    driver.find_element(
        By.ID, "form.password"
    ).send_keys("Continuum1@")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    # Menunggu Dashboard terbuka
    wait.until(EC.url_to_be(
        "http://127.0.0.1:8000/admin"
    ))

    # Membuka Ticket Board
    driver.get(
        "http://127.0.0.1:8000/admin/ticket-board"
    )

    # Memastikan halaman Ticket Board terbuka
    wait.until(EC.url_to_be(
        "http://127.0.0.1:8000/admin/ticket-board"
    ))

    wait.until(EC.visibility_of_element_located(
        (By.TAG_NAME, "body")
    ))

    page_text = driver.find_element(
        By.TAG_NAME, "body"
    ).text

    if "Ticket Board" in page_text:
        print("TC-MNG-BB-04: PASS")
        print("Ticket Board berhasil ditampilkan.")
        print("URL:", driver.current_url)
    else:
        print("TC-MNG-BB-04: FAIL")
        print("Ticket Board tidak ditemukan.")

except Exception as e:
    print("TC-MNG-BB-04: FAIL")
    print("Jenis error:", type(e).__name__)
    print("Keterangan:", e)

finally:
    driver.quit()
