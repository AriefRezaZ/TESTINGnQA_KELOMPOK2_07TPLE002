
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

    # Buka dropdown Status
    def get_visible_status_button(driver):
        buttons = driver.find_elements(
            By.CSS_SELECTOR, "button.fi-select-input-btn"
        )
        visible = [b for b in buttons if b.is_displayed()]
        return visible[0] if visible else False

    status_button = wait.until(get_visible_status_button)
    status_button.click()

    # Pilih Ongoing
    ongoing_option = wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//li[@role='option'][normalize-space()='Ongoing']"
    )))

    ongoing_option.click()

    # Verifikasi pilihan Status
    def check_ongoing(driver):
        buttons = driver.find_elements(
            By.CSS_SELECTOR, "button.fi-select-input-btn"
        )

        for button in buttons:
            if button.is_displayed():
                labels = button.find_elements(
                    By.CSS_SELECTOR, ".fi-select-input-value-label"
                )
                if labels and labels[0].text.strip() == "Ongoing":
                    return True
        return False

    wait.until(check_ongoing)

    print("TC-ST-BB-07: PASS")
    print("Sistem menampilkan status baru yang telah dipilih.")

except Exception as e:
    print("TC-ST-BB-07: ERROR")
    print("Penyebab:", type(e).__name__, str(e))

finally:
    driver.quit()
