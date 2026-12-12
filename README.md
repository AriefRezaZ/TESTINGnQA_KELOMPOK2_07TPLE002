# Software Testing & Quality Assurance

Repository ini berisi dokumentasi kegiatan **Software Testing dan Quality Assurance** pada website **Continuum (Support Ticketing System)** sebagai bagian dari kegiatan akademik mata kuliah Software Testing & Quality Assurance.

Proyek ini bertujuan untuk mengevaluasi kualitas perangkat lunak melalui serangkaian pengujian fungsional dan non-fungsional, mengidentifikasi defect, serta menilai kesesuaian fungsi dan kinerja aplikasi terhadap kebutuhan pengguna.

## Tentang Aplikasi

| Informasi | Keterangan |
|---|---|
| Nama Aplikasi | Continuum – Support Ticketing System |
| Website | [Continuum](https://continuum.co.id/) |
| Jenis Aplikasi | IT Support Management System |
| Platform | Web Application |

## Tujuan Proyek

- Mengevaluasi fungsionalitas dan alur kerja aplikasi berdasarkan fitur yang tersedia.
- Menyusun dokumentasi pengujian perangkat lunak secara terstruktur dan sistematis.
- Mengidentifikasi kesalahan (*defect*) serta potensi masalah pada aplikasi.
- Melaksanakan Functional Testing menggunakan pendekatan Black-Box dan White-Box Testing.
- Mengevaluasi kinerja aplikasi melalui Performance Testing dan Load Testing.
- Melaksanakan User Acceptance Testing (UAT) untuk menilai kesesuaian aplikasi dengan kebutuhan pengguna.
- Mendokumentasikan hasil pengujian, analisis, dan rekomendasi perbaikan.

## Ruang Lingkup Pengujian

Pengujian perangkat lunak dalam proyek ini mencakup beberapa jenis pengujian berikut:

| Jenis Pengujian | Deskripsi |
|---|---|
| **Black-Box Testing** | Menguji fungsionalitas aplikasi berdasarkan Test Scenario dan Test Case tanpa memeriksa struktur internal source code. Pengujian dilakukan melalui antarmuka aplikasi. |
| **White-Box Testing** | Menguji logika internal, percabangan, kondisi, dan alur eksekusi source code menggunakan test script otomatis dengan PHPUnit. |
| **Performance Testing** | Mengevaluasi kinerja aplikasi berdasarkan waktu respons (*response time*) pada kondisi pengujian yang ditentukan serta mengevaluasi kemampuan aplikasi dalam menangani beban akses dari sejumlah pengguna secara bersamaan. |
| **User Acceptance Testing (UAT)** | Mengevaluasi penerimaan aplikasi berdasarkan kebutuhan dan ekspektasi pengguna melalui skenario penggunaan. |

## Standar dan Referensi

Pelaksanaan pengujian dan dokumentasi proyek ini mengacu pada beberapa standar internasional yang relevan:

- [**ISO/IEC 25002:2024**](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Standards%20ISO%20QA%20%26%20Testing/25002_2024.pdf) – Systems and software engineering — Systems and software Quality Requirements and Evaluation (SQuaRE) — Quality model overview and usage.
- [**IEEE Std 1012-2024**](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Standards%20ISO%20QA%20%26%20Testing/1012-2024.pdf) – IEEE Standard for System, Software, and Hardware Verification and Validation.
- [**IEEE Std 3407-2025**](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Standards%20ISO%20QA%20%26%20Testing/3407-2025.pdf)– IEEE Standard for End-to-End, Software Testing Automation Tools.
- [**IEEE Std 730-2026**](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Standards%20ISO%20QA%20%26%20Testing/730-2026.pdf) – IEEE Standard for Software Quality Assurance Processes.

Standar tersebut digunakan sebagai referensi dalam penyusunan proses pengujian, dokumentasi, dan evaluasi kualitas perangkat lunak. Proyek ini bukan merupakan proses sertifikasi terhadap standar tersebut.

## Tim Penguji

Proyek ini disusun oleh **Kelompok 2**, kelas **07TPLE002**, sebagai bagian dari kegiatan akademik Software Testing & Quality Assurance.

Anggota tim:

1. Amri Hamzah - 231011400058
2. Anggoro Riski - 231011400059
3. Arief Reza Zakaria - 231011401693
4. Asri Sukma Pratiwi - 231011400096

## Dokumentasi Proyek

Dokumentasi pengujian dikelola dalam repository ini agar seluruh aktivitas pengujian dapat ditelusuri secara sistematis.

| Dokumen | Deskripsi |
|---|---|
| [System Overview](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/System%20Overview.md) | Deskripsi aplikasi, fitur, role, hak akses, dan alur kerja sistem. |
| [Test Plan](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Plan/Test%20Plan-Update.md) | Perencanaan, ruang lingkup, strategi, dan lingkungan pengujian. |
| [Test Documentation](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/tree/main/Test%20Documentation) | Test Scenario, Test Case, Test Execution, Test Result, dan bukti pengujian. |
| [Test Script](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/tree/main/Test%20Script) | Script pengujian otomatis untuk White-Box dan Black-Box Testing. |
| [Test Evidence](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/tree/main/Test%20Evidence) | Bukti pelaksanaan pengujian. |
| [Test Report](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Report/Test%20Report.md) | Rekapitulasi hasil, analisis, defect, kesimpulan, dan rekomendasi pengujian. |

---


## Diagram Pengujian Aplikasi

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

Repository ini menjadi pusat dokumentasi seluruh aktivitas Software Testing dan Quality Assurance pada **Continuum – Support Ticketing System**.
