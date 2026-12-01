from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 15)

try:
    # 1. Login sebagai Manager
    driver.get("http://127.0.0.1:8000/portal/login")

    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("manager@continuum.co.id")

    driver.find_element(
        By.ID, "form.password"
    ).send_keys("Continuum1@")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    wait.until(EC.url_to_be("http://127.0.0.1:8000/admin"))

    # 2. Buka menu profil
    profile_button = wait.until(EC.element_to_be_clickable(
        (By.CSS_SELECTOR, "button.fi-user-menu-trigger")
    ))
    profile_button.click()

    # 3. Klik Sign out
    sign_out = wait.until(EC.element_to_be_clickable(
        (By.XPATH, "//span[normalize-space()='Sign out']")
    ))
    sign_out.click()

    # 4. Tunggu proses navigasi selesai
    wait.until(lambda d: d.execute_script(
        "return document.readyState"
    ) == "complete")

    # 5. Periksa hasil logout
    current_url = driver.current_url

    login_form = driver.find_elements(
        By.ID, "form.email"
    )

    if login_form:
        print("TC-MNG-BB-13: PASS")
        print("Sistem berhasil mengakhiri sesi Manager dan menampilkan halaman Login.")
    else:
        print("TC-MNG-BB-13: FAIL")
        print("Sistem belum menampilkan halaman Login.")

    print("URL setelah logout:", current_url)

finally:
    driver.quit()