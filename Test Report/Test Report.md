# TEST REPORT
# CONTINUUM – SUPPORT TICKETING SYSTEM

## 1. Pendahuluan

Dokumen Test Report ini berisi hasil pelaksanaan Software Testing dan Quality Assurance pada aplikasi **Continuum – Support Ticketing System**.

Pengujian dilakukan untuk mengevaluasi kesesuaian fungsi aplikasi, hak akses berdasarkan role, logika internal program, serta kinerja aplikasi pada kondisi pengujian yang telah ditentukan.

Pengujian mencakup Functional Testing melalui White-Box Testing dan Black-Box Testing, Non-Functional Testing melalui Performance Testing (load, spike, soak, volume Testing), API Testing, User Acceptance Testing (UAT) dan Security Testing.

Laporan ini menyajikan hasil eksekusi pengujian, temuan atau defect, analisis hasil, dan kesimpulan berdasarkan pengujian yang telah dilaksanakan.

## 2. Informasi Pengujian

| Komponen | Keterangan |
|---|---|
| Nama Aplikasi | Continuum – Support Ticketing System |
| Jenis Aplikasi | Web Application |
| Framework | Laravel 12 |
| Admin Interface | Filament 4 |
| Lingkungan Pengujian | Lokal (XAMPP) |
| Browser | Google Chrome 158.0.8127.37 |
| White-Box Testing Tool | PHPUnit |
| Black-Box Testing Tool | Selenium 4.54.0 |
| Programming Language Selenium | Python 3.13.2 |
| Performance Testing Tool | Apache JMeter |
| API Testing Tool | Postman |
| Security Testing Tool | PHPUnit |

## 3. Ruang Lingkup Pengujian

Pengujian dilakukan terhadap fitur utama aplikasi berdasarkan tiga role pengguna, yaitu Client, Staff, dan Manager.

| Role | Fitur yang Diuji |
|---|---|
| Client | Login, Logout, membuat Ticket, memantau status Ticket, serta memberikan Rating dan Feedback. |
| Staff | Login, Logout, mengakses Ticket Board, melihat dan menangani Ticket, memperbarui status Ticket, serta melihat Rating dan Feedback. |
| Manager | Login, Logout, melihat Dashboard dan statistik, mengakses Ticket Board, mengelola Ticket, memilih Staff, menentukan SLA, serta memantau status Ticket. |

Jenis pengujian yang dilaksanakan:

1. **White-Box Testing:** menguji logika dan struktur internal program menggunakan PHPUnit.
2. **Black-Box Testing:** menguji fungsi aplikasi melalui antarmuka browser menggunakan Selenium.
3. **Performance Testing:** mengukur waktu respons aplikasi dan mengevaluasi kinerja aplikasi ketika menerima beban pengguna virtual secara bersamaan menggunakan Apache JMeter 
4. **API Testing:**  menguji komunikasi dan pertukaran data melalui Application Programming Interface (API)
5. **User Acceptance Testing (UAT):** mengevaluasi kesesuaian aplikasi dengan kebutuhan dan ekspektasi pengguna.
6. **Security Testing:** memastikan bahwa aplikasi terlindungi dari akses yang tidak sah, penyalahgunaan hak akses, serta ancaman keamanan yang dapat membahayakan sistem dan data pengguna.

## 4. Lingkungan dan Tools Pengujian

| Komponen | Keterangan |
|---|---|
| Operating System | Windows |
| Web Server | Apache (XAMPP) |
| Application Framework | Laravel 12 |
| Admin Interface | Filament 4 |
| Browser | Google Chrome |
| White-Box Testing | PHPUnit |
| Black-Box Testing | Selenium |
| Performance Testing | Apache JMeter |
| API Testing | Postman |
| Security Testing Tool | PHPUnit |

## 5. Hasil Pengujian

### 5.1 [Automation White-Box Testing](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Documentation/Test%20Documentation%20Automation%20Testing%20(whitebox).md)

**White-Box Testing dilakukan menggunakan PHPUnit untuk memeriksa logika internal program pada bagian source code yang menjadi objek pengujian.**

Pengujian mencakup model, autentikasi, middleware, hak akses, dan komponen antarmuka aplikasi.

**Ringkasan Hasil Pengujian:**

| Teknik Pengujian | Jumlah Test | Hasil |
|---|---:|---|
| Basis Path Testing | 51 | PASS |
| Branch | 8 | PASS |
| Branch, Condition | 21 | PASS |
| Branch, Data Flow | 4 | PASS |
| C0ndition | 10 | PASS |
| Loop | 3 | PASS |
| Statement | 3 | PASS |
| **Total** | **100** | **PASS** |


| Status | Jumlah |
|---|---:|
| PASS | 100 |
| FAIL | 0 |
| N/A | 0 |
| **Total baris pengujian** | **100** |


### 5.2 [Automation Black-Box Testing](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Documentation/Test%20Documentation%20-%20Automation%20Testing%20-%20Blackbox%20.md)

**Automation Black-Box Testing dilakukan menggunakan Selenium untuk memverifikasi fungsi aplikasi melalui antarmuka browser berdasarkan Test Scenario dan Test Case.**

Pengujian mencakup alur penggunaan aplikasi berdasarkan role Client, Staff, dan Manager.

**Ringkasan Hasil Pengujian:**

| Status | Jumlah |
|---|---:|
| PASS | 31 |
| FAIL | 2 |
| N/A | 2 |
| **Total baris pengujian** | **35** |

Dari 35 baris pengujian, terdapat 31 pengujian dengan status PASS dan 2 pengujian dengan status FAIL. Dua baris berstatus N/A karena tidak dijalankan.

### 5.3 [Performance Testing](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Documentation/Test%20Documentation%20-%20Performance%20Testings.md
)

**Performance Testing dilakukan menggunakan Apache JMeter untuk mengukur waktu respons aplikasi pada skenario pengujian yang telah ditentukan. Pengujian terdiri dari Baseline Testing dan beberapa jenis pengujian performa, seperti Stress Testing, Spike Testing, Soak Testing, dan Volume Testing.**

**Rekapitulasi hasil pengujian:**

| Status | Jumlah |
|---|---:|
| PASS | 6 |
| FAIL | 3 |
| N/A | 0 |
| **Total** | **9** |

### 5.4 [API Testing](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Documentation/Test%20Documentation%20API%20Testing.md
)

**API Testing dijalankan melalui postman, namun berdasarkan pemeriksaan struktur routing dan source code aplikasi Continuum, tidak ditemukan REST API internal yang menjadi objek pengujian. Oleh karena itu, API Testing tidak dilaksanakan**

**Rekapitulasi hasil pengujian:**

| Status | Jumlah |
|---|---:|
| PASS | 0 |
| FAIL | 0 |
| N/A | 10 |
| **Total** | **10** |

### 5.5 [User Acceptance Testing (UAT)](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Documentation/Test%20Documentation%20-%20UAT.md
)

**UAT dilakukan untuk mengevaluasi kesesuaian fungsi dan alur penggunaan aplikasi berdasarkan kebutuhan serta ekspektasi pengguna.**

Pengujian melibatkan aktivitas Client, Staff, dan Manager.

**Rekapitulasi hasil UAT:**

| Status | Jumlah |
|---|---:|
| PASS | 31 |
| FAIL | 2 |
| N/A | 2 |
| **Total baris pengujian** | **35** |

### 5.6 [Security Testing](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Documentation/Test%20Documentation%20-%20Security%20Testing.md
)
**Security Testing berfungsi untuk memastikan bahwa aplikasi terlindungi dari akses yang tidak sah, penyalahgunaan hak akses, serta ancaman keamanan yang dapat membahayakan sistem dan data pengguna.**

| Teknik Pengujian | Jumlah Test | Hasil |
|---|---:|---|
| Authentication | 1 | PASS |
| Authentication / Authorization | 2 | PASS |
| Authorization | 4 | PASS |
| Authorization / Confidentiality | 1 | PASS |
| **Total** | **8** | **PASS** |

**Rekapitulasi hasil Security Testing**
| Status | Jumlah |
|---|---:|
| PASS | 8 |
| FAIL | 0 |
| N/A | 0 |
| **Total baris pengujian** | **8** |


## 6. Rekap dan Temuan Pengujian

**Rekapitulasi Keseluruhan Hasil Pengujian**

| Jenis Pengujian | Tools | PASS | FAIL | N/A / Not Run |
|---|---|---:|---:|---:|
| White-Box Testing | PHPUnit | 100 | 0 | 0 |
| Black-Box Testing | Selenium | 31 | 2 | 2 |
| Performance Testing | Apache JMeter | 6 | 3 | 0 |
| API Testing | Postman | 0 | 0 | 10 |
| UAT | UAT Test Scenario | 31 | 2 | 2 |
| Security Testing | PHPUnit | 8 | 0 | 0 |

**Berdasarkan hasil pengujian, ditemukan beberapa bug atau defect sebagai berikut:**

| No. | Sumber Pengujian | Temuan | Test Case ID | Dampak |
|---|---|---|---|---|
| 1 | BlackBox Testing | Ticket berhasil disimpan meskipun Description tidak diisi. | TC-CL-BB-05 | Ticket dapat tersimpan tanpa deskripsi permasalahan dari Client. |
| 2 | BlackBox Testing | Sistem masih mengizinkan penyimpanan Ticket tanpa memilih Staff dan tanpa mengisi Target Closing Date serta Mandays sesuai skenario pengujian. | TC-MNG-BB-11 | Data penugasan dan SLA dapat tersimpan dalam kondisi yang tidak sesuai dengan kebutuhan pengujian. |
| 3 | Performance Testing (Load testing) | Respon time rata2 halaman portal login ke login admin = 10144ms. Error Rate 0%, Throughput 0,93sec | TC-PTS-004 | Waktu respons yang mencapai 10.144 ms dapat membuat pengguna harus menunggu lebih lama saat mengakses halaman, sehingga menghambat kelancaran operasional. |  
| 4 | Performance Testing (Spike testing) | Pada percobaan 50 user serentak error rate 0%. Pada percobaan 100 user serentak error rate 100% | TC-PTS-006  | Sistem tidak mampu menangani lonjakan hingga 100 pengguna secara bersamaan, sehingga berisiko menyebabkan kegagalan akses dan menghambat aktivitas pengguna. |
| 5 | Performance Testing (Soak testing) | Average response time 16359ms | TC-PTS-008 | Rata-rata waktu respons yang mencapai 16.359 ms dapat menyebabkan sistem terasa lambat saat digunakan dalam jangka waktu pengujian yang berkelanjutan. |
| 6 | UAT | Pada pengecekan input mandatory (*) meskipun description tidak diisi namun tetap bisa Create | UAT-CL-05 | Ticket dapat dibuat tanpa Description sehingga informasi permasalahan dari Client tidak lengkap. Hal ini dapat menyulitkan Staff dalam memahami dan menangani Ticket. |
| 7 | UAT | Sistem menampilkan informasi kegagalan penyimpanan "Please enter a valid value. The field is incomplete or has an invalid date". Namun begitu, saat pengisian mandays dibuat minus tetap dapat tersimpan | UAT-MG-11 | Mandays bernilai negatif tetap dapat disimpan sehingga data estimasi waktu pengerjaan menjadi tidak valid dan berpotensi menyebabkan kesalahan dalam perencanaan serta pemantauan SLA. |

Temuan-temuan tersebut akan disampaikan kepada pihak pengembang untuk ditindaklanjuti.

## 7. Rekomendasi Perbaikan

**Berdasarkan hasil Black-Box Testing, Performance Testing, dan User Acceptance Testing (UAT), berikut rekomendasi perbaikan yang dapat dilakukan:**

| No. | Test Case ID | Rekomendasi Perbaikan |
|---|---|---|
| 1 | TC-CL-BB-05 | Menambahkan validasi wajib pada field **Description** agar Client tidak dapat menyimpan Ticket sebelum mengisi deskripsi permasalahan. |
| 2 | TC-MNG-BB-11 | Menambahkan validasi wajib pada penugasan Ticket agar Manager harus memilih Staff, mengisi Target Closing Date, dan menentukan Mandays sebelum menyimpan perubahan. |
| 3 | TC-PTS-004 | Melakukan optimasi proses login dan komunikasi antara Portal dan Admin, termasuk mengevaluasi query database, pemrosesan aplikasi, serta penggunaan resource server untuk mengurangi waktu respons. |
| 4 | TC-PTS-006 | Melakukan optimasi kapasitas server dan pengelolaan request secara bersamaan, termasuk pengaturan koneksi database dan mekanisme antrean agar sistem tetap dapat melayani lonjakan pengguna. |
| 5 | TC-PTS-008 | Melakukan evaluasi performa aplikasi selama beban berjalan dalam waktu lama, termasuk pemantauan penggunaan CPU, RAM, koneksi database, dan kemungkinan memory leak untuk mengurangi waktu respons. |
| 6 | UAT-CL-05 | Memastikan field **Description** memiliki validasi mandatory di sisi aplikasi dan server sehingga Ticket tidak dapat dibuat apabila deskripsi belum diisi. |
| 7 | UAT-MG-11 | Menambahkan validasi Mandays agar hanya menerima nilai positif sesuai kebutuhan sistem. Selain itu, Mandays sebaiknya dihitung otomatis berdasarkan tanggal awal dan Target Closing Date jika memang menjadi ketentuan proses bisnis. |

### Catatan Perbaikan

**Beberapa temuan dari pengujian berbeda menunjukkan masalah yang berkaitan:**

1. **TC-CL-BB-05 dan UAT-CL-05:** Keduanya menunjukkan bahwa validasi wajib pada field Description belum berjalan dengan baik.
2. **TC-MNG-BB-11 dan UAT-MG-11:** Keduanya berkaitan dengan validasi data penugasan dan Mandays.

Oleh karena itu, perbaikan sebaiknya difokuskan pada validasi input Ticket, validasi penugasan dan SLA, serta optimasi performa aplikasi agar sistem dapat berjalan lebih stabil dan sesuai kebutuhan pengguna.

## 8. [Test Script](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/tree/main/Test%20Script/Black-Box%20Testing) dan [Test Evidence](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/tree/main/Test%20Evidence)

**Bukti pelaksanaan pengujian disimpan sebagai bagian dari dokumentasi proyek, meliputi:**

1. **White-Box Testing:** Test Script dan screenshot hasil eksekusi PHPUnit.
2. **Black-Box Testing:** Test Script dan screenshot hasil eksekusi Selenium.
3. **Performance Testing Testing:** screenshot hasil pengujian Apache JMeter.
4. **API Testing:** screenshot hasil pencarian awal REST API.
5. **UAT:** screenshot hasil pengujian dan User Feedback.
6. **Security Testing** screenshoot hasil pengujian dan hasil eksekusi PHPUnit.

Seluruh evidence dan dokumentasi pengujian disimpan dalam repository GitHub proyek.

---

**Dokumen:** Test Report  
**Aplikasi:** Continuum – Support Ticketing System  
**Proyek:** Software Testing & Quality Assurance  
**Kelompok:** 2 – 07TPLE002
