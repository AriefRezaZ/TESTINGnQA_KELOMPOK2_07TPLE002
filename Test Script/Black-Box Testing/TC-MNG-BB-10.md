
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

    # 3. Pilih Staff sebagai PIC
    remove_staff = driver.find_element(
        By.CSS_SELECTOR,
        ".fi-badge[data-value='4'] button[aria-label='Remove Staff']"
    )
    remove_staff.click()

    containers = driver.find_elements(
        By.CSS_SELECTOR, ".fi-select-input-value-ctn"
    )
    containers[4].click()

    staff_option = wait.until(EC.element_to_be_clickable((
        By.CSS_SELECTOR,
        ".fi-dropdown-panel [role='option'][data-value='4']"
    )))
    staff_option.click()

    # 4. Isi Date Started
    date_started = driver.find_element(
        By.ID, "form.pic-timeline::data::section.date_started"
    )

    driver.execute_script("""
        arguments[0].value = '2026-11-30T09:00';
        arguments[0].dispatchEvent(new Event('input', {bubbles: true}));
        arguments[0].dispatchEvent(new Event('change', {bubbles: true}));
    """, date_started)

    # 5. Isi Target Closing Date
    target_closing = driver.find_element(
        By.ID, "form.pic-timeline::data::section.target_closing_date"
    )

    driver.execute_script("""
        arguments[0].value = '2026-12-02T17:00';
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

    # 8. Tunggu notifikasi penyimpanan atau pesan validasi
    wait.until(lambda d:
        d.find_elements(By.CSS_SELECTOR, ".fi-no-notification")
        or d.find_elements(By.CSS_SELECTOR, ".fi-fo-field-wrp-error-message")
    )

    # Periksa apakah ada pesan validasi
    validation_errors = driver.find_elements(
        By.CSS_SELECTOR, ".fi-fo-field-wrp-error-message"
    )

    if validation_errors:
        print("TC-MNG-BB-10: FAIL")
        print("Penyimpanan gagal karena validasi form.")
    else:
        # 9. Buka ulang halaman untuk memeriksa data tersimpan
        driver.get(edit_url)

        wait.until(EC.visibility_of_element_located((
            By.ID, "form.pic-timeline::data::section.date_started"
        )))

        saved_staff = wait.until(EC.visibility_of_element_located((
            By.CSS_SELECTOR,
            ".fi-badge[data-value='4'] .fi-badge-label"
        ))).text

        saved_date_started = driver.find_element(
            By.ID, "form.pic-timeline::data::section.date_started"
        ).get_attribute("value")

        saved_target_closing = driver.find_element(
            By.ID, "form.pic-timeline::data::section.target_closing_date"
        ).get_attribute("value")

        saved_mandays = driver.find_element(
            By.ID, "form.pic-timeline::data::section.mandays"
        ).get_attribute("value")

        # 10. Verifikasi seluruh data
        if (
            saved_staff == "Staff"
            and saved_date_started == "2026-11-30T09:00"
            and saved_target_closing == "2026-12-02T17:00"
            and saved_mandays == "3"
        ):
            print("TC-MNG-BB-10: PASS")
            print("Penugasan Staff dan SLA berhasil disimpan.")
        else:
            print("TC-MNG-BB-10: FAIL")
            print("Data penugasan atau SLA tidak tersimpan sesuai harapan.")

except Exception as e:
    print("TC-MNG-BB-10: ERROR")
    print("Jenis error:", type(e).__name__)
    print("Keterangan:", e)

finally:
    driver.quit()
