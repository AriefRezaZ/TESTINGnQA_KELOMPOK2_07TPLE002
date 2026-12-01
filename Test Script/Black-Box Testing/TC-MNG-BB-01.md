
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 15)

try:
    # Membuka halaman Login
    driver.get("http://127.0.0.1:8000/portal/login")

    # Mengisi Email Manager
    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("manager@continuum.co.id")

    # Mengisi Password Manager
    driver.find_element(
        By.ID, "form.password"
    ).send_keys("Continuum1@")

    # Klik Login
    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    # Menunggu sampai keluar dari halaman Login
    wait.until(EC.url_changes(
        "http://127.0.0.1:8000/portal/login"
    ))

    print("TC-MNG-BB-01: PASS")
    print("Manager berhasil login.")
    print("URL setelah login:", driver.current_url)

except Exception as e:
    print("TC-MNG-BB-01: FAIL")
    print("Keterangan:", e)
    print("URL saat pengujian:", driver.current_url)

finally:
    driver.quit()
