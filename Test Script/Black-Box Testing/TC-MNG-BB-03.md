
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 15)

try:
    # Membuka halaman Login
    driver.get("http://127.0.0.1:8000/portal/login")

    # Login Manager
    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("manager@continuum.co.id")

    driver.find_element(
        By.ID, "form.password"
    ).send_keys("Continuum1@")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    # Menunggu Dashboard terbuka
    wait.until(EC.url_to_be(
        "http://127.0.0.1:8000/admin"
    ))

    # Memeriksa komponen statistik
    stats = wait.until(
        EC.visibility_of_element_located((
            By.CSS_SELECTOR,
            ".fi-wi-stats-overview"
        ))
    )

    # Memeriksa grafik Ticket
    charts = driver.find_elements(
        By.CSS_SELECTOR,
        ".fi-wi-chart"
    )

    stats_text = stats.text

    required_status = [
        "Open Tickets",
        "Ongoing Tickets",
        "Testing Tickets",
        "Done Tickets"
    ]

    missing_status = [
        status for status in required_status
        if status not in stats_text
    ]

    if not missing_status and len(charts) >= 2:
        print("TC-MNG-BB-03: PASS")
        print("Dashboard Statistik berhasil ditampilkan.")
        print("Seluruh kartu statistik Ticket ditemukan.")
        print("Ticket Bar Chart dan Ticket Line Chart ditemukan.")
    else:
        print("TC-MNG-BB-03: FAIL")
        print("Status yang tidak ditemukan:", missing_status)
        print("Jumlah grafik:", len(charts))

except Exception as e:
    print("TC-MNG-BB-03: FAIL")
    print("Jenis error:", type(e).__name__)
    print("Keterangan:", e)

finally:
    driver.quit()
