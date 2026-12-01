
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.common.keys import Keys
from selenium.webdriver.common.action_chains import ActionChains
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import time

driver = webdriver.Chrome()
driver.maximize_window()
wait = WebDriverWait(driver, 20)

tahap = "Login Client"

try:
    # 1. Login Client
    driver.get("http://127.0.0.1:8000/portal/login")

    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("psasri19@gmail.com")

    driver.find_element(
        By.ID, "form.password"
    ).send_keys("Continuum1@")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    wait.until(EC.url_contains("/portal"))

    # 2. Buka halaman Ratings
    tahap = "Membuka halaman Ratings"

    wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//a[.//span[normalize-space()='Ratings'] or normalize-space()='Ratings']"
    ))).click()

    # 3. Cari Ticket
    tahap = "Mencari Ticket ID26-000040"

    row = wait.until(EC.presence_of_element_located((
        By.XPATH,
        "//tr[.//*[normalize-space()='ID26-000040']]"
    )))

    # 4. Buka form Rating
    tahap = "Membuka form Rating"

    button_rating = row.find_element(
        By.CSS_SELECTOR,
        "button[wire\\:click*=\"mountAction('ratings'\"]"
    )

    driver.execute_script(
        "arguments[0].click();",
        button_rating
    )

    time.sleep(2)

    # 5. Pilih modal yang terlihat
    tahap = "Mencari modal Rating"

    visible_modals = [
        element for element in driver.find_elements(
            By.CSS_SELECTOR, ".fi-modal"
        )
        if element.is_displayed()
    ]

    if not visible_modals:
        raise Exception("Modal Rating tidak terlihat")

    modal = visible_modals[-1]

    # 6. Temukan slider
    tahap = "Menemukan slider Rating"

    slider_container = modal.find_element(
        By.CSS_SELECTOR,
        "#mountedActionSchema0\\.rate"
    )

    slider = slider_container.find_element(
        By.CSS_SELECTOR,
        "[role='slider']"
    )

    driver.execute_script(
        "arguments[0].scrollIntoView({block:'center'});",
        slider
    )

    # 7. Geser Rating ke nilai 5
    tahap = "Menggeser Rating ke 5"

    ActionChains(driver).click_and_hold(slider).send_keys(
        Keys.END
    ).release().perform()

    wait.until(
        lambda d: slider.get_attribute("aria-valuenow") in ["5", "5.0"]
    )

    # 8. Isi Description
    tahap = "Mengisi Description"

    feedback = modal.find_element(
        By.ID,
        "mountedActionSchema0.rate_desc"
    )

    feedback.clear()
    feedback.send_keys(
        "Respon cepat dan fungsi sesuai permintaan."
    )

    wait.until(
        lambda d: feedback.get_attribute("value").strip()
        == "Respon cepat dan fungsi sesuai permintaan."
    )

    # 9. Verifikasi sebelum Submit
    tahap = "Memeriksa data sebelum Submit"

    rating_value = slider.get_attribute("aria-valuenow")
    feedback_value = feedback.get_attribute("value")

    if rating_value not in ["5", "5.0"]:
        raise Exception("Rating belum bernilai 5")

    if feedback_value.strip() != "Respon cepat dan fungsi sesuai permintaan.":
        raise Exception("Description tidak sesuai")

    # 10. Submit
    tahap = "Menyimpan Rating dan Feedback"

    submit_button = modal.find_element(
        By.XPATH,
        ".//button[@type='submit' and normalize-space()='Submit']"
    )

    driver.execute_script(
        "arguments[0].click();",
        submit_button
    )

    # 11. Tunggu modal tertutup
    tahap = "Memastikan modal tertutup"

    wait.until(EC.invisibility_of_element(modal))

    # 12. Periksa hasil pada baris Ticket
    tahap = "Memeriksa hasil penyimpanan"

    row = wait.until(EC.presence_of_element_located((
        By.XPATH,
        "//tr[.//*[normalize-space()='ID26-000040']]"
    )))

    row_text = row.text

    if (
        "5" in row_text
        and "Respon cepat dan fungsi sesuai permintaan." in row_text
    ):
        print("TC-CL-BB-08: PASS")
        print("Rating 5 dan Feedback berhasil disimpan.")
    else:
        print("TC-CL-BB-08: PERLU PEMERIKSAAN")
        print("Data Ticket:", row_text)

except Exception as e:
    print("TC-CL-BB-08: ERROR")
    print("Tahap terakhir:", tahap)
    print("Penyebab:", str(e).splitlines()[0])

finally:
    driver.quit()
