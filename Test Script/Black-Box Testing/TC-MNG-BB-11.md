
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 15)

edit_url = (
    "http://127.0.0.1:8000/admin/tickets/"
    "734b2e99-366c-44b8-8d28-e58e8801c452/edit"
)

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
    driver.get(edit_url)

    wait.until(EC.visibility_of_element_located((
        By.CSS_SELECTOR, ".fi-badge[data-value='4']"
    )))

    # 3. Hapus pilihan Staff
    remove_staff = driver.find_element(
        By.CSS_SELECTOR,
        ".fi-badge[data-value='4'] button[aria-label='Remove Staff']"
    )
    remove_staff.click()

    # 4. Pastikan PIC kosong sebelum disimpan
    wait.until(lambda d: len(d.find_elements(
        By.CSS_SELECTOR, ".fi-badge[data-value='4']"
    )) == 0)

    # 5. Klik Save Changes
    save_button = driver.find_element(
        By.XPATH,
        "//button[@type='submit' and .//span[normalize-space()='Save changes']]"
    )
    save_button.click()

    # 6. Tunggu proses penyimpanan selesai
    wait.until(EC.invisibility_of_element_located((
        By.CSS_SELECTOR, ".fi-btn-loading-indicator"
    )))

    # 7. Buka kembali halaman Edit Ticket
    driver.get(edit_url)

    wait.until(EC.visibility_of_element_located((
        By.ID, "form.pic-timeline::data::section.date_started"
    )))

    # 8. Periksa apakah Staff masih kosong
    saved_staff = driver.find_elements(
        By.CSS_SELECTOR, ".fi-badge[data-value='4']"
    )

    if len(saved_staff) == 0:
        print("TC-MNG-BB-11: FAIL")
        print("Sistem tetap menyimpan Ticket tanpa memilih Staff.")
    else:
        print("TC-MNG-BB-11: PASS")
        print("Sistem menolak penyimpanan tanpa memilih Staff.")

except Exception as e:
    print("TC-MNG-BB-11: ERROR")
    print("Jenis error:", type(e).__name__)
    print("Keterangan:", e)

finally:
    driver.quit()
