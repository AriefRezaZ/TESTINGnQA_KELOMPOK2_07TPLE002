# TEST REPORT
# CONTINUUM – SUPPORT TICKETING SYSTEM

## 1. Pendahuluan

Dokumen Test Report ini berisi hasil pelaksanaan Software Testing dan Quality Assurance pada aplikasi **Continuum – Support Ticketing System**.

Pengujian dilakukan untuk mengevaluasi kesesuaian fungsi aplikasi, hak akses berdasarkan role, logika internal program, serta kinerja aplikasi pada kondisi pengujian yang telah ditentukan.

Pengujian mencakup Functional Testing melalui White-Box Testing dan Black-Box Testing, Non-Functional Testing melalui Performance Testing (load, spike, soak, volume Testing) serta User Acceptance Testing (UAT).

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

## 3. Ruang Lingkup Pengujian

Pengujian dilakukan terhadap fitur utama aplikasi berdasarkan tiga role pengguna, yaitu Client, Staff, dan Manager.

| Role | Fitur yang Diuji |
|---|---|
| Client | Login, Logout, membuat Ticket, memantau status Ticket, serta memberikan Rating dan Feedback. |
| Staff | Login, Logout, mengakses Ticket Board, melihat dan menangani Ticket, memperbarui status Ticket, serta melihat Rating dan Feedback. |
| Manager | Login, Logout, melihat Dashboard dan statistik, mengakses Ticket Board, mengelola Ticket, memilih Staff, menentukan SLA, serta memantau status Ticket. |

Jenis pengujian yang dilaksanakan:

1. **White-Box Testing:** menguji logika internal program menggunakan PHPUnit.
2. **Black-Box Testing:** menguji fungsi aplikasi melalui antarmuka browser menggunakan Selenium.
3. **Performance Testing:** mengukur waktu respons aplikasi dan mengevaluasi kinerja aplikasi ketika menerima beban pengguna virtual secara bersamaan menggunakan Apache JMeter 
5. **User Acceptance Testing (UAT):** mengevaluasi kesesuaian aplikasi dengan kebutuhan dan ekspektasi pengguna.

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

## 5. Hasil Pengujian

### 5.1 White-Box Testing

White-Box Testing dilakukan menggunakan PHPUnit untuk memeriksa logika internal program pada bagian source code yang menjadi objek pengujian.

Pengujian mencakup model, autentikasi, middleware, hak akses, dan komponen antarmuka aplikasi.

**Hasil eksekusi PHPUnit:**

| File Pengujian | Jumlah Test | Hasil |
|---|---:|---|
| AccessAndUiWhiteboxTest.php | 22 | PASS |
| TicketModelsWhiteboxTest.php | 27 | PASS |
| ClientLoginTest.php | 4 | PASS |
| ClientCreateTicketTest.php | 1 | PASS |
| Unit ExampleTest.php | 1 | PASS |
| Feature ExampleTest.php | 1 | PASS |
| **Total** | **56** | **PASS** |

**Ringkasan hasil eksekusi:**

| Metrik | Hasil |
|---|---:|
| Total Tests | 56 |
| Passed | 56 |
| Failed | 0 |
| Assertions | 145 |

Berdasarkan hasil eksekusi `php artisan test`, seluruh 56 test berhasil dijalankan tanpa kegagalan.

Dari keseluruhan test tersebut, 49 test terdapat pada dua file pengujian White-Box utama, yaitu `AccessAndUiWhiteboxTest.php` dan `TicketModelsWhiteboxTest.php`.

Hasil ini menunjukkan bahwa fungsi dan kondisi yang diperiksa melalui test script PHPUnit memberikan hasil sesuai dengan assertion yang telah ditentukan.

### 5.2 Automation Black-Box Testing

Automation Black-Box Testing dilakukan menggunakan Selenium untuk memverifikasi fungsi aplikasi melalui antarmuka browser berdasarkan Test Scenario dan Test Case.

Pengujian mencakup alur penggunaan aplikasi berdasarkan role Client, Staff, dan Manager.

**Rekapitulasi hasil pengujian:**

| Status | Jumlah |
|---|---:|
| PASS | 31 |
| FAIL | 2 |
| N/A | 2 |
| **Total baris pengujian** | **35** |

Dari 35 baris pengujian, terdapat 31 pengujian dengan status PASS dan 2 pengujian dengan status FAIL. Dua baris berstatus N/A karena tidak dijalankan.
**Temuan Automation Black-Box Testing:**

| Test Case | Fitur | Hasil Aktual | Status |
|---|---|---|---|
| TC-CL-BB-05 | Submit Ticket | Ticket berhasil disimpan meskipun Description tidak diisi. | FAIL |
| TC-MNG-BB-11, TC-MNG-BB-11B, TC-MNG-BB-11C | Penugasan Ticket | Sistem masih mengizinkan penyimpanan Ticket tanpa memilih Staff dan tanpa mengisi Target Closing Date serta Mandays sesuai skenario pengujian. | FAIL |

**Analisis Temuan:**

1. **Validasi Description pada pembuatan Ticket**

   Pada TC-CL-BB-05, sistem masih mengizinkan Client menyimpan Ticket tanpa mengisi Description, meskipun field tersebut ditandai wajib diisi.

   Kondisi ini menunjukkan bahwa validasi Description belum berjalan sesuai dengan hasil yang diharapkan.

2. **Validasi penugasan Ticket oleh Manager**

   Pada TC-MNG-BB-11 beserta variasi TC-MNG-BB-11B dan TC-MNG-BB-11C, ditemukan bahwa sistem masih mengizinkan penyimpanan Ticket ketika terdapat data penugasan atau SLA yang tidak diisi sesuai skenario pengujian.

   Kondisi ini menunjukkan bahwa validasi pada pemilihan Staff, Target Closing Date, dan Mandays perlu diperiksa kembali.

**Rekomendasi:**

- Menambahkan atau memperbaiki validasi wajib pada field Description.
- Memastikan pemilihan Staff dan pengisian data SLA divalidasi sesuai aturan bisnis yang ditetapkan.
- Memastikan nilai Mandays tidak menerima nilai yang tidak valid.

### 5.3 Performance Testing

Performance Testing dilakukan menggunakan Apache JMeter untuk mengukur waktu respons aplikasi pada skenario pengujian yang telah ditentukan.

Pengujian terdiri dari Baseline Testing dan beberapa jenis pengujian performa, seperti Stress Testing, Spike Testing, Soak Testing, dan Volume Testing.

**Rekapitulasi hasil pengujian:**

| Status | Jumlah |
|---|---:|
| PASS | 5 |
| FAIL | 3 |
| Not Run | 1 (belum dijalankan) |
| **Total** | **9** |

**Analisis Performance Testing:**
**Rekapitulasi hasil Performance Testing:**

| Test Scenario ID | Test Case ID | Jenis Pengujian | Hasil Pengujian | Status |
|---|---|---|---|---|
| PTS-004 | TC-PTS-004 | Load Testing | Rata-rata response time proses portal login ke halaman admin sebesar 10.144 ms, error rate 0%, throughput tercatat 0,93. | FAIL |
| PTS-006 | TC-PTS-006 | Spike Testing | Pada 50 pengguna serentak, error rate 0%. Pada 100 pengguna serentak, error rate meningkat menjadi 100%. | FAIL |
| PTS-008 | TC-PTS-008 | Soak Testing | Average response time sebesar 16.359 ms. | FAIL |


Hasil tersebut menunjukkan bahwa respons aplikasi berbeda pada setiap skenario dan konfigurasi beban. Peningkatan jumlah pengguna virtual pada pengujian tertentu juga menunjukkan adanya penurunan kinerja yang perlu dievaluasi. Hasil ini juga menunjukkan bahwa tidak adanya error belum tentu berarti kinerja aplikasi telah memenuhi kriteria penerimaan. Waktu respons tetap perlu dievaluasi berdasarkan target yang ditentukan dalam Acceptance Criteria.

### 5.5 User Acceptance Testing (UAT)

UAT dilakukan untuk mengevaluasi kesesuaian fungsi dan alur penggunaan aplikasi berdasarkan kebutuhan serta ekspektasi pengguna.

Pengujian melibatkan aktivitas Client, Staff, dan Manager.

**Rekapitulasi hasil UAT:**

| Status | Jumlah |
|---|---:|
| PASS | 31 |
| FAIL | 2 |
| N/A | 2 |
| **Total baris pengujian** | **35** |

**Temuan UAT:**

| UAT Test Case ID | Role | Fitur | Hasil Aktual | User Feedback | Status |
|---|---|---|---|---|---|
| UAT-CL-05 | Client | Submit Ticket | Ticket tetap dapat dibuat meskipun Description tidak diisi. | Description harus mandatory. | FAIL |
| UAT-MG-11 | Manager | Penugasan Ticket | Sistem menampilkan informasi kegagalan penyimpanan untuk input tanggal yang tidak valid. Namun, Mandays dengan nilai negatif masih dapat disimpan. | Mandays seharusnya terisi otomatis ketika tanggal awal dan akhir ditentukan. | FAIL |

**Analisis UAT:**

1. Sebagian besar skenario UAT memperoleh status PASS, yang menunjukkan bahwa alur penggunaan utama aplikasi dapat dijalankan sesuai dengan hasil yang diharapkan pengguna.
2. Pada UAT-CL-05, pengguna menemukan bahwa Description masih dapat dikosongkan ketika membuat Ticket. Hal ini menunjukkan perlunya perbaikan validasi input.
3. Pada UAT-MG-11, pengguna menemukan bahwa nilai Mandays negatif masih dapat disimpan. Selain itu, pengguna mengharapkan Mandays dapat terisi otomatis berdasarkan tanggal awal dan akhir pengerjaan.

Temuan UAT menjadi masukan untuk perbaikan aplikasi agar fungsi yang tersedia lebih sesuai dengan kebutuhan pengguna.

## 6. Defect dan Temuan Pengujian

Berdasarkan hasil Automation Black-Box Testing dan UAT, ditemukan beberapa ketidaksesuaian pada aplikasi.

| No. | Temuan | Sumber Pengujian | Dampak |
|---|---|---|---|
| 1 | Description pada pembuatan Ticket dapat dikosongkan dan Ticket tetap berhasil disimpan. | TC-CL-BB-05 dan UAT-CL-05 | Ticket dapat tersimpan tanpa deskripsi permasalahan dari Client. |
| 2 | Sistem masih mengizinkan penyimpanan Ticket tanpa memilih Staff dan tanpa melengkapi data Target Closing Date serta Mandays sesuai skenario pengujian. | TC-MNG-BB-11, TC-MNG-BB-11B, TC-MNG-BB-11C | Data penugasan dan SLA dapat tersimpan dalam kondisi yang tidak sesuai dengan kebutuhan pengujian. |
| 3 | Mandays dengan nilai negatif masih dapat disimpan. | UAT-MG-11 | Data estimasi waktu pengerjaan dapat menjadi tidak valid. |

Temuan-temuan tersebut akan disampaikan kepada pihak pengembang untuk ditindaklanjuti.

## 7. Kesimpulan

Rekapitulasi Keseluruhan Hasil Pengujian

| Jenis Pengujian | Tools | PASS | FAIL | N/A / Not Run / Belum Dicantumkan |
|---|---|---:|---:|---:|
| White-Box Testing | PHPUnit | 56 | 0 | 0 |
| Black-Box Testing | Selenium | 31 | 2 | 2 |
| Performance Testing | Apache JMeter | 5 | 3 | 1 |
| UAT | UAT Test Scenario | 31 | 2 | 2 |

Berdasarkan hasil pengujian yang telah dilaksanakan, diperoleh kesimpulan sebagai berikut:

1. **White-Box Testing:** seluruh 56 test berhasil dieksekusi menggunakan PHPUnit dengan status PASS dan tidak ditemukan kegagalan assertion. (**belum final**)
2. **Black-Box Testing:** dari 35 baris pengujian, terdapat 31 PASS, 2 FAIL, 2 N/A. Temuan utama berkaitan dengan validasi Description pada pembuatan Ticket dan validasi data penugasan serta SLA oleh Manager.
3. **Performance Testing:** dari 9 Test Case, terdapat 5 PASS, 3 FAIL, dan 1 Not Run. Hasil pengujian menunjukkan bahwa waktu respons dan stabilitas aplikasi berbeda pada setiap skenario beban.
4. **Load Testing:** dua skenario yang tercatat sebagai Load Testing menunjukkan error rate 0%, tetapi response time meningkat dari 6.193 ms menjadi 10.144 ms.
5. **UAT:** dari 35 baris pengujian, terdapat 31 PASS, 2 FAIL, dan 2 N/A. Pengguna memberikan masukan terkait validasi Description dan perhitungan Mandays.

Secara keseluruhan, pengujian menunjukkan bahwa sebagian besar fungsi yang diuji dapat berjalan sesuai skenario. Namun, masih terdapat beberapa ketidaksesuaian fungsional dan kendala kinerja yang perlu menjadi perhatian dalam evaluasi kualitas Continuum – Support Ticketing System.

## 9. Rekomendasi

Berdasarkan hasil dan temuan pengujian, rekomendasi yang diberikan adalah:

1. Memperbaiki validasi Description pada proses pembuatan Ticket agar Ticket tidak dapat disimpan ketika field wajib tersebut kosong.
2. Memperbaiki validasi penugasan Ticket agar pemilihan Staff dan pengisian data SLA mengikuti aturan yang ditentukan.
3. Memastikan Mandays tidak menerima nilai negatif dan mengevaluasi kemungkinan pengisian otomatis berdasarkan tanggal pengerjaan.
4. Melakukan evaluasi terhadap response time pada skenario Performance Testing yang memperoleh status FAIL.
5. Mengevaluasi kapasitas aplikasi dalam menangani peningkatan pengguna virtual, khususnya pada Spike Testing.
6. Memeriksa kembali satuan throughput pada laporan JMeter agar interpretasi hasil pengukuran akurat.

## 10. [Test Script](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/tree/main/Test%20Script/Black-Box%20Testing) dan [Test Evidence](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/tree/main/Test%20Evidence)

Bukti pelaksanaan pengujian disimpan sebagai bagian dari dokumentasi proyek, meliputi:

1. **White-Box Testing:** Test Script dan screenshot hasil eksekusi PHPUnit.
2. **Black-Box Testing:** Test Script dan screenshot hasil eksekusi Selenium.
3. **Performance Testing Testing:** screenshot hasil pengujian Apache JMeter.
4. **UAT:** screenshot hasil pengujian dan User Feedback.

Seluruh evidence dan dokumentasi pengujian disimpan dalam repository GitHub proyek.

---

**Dokumen:** Test Report  
**Aplikasi:** Continuum – Support Ticketing System  
**Proyek:** Software Testing & Quality Assurance  
**Kelompok:** 2 – 07TPLE002