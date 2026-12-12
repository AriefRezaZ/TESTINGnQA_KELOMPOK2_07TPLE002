# TEST PLAN
# CONTINUUM – SUPPORT TICKETING SYSTEM

## 1. Pendahuluan

Dokumen Test Plan ini disusun sebagai pedoman pelaksanaan pengujian pada aplikasi **Continuum – Support Ticketing System**. Pengujian dilakukan untuk memastikan bahwa sistem berjalan sesuai dengan kebutuhan dan fungsi yang telah ditentukan.

Pengujian mencakup Functional Testing menggunakan pendekatan White-Box dan Black-Box, Non-Functional Testing melalui Performance Testing dan User Acceptance Testing (UAT)

Dokumen ini menjadi acuan dalam menentukan ruang lingkup, strategi, lingkungan, tools, jadwal, kriteria pelaksanaan, risiko, dan deliverables pengujian.

## 2. Test Objectives

Tujuan pengujian adalah:

1. Memastikan fitur aplikasi berjalan sesuai dengan kebutuhan dan fungsi yang telah ditentukan.
2. Memastikan setiap role memiliki hak akses sesuai dengan ketentuan sistem.
3. Mengidentifikasi kesalahan atau kegagalan pada fitur aplikasi.
4. Memeriksa logika internal program melalui White-Box Testing.
5. Memverifikasi fungsi aplikasi melalui antarmuka menggunakan Black-Box Testing.
6. Mengukur waktu respons aplikasi pada kondisi pengujian yang ditentukan.
7. Mengevaluasi kemampuan sistem dalam menangani akses pengguna virtual secara bersamaan.
8. Memastikan fungsi yang telah diuji tetap berjalan setelah perubahan atau perbaikan melalui Regression Testing.
9. Mengevaluasi kesesuaian aplikasi dengan kebutuhan dan ekspektasi pengguna melalui UAT.
10. Mendokumentasikan hasil pengujian sebagai dasar evaluasi kualitas sistem.

## 3. Test Scope

### 3.1 In Scope

Pengujian fungsional mencakup fitur utama berdasarkan role berikut:

| No. | Role | Fitur yang Diuji |
|---|---|---|
| 1 | **Client** | Login dan Logout, membuat Ticket, melihat dan memantau status Ticket, serta memberikan Rating dan Feedback. |
| 2 | **Staff** | Login dan Logout, melihat Ticket Board, melihat Ticket yang menjadi tanggung jawabnya, menangani Ticket, serta memperbarui status Ticket. |
| 3 | **Manager** | Login dan Logout, melihat Dashboard dan statistik, mengakses Ticket Board, mengelola Ticket, menentukan penugasan Staff/PIC, mengatur target penyelesaian dan SLA, serta memantau status Ticket. |

Selain fitur berdasarkan role, pengujian juga mencakup:

- **White-Box Testing:** pemeriksaan logika internal, kondisi, percabangan, dan alur eksekusi pada bagian source code yang menjadi objek pengujian.
- **Black-Box Testing:** verifikasi fungsi aplikasi melalui antarmuka berdasarkan Test Scenario dan Test Case.
- **Performance Testing:** pengukuran waktu respons dan beban akses pada proses dan endpoint yang telah ditentukan.
- **User Acceptance Testing (UAT):** evaluasi alur penggunaan aplikasi berdasarkan kebutuhan dan ekspektasi pengguna.

### 3.2 Out of Scope

Pengujian tidak mencakup:

a. Pengujian keamanan secara menyeluruh, seperti Penetration Testing dan Vulnerability Assessment.

b. Pengujian infrastruktur jaringan dan perangkat keras secara mendalam.

c. Pengujian kompatibilitas pada seluruh jenis perangkat, sistem operasi, dan browser.

d. Pengujian Disaster Recovery dan pemulihan sistem dari bencana.

## 4. Test Strategy

Strategi pengujian menggunakan beberapa pendekatan untuk mengevaluasi fungsionalitas, kinerja, serta kesesuaian sistem terhadap kebutuhan pengguna.

### 4.1 Functional Testing

Functional Testing dilakukan untuk memastikan fungsi aplikasi berjalan sesuai dengan kebutuhan dan hasil yang diharapkan.

- **Automation Testing (White-Box Testing):** pengujian dilakukan menggunakan test script PHPUnit untuk memeriksa logika internal program, termasuk kondisi, percabangan, dan alur eksekusi pada source code yang menjadi objek pengujian.
- **Automation Testing (Black-Box Testing):** pengujian dilakukan menggunakan Selenium melalui browser berdasarkan Test Scenario dan Test Case. Pengujian berfokus pada input, proses, dan output aplikasi tanpa memeriksa struktur internal source code.

### 4.2 Non-Functional Testing

Non-Functional Testing dilakukan untuk mengevaluasi karakteristik kinerja aplikasi pada kondisi pengujian yang ditentukan.

- **Performance Testing:** mengukur waktu respons aplikasi ketika menjalankan proses atau mengakses endpoint tertentu pada kondisi beban yang telah ditentukan dan juga menguji kemampuan aplikasi dalam menangani sejumlah pengguna virtual yang mengakses sistem secara bersamaan. Metrik yang diamati meliputi response time, throughput, error percentage, dan stabilitas sistem.

### 4.3 User Acceptance Testing (UAT)

UAT dilakukan untuk mengevaluasi apakah fitur dan alur kerja aplikasi telah sesuai dengan kebutuhan serta ekspektasi pengguna berdasarkan masing-masing role. Pengujian menggunakan skenario penggunaan yang merepresentasikan aktivitas Client, Staff, dan Manager.

## 5. Test Environment

Pengujian dilakukan menggunakan lingkungan aplikasi lokal. Rincian lingkungan pengujian adalah sebagai berikut:

| Komponen | Keterangan |
|---|---|
| Operating System | Windows |
| Application | Continuum – Support Ticketing System |
| Framework | Laravel 12 |
| Admin Interface | Filament 4 |
| Programming Language | PHP 8.5.12 |
| Database Aplikasi | MariaDB |
| Database untuk PHPUnit | SQLite in-memory |
| Web Server | Apache (XAMPP) |
| Browser | Google Chrome |
| Browser Version | 158.0.8127.37 (64-bit) |
| Automation Testing Framework | PHPUnit |
| Browser Automation Tool | Selenium 4.54.0 |
| Performance Testing Tool | Apache JMeter 5.6.3 |

**Lingkungan Performance dan Load Testing:**

- Application Server: aplikasi lokal yang dijalankan melalui XAMPP.
- Database: MariaDB.
- Testing Tool: Apache JMeter.
- Load Configuration: jumlah pengguna virtual dan pola akses ditentukan berdasarkan Test Case masing-masing pengujian.

## 6. Test Tools

Tools yang digunakan dalam pelaksanaan pengujian:

| Tools | Kegunaan |
|---|---|
| **Google Chrome** | Mengakses aplikasi dan menjalankan skenario pengujian melalui browser. |
| **Laravel** | Framework aplikasi yang menjadi objek pengujian sekaligus lingkungan untuk menjalankan aplikasi. |
| **PHPUnit** | Menjalankan Automation Testing (White-Box Testing) melalui test script dan menghasilkan hasil eksekusi pengujian. |
| **Selenium** | Menjalankan Automation Testing (Black-Box Testing) melalui interaksi otomatis pada browser. |
| **Python** | Bahasa pemrograman untuk menyusun dan menjalankan test script Selenium. |
| **Apache JMeter** | Menjalankan Performance Testing dan Load Testing serta menghasilkan data dan laporan pengujian. |
| **GitHub** | Menyimpan source code pengujian dan dokumentasi proyek. |
| **Microsoft Excel** | Menyusun Test Scenario, Test Case, Test Execution, dan rekapitulasi hasil pengujian. |

## 7. Test Roles and Responsibilities

| Pelaksana | Tanggung Jawab |
|---|---|
| **Asri Sukma Pratiwi** | Menyusun Use Case, Test Plan, Test Scenario, dan UAT Test Scenario; mengoordinasikan pelaksanaan UAT serta mendokumentasikan temuan selama proses pengujian. |
| **Arief Reza Zakaria** | Menyusun Flowchart dan Performance Test Case, menjalankan Performance Testing dan Load Testing, serta menyiapkan Test Evidence untuk Automation Testing. |
| **Anggoro Riski** | Menyusun Automation Test Case, menjalankan Automation Testing (White-Box Testing), serta menyiapkan Test Evidence untuk pengujian tersebut. |
| **Amri Hamzah** | Menyusun Test Case, melaksanakan pengujian fungsional melalui antarmuka aplikasi, serta menyiapkan Test Evidence untuk pengujian tersebut. |

## 8. Test Schedule

Jadwal pelaksanaan pengujian direncanakan dalam tahapan berikut:

| Tahapan | Aktivitas | Pelaksanaan |
|---|---|---|
| 1 | Penyusunan Test Plan | Minggu 1 |
| 2 | Penyusunan Test Scenario | Minggu 2 |
| 3 | Penyusunan Test Case | Minggu 2 |
| 5 | Pembuatan Automation Test Script (Whitebox) | Minggu 3 |
| 6 | Pelaksanaan Automation Testing (Whitebox) | Minggu 3-4 |
| 5 | Pembuatan Automation Test Script (Blackbox) | Minggu 3 |
| 6 | Pelaksanaan Automation Testing (Blackbox) | Minggu 3 |
| 7 | Persiapan dan pelaksanaan Performance Testing | Minggu 4 |
| 9 | Pelaksanaan  UAT | Minggu 4 |
| 10 | Analisis hasil dan penyusunan Test Report | Minggu 4 |

Jadwal dapat disesuaikan dengan ketersediaan aplikasi, data pengujian, dan pelaksana pengujian.

## 9. Entry and Exit Criteria

### 9.1 Entry Criteria

Pengujian dapat dimulai apabila:

1. Aplikasi dapat dijalankan pada lingkungan pengujian.
2. Fitur yang akan diuji telah tersedia dan dapat diakses.
3. Akun dan data pengujian telah disiapkan sesuai kebutuhan role.
4. Test Scenario dan Test Case telah disusun.
5. Source code tersedia untuk pelaksanaan White-Box Testing.
6. Tools dan dependensi pengujian telah disiapkan.
7. Lingkungan pengujian Performance dan Load Testing telah disiapkan.

### 9.2 Exit Criteria

Pengujian dinyatakan selesai apabila:

1. Seluruh Test Case yang direncanakan telah dieksekusi atau status pelaksanaannya telah didokumentasikan.
2. Hasil pengujian, termasuk PASS, FAIL, atau status lain yang digunakan, telah dicatat.
3. Defect dan temuan selama pengujian telah didokumentasikan.
4. Hasil eksekusi Automation Testing telah disimpan.
5. Hasil Performance Testing dan Load Testing telah dianalisis berdasarkan metrik yang ditentukan.
6. Test Report telah disusun berdasarkan hasil pengujian yang benar-benar dilaksanakan.

## 10. Risks and Mitigation

| Risiko | Mitigasi |
|---|---|
| Aplikasi mengalami error saat pengujian | Mendokumentasikan error, menyimpan bukti, dan berkoordinasi dengan Developer. |
| Data pengujian tidak tersedia atau tidak sesuai | Menyiapkan dan memverifikasi data pengujian sebelum eksekusi. |
| Terjadi perubahan source code selama pengujian | Mengidentifikasi bagian yang terdampak dan menyesuaikan Test Case serta Test Script yang relevan. |
| Automation Test Script gagal dijalankan | Memeriksa konfigurasi tools, dependensi, browser, dan lingkungan pengujian. |
| Beban pengujian memengaruhi kestabilan server | Menggunakan lingkungan pengujian terkontrol dan menentukan batas beban secara bertahap. |
| Hasil pengujian performa tidak konsisten | Menjaga kondisi lingkungan pengujian, mencatat konfigurasi, dan melakukan pengujian berulang. |
| Akun atau hak akses pengujian tidak sesuai | Memverifikasi role, permission, dan status akun sebelum pengujian. |
| Ketersediaan pengguna UAT terbatas | Menjadwalkan UAT lebih awal dan mengoordinasikan ketersediaan pengguna. |

## 11. Test Deliverables

Dokumen dan hasil yang dihasilkan selama proses pengujian meliputi:

1. [**Test Plan**](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Plan/Test%20Plan.md) – dokumen perencanaan pengujian.
2. [**Test Documentation**](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/tree/main/Test%20Documentation), yang mencakup:
   - Test Scenario.
   - Test Case.
   - Test Execution.
   - Test Result.
3. [**Test Script**](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/tree/main/Test%20Script/Black-Box%20Testing) – script otomatis untuk PHPUnit dan Selenium.
4. [**Test Evidence**](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/tree/main/Test%20Evidence) – bukti pelaksanaan dan hasil pengujian.
5. **Test Report** – ringkasan hasil, analisis, defect, kesimpulan, dan rekomendasi pengujian.

## 12. Flowchart Pengujian

   <img width="580" height="542" alt="Testing Flow drawio" src="https://github.com/user-attachments/assets/23a1aaaa-3666-44c6-b389-6fd4d64e4f24" />

## 13. Flowchart Pengujian (Mermaid)

```mermaid
flowchart TD
    A([Start]) --> B[Landasan Teori<br/>Standar ISO QA & Testing]
    B --> C[System Overview]
    C --> D[Test Plan]

    subgraph TDOC["Test Documentation"]
        direction TB
        E[Test Scenario] --> F[Test Case]
        F --> G[Test Execution]
        G --> H[Test Result]
    end

    D --> E
    H --> I{Sesuai?}

    I -->|Y| J[Status Pass]
    I -->|N| K[Status Fail]

    J --> L[Test Evidence]
    L --> M[Test Report]

    K --> N[Perbaikan bug]
    N --> O[Regression Testing]
    O --> P{Hasil}

    P -->|Y| Q[Status Pass]
    P -->|N| R[Status Fail]

    R --> N
    Q --> M

    M --> S([End])

    style TDOC fill:#dce9fa,stroke:#6699dd,stroke-width:1px
```

Seluruh dokumen dan hasil pengujian disimpan dalam repository GitHub sebagai dokumentasi pelaksanaan Software Testing pada Support Ticketing System.