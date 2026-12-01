
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 10)

try:
    driver.get("http://127.0.0.1:8000/portal/login")

    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("manager@continuum.com")

    driver.find_element(
        By.ID, "form.password"
    ).send_keys("Continum1@")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    # Memastikan sistem tetap berada di halaman Login
    wait.until(EC.url_to_be(
        "http://127.0.0.1:8000/portal/login"
    ))

    print("TC-MNG-BB-02: PASS")
    print("Sistem berhasil menolak login dengan kredensial tidak valid.")
    print("URL setelah login:", driver.current_url)

except Exception as e:
    print("TC-MNG-BB-02: FAIL")
    print("Keterangan:", e)

finally:
    driver.quit()
