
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

    # 3. Pastikan Staff tetap dipilih
    wait.until(EC.visibility_of_element_located((
        By.CSS_SELECTOR, ".fi-badge[data-value='4']"
    )))

    # 4. Isi Date Started
    date_started = wait.until(EC.visibility_of_element_located((
        By.ID, "form.pic-timeline::data::section.date_started"
    )))

    driver.execute_script("""
        arguments[0].value = '2026-11-30T09:00';
        arguments[0].dispatchEvent(new Event('input', {bubbles: true}));
        arguments[0].dispatchEvent(new Event('change', {bubbles: true}));
    """, date_started)

    # 5. Kosongkan Target Closing Date
    target_closing = driver.find_element(
        By.ID, "form.pic-timeline::data::section.target_closing_date"
    )

    driver.execute_script("""
        arguments[0].value = '';
        arguments[0].dispatchEvent(new Event('input', {bubbles: true}));
        arguments[0].dispatchEvent(new Event('change', {bubbles: true}));
    """, target_closing)

    # 6. Isi Mandays
    mandays = driver.find_element(
        By.ID, "form.pic-timeline::data::section.mandays"
    )
    mandays.clear()
    mandays.send_keys("3")

    # 7. Klik Save Changes
    save_button = driver.find_element(
        By.XPATH,
        "//button[@type='submit' and .//span[normalize-space()='Save changes']]"
    )
    save_button.click()

    # 8. Tunggu respons aplikasi
    wait.until(EC.presence_of_element_located((
        By.CSS_SELECTOR, ".fi-no-notification, .fi-fo-field-wrp-error-message"
    )))

    # 9. Periksa pesan validasi
    errors = driver.find_elements(
        By.CSS_SELECTOR, ".fi-fo-field-wrp-error-message"
    )

    if errors:
        print("TC-MNG-BB-11B: PASS")
        print("Sistem menolak penyimpanan tanpa Target Closing Date.")
    else:
        print("TC-MNG-BB-12: FAIL")
        print("Sistem menerima penyimpanan tanpa Target Closing Date.")

except Exception as e:
    print("TC-MNG-BB-11B: ERROR")
    print("Jenis error:", type(e).__name__)
    print("Keterangan:", e)

finally:
    driver.quit()
