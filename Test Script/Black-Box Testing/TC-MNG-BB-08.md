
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

    driver.find_element(By.ID, "form.password").send_keys("Continuum1@")
    driver.find_element(By.CSS_SELECTOR, "button[type='submit']").click()

    wait.until(EC.url_to_be("http://127.0.0.1:8000/admin"))

    # 2. Buka halaman Edit Ticket
    driver.get(
        "http://127.0.0.1:8000/admin/tickets/734b2e99-366c-44b8-8d28-e58e8801c452/edit"
    )

    # 3. Tunggu Staff tampil
    wait.until(EC.visibility_of_element_located((
        By.CSS_SELECTOR, ".fi-badge[data-value='4']"
    )))

    # 4. Hapus pilihan Staff sebelumnya
    remove_staff = driver.find_element(
        By.CSS_SELECTOR,
        ".fi-badge[data-value='4'] button[aria-label='Remove Staff']"
    )
    remove_staff.click()

    # 5. Buka dropdown Persons in Charge
    containers = driver.find_elements(
        By.CSS_SELECTOR, ".fi-select-input-value-ctn"
    )
    containers[4].click()

    # 6. Pilih Staff
    staff_option = wait.until(EC.element_to_be_clickable((
        By.CSS_SELECTOR,
        ".fi-dropdown-panel [role='option'][data-value='4']"
    )))
    staff_option.click()

    # 7. Verifikasi pilihan Staff
    selected_staff = wait.until(EC.visibility_of_element_located((
        By.CSS_SELECTOR,
        ".fi-badge[data-value='4'] .fi-badge-label"
    ))).text

    if selected_staff == "Staff":
        print("TC-MNG-BB-08: PASS")
        print("Manager berhasil memilih Staff sebagai penanggung jawab Ticket.")
    else:
        print("TC-MNG-BB-08: FAIL")
        print("Staff belum berhasil dipilih.")

except Exception as e:
    print("TC-MNG-BB-08: ERROR")
    print("Jenis error:", type(e).__name__)
    print("Keterangan:", e)

finally:
    driver.quit()
