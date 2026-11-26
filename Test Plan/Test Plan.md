# TEST PLAN

## Support Ticketing System

### 1. Pendahuluan

Dokumen Test Plan ini disusun sebagai pedoman pelaksanaan pengujian pada aplikasi Support Ticketing System. Pengujian dilakukan untuk memastikan bahwa sistem berjalan sesuai dengan kebutuhan dan fungsi yang telah ditentukan.

Pengujian mencakup pengujian fungsional, pengujian otomatis terhadap logika internal program, serta pengujian performa untuk mengevaluasi kemampuan dan kinerja sistem.

### 2. Test Objectives

Tujuan pengujian adalah:

1. Memastikan fitur aplikasi berjalan sesuai dengan kebutuhan dan fungsi yang telah ditentukan.
2. Memastikan setiap Role memiliki hak akses sesuai dengan ketentuan sistem.
3. Mengidentifikasi kesalahan atau kegagalan pada fitur aplikasi.
4. Memeriksa logika internal program melalui Automation White Box Testing.
5. Mengukur waktu respons dan kinerja aplikasi.
6. Mengevaluasi kemampuan sistem dalam menangani akses pengguna secara bersamaan.
7. Mendokumentasikan hasil pengujian sebagai dasar evaluasi kualitas sistem.

### 3. Test Scope

#### 3.1 In Scope

Pengujian dilakukan terhadap fitur-fitur berikut:

| **No** | **Role**    | **Fitur Yang diuji**                                                                                                                                          |
| ------ | ----------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **1**  | **Client**  | Login , Membuat Ticket , Melihat Status Ticket , Membuat Rating & Feedback                                                                                    |
| **2**  | **Staff**   | Login , Melihat Ticket Board , Menerima Permohonan Ticket , Mengupdate Status Ticket , Melihat Status Ticket                                                  |
| **3**  | **Manager** | Login , Melihat Dashboard & Statistik , Melihat Ticket Board , Menerima Permohonan Ticket , Mengubah SLA (mengelola penugasan Staff ) , Melihat Status Ticket |

Selain pengujian terhadap fitur berdasarkan Role, ruang lingkup pengujian juga mencakup:

Selain pengujian terhadap fitur berdasarkan Role, ruang lingkup pengujian juga mencakup beberapa jenis pengujian berikut:

**A. Functional Testing**

- **Automation Testing (White Box Testing):** Pengujian dilakukan menggunakan test script secara otomatis untuk memeriksa logika internal program, alur eksekusi, kondisi, dan percabangan pada source code.
- **Automation Testing (Black Box Testing):** Pengujian dilakukan secara otomatis melalui antarmuka aplikasi untuk memastikan fungsi dan respons sistem sesuai dengan kebutuhan berdasarkan Test Case.

**B. Non-Functional Testing**

- **Performance Testing:** Mengukur waktu respons aplikasi dalam menjalankan proses atau fitur untuk mengevaluasi kinerja sistem.
- **Load Testing:** Menguji kemampuan sistem dalam menangani sejumlah pengguna yang mengakses aplikasi secara bersamaan serta mengamati waktu respons dan stabilitas sistem selama pengujian berlangsung.

**C. User Acceptance Testing (UAT)**

- Menguji penerimaan aplikasi berdasarkan kebutuhan dan ekspektasi pengguna.
- Memastikan fitur dan alur kerja sistem dapat digunakan sesuai dengan kebutuhan masing-masing Role.

**D. Regression Testing**

- Memastikan fitur yang sebelumnya telah berjalan dengan baik tetap berfungsi setelah adanya perubahan atau perbaikan pada sistem.
- Memeriksa kemungkinan munculnya dampak atau kesalahan baru pada fitur lain akibat perubahan tersebut.

#### 3.2 Out of Scope

Pengujian tidak mencakup:

1. Pengujian keamanan secara menyeluruh, seperti Penetration Testing.
2. Pengujian infrastruktur jaringan dan perangkat keras secara mendalam.
3. Pengujian kompatibilitas pada seluruh jenis perangkat dan browser.
4. Pengujian Disaster Recovery dan pemulihan sistem dari bencana.

### 4. Test Strategy

Strategi pengujian menggunakan beberapa pendekatan untuk mengevaluasi fungsionalitas, kinerja, serta kesesuaian sistem terhadap kebutuhan pengguna.

**4.1 Functional Testing**

Pengujian dilakukan untuk memastikan fungsi aplikasi berjalan sesuai dengan kebutuhan dan hasil yang diharapkan.

- **Automation Testing (White Box Testing):** Pengujian dilakukan menggunakan test script secara otomatis untuk memeriksa logika internal program, alur eksekusi, kondisi, dan percabangan pada source code.
- **Automation Testing (Black Box Testing):** Pengujian dilakukan menggunakan test script secara otomatis melalui antarmuka aplikasi berdasarkan Test Scenario dan Test Case untuk memastikan fungsi sistem berjalan sesuai dengan hasil yang diharapkan.

**4.2 Non-Functional Testing**

Pengujian dilakukan untuk mengevaluasi kinerja aplikasi dalam menangani permintaan pengguna.

- **Performance Testing:** Mengukur waktu respons aplikasi dalam menjalankan proses atau fitur tertentu.
- **Load Testing:** Menguji kemampuan sistem dalam menangani sejumlah pengguna virtual yang mengakses sistem secara bersamaan serta mengamati waktu respons dan stabilitas sistem.

**4.3 User Acceptance Testing (UAT)**

Pengujian dilakukan untuk memastikan fitur dan alur kerja aplikasi telah sesuai dengan kebutuhan serta ekspektasi pengguna berdasarkan masing-masing Role.

**4.4 Regression Testing**

Pengujian dilakukan untuk memastikan fungsi yang sebelumnya telah berjalan dengan baik tetap berfungsi setelah adanya perubahan atau perbaikan pada sistem, serta mengidentifikasi kemungkinan munculnya kesalahan pada fitur lain.

### 5. Test Environment

Lingkungan pengujian meliputi:

| **Komponen** | **Keterangan** |
|---|---|
| Operating System | Windows |
| Application | Support Ticketing System |
| Framework | Laravel |
| Programming Language | PHP |
| Database | MySQL |
| Web Server | Apache |
| Browser | Google Chrome |
| Version | 157.0.8103.80 (Official Build) (64-bit) |
| Testing Framework | PHPUnit, Selenium |
| Performance Testing Environment | Application Server: Local dengan XAMPP<br>Database: MySQL<br>Testing Tool: Apache JMeter<br>Load Configuration: Apache JMeter |

### 6. Test Tools

Tools yang digunakan dalam pelaksanaan pengujian:

| **Tools**       | **Kegunaan**                                                       |
| --------------- | -------------------------------------------------------------------|
| Browser         | Menjalankan Manual Testing                                         |
| Laravel         | Framework aplikasi dan lingkungan pengujian                        |
| PHPUnit         | Menjalankan Automation Testing                                     |
| Selenium        | Menjalankan Automation Testing (Black Box Testing) melalui browser |
| Apache JMeter   | Menjalankan Performance Testing dan Load Testing                   |
| GitHub          | Menyimpan source code dan dokumentasi pengujian                    |
| Microsoft Excel | Menyusun Test Scenario, Test Case, dan hasil pengujian             |

### 7. Test Roles and Responsibilities

| **Pelaksana**      | **Tanggung Jawab**                                                                                                                                                    |
| ------------------ | --------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Asri Sukma Pratiwi | Menyusun Use Case, Test Plan, Test Scenario, dan UAT Test Scenario; mengoordinasikan pelaksanaan UAT serta mendokumentasikan keseluruhan temuan dalam proses Testing. |
| Arief Reza Zakaria | Menyusun Flowchart dan Performance Test Case, menjalankan Performance Testing dan Load Testing, dan Test Evidence untuk Automation Testing.                                                                   |
| Anggoro Riski      | Menyusun Automation Test Case, menjalankan Automation Testing (White Box) dan Test Evidence untuk Automation Testing.                                                                                      |
| Amri Hamzah        | Menyusun Test Case, menjalankan Manual Testing (Functional Testing) dan Test Evidence untuk Manual Testing.                                                                                               |

### 8. Test Schedule

Jadwal pelaksanaan pengujian:

| **Tahapan** | **Aktivitas**                                 | **Pelaksanaan** |
| ----------- | --------------------------------------------- | --------------- |
| 1           | Penyusunan Test Plan                          | Minggu 1        |
| 2           | Penyusunan Test Scenario                      | Minggu 2        |
| 3           | Penyusunan Test Case                          | Minggu 2        |
| 4           | Pelaksanaan Manual Testing                    | Minggu 3        |
| 5           | Pembuatan Automation Test Script              | Minggu 3        |
| 6           | Pelaksanaan Automation Testing                | Minggu 3        |
| 7           | Persiapan dan pelaksanaan Performance Testing | Minggu 3        |
| 8           | Pelaksanaan Load Testing                      | Minggu 3        |
| 9           | Analisis hasil dan penyusunan Test Report     | Minggu 4        |

### 9. Entry and Exit Criteria

**9.1 Entry Criteria**

Pengujian dapat dimulai apabila:

1. Aplikasi dapat dijalankan pada lingkungan pengujian.
2. Fitur yang akan diuji telah tersedia.
3. Akun dan data pengujian telah disiapkan.
4. Test Scenario dan Test Case telah disusun.
5. Source code tersedia untuk pelaksanaan White Box Testing.
6. Lingkungan pengujian performa telah disiapkan.

**9.2 Exit Criteria**

Pengujian dinyatakan selesai apabila:

1. Seluruh Test Case yang direncanakan telah dieksekusi atau status pelaksanaannya telah didokumentasikan.
2. Hasil Pass dan Fail telah dicatat.
3. Temuan kesalahan telah didokumentasikan.
4. Hasil Automation Testing dan Code Coverage telah dicatat apabila pengukuran dilakukan.
5. Hasil Performance Testing dan Load Testing telah dianalisis.
6. Test Report telah disusun.

### 10. Risks and Mitigation

| **Risiko**                                    | **Mitigasi**                                                                |
| --------------------------------------------- | --------------------------------------------------------------------------- |
| Aplikasi mengalami error saat pengujian       | Mendokumentasikan error dan berkoordinasi dengan Developer                  |
| Data pengujian tidak tersedia                 | Menyiapkan data pengujian sebelum eksekusi                                  |
| Perubahan source code                         | Menyesuaikan Test Case dan Test Script yang terdampak                       |
| Automation Test Script gagal dijalankan       | Memeriksa konfigurasi PHPUnit dan dependensi aplikasi                       |
| Beban pengujian memengaruhi kestabilan server | Menggunakan lingkungan pengujian yang terkontrol dan menentukan batas beban |
| Hasil pengujian performa tidak konsisten      | Menjaga kondisi lingkungan pengujian dan melakukan pengujian berulang       |

### 11. Test Deliverables

Dokumen dan hasil yang dihasilkan selama proses pengujian meliputi:

1. Test Plan
2. Test Documentation (test scenario, testcase, test execution, test result dan test evidence) yang terdiri dari:

   - [Dokumentasi White-Box Testing](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Documentation/Test%20Documentation%20Automation%20Testing%20(whitebox).md)
   - [Dokumentasi Black-Box Testing]
   - [Dokumentasi Performa & Load Testing]
   - [Dokumentasi UAT](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Documentation/Test%20Documentation%20-%20UAT.md)
   
3. Automation Test Script
4. Regression Testing Record
5. Test Report

   <img width="870" height="812" alt="Testing Flow drawio" src="https://github.com/user-attachments/assets/874cf2d5-f90d-4f28-8349-995cae7d0483" />

Seluruh dokumen dan hasil pengujian disimpan dalam repository GitHub sebagai dokumentasi pelaksanaan Software Testing pada Support Ticketing System.
