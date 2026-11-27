# Black-Box Testing - Automation Test Script (Selenium Python)

Dokumen ini berisi dokumentasi teknis lengkap hasil konversi skrip pengujian otomatis (*automation test script*) berbasis **Python Selenium WebDriver** dengan metode **Black-Box Testing**. Pengujian mencakup fungsionalitas pada modul **Client Portal (`TC-CL-BB`)** dan modul **Manager / Admin (`TC-MNG-BB`)**.

## Ringkasan Pengujian (Summary Table)

| ID Test Case | Modul / Fitur | Skenario Pengujian | Tipe Uji | Expected Result |
| :--- | :--- | :--- | :--- | :--- |
| `TC-CL-BB-01` | Client - Autentikasi | Login Client menggunakan kredensial valid | Positive | Client berhasil login dan diarahkan keluar dari halaman `/portal/login`. |
| `TC-CL-BB-02` | Client - Autentikasi | Login Client menggunakan kredensial tidak valid | Negative | Sistem menolak login dan pengguna tetap berada di halaman `/portal/login`. |
| `TC-CL-BB-03` | Client - Form Ticket | Pengisian seluruh field pada Form Ticket | Positive | Seluruh field (`Category`, `Priority`, `Subject`, `Description`) terisi sesuai data uji. |
| `TC-CL-BB-04` | Client - Form Ticket | Submit Form Ticket dengan data lengkap dan valid | Positive | Ticket berhasil disimpan dan sistem mengarahkan keluar dari halaman `/portal/tickets/create`. |
| `TC-CL-BB-05` | Client - Form Ticket | Submit Form Ticket tanpa memilih field wajib `Priority` | Negative | Sistem menolak penyimpanan dan menampilkan pesan validasi `"The priority field is required."`. |
| `TC-MNG-BB-01` | Manager - Autentikasi | Login Manager menggunakan kredensial valid | Positive | Manager berhasil login dan diarahkan keluar dari halaman `/portal/login`. |
| `TC-MNG-BB-02` | Manager - Autentikasi | Login Manager menggunakan kredensial tidak valid | Negative | Sistem menolak login dan pengguna tetap berada di halaman `/portal/login`. |
| `TC-MNG-BB-03` | Manager - Dashboard | Verifikasi kartu statistik dan grafik Ticket di Dashboard | Positive | Kartu status (`Open`, `Ongoing`, `Testing`, `Done`) serta Bar Chart & Line Chart tampil. |
| `TC-MNG-BB-04` | Manager - Ticket Board | Akses dan tampilan halaman Ticket Board | Positive | Halaman `/admin/ticket-board` terbuka dan menampilkan teks `"Ticket Board"`. |
| `TC-MNG-BB-05` | Manager - Ticket Board | Verifikasi visibilitas Ticket kiriman Client di Ticket Board | Positive | Ticket dengan subject `"Pengujian Selenium TC-CL-BB-04"` ditemukan pada Ticket Board. |
| `TC-MNG-BB-07` | Manager - Edit Ticket | Verifikasi form penugasan Staff dan pengaturan timeline pada Edit Ticket | Positive | Halaman Edit Ticket terbuka dan menampilkan form `Persons in Charge`/`Staff` serta `Target Closing Date`/`Mandays`. |
| `TC-MNG-BB-08` | Manager - Edit Ticket | Pengisian field timeline (`Date Started`, `Target Closing Date`, `Mandays`) | Positive | Seluruh field ketentuan penugasan dan timeline terisi sesuai nilai data uji. |
| `TC-MNG-BB-09` | Manager - Edit Ticket | Pengisian ulang dan verifikasi input ketentuan penugasan & timeline Ticket | Positive | Seluruh ketentuan penugasan (`Date Started`, `Target Closing Date`, `Mandays`) terisi sesuai nilai data uji. |

---

## Modul Client (`TC-CL-BB`)

### 1. TC-CL-BB-01: Login Client dengan Kredensial Valid

* **Tujuan Pengujian (Objective):** Memverifikasi bahwa pengguna dengan peran *Client* dapat masuk ke dalam Portal Client menggunakan kombinasi email dan password yang valid.
* **URL Target:** `http://127.0.0.1:8000/portal/login`
* **Data Uji (Test Data):**
  * Email (`ID: form.email`): `psasri19@gmail.com`
  * Password (`ID: form.password`): `Continuum1@`
* **Langkah Pengujian (Test Steps):**
  1. Membuka browser Google Chrome menggunakan Selenium WebDriver.
  2. Mengakses halaman Login Client di `http://127.0.0.1:8000/portal/login`.
  3. Menunggu elemen input email (`By.ID, "form.email"`) terlihat, lalu memasukkan `psasri19@gmail.com`.
  4. Mengisi elemen input password (`By.ID, "form.password"`) dengan `Continuum1@`.
  5. Mengklik tombol Login (`By.CSS_SELECTOR, "button[type='submit']"`).
  6. Memeriksa perubahan URL dari `http://127.0.0.1:8000/portal/login` (`EC.url_changes`).
  7. Menutup sesi browser.
* **Hasil yang Diharapkan (Expected Result):**
  * Status pengujian `TC-CL-BB-01: PASS`.
  * Client berhasil login dan URL berubah meninggalkan halaman `http://127.0.0.1:8000/portal/login` menuju Portal Client.
* **Skrip Otomasi (Python Selenium):**

```python
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

# Membuka Chrome
driver = webdriver.Chrome()
wait = WebDriverWait(driver, 10)

try:
    # Membuka halaman Login Client
    driver.get("http://127.0.0.1:8000/portal/login")

    # Mengisi Email dan Password
    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("psasri19@gmail.com")

    driver.find_element(By.ID, "form.password").send_keys(
        "Continuum1@"
    )

    # Klik tombol Login
    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    # Memeriksa apakah berhasil masuk ke Portal Client
    wait.until(EC.url_changes(
        "http://127.0.0.1:8000/portal/login"
    ))

    print("TC-CL-BB-01: PASS")
    print("Client berhasil login.")
    print("URL setelah login:", driver.current_url)

except Exception as e:
    print("TC-CL-BB-01: FAIL")
    print("Keterangan:", e)

finally:
    driver.quit()
```

---

### 2. TC-CL-BB-02: Login Client dengan Kredensial Tidak Valid

* **Tujuan Pengujian (Objective):** Memverifikasi bahwa sistem menolak proses login dan mempertahankan pengguna di halaman login apabila dimasukkan kredensial (email) yang tidak valid.
* **URL Target:** `http://127.0.0.1:8000/portal/login`
* **Data Uji (Test Data):**
  * Email (`ID: form.email`): `psasri@gmail.com` *(email tidak valid)*
  * Password (`ID: form.password`): `Continuum1@`
* **Langkah Pengujian (Test Steps):**
  1. Membuka browser Google Chrome menggunakan Selenium WebDriver.
  2. Mengakses halaman Login Client di `http://127.0.0.1:8000/portal/login`.
  3. Menunggu elemen input email (`By.ID, "form.email"`) terlihat, lalu memasukkan `psasri@gmail.com`.
  4. Mengisi elemen input password (`By.ID, "form.password"`) dengan `Continuum1@`.
  5. Mengklik tombol Login (`By.CSS_SELECTOR, "button[type='submit']"`).
  6. Memastikan URL sistem tetap berada di `http://127.0.0.1:8000/portal/login` (`EC.url_to_be`).
  7. Menutup sesi browser.
* **Hasil yang Diharapkan (Expected Result):**
  * Status pengujian `TC-CL-BB-02: PASS`.
  * Sistem berhasil menolak login dengan kredensial tidak valid dan pengguna tetap berada pada URL `http://127.0.0.1:8000/portal/login`.
* **Skrip Otomasi (Python Selenium):**

```python
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 10)

try:
    driver.get("http://127.0.0.1:8000/portal/login")

    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("psasri@gmail.com")

    driver.find_element(
        By.ID, "form.password"
    ).send_keys("Continuum1@")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    # Memastikan sistem tetap berada di halaman Login
    wait.until(EC.url_to_be(
        "http://127.0.0.1:8000/portal/login"
    ))

    print("TC-CL-BB-02: PASS")
    print("Sistem berhasil menolak login dengan kredensial tidak valid.")
    print("URL setelah login:", driver.current_url)

except Exception as e:
    print("TC-CL-BB-02: FAIL")
    print("Keterangan:", e)

finally:
    driver.quit()
```

---

### 3. TC-CL-BB-03: Pengisian Form Ticket oleh Client

* **Tujuan Pengujian (Objective):** Memverifikasi bahwa seluruh elemen input pada halaman Form Ticket dapat dipilih dan diisi dengan benar sesuai data pengujian sebelum dilakukan penyimpanan.
* **URL Target:**
  * Login: `http://127.0.0.1:8000/portal/login`
  * Form Ticket: `http://127.0.0.1:8000/portal/tickets/create`
* **Data Uji (Test Data):**
  * Email (`ID: form.email`): `psasri19@gmail.com`
  * Password (`ID: form.password`): `Continuum1@`
  * Category (`XPath: //div[contains(@x-data, 'data.category_id')]//button`): `Issue`
  * Priority (`XPath: //div[contains(@x-data, 'data.priority_id')]//button`): `Medium`
  * Subject (`ID: form.general-details::data::section.subject`): `Pengujian Selenium TC-CL-BB-03`
  * Description (`CSS Selector: div[contenteditable='true']`): `Pengujian otomatis pengisian Form Ticket menggunakan Selenium.`
* **Langkah Pengujian (Test Steps):**
  1. Melakukan login sebagai Client di `http://127.0.0.1:8000/portal/login` menggunakan email `psasri19@gmail.com` dan password `Continuum1@`.
  2. Membuka halaman Form Ticket di `http://127.0.0.1:8000/portal/tickets/create`.
  3. Mengklik dropdown Category (`//div[contains(@x-data, 'data.category_id')]//button`) dan memilih opsi `Issue`.
  4. Mengklik dropdown Priority (`//div[contains(@x-data, 'data.priority_id')]//button`) dan memilih opsi `Medium`.
  5. Mengisi field Subject (`form.general-details::data::section.subject`) dengan `Pengujian Selenium TC-CL-BB-03`.
  6. Mengisi field Description (`div[contenteditable='true']`) dengan `Pengujian otomatis pengisian Form Ticket menggunakan Selenium.`.
  7. Membaca kembali nilai yang terisi pada setiap field untuk memastikan kesesuaian dengan data input.
  8. Menutup sesi browser.
* **Hasil yang Diharapkan (Expected Result):**
  * Status pengujian `TC-CL-BB-03: PASS`.
  * Seluruh field (`Category` berisi `"Issue"`, `Priority` berisi `"Medium"`, `Subject`, dan `Description`) berhasil diisi sesuai data pengujian.
* **Skrip Otomasi (Python Selenium):**

```python
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 10)

try:
    # 1. Login sebagai Client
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

    wait.until(EC.url_changes(
        "http://127.0.0.1:8000/portal/login"
    ))

    # 2. Membuka Form Ticket
    driver.get("http://127.0.0.1:8000/portal/tickets/create")

    # 3. Memilih Category: Issue
    category = wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//div[contains(@x-data, 'data.category_id')]//button"
    )))
    category.click()

    wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//div[contains(@x-data, 'data.category_id')]//*[@role='option' and .//span[normalize-space()='Issue']]"
    ))).click()

    # 4. Memilih Priority: Medium
    priority = wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//div[contains(@x-data, 'data.priority_id')]//button"
    )))
    priority.click()

    wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//div[contains(@x-data, 'data.priority_id')]//*[@role='option' and .//span[normalize-space()='Medium']]"
    ))).click()

    # 5. Mengisi Subject
    subject = wait.until(EC.visibility_of_element_located((
        By.ID,
        "form.general-details::data::section.subject"
    )))
    subject.send_keys("Pengujian Selenium TC-CL-BB-03")

    # 6. Mengisi Description
    description = wait.until(EC.visibility_of_element_located((
        By.CSS_SELECTOR,
        "div[contenteditable='true']"
    )))
    description.send_keys(
        "Pengujian otomatis pengisian Form Ticket menggunakan Selenium."
    )

    # 7. Memeriksa hasil pengisian
    category_value = driver.find_element(
        By.XPATH,
        "//div[contains(@x-data, 'data.category_id')]//button"
    ).text

    priority_value = driver.find_element(
        By.XPATH,
        "//div[contains(@x-data, 'data.priority_id')]//button"
    ).text

    subject_value = subject.get_attribute("value")
    description_value = description.text

    if (
        "Issue" in category_value
        and "Medium" in priority_value
        and subject_value == "Pengujian Selenium TC-CL-BB-03"
        and description_value == "Pengujian otomatis pengisian Form Ticket menggunakan Selenium."
    ):
        print("TC-CL-BB-03: PASS")
        print("Seluruh field berhasil diisi.")
    else:
        print("TC-CL-BB-03: FAIL")
        print("Ada field yang belum terisi sesuai data pengujian.")

except Exception as e:
    print("TC-CL-BB-03: FAIL")
    print("Keterangan:", e)

finally:
    driver.quit()
```

---

### 4. TC-CL-BB-04: Pembuatan dan Submit Ticket Valid oleh Client

* **Tujuan Pengujian (Objective):** Memverifikasi bahwa Client dapat menyimpan (submit) ticket baru dengan data yang lengkap dan valid, serta diarahkan ke halaman tampilan detail ticket setelah penyimpanan berhasil.
* **URL Target:**
  * Login: `http://127.0.0.1:8000/portal/login`
  * Form Ticket: `http://127.0.0.1:8000/portal/tickets/create`
* **Data Uji (Test Data):**
  * Email (`ID: form.email`): `psasri19@gmail.com`
  * Password (`ID: form.password`): `Continuum1@`
  * Category (`XPath: //div[contains(@x-data, 'data.category_id')]//button`): `Issue`
  * Priority (`XPath: //div[contains(@x-data, 'data.priority_id')]//button`): `Medium`
  * Subject (`ID: form.general-details::data::section.subject`): `Pengujian Selenium TC-CL-BB-04`
  * Description (`CSS Selector: div[contenteditable='true']`): `Pengujian otomatis submit Ticket menggunakan Selenium.`
* **Langkah Pengujian (Test Steps):**
  1. Melakukan login sebagai Client di `http://127.0.0.1:8000/portal/login` menggunakan email `psasri19@gmail.com` dan password `Continuum1@`.
  2. Membuka halaman Form Ticket di `http://127.0.0.1:8000/portal/tickets/create`.
  3. Memilih Category `Issue` dan Priority `Medium`.
  4. Mengisi Subject (`form.general-details::data::section.subject`) dengan `Pengujian Selenium TC-CL-BB-04`.
  5. Mengisi Description (`div[contenteditable='true']`) dengan `Pengujian otomatis submit Ticket menggunakan Selenium.`.
  6. Mengklik tombol `Create` (`//button[@type='submit' and .//span[normalize-space()='Create']]`).
  7. Menunggu perubahan URL dari `http://127.0.0.1:8000/portal/tickets/create` dan memverifikasi bahwa URL tidak lagi mengandung `/portal/tickets/create`.
  8. Menutup sesi browser.
* **Hasil yang Diharapkan (Expected Result):**
  * Status pengujian `TC-CL-BB-04: PASS`.
  * Ticket berhasil disimpan dan sistem mengarahkan pengguna keluar dari halaman `/portal/tickets/create` menuju halaman View Ticket.
* **Skrip Otomasi (Python Selenium):**

```python
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 15)

try:
    # 1. Login sebagai Client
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

    wait.until(EC.url_changes(
        "http://127.0.0.1:8000/portal/login"
    ))

    # 2. Membuka Form Ticket
    driver.get("http://127.0.0.1:8000/portal/tickets/create")

    # 3. Memilih Category: Issue
    driver.find_element(
        By.XPATH,
        "//div[contains(@x-data, 'data.category_id')]//button"
    ).click()

    wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//div[contains(@x-data, 'data.category_id')]//*[@role='option' and .//span[normalize-space()='Issue']]"
    ))).click()

    # 4. Memilih Priority: Medium
    driver.find_element(
        By.XPATH,
        "//div[contains(@x-data, 'data.priority_id')]//button"
    ).click()

    wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//div[contains(@x-data, 'data.priority_id')]//*[@role='option' and .//span[normalize-space()='Medium']]"
    ))).click()

    # 5. Mengisi Subject
    driver.find_element(
        By.ID,
        "form.general-details::data::section.subject"
    ).send_keys("Pengujian Selenium TC-CL-BB-04")

    # 6. Mengisi Description
    driver.find_element(
        By.CSS_SELECTOR,
        "div[contenteditable='true']"
    ).send_keys(
        "Pengujian otomatis submit Ticket menggunakan Selenium."
    )

    # 7. Klik tombol Create
    driver.find_element(
        By.XPATH,
        "//button[@type='submit' and .//span[normalize-space()='Create']]"
    ).click()

    # 8. Memastikan diarahkan ke halaman View Ticket
    wait.until(EC.url_changes(
        "http://127.0.0.1:8000/portal/tickets/create"
    ))

    if "/portal/tickets/create" not in driver.current_url:
        print("TC-CL-BB-04: PASS")
        print("Ticket berhasil disimpan.")
        print("URL setelah submit:", driver.current_url)
    else:
        print("TC-CL-BB-04: FAIL")

except Exception as e:
    print("TC-CL-BB-04: FAIL")
    print("Keterangan:", e)

finally:
    driver.quit()
```

---

### 5. TC-CL-BB-05: Validasi Field Priority Kosong pada Form Ticket

* **Tujuan Pengujian (Objective):** Memverifikasi bahwa sistem menolak penyimpanan ticket dan menampilkan pesan validasi yang sesuai ketika field wajib `Priority` tidak dipilih oleh Client.
* **URL Target:**
  * Login: `http://127.0.0.1:8000/portal/login`
  * Form Ticket: `http://127.0.0.1:8000/portal/tickets/create`
* **Data Uji (Test Data):**
  * Email (`ID: form.email`): `psasri19@gmail.com`
  * Password (`ID: form.password`): `Continuum1@`
  * Category (`XPath: //div[contains(@x-data, 'data.category_id')]//button`): `Issue`
  * Priority: *(Tidak dipilih / dikosongkan)*
  * Subject (`ID: form.general-details::data::section.subject`): `Pengujian Selenium TC-CL-BB-05`
  * Description (`CSS Selector: div[contenteditable='true']`): `Pengujian validasi ketika Priority tidak dipilih.`
* **Langkah Pengujian (Test Steps):**
  1. Melakukan login sebagai Client di `http://127.0.0.1:8000/portal/login` menggunakan email `psasri19@gmail.com` dan password `Continuum1@`.
  2. Membuka halaman Form Ticket di `http://127.0.0.1:8000/portal/tickets/create`.
  3. Memilih Category `Issue` dan membiarkan field Priority tidak dipilih.
  4. Mengisi Subject (`form.general-details::data::section.subject`) dengan `Pengujian Selenium TC-CL-BB-05`.
  5. Mengisi Description (`div[contenteditable='true']`) dengan `Pengujian validasi ketika Priority tidak dipilih.`.
  6. Mengklik tombol `Create` (`//button[@type='submit' and .//span[normalize-space()='Create']]`).
  7. Memeriksa visibilitas pesan validasi error (`//*[contains(text(), 'The priority field is required.')]`).
  8. Menutup sesi browser.
* **Hasil yang Diharapkan (Expected Result):**
  * Status pengujian `TC-CL-BB-05: PASS`.
  * Sistem menolak penyimpanan ticket dan menampilkan pesan validasi `"The priority field is required."`.
* **Skrip Otomasi (Python Selenium):**

```python
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 15)

try:
    # 1. Login sebagai Client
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

    wait.until(EC.url_changes(
        "http://127.0.0.1:8000/portal/login"
    ))

    # 2. Membuka Form Ticket
    driver.get("http://127.0.0.1:8000/portal/tickets/create")

    # 3. Memilih Category: Issue
    driver.find_element(
        By.XPATH,
        "//div[contains(@x-data, 'data.category_id')]//button"
    ).click()

    wait.until(EC.element_to_be_clickable((
        By.XPATH,
        "//div[contains(@x-data, 'data.category_id')]//*[@role='option' and .//span[normalize-space()='Issue']]"
    ))).click()

    # 4. Priority sengaja tidak dipilih

    # 5. Mengisi Subject
    driver.find_element(
        By.ID,
        "form.general-details::data::section.subject"
    ).send_keys("Pengujian Selenium TC-CL-BB-05")

    # 6. Mengisi Description
    driver.find_element(
        By.CSS_SELECTOR,
        "div[contenteditable='true']"
    ).send_keys(
        "Pengujian validasi ketika Priority tidak dipilih."
    )

    # 7. Klik tombol Create
    driver.find_element(
        By.XPATH,
        "//button[@type='submit' and .//span[normalize-space()='Create']]"
    ).click()

    # 8. Memeriksa pesan validasi Priority
    error_message = wait.until(
        EC.visibility_of_element_located((
            By.XPATH,
            "//*[contains(text(), 'The priority field is required.')]"
        ))
    )

    if error_message:
        print("TC-CL-BB-05: PASS")
        print("Sistem menolak penyimpanan Ticket.")
        print("Pesan validasi:", error_message.text)
        print("URL:", driver.current_url)

except Exception as e:
    print("TC-CL-BB-05: FAIL")
    print("Keterangan:", e)

finally:
    driver.quit()
```

---

## Modul Manager (`TC-MNG-BB`)

### 6. TC-MNG-BB-01: Login Manager dengan Kredensial Valid

* **Tujuan Pengujian (Objective):** Memverifikasi bahwa pengguna dengan peran *Manager* dapat berhasil masuk ke dalam sistem menggunakan akun Manager yang valid.
* **URL Target:** `http://127.0.0.1:8000/portal/login`
* **Data Uji (Test Data):**
  * Email (`ID: form.email`): `manager@continuum.co.id`
  * Password (`ID: form.password`): `Continuum1@`
* **Langkah Pengujian (Test Steps):**
  1. Membuka browser Google Chrome menggunakan Selenium WebDriver.
  2. Mengakses halaman login di `http://127.0.0.1:8000/portal/login`.
  3. Menunggu elemen input email (`By.ID, "form.email"`) terlihat, lalu mengisi dengan `manager@continuum.co.id`.
  4. Mengisi elemen input password (`By.ID, "form.password"`) dengan `Continuum1@`.
  5. Mengklik tombol Login (`By.CSS_SELECTOR, "button[type='submit']"`).
  6. Menunggu sampai URL berubah meninggalkan `http://127.0.0.1:8000/portal/login` (`EC.url_changes`).
  7. Menutup sesi browser.
* **Hasil yang Diharapkan (Expected Result):**
  * Status pengujian `TC-MNG-BB-01: PASS`.
  * Manager berhasil login dan dialihkan keluar dari halaman `http://127.0.0.1:8000/portal/login`.
* **Skrip Otomasi (Python Selenium):**

```python
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 15)

try:
    # Membuka halaman Login
    driver.get("http://127.0.0.1:8000/portal/login")

    # Mengisi Email Manager
    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("manager@continuum.co.id")

    # Mengisi Password Manager
    driver.find_element(
        By.ID, "form.password"
    ).send_keys("Continuum1@")

    # Klik Login
    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    # Menunggu sampai keluar dari halaman Login
    wait.until(EC.url_changes(
        "http://127.0.0.1:8000/portal/login"
    ))

    print("TC-MNG-BB-01: PASS")
    print("Manager berhasil login.")
    print("URL setelah login:", driver.current_url)

except Exception as e:
    print("TC-MNG-BB-01: FAIL")
    print("Keterangan:", e)
    print("URL saat pengujian:", driver.current_url)

finally:
    driver.quit()
```

---

### 7. TC-MNG-BB-02: Login Manager dengan Kredensial Tidak Valid

* **Tujuan Pengujian (Objective):** Memverifikasi bahwa sistem menolak akses masuk dan mempertahankan pengguna di halaman login ketika dimasukkan kredensial Manager yang salah.
* **URL Target:** `http://127.0.0.1:8000/portal/login`
* **Data Uji (Test Data):**
  * Email (`ID: form.email`): `manager@continuum.com` *(domain email salah)*
  * Password (`ID: form.password`): `Continum1@` *(password salah)*
* **Langkah Pengujian (Test Steps):**
  1. Membuka browser Google Chrome menggunakan Selenium WebDriver.
  2. Mengakses halaman login di `http://127.0.0.1:8000/portal/login`.
  3. Menunggu elemen input email (`By.ID, "form.email"`) terlihat, lalu mengisi dengan `manager@continuum.com`.
  4. Mengisi elemen input password (`By.ID, "form.password"`) dengan `Continum1@`.
  5. Mengklik tombol Login (`By.CSS_SELECTOR, "button[type='submit']"`).
  6. Memastikan URL sistem tetap berada di `http://127.0.0.1:8000/portal/login` (`EC.url_to_be`).
  7. Menutup sesi browser.
* **Hasil yang Diharapkan (Expected Result):**
  * Status pengujian `TC-MNG-BB-02: PASS`.
  * Sistem berhasil menolak login dengan kredensial tidak valid dan URL tetap berada di `http://127.0.0.1:8000/portal/login`.
* **Skrip Otomasi (Python Selenium):**

```python
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 10)

try:
    driver.get("http://127.0.0.1:8000/portal/login")

    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("manager@continuum.com")

    driver.find_element(
        By.ID, "form.password"
    ).send_keys("Continum1@")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    # Memastikan sistem tetap berada di halaman Login
    wait.until(EC.url_to_be(
        "http://127.0.0.1:8000/portal/login"
    ))

    print("TC-MNG-BB-02: PASS")
    print("Sistem berhasil menolak login dengan kredensial tidak valid.")
    print("URL setelah login:", driver.current_url)

except Exception as e:
    print("TC-MNG-BB-02: FAIL")
    print("Keterangan:", e)

finally:
    driver.quit()
```

---

### 8. TC-MNG-BB-03: Verifikasi Dashboard Statistik & Grafik Ticket Manager

* **Tujuan Pengujian (Objective):** Memverifikasi bahwa halaman Dashboard Admin bagi Manager menampilkan seluruh kartu statistik status ticket (`Open Tickets`, `Ongoing Tickets`, `Testing Tickets`, `Done Tickets`) serta komponen visualisasi grafik (Ticket Bar Chart dan Ticket Line Chart).
* **URL Target:**
  * Login: `http://127.0.0.1:8000/portal/login`
  * Dashboard Admin: `http://127.0.0.1:8000/admin`
* **Data Uji (Test Data):**
  * Email (`ID: form.email`): `manager@continuum.co.id`
  * Password (`ID: form.password`): `Continuum1@`
  * Daftar Kartu Statistik Wajib: `Open Tickets`, `Ongoing Tickets`, `Testing Tickets`, `Done Tickets`
  * Jumlah Minimal Grafik (`.fi-wi-chart`): `2`
* **Langkah Pengujian (Test Steps):**
  1. Melakukan login sebagai Manager di `http://127.0.0.1:8000/portal/login` menggunakan email `manager@continuum.co.id` dan password `Continuum1@`.
  2. Menunggu sistem mengarahkan ke halaman Dashboard di `http://127.0.0.1:8000/admin`.
  3. Memeriksa visibilitas kontainer statistik overview (`By.CSS_SELECTOR, ".fi-wi-stats-overview"`).
  4. Memvalidasi bahwa teks pada kontainer statistik memuat seluruh label status: `Open Tickets`, `Ongoing Tickets`, `Testing Tickets`, dan `Done Tickets`.
  5. Mencari elemen grafik (`By.CSS_SELECTOR, ".fi-wi-chart"`) dan memastikan jumlah grafik yang tampil minimal berjumlah 2.
  6. Menutup sesi browser.
* **Hasil yang Diharapkan (Expected Result):**
  * Status pengujian `TC-MNG-BB-03: PASS`.
  * Dashboard Statistik berhasil ditampilkan dengan seluruh kartu statistik Ticket (`Open Tickets`, `Ongoing Tickets`, `Testing Tickets`, `Done Tickets`) serta Ticket Bar Chart dan Ticket Line Chart ditemukan.
* **Skrip Otomasi (Python Selenium):**

```python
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
```

---

### 9. TC-MNG-BB-04: Akses dan Tampilan Halaman Ticket Board Manager

* **Tujuan Pengujian (Objective):** Memverifikasi bahwa Manager dapat mengakses halaman Ticket Board secara langsung dan halaman tersebut memuat antarmuka Ticket Board dengan benar.
* **URL Target:**
  * Login: `http://127.0.0.1:8000/portal/login`
  * Dashboard Admin: `http://127.0.0.1:8000/admin`
  * Ticket Board: `http://127.0.0.1:8000/admin/ticket-board`
* **Data Uji (Test Data):**
  * Email (`ID: form.email`): `manager@continuum.co.id`
  * Password (`ID: form.password`): `Continuum1@`
  * Teks Verifikasi Halaman (`By.TAG_NAME, "body"`): `Ticket Board`
* **Langkah Pengujian (Test Steps):**
  1. Melakukan login sebagai Manager di `http://127.0.0.1:8000/portal/login` menggunakan email `manager@continuum.co.id` dan password `Continuum1@`.
  2. Menunggu halaman Dashboard (`http://127.0.0.1:8000/admin`) terbuka.
  3. Membuka halaman Ticket Board di `http://127.0.0.1:8000/admin/ticket-board`.
  4. Memastikan URL sesuai dengan `http://127.0.0.1:8000/admin/ticket-board` dan elemen `body` terlihat.
  5. Memeriksa apakah teks `"Ticket Board"` terdapat di dalam konten halaman.
  6. Menutup sesi browser.
* **Hasil yang Diharapkan (Expected Result):**
  * Status pengujian `TC-MNG-BB-04: PASS`.
  * Halaman Ticket Board berhasil ditampilkan pada URL `http://127.0.0.1:8000/admin/ticket-board`.
* **Skrip Otomasi (Python Selenium):**

```python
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

    # Membuka Ticket Board
    driver.get(
        "http://127.0.0.1:8000/admin/ticket-board"
    )

    # Memastikan halaman Ticket Board terbuka
    wait.until(EC.url_to_be(
        "http://127.0.0.1:8000/admin/ticket-board"
    ))

    wait.until(EC.visibility_of_element_located(
        (By.TAG_NAME, "body")
    ))

    page_text = driver.find_element(
        By.TAG_NAME, "body"
    ).text

    if "Ticket Board" in page_text:
        print("TC-MNG-BB-04: PASS")
        print("Ticket Board berhasil ditampilkan.")
        print("URL:", driver.current_url)
    else:
        print("TC-MNG-BB-04: FAIL")
        print("Ticket Board tidak ditemukan.")

except Exception as e:
    print("TC-MNG-BB-04: FAIL")
    print("Jenis error:", type(e).__name__)
    print("Keterangan:", e)

finally:
    driver.quit()
```

---

### 10. TC-MNG-BB-05: Verifikasi Ticket Kiriman Client pada Ticket Board Manager

* **Tujuan Pengujian (Objective):** Memverifikasi integrasi alur ticket dari sisi Client ke sisi Manager dengan memastikan bahwa ticket yang dibuat oleh Client pada skenario `TC-CL-BB-04` muncul dan dapat ditemukan di halaman Ticket Board Manager.
* **URL Target:**
  * Login: `http://127.0.0.1:8000/portal/login`
  * Dashboard Admin: `http://127.0.0.1:8000/admin`
  * Ticket Board: `http://127.0.0.1:8000/admin/ticket-board`
* **Data Uji (Test Data):**
  * Email (`ID: form.email`): `manager@continuum.co.id`
  * Password (`ID: form.password`): `Continuum1@`
  * Subject Ticket yang Dicari (`By.TAG_NAME, "body"`): `Pengujian Selenium TC-CL-BB-04`
* **Langkah Pengujian (Test Steps):**
  1. Melakukan login sebagai Manager di `http://127.0.0.1:8000/portal/login` menggunakan email `manager@continuum.co.id` dan password `Continuum1@`.
  2. Menunggu halaman Dashboard (`http://127.0.0.1:8000/admin`) terbuka.
  3. Membuka halaman Ticket Board di `http://127.0.0.1:8000/admin/ticket-board`.
  4. Menunggu elemen `body` terlihat dan mengambil seluruh teks yang tampil pada halaman.
  5. Memeriksa apakah teks `"Pengujian Selenium TC-CL-BB-04"` ditemukan pada halaman Ticket Board.
  6. Menutup sesi browser.
* **Hasil yang Diharapkan (Expected Result):**
  * Status pengujian `TC-MNG-BB-05: PASS`.
  * Ticket dari Client dengan subject `"Pengujian Selenium TC-CL-BB-04"` berhasil ditemukan di Ticket Board Manager.
* **Skrip Otomasi (Python Selenium):**

```python
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 15)

try:
    # Login sebagai Manager
    driver.get("http://127.0.0.1:8000/portal/login")

    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("manager@continuum.co.id")

    driver.find_element(By.ID, "form.password").send_keys("Continuum1@")
    driver.find_element(By.CSS_SELECTOR, "button[type='submit']").click()

    wait.until(EC.url_to_be("http://127.0.0.1:8000/admin"))

    # Buka Ticket Board
    driver.get("http://127.0.0.1:8000/admin/ticket-board")

    wait.until(EC.visibility_of_element_located(
        (By.TAG_NAME, "body")
    ))

    # Cari Ticket yang dibuat pada TC-CL-BB-04
    page_text = driver.find_element(By.TAG_NAME, "body").text

    if "Pengujian Selenium TC-CL-BB-04" in page_text:
        print("TC-MNG-BB-05: PASS")
        print("Ticket dari Client berhasil ditemukan di Ticket Board.")
    else:
        print("TC-MNG-BB-05: FAIL")
        print("Ticket dari Client tidak ditemukan di Ticket Board.")

except Exception as e:
    print("TC-MNG-BB-05: FAIL")
    print("Jenis error:", type(e).__name__)
    print("Keterangan:", e)

finally:
    driver.quit()
```

---

### 11. TC-MNG-BB-07: Verifikasi Form Penugasan Staff & Pengaturan Timeline pada Halaman Edit Ticket

* **Tujuan Pengujian (Objective):** Memverifikasi bahwa halaman Edit Ticket pada panel Manager menampilkan komponen form penugasan Staff (`Persons in Charge` dan `Staff`) serta form pengaturan timeline pengerjaan (`Target Closing Date` dan `Mandays`).
* **URL Target:**
  * Login: `http://127.0.0.1:8000/portal/login`
  * Dashboard Admin: `http://127.0.0.1:8000/admin`
  * Edit Ticket: `http://127.0.0.1:8000/admin/tickets/734b2e99-366c-44b8-8d28-e58e8801c452/edit`
* **Data Uji (Test Data):**
  * Email (`ID: form.email`): `manager@continuum.co.id`
  * Password (`ID: form.password`): `Continuum1@`
  * Teks Verifikasi Form Staff (`By.TAG_NAME, "body"`): `persons in charge`, `staff`
  * Teks Verifikasi Form Timeline (`By.TAG_NAME, "body"`): `target closing date`, `mandays`
* **Langkah Pengujian (Test Steps):**
  1. Melakukan login sebagai Manager di `http://127.0.0.1:8000/portal/login` menggunakan email `manager@continuum.co.id` dan password `Continuum1@`.
  2. Menunggu halaman Dashboard (`http://127.0.0.1:8000/admin`) terbuka.
  3. Membuka halaman Edit Ticket di `http://127.0.0.1:8000/admin/tickets/734b2e99-366c-44b8-8d28-e58e8801c452/edit`.
  4. Memastikan URL mengandung `/admin/tickets/` (`EC.url_contains`) dan elemen `body` terlihat.
  5. Mengambil teks halaman (`By.TAG_NAME, "body"`) dalam huruf kecil (*lowercase*).
  6. Memeriksa keberadaan teks `"persons in charge"` dan `"staff"` untuk form penugasan Staff, serta `"target closing date"` dan `"mandays"` untuk form pengaturan timeline.
  7. Menutup sesi browser.
* **Hasil yang Diharapkan (Expected Result):**
  * Status pengujian `TC-MNG-BB-07: PASS`.
  * Halaman Edit Ticket berhasil ditampilkan dengan form penugasan Staff (`Persons in Charge` & `Staff`) dan form pengaturan timeline (`Target Closing Date` & `Mandays`) ditemukan.
* **Skrip Otomasi (Python Selenium):**

```python
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 15)

try:
    # Login sebagai Manager
    driver.get("http://127.0.0.1:8000/portal/login")

    wait.until(EC.visibility_of_element_located(
        (By.ID, "form.email")
    )).send_keys("manager@continuum.co.id")

    driver.find_element(By.ID, "form.password").send_keys("Continuum1@")
    driver.find_element(By.CSS_SELECTOR, "button[type='submit']").click()

    wait.until(EC.url_to_be("http://127.0.0.1:8000/admin"))

    # Buka halaman Edit Ticket
    driver.get(
        "http://127.0.0.1:8000/admin/tickets/734b2e99-366c-44b8-8d28-e58e8801c452/edit"
    )

    wait.until(EC.url_contains("/admin/tickets/"))
    wait.until(EC.visibility_of_element_located(
        (By.TAG_NAME, "body")
    ))

    # Ambil teks halaman
    page_text = driver.find_element(By.TAG_NAME, "body").text.lower()

    # Periksa form penugasan Staff
    staff_found = (
        "persons in charge" in page_text
        and "staff" in page_text
    )

    # Periksa form pengaturan timeline
    timeline_found = (
        "target closing date" in page_text
        and "mandays" in page_text
    )

    # Hasil pengujian
    if staff_found and timeline_found:
        print("TC-MNG-BB-07: PASS")
        print("Halaman Edit Ticket berhasil ditampilkan.")
        print("Form penugasan Staff ditemukan.")
        print("Form pengaturan timeline ditemukan.")

    else:
        print("TC-MNG-BB-07: FAIL")
        print("Form Staff ditemukan:", staff_found)
        print("Form Timeline ditemukan:", timeline_found)

except Exception as e:
    print("TC-MNG-BB-07: FAIL")
    print("Jenis error:", type(e).__name__)
    print("Keterangan:", e)

finally:
    driver.quit()
```

---

### 12. TC-MNG-BB-08: Pengisian Ketentuan Penugasan & Timeline pada Halaman Edit Ticket

* **Tujuan Pengujian (Objective):** Memverifikasi bahwa field pengaturan timeline dan estimasi hari kerja (`Date Started`, `Target Closing Date`, dan `Mandays`) pada halaman Edit Ticket dapat diinputkan dengan nilai yang sesuai.
* **URL Target:**
  * Login: `http://127.0.0.1:8000/portal/login`
  * Dashboard Admin: `http://127.0.0.1:8000/admin`
  * Edit Ticket: `http://127.0.0.1:8000/admin/tickets/734b2e99-366c-44b8-8d28-e58e8801c452/edit`
* **Data Uji (Test Data):**
  * Email (`ID: form.email`): `manager@continuum.co.id`
  * Password (`ID: form.password`): `Continuum1@`
  * Date Started (`ID: form.pic-timeline::data::section.date_started`): `2026-11-30T09:00`
  * Target Closing Date (`ID: form.pic-timeline::data::section.target_closing_date`): `2026-12-02T17:00`
  * Mandays (`ID: form.pic-timeline::data::section.mandays`): `3`
* **Langkah Pengujian (Test Steps):**
  1. Melakukan login sebagai Manager di `http://127.0.0.1:8000/portal/login` menggunakan email `manager@continuum.co.id` dan password `Continuum1@`.
  2. Menunggu halaman Dashboard (`http://127.0.0.1:8000/admin`) terbuka.
  3. Membuka halaman Edit Ticket di `http://127.0.0.1:8000/admin/tickets/734b2e99-366c-44b8-8d28-e58e8801c452/edit`.
  4. Menunggu field `Date Started` (`By.ID, "form.pic-timeline::data::section.date_started"`) terlihat.
  5. Mengisi `Date Started` dengan `'2026-11-30T09:00'` menggunakan JavaScript (`execute_script`) dan memicu event `input` serta `change`.
  6. Mengisi `Target Closing Date` (`By.ID, "form.pic-timeline::data::section.target_closing_date"`) dengan `'2026-12-02T17:00'` menggunakan JavaScript (`execute_script`) dan memicu event `input` serta `change`.
  7. Mengosongkan (`clear()`) dan mengisi field `Mandays` (`By.ID, "form.pic-timeline::data::section.mandays"`) dengan `"3"`.
  8. Mengambil kembali nilai aktual (`get_attribute("value")`) pada ketiga field untuk memverifikasi kesesuaian dengan nilai input (tanpa menyimpan perubahan).
  9. Menutup sesi browser.
* **Hasil yang Diharapkan (Expected Result):**
  * Status pengujian `TC-MNG-BB-08: PASS`.
  * Seluruh ketentuan penugasan (`Date Started` = `"2026-11-30T09:00"`, `Target Closing Date` = `"2026-12-02T17:00"`, `Mandays` = `"3"`) berhasil diinputkan sesuai nilai yang diharapkan.
* **Skrip Otomasi (Python Selenium):**

```python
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

    wait.until(EC.visibility_of_element_located((
        By.ID, "form.pic-timeline::data::section.date_started"
    )))

    # 3. Isi Date Started menggunakan JavaScript
    date_started = driver.find_element(
        By.ID, "form.pic-timeline::data::section.date_started"
    )

    driver.execute_script("""
        arguments[0].value = '2026-11-30T09:00';
        arguments[0].dispatchEvent(new Event('input', {bubbles: true}));
        arguments[0].dispatchEvent(new Event('change', {bubbles: true}));
    """, date_started)

    # 4. Isi Target Closing Date menggunakan JavaScript
    target_closing = driver.find_element(
        By.ID, "form.pic-timeline::data::section.target_closing_date"
    )

    driver.execute_script("""
        arguments[0].value = '2026-12-02T17:00';
        arguments[0].dispatchEvent(new Event('input', {bubbles: true}));
        arguments[0].dispatchEvent(new Event('change', {bubbles: true}));
    """, target_closing)

    # 5. Isi Mandays
    mandays = driver.find_element(
        By.ID, "form.pic-timeline::data::section.mandays"
    )
    mandays.clear()
    mandays.send_keys("3")

    # 6. Ambil nilai aktual
    date_started_value = date_started.get_attribute("value")
    target_closing_value = target_closing.get_attribute("value")
    mandays_value = mandays.get_attribute("value")

    print("Date Started:", date_started_value)
    print("Target Closing Date:", target_closing_value)
    print("Mandays:", mandays_value)

    # 7. Periksa hasil pengujian
    if (
        date_started_value == "2026-11-30T09:00"
        and target_closing_value == "2026-12-02T17:00"
        and mandays_value == "3"
    ):
        print("\nTC-MNG-BB-08: PASS")
        print("Seluruh ketentuan penugasan berhasil diinputkan.")
    else:
        print("\nTC-MNG-BB-08: FAIL")
        print("Nilai input belum sesuai Expected Result.")

    print("\nPerubahan belum disimpan.")

except Exception as e:
    print("TC-MNG-BB-08: FAIL")
    print("Jenis error:", type(e).__name__)
    print("Keterangan:", e)

finally:
    driver.quit()
```

---

### 13. TC-MNG-BB-09: Verifikasi Konsistensi Input Ketentuan Penugasan & Timeline Ticket

* **Tujuan Pengujian (Objective):** Memverifikasi ulang konsistensi pengisian field ketentuan penugasan dan timeline (`Date Started`, `Target Closing Date`, dan `Mandays`) pada halaman Edit Ticket untuk memastikan seluruh nilai input terbaca sesuai ekspektasi.
* **URL Target:**
  * Login: `http://127.0.0.1:8000/portal/login`
  * Dashboard Admin: `http://127.0.0.1:8000/admin`
  * Edit Ticket: `http://127.0.0.1:8000/admin/tickets/734b2e99-366c-44b8-8d28-e58e8801c452/edit`
* **Data Uji (Test Data):**
  * Email (`ID: form.email`): `manager@continuum.co.id`
  * Password (`ID: form.password`): `Continuum1@`
  * Date Started (`ID: form.pic-timeline::data::section.date_started`): `2026-11-30T09:00`
  * Target Closing Date (`ID: form.pic-timeline::data::section.target_closing_date`): `2026-12-02T17:00`
  * Mandays (`ID: form.pic-timeline::data::section.mandays`): `3`
* **Langkah Pengujian (Test Steps):**
  1. Melakukan login sebagai Manager di `http://127.0.0.1:8000/portal/login` menggunakan email `manager@continuum.co.id` dan password `Continuum1@`.
  2. Menunggu halaman Dashboard (`http://127.0.0.1:8000/admin`) terbuka.
  3. Membuka halaman Edit Ticket di `http://127.0.0.1:8000/admin/tickets/734b2e99-366c-44b8-8d28-e58e8801c452/edit`.
  4. Menunggu field `Date Started` (`By.ID, "form.pic-timeline::data::section.date_started"`) terlihat.
  5. Mengisi `Date Started` dengan `'2026-11-30T09:00'` menggunakan JavaScript (`execute_script`) dan memicu event `input` serta `change`.
  6. Mengisi `Target Closing Date` (`By.ID, "form.pic-timeline::data::section.target_closing_date"`) dengan `'2026-12-02T17:00'` menggunakan JavaScript (`execute_script`) dan memicu event `input` serta `change`.
  7. Mengosongkan (`clear()`) dan mengisi field `Mandays` (`By.ID, "form.pic-timeline::data::section.mandays"`) dengan `"3"`.
  8. Mengambil kembali nilai aktual (`get_attribute("value")`) pada ketiga field dan membandingkannya dengan nilai yang diharapkan (tanpa menyimpan perubahan).
  9. Menutup sesi browser.
* **Hasil yang Diharapkan (Expected Result):**
  * Status pengujian `TC-MNG-BB-09: PASS`.
  * Seluruh ketentuan penugasan (`Date Started` = `"2026-11-30T09:00"`, `Target Closing Date` = `"2026-12-02T17:00"`, `Mandays` = `"3"`) berhasil diinputkan sesuai nilai yang diharapkan.
* **Skrip Otomasi (Python Selenium):**

```python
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

    wait.until(EC.visibility_of_element_located((
        By.ID, "form.pic-timeline::data::section.date_started"
    )))

    # 3. Isi Date Started menggunakan JavaScript
    date_started = driver.find_element(
        By.ID, "form.pic-timeline::data::section.date_started"
    )

    driver.execute_script("""
        arguments[0].value = '2026-11-30T09:00';
        arguments[0].dispatchEvent(new Event('input', {bubbles: true}));
        arguments[0].dispatchEvent(new Event('change', {bubbles: true}));
    """, date_started)

    # 4. Isi Target Closing Date menggunakan JavaScript
    target_closing = driver.find_element(
        By.ID, "form.pic-timeline::data::section.target_closing_date"
    )

    driver.execute_script("""
        arguments[0].value = '2026-12-02T17:00';
        arguments[0].dispatchEvent(new Event('input', {bubbles: true}));
        arguments[0].dispatchEvent(new Event('change', {bubbles: true}));
    """, target_closing)

    # 5. Isi Mandays
    mandays = driver.find_element(
        By.ID, "form.pic-timeline::data::section.mandays"
    )
    mandays.clear()
    mandays.send_keys("3")

    # 6. Ambil nilai aktual
    date_started_value = date_started.get_attribute("value")
    target_closing_value = target_closing.get_attribute("value")
    mandays_value = mandays.get_attribute("value")

    print("Date Started:", date_started_value)
    print("Target Closing Date:", target_closing_value)
    print("Mandays:", mandays_value)

    # 7. Periksa hasil pengujian
    if (
        date_started_value == "2026-11-30T09:00"
        and target_closing_value == "2026-12-02T17:00"
        and mandays_value == "3"
    ):
        print("\nTC-MNG-BB-09: PASS")
        print("Seluruh ketentuan penugasan berhasil diinputkan.")
    else:
        print("\nTC-MNG-BB-09: FAIL")
        print("Nilai input belum sesuai Expected Result.")

    print("\nPerubahan belum disimpan.")

except Exception as e:
    print("TC-MNG-BB-09: FAIL")
    print("Jenis error:", type(e).__name__)
    print("Keterangan:", e)

finally:
    driver.quit()
```