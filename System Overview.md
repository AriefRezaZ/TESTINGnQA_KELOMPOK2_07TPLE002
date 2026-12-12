# SYSTEM OVERVIEW
# CONTINUUM – SUPPORT TICKETING SYSTEM

## 1. Pendahuluan

### 1.1 Deskripsi Sistem

Continuum – Support Ticketing System merupakan aplikasi berbasis web yang digunakan untuk mengelola permintaan layanan dan penanganan masalah IT melalui sistem Ticket.

Aplikasi ini menyediakan dua antarmuka utama, yaitu **Client Portal** untuk pengguna atau Client dan **Admin Panel** untuk tim internal yang terdiri dari Staff dan Manager.

Melalui aplikasi ini, Client dapat membuat Ticket, memantau perkembangan penanganan, serta memberikan rating dan feedback. Sementara itu, Staff bertanggung jawab menangani Ticket dan memperbarui statusnya. Manager memiliki kewenangan untuk memantau aktivitas layanan, mengatur penugasan Staff, dan mengelola target penyelesaian atau SLA.

### 1.2 Tujuan Sistem

Sistem ini bertujuan untuk:

- Memfasilitasi Client dalam menyampaikan permintaan bantuan atau masalah IT.
- Mempermudah tim internal dalam mengelola dan menangani Ticket.
- Mendukung proses penugasan Staff berdasarkan kebutuhan penanganan Ticket.
- Memantau status dan perkembangan penyelesaian Ticket.
- Membantu Manager memantau aktivitas dan statistik penanganan Ticket.
- Menyediakan sarana bagi Client untuk memberikan rating dan feedback terhadap layanan.

## 2. Antarmuka Sistem

### 2.1 Client Portal

Client Portal merupakan antarmuka yang digunakan oleh Client untuk mengakses layanan Support Ticketing System.

Fitur utama Client Portal meliputi:

- Login dan Logout.
- Dashboard Client.
- Pembuatan dan pengelolaan Ticket milik Client.
- Pemantauan status Ticket.
- Pengelolaan profil.
- Akses FAQ dan artikel atau Knowledge Base.
- Pemberian rating dan feedback terhadap Ticket.

### 2.2 Admin Panel

Admin Panel merupakan antarmuka yang digunakan oleh tim internal untuk mengelola operasional penanganan Ticket.

Fitur utama Admin Panel meliputi:

- Login dan Logout.
- Dashboard dan statistik penanganan Ticket untuk Manager.
- Ticket Board untuk melihat dan mengelola Ticket.
- Pengelolaan penugasan Staff atau PIC.
- Pengaturan target penyelesaian dan SLA.
- Pembaruan status Ticket.
- Pengelolaan kalender.
- Pengelolaan data pengguna dan konfigurasi sistem.
- Pengelolaan artikel atau Knowledge Base.
- Notifikasi terkait aktivitas Ticket.

## 3. Role dan Hak Akses

Sistem memiliki tiga role utama dalam proses layanan Support Ticketing System.

| Role | Deskripsi dan Tanggung Jawab |
|---|---|
| **Client** | Pengguna layanan yang dapat membuat Ticket, memantau status penanganan, mengelola profil, serta memberikan rating dan feedback. |
| **Staff** | Petugas internal yang bertanggung jawab menerima, menangani, dan memperbarui status Ticket sesuai penugasan. |
| **Manager** | Pengelola layanan yang bertanggung jawab memantau statistik, mengelola Ticket, menentukan penugasan Staff atau PIC, serta mengatur target penyelesaian dan SLA. |

Rincian hak akses setiap role dijelaskan lebih lanjut pada dokumen [**Role & Permission Matrix**](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Matriks%20dan%20Use%20Case/Matriks%20dan%20Use%20Case.md).

## 4. Fitur Utama Sistem

| No. | Fitur | Deskripsi |
|---|---|---|
| 1 | Authentication | Mengelola proses Login dan Logout pengguna. |
| 2 | Dashboard | Menampilkan informasi dan statistik sesuai role pengguna. |
| 3 | Profile | Menyediakan pengelolaan informasi profil pengguna. |
| 4 | Ticket Management | Mendukung proses pembuatan, pengelolaan, dan pemantauan Ticket. |
| 5 | Ticket Board | Menampilkan daftar Ticket untuk mendukung proses penanganan oleh tim internal. |
| 6 | Staff Assignment | Mendukung penugasan Staff atau PIC untuk menangani Ticket. |
| 7 | SLA Management | Mengelola target penyelesaian dan informasi SLA Ticket. |
| 8 | Ticket Status Management | Mendukung pembaruan status Ticket selama proses penanganan. |
| 9 | Calendar | Menampilkan informasi jadwal atau aktivitas terkait Ticket. |
| 10 | User Management | Mengelola akun pengguna sistem sesuai kewenangan. |
| 11 | Setup | Menyediakan pengaturan data pendukung dan konfigurasi sistem. |
| 12 | FAQ & Knowledge Base | Menyediakan informasi dan artikel panduan bagi pengguna. |
| 13 | Rating & Feedback | Memungkinkan Client memberikan penilaian dan feedback terhadap layanan. |
| 14 | Notification | Memberikan pemberitahuan terkait aktivitas atau perubahan Ticket. |

## 5. Alur Kerja Sistem

Secara umum, proses layanan pada Support Ticketing System dimulai ketika Client membuat Ticket dan berakhir setelah proses penanganan selesai serta Client memberikan penilaian.

Alur rincian proses dapat dijelaskan lebih lanjut melalui diagram alur kerja atau flowchart sistem sbb:

- [**Flowchart Client**](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/System%20Flowchart/new-client-process-flow.md)
- [**Flowchart Staff**](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/System%20Flowchart/new-staff-process-flow.md)
- [**Flowchart Manager**](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/System%20Flowchart/new-manager-process-flow.md)


## 6. Hubungan dengan Dokumen Pengujian

System Overview ini digunakan sebagai referensi untuk memahami aplikasi yang menjadi objek pengujian.

Dokumen ini menjadi dasar dalam mengidentifikasi fitur, role, hak akses, dan alur kerja sistem yang selanjutnya digunakan dalam penyusunan:

- [**Test Plan**](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Plan/Test%20Plan-Update.md) – perencanaan dan strategi pengujian.
- [**Test Documentation**](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/tree/main/Test%20Documentation) – dokumentasi Test Scenario, Test Case, Test Execution, dan Test Result.
- [**Test Report**](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Report/Test%20Report.md) – rekapitulasi hasil, analisis, defect, kesimpulan, dan rekomendasi pengujian.

---

**Project:** Software Testing & Quality Assurance  
**Application Under Test:** Continuum – Support Ticketing System  
**Team:** Kelompok 2 – 07TPLE002
