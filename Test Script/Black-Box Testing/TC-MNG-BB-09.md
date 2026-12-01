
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

    # 3. Tunggu form SLA tampil
    date_started = wait.until(EC.visibility_of_element_located((
        By.ID, "form.pic-timeline::data::section.date_started"
    )))

    target_closing = driver.find_element(
        By.ID, "form.pic-timeline::data::section.target_closing_date"
    )

    mandays = driver.find_element(
        By.ID, "form.pic-timeline::data::section.mandays"
    )

    # 4. Isi Date Started
    driver.execute_script("""
        arguments[0].value = '2026-11-30T09:00';
        arguments[0].dispatchEvent(new Event('input', {bubbles: true}));
        arguments[0].dispatchEvent(new Event('change', {bubbles: true}));
    """, date_started)

    # 5. Isi Target Closing Date
    driver.execute_script("""
        arguments[0].value = '2026-12-02T17:00';
        arguments[0].dispatchEvent(new Event('input', {bubbles: true}));
        arguments[0].dispatchEvent(new Event('change', {bubbles: true}));
    """, target_closing)

    # 6. Isi Mandays
    mandays.clear()
    mandays.send_keys("3")

    # 7. Verifikasi nilai input
    date_started_value = date_started.get_attribute("value")
    target_closing_value = target_closing.get_attribute("value")
    mandays_value = mandays.get_attribute("value")

    if (
        date_started_value == "2026-11-30T09:00"
        and target_closing_value == "2026-12-02T17:00"
        and mandays_value == "3"
    ):
        print("TC-MNG-BB-09: PASS")
        print("Manager berhasil menentukan SLA Ticket.")
    else:
        print("TC-MNG-BB-09: FAIL")
        print("Nilai SLA yang diinput belum sesuai.")

except Exception as e:
    print("TC-MNG-BB-09: ERROR")
    print("Jenis error:", type(e).__name__)
    print("Keterangan:", e)

finally:
    driver.quit()
