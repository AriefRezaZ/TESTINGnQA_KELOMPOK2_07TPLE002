
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 15)

ticket_id = "734b2e99-366c-44b8-8d28-e58e8801c452"

ticket_board_url = "http://127.0.0.1:8000/admin/ticket-board"
ticket_detail_url = f"http://127.0.0.1:8000/admin/tickets/{ticket_id}"

try:
    # 1. Login sebagai Staff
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

    # 2. Buka Ticket Board
    driver.get(ticket_board_url)

    # 3. Cari Ticket yang akan dipilih
    card = wait.until(EC.presence_of_element_located((
        By.CSS_SELECTOR,
        f".flowforge-card[data-card-id='{ticket_id}']"
    )))

    # 4. Klik tombol Actions pada Ticket
    actions_button = card.find_element(
        By.CSS_SELECTOR, "button[title='Actions']"
    )

    actions_button.click()

    # 5. Pilih menu View
    view_option = wait.until(EC.element_to_be_clickable((
        By.CSS_SELECTOR,
        f"a[href='{ticket_detail_url}']"
    )))

    view_option.click()

    # 6. Pastikan halaman detail Ticket terbuka
    wait.until(EC.url_to_be(ticket_detail_url))

    # 7. Periksa hasil
    if driver.current_url == ticket_detail_url:
        print("TC-ST-BB-06: PASS")
        print("Staff berhasil membuka detail Ticket yang dipilih.")
    else:
        print("TC-ST-BB-06: FAIL")
        print("Halaman detail Ticket tidak terbuka.")

except Exception as e:
    print("TC-ST-BB-06: ERROR")
    print("Pengujian tidak dapat diselesaikan.")
    print("Penyebab:", type(e).__name__)

finally:
    driver.quit()
