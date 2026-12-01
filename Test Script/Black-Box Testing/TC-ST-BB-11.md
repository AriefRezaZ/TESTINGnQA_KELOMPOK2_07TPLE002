
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

BASE_URL = "http://127.0.0.1:8000"
TICKET_ID = "ID26-000040"

EXPECTED_RATING = "5"
EXPECTED_FEEDBACK = "Respon cepat dan fungsi sesuai permintaan."

driver = webdriver.Chrome()
driver.maximize_window()
wait = WebDriverWait(driver, 20)

try:
    # 1. Login sebagai Staff
    driver.get(BASE_URL + "/portal/login")

    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("staff@continuum.co.id")

    driver.find_element(
        By.ID, "form.password"
    ).send_keys("Continuum1@")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    wait.until(EC.url_contains("/admin"))

    # 2. Buka halaman Tickets
    driver.get(BASE_URL + "/admin/tickets")

    # 3. Tunggu tabel Tickets tampil
    wait.until(EC.presence_of_element_located(
        (By.TAG_NAME, "table")
    ))

    # 4. Cari baris Ticket yang diuji
    row = wait.until(EC.presence_of_element_located((
        By.XPATH,
        f"//tr[.//*[contains(normalize-space(), '{TICKET_ID}')]]"
    )))

    # 5. Ambil nilai kolom Rate dan Rating Description
    cells = row.find_elements(By.TAG_NAME, "td")

    headers = driver.find_elements(
        By.CSS_SELECTOR, "table thead th"
    )

    rate_index = None
    description_index = None

    for index, header in enumerate(headers):
        header_text = header.text.strip().lower()

        if header_text == "rate":
            rate_index = index

        elif header_text == "rating description":
            description_index = index

    if rate_index is None or description_index is None:
        print("TC-ST-BB-11: ERROR")
        print("Kolom Rate atau Rating Description tidak ditemukan.")

    elif rate_index >= len(cells) or description_index >= len(cells):
        print("TC-ST-BB-11: ERROR")
        print("Posisi kolom tidak sesuai dengan data Ticket.")

    else:
        actual_rating = cells[rate_index].text.strip()
        actual_feedback = cells[description_index].text.strip()

        # 6. Verifikasi hasil
        rating_found = EXPECTED_RATING in actual_rating
        feedback_found = EXPECTED_FEEDBACK in actual_feedback

        if rating_found and feedback_found:
            print("TC-ST-BB-11: PASS")
            print("Rating dan Feedback Client berhasil ditampilkan.")
        else:
            print("TC-ST-BB-11: FAIL")
            print("Rate:", actual_rating)
            print("Rating Description:", actual_feedback)

except Exception as e:
    print("TC-ST-BB-11: ERROR")
    print("Penyebab:", type(e).__name__, str(e)[:300])

finally:
    driver.quit()
