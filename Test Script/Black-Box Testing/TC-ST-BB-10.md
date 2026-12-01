
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
driver.maximize_window()
wait = WebDriverWait(driver, 20)

ticket_id = "734b2e99-366c-44b8-8d28-e58e8801c452"

try:
    # Login sebagai Staff
    driver.get("http://127.0.0.1:8000/portal/login")

    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("staff@continuum.co.id")

    driver.find_element(
        By.ID, "form.password"
    ).send_keys("Continuum1@")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    wait.until(EC.url_to_be("http://127.0.0.1:8000/admin"))

    # Buka halaman daftar Ticket
    driver.get("http://127.0.0.1:8000/admin/tickets")

    # Cari baris Ticket berdasarkan ID
    ticket_link = wait.until(EC.presence_of_element_located((
        By.CSS_SELECTOR,
        f"a[href$='/admin/tickets/{ticket_id}']"
    )))

    ticket_row = ticket_link.find_element(
        By.XPATH,
        "./ancestor::tr"
    )

    # Ambil kolom Status (indeks 4)
    cells = ticket_row.find_elements(
        By.CSS_SELECTOR, "td"
    )

    actual_status = cells[4].text.strip()

    if actual_status == "Done":
        print("TC-ST-BB-10: PASS")
        print("Sistem menampilkan status Ticket terkini: Done.")
    else:
        print("TC-ST-BB-10: FAIL")
        print("Status Ticket yang ditampilkan:", actual_status)

except Exception as e:
    print("TC-ST-BB-10: ERROR")
    print("Penyebab:", type(e).__name__, str(e))

finally:
    driver.quit()
