from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

# Membuka Chrome
driver = webdriver.Chrome()
wait = WebDriverWait(driver, 10)

try:
    # Membuka halaman Login Client
    driver.get("http://127.0.0.1:8000/portal/login")

    # Mengisi Email dan Password
    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("psasri19@gmail.com")

    driver.find_element(By.ID, "form.password").send_keys(
        "Continuum1@"
    )

    # Klik tombol Login
    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    # Memeriksa apakah berhasil masuk ke Portal Client
    wait.until(EC.url_changes(
        "http://127.0.0.1:8000/portal/login"
    ))

    print("TC-CL-BB-01: PASS")
    print("Client berhasil login.")
    print("URL setelah login:", driver.current_url)

except Exception as e:
    print("TC-CL-BB-01: FAIL")
    print("Keterangan:", e)

finally:
    driver.quit()
