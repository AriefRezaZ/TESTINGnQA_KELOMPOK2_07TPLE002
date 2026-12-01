
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
driver.maximize_window()
wait = WebDriverWait(driver, 20)

ticket_id = "734b2e99-366c-44b8-8d28-e58e8801c452"

try:
    # Login Staff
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

    # Buka Ticket Board
    driver.get("http://127.0.0.1:8000/admin/ticket-board")

    card = wait.until(EC.presence_of_element_located((
        By.CSS_SELECTOR,
        f".flowforge-card[data-card-id='{ticket_id}']"
    )))

    # Klik Actions
    actions = card.find_element(
        By.CSS_SELECTOR, "button[title='Actions']"
    )

    driver.execute_script(
        "arguments[0].scrollIntoView({block: 'center'});",
        actions
    )
    actions.click()

    # Klik Update Status
    update_button = wait.until(EC.element_to_be_clickable((
        By.CSS_SELECTOR,
        f"button.fi-dropdown-list-item[wire\\:click*='update_status'][wire\\:click*='{ticket_id}']"
    )))
    update_button.click()

    # Ambil dropdown Status yang terlihat
    def get_visible_status_button(driver):
        buttons = driver.find_elements(
            By.CSS_SELECTOR, "button.fi-select-input-btn"
        )
        visible = [button for button in buttons if button.is_displayed()]
        return visible[0] if visible else False

    status_button = wait.until(get_visible_status_button)

    # Hapus pilihan Status
    clear_button = status_button.find_element(
        By.CSS_SELECTOR,
        "button[aria-label='Clear selection']"
    )
    clear_button.click()

    # Pastikan pilihan Status sudah kosong
    wait.until(lambda d: (
        get_visible_status_button(d)
        and not get_visible_status_button(d).find_elements(
            By.CSS_SELECTOR, ".fi-select-input-value-label"
        )
    ))

    # Klik Submit tanpa memilih Status
    submit_button = wait.until(EC.element_to_be_clickable((
        By.CSS_SELECTOR,
        "button[type='submit'][wire\\:target='callMountedAction']"
    )))
    submit_button.click()

    # Periksa pesan validasi
    validation_message = wait.until(EC.visibility_of_element_located((
        By.CSS_SELECTOR,
        ".fi-fo-field-wrp-error-message"
    )))

    # Pastikan form tetap terbuka
    status_button = wait.until(get_visible_status_button)

    if validation_message.is_displayed() and status_button.is_displayed():
        print("TC-ST-BB-09: PASS")
        print("Sistem menolak penyimpanan Status kosong dan menampilkan validasi.")

except Exception as e:
    print("TC-ST-BB-09: ERROR")
    print("Penyebab:", type(e).__name__, str(e))

finally:
    driver.quit()
