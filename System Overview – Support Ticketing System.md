# System Overview – Support Ticketing System

## 1. Informasi Sistem

| Informasi | Keterangan |
|---|---|
| Nama Aplikasi | Support Ticketing System |
| Jenis Aplikasi | Sistem Manajemen Layanan IT & Aset Berbasis Web |
| Framework | Laravel (dengan Filament & Livewire) |
| Bahasa Pemrograman | PHP |
| Tujuan Dokumen | Memberikan gambaran umum sistem sebagai dasar aktivitas Software Testing dan Quality Assurance |

## 2. Pendahuluan

Support Ticketing System merupakan aplikasi berbasis web yang digunakan untuk mendukung pengelolaan layanan bantuan teknis (IT Support), mulai dari pencatatan permohonan bantuan, pengelolaan Ticket, penugasan Staff, hingga pemantauan status penyelesaian Ticket. Aplikasi ini menyediakan dua antarmuka utama yang disesuaikan dengan peran pengguna, yaitu Panel Admin untuk tim internal yang terdiri dari Manager dan Staff, serta Portal Client untuk pelanggan atau klien dalam mengajukan permohonan bantuan dan memantau status Ticket.

Dokumen ini disusun dari perspektif Software Quality Assurance (QA) untuk memberikan pemahaman awal mengenai sistem yang akan diuji. Informasi dalam dokumen ini menjadi landasan untuk menentukan ruang lingkup pengujian, mengidentifikasi kebutuhan sistem, menyusun strategi pengujian, dan merancang test scenario serta test case.

## 3. Tujuan Aplikasi

Berdasarkan fitur yang tersedia pada sistem, Support Ticketing System ditujukan untuk mendukung operasional layanan IT melalui sistem terpusat. Aktivitas yang didukung meliputi:

- Pengajuan, pelacakan, dan penyelesaian tiket dukungan teknis antara klien dan tim teknisi.
- Pengelolaan proyek implementasi sistem dan jadwal kerja melalui tampilan tabel, papan Kanban, maupun kalender.
- Pencatatan dan pemantauan inventaris aset IT perusahaan (termasuk data perangkat laptop dan aset IT lainnya).
- Pengelolaan master data pendukung layanan (klien, departemen, kategori, prioritas, status, dan penomoran tiket).
- Penyediaan basis pengetahuan (Knowledge Base / Artikel / FAQ) serta sistem penilaian (rating) layanan oleh klien.
- Penyajian analitik performa teknisi dan statistik tiket melalui dashboard interaktif.

## 4. Gambaran Umum Fitur

Berdasarkan modul dan halaman yang tersedia pada aplikasi, fitur Support Ticketing System dapat dikelompokkan sebagai berikut:

| No. | Modul | Deskripsi |
|---:|---|---|
| 1 | Authentication & Authorization | Menyediakan fungsi login, logout, pembatasan percobaan login (*rate limiting*), validasi status aktif pengguna, serta pemisahan hak akses panel antara tim internal dan klien. |
| 2 | Dashboard & Analytics | Menyediakan ringkasan statistik tiket, grafik performa teknisi, grafik rating, serta distribusi tiket berdasarkan kategori dan prioritas. |
| 3 | Manajemen Tiket (Support) | Menyediakan fungsi pembuatan, pembaruan, penugasan teknisi penanggung jawab (PIC), komentar, lampiran file, tanda tangan digital, serta tampilan papan Kanban tiket. |
| 4 | Manajemen Implementasi | Menyediakan fungsi pencatatan tugas implementasi proyek, komentar, lampiran, serta tampilan papan progres implementasi. |
| 5 | Kalender Jadwal | Menyediakan tampilan kalender interaktif untuk memantau jadwal tiket dan implementasi proyek. |
| 6 | Manajemen Aset IT | Menyediakan fungsi CRUD, import, dan export data inventaris aset IT dan perangkat laptop. |
| 7 | Knowledge Base (Artikel & FAQ) | Menyediakan pengelolaan artikel panduan di sisi Admin dan halaman FAQ yang dapat diakses klien di Portal. |
| 8 | Ticket Rating & Notifikasi | Menyediakan halaman penilaian kualitas penyelesaian tiket oleh klien serta notifikasi pembaruan status tiket. |
| 9 | Setup & Master Data | Menyediakan pengelolaan data Klien, Departemen, Kategori, Prioritas, Status, urutan nomor tiket otomatis, serta manajemen Pengguna dan Hak Akses. |

## 5. Pengguna Sistem

Berdasarkan pembagian hak akses dan panel antarmuka, sistem membagi pengguna menjadi dua tipe utama:

| Aktor | Gambaran Peran |
|---|---|
| Employee / Admin | Tim internal atau teknisi yang memiliki akses ke Panel Admin untuk mengelola tiket masuk, mengatur penugasan PIC, mengelola proyek implementasi, mencatat aset IT, mengatur master data, dan memantau laporan/grafik kinerja. |
| Client | Pelanggan atau perwakilan instansi klien yang mengakses Portal Client untuk membuat tiket keluhan baru, mengunggah lampiran, memantau status tiket miliknya, membaca FAQ, dan memberikan rating layanan. |

## 6. Gambaran Teknologi dan Struktur Aplikasi

Berdasarkan arsitektur aplikasi, sistem dibangun menggunakan framework Laravel dengan ekosistem Filament dan Livewire untuk antarmuka interaktif. Pemisahan komponen fungsional utama aplikasi meliputi:

- **Manajemen Panel & Akses:** Pemisahan konfigurasi tampilan, tema, dan autentikasi untuk Panel Admin serta Portal Client.
- **Manajemen Sumber Daya & Data Utama:** Pengelolaan antarmuka CRUD, formulir, tabel, dan relasi data untuk tiket, implementasi, pengguna, artikel, aset IT, serta master data.
- **Halaman Kustom & Analitik:** Penyediaan papan Kanban interaktif, kalender jadwal, serta grafik statistik performa layanan.
- **Lapisan Validasi & Otorisasi:** Pemeriksaan peran pengguna dan status aktif akun sebelum mengakses halaman terproteksi.
- **Pengelolaan Basis Data & Pengujian:** Struktur penyimpanan relasional serta rangkaian pengujian otomatis berbasis PHPUnit.

**Informasi teknologi yang perlu diperhatikan dalam pengujian:**
- Aplikasi menggunakan framework **Laravel** dengan komponen antarmuka dinamis berbasis **Filament** dan **Livewire**.
- Pada lingkungan pengujian otomatis, sistem menggunakan basis data terisolasi di memori agar tidak memengaruhi data operasional utama.
- Detail konfigurasi basis data, versi lingkungan server, serta cakupan pengujian otomatis akan disesuaikan selama proses verifikasi QA berlangsung.

## 7. Alur Proses Program

Bagian ini menjelaskan urutan proses utama Support Ticketing System secara bertahap berdasarkan alur kerja antara Client dan Employee/Admin.

### 7.1 Proses Login dan Logout

1. Pengguna membuka halaman login aplikasi sesuai perannya (Panel Admin untuk tim internal atau Portal Client untuk pelanggan).
2. Sistem menampilkan formulir autentikasi.
3. Pengguna memasukkan email dan password lalu menekan tombol login.
4. Sistem memvalidasi kredensial, batas percobaan login (*rate limiting*), status aktif akun, serta peran pengguna.
5. Jika valid, sistem mengarahkan pengguna ke dashboard panel masing-masing.
6. Jika tidak valid atau akun berstatus non-aktif, sistem menolak akses dan menampilkan pesan kesalahan.
7. Ketika selesai menggunakan aplikasi, pengguna memilih menu logout dan sistem menghapus sesi serta mengarahkan kembali ke halaman login.

### 7.2 Proses Pengajuan Tiket oleh Client

1. Client login ke Portal Client.
2. Client membuka menu tiket dan memilih fungsi buat tiket baru.
3. Client mengisi subjek, kategori masalah, prioritas, deskripsi keluhan, serta mengunggah lampiran pendukung jika diperlukan.
4. Sistem menghasilkan nomor tiket otomatis dan menyimpan tiket dengan status awal default.
5. Client dapat memantau riwayat aktivitas, berkomunikasi melalui kolom komentar, serta melihat pembaruan status tiket secara berkala.

### 7.3 Proses Penanganan dan Penyelesaian Tiket oleh Employee

1. Employee login ke Panel Admin.
2. Employee meninjau tiket baru melalui daftar tabel tiket atau tampilan papan Kanban tiket.
3. Employee menetapkan teknisi penanggung jawab (PIC), memperbarui prioritas, atau mengubah status penanganan tiket.
4. Sistem mengirimkan notifikasi pembaruan status kepada pihak terkait.
5. Teknisi mencatat aktivitas pengerjaan, menambahkan komentar, dan melampirkan bukti tanda tangan digital apabila penyelesaian tiket memerlukan verifikasi.
6. Setelah status tiket diubah menjadi selesai, Client dapat memberikan penilaian dan ulasan melalui halaman penilaian tiket di Portal Client.

### 7.4 Proses Pengelolaan Proyek Implementasi

1. Employee membuka menu implementasi atau papan progres implementasi.
2. Employee membuat data implementasi baru beserta rincian tugas, jadwal pelaksanaan, dan tim PIC yang terlibat.
3. Progres setiap tahapan implementasi dipantau melalui papan Kanban maupun kalender kerja.
4. Tim dapat mendokumentasikan catatan progres melalui komentar dan lampiran file hingga implementasi selesai.

### 7.5 Proses Pengelolaan Aset IT

1. Employee membuka menu pengelolaan aset IT (inventaris aset IT maupun perangkat laptop).
2. Sistem menampilkan daftar inventaris perangkat IT beserta spesifikasi dan status penggunaannya.
3. Employee dapat menambahkan data aset baru secara manual maupun mengimpor data secara massal menggunakan fitur import.
4. Employee dapat memperbarui informasi aset atau mengekspor laporan inventaris ke dalam format file melalui fitur export.

### 7.6 Proses Pengelolaan Knowledge Base & Setup Master Data

1. Employee mengelola artikel panduan teknis melalui menu artikel agar dapat diakses sebagai referensi FAQ oleh klien di Portal.
2. Employee mengatur konfigurasi operasional sistem melalui menu pengaturan master data, meliputi data klien, departemen, kategori, prioritas, status, serta format penomoran tiket otomatis.
3. Employee mengelola akun pengguna dan penugasan peran melalui menu manajemen pengguna dan hak akses.

### 7.7 Proses Pemantauan Dashboard dan Analitik

1. Pengguna berhasil login ke panel yang sesuai dengan perannya.
2. Sistem menampilkan halaman Dashboard berisi ringkasan jumlah tiket berdasarkan status.
3. Pada Panel Admin, sistem menampilkan grafik tren tiket, distribusi kategori dan prioritas, serta grafik kinerja dan rating teknisi.

## 8. Konteks Pengujian QA

Dari perspektif QA, Support Ticketing System akan dievaluasi berdasarkan fitur dan karakteristik kualitas yang relevan dengan ruang lingkup proyek.

Aktivitas pengujian yang direncanakan dalam proyek ini meliputi:

- **White-box Testing:** Unit Testing dan Integration Testing menggunakan **PHPUnit** untuk memeriksa logika internal, aturan otorisasi pengguna, serta interaksi komponen antarmuka.
- **Black-box Testing:** Functional Testing, Usability Testing, dan Security Testing untuk mengevaluasi perilaku aplikasi dari sisi pengguna pada Panel Admin maupun Portal Client.
- **Performance Testing:** Load Testing dan Stress Testing untuk mengevaluasi perilaku sistem pada kondisi beban tertentu.
- **User Acceptance Testing (UAT):** Pengujian untuk menilai kesesuaian aplikasi terhadap kebutuhan operasional layanan IT.

Daftar tersebut merupakan rencana pengujian proyek. Pelaksanaan dan hasil masing-masing jenis pengujian akan dicatat pada dokumen terpisah.

---

**Status Dokumen:** Draft – siap digunakan sebagai acuan penyusunan test scenario dan test case.

**Catatan QA:** Alur proses pada dokumen ini merupakan ringkasan tingkat tinggi berdasarkan fungsionalitas utama aplikasi. Detail validasi formulir dan aturan bisnis pada masing-masing modul perlu diverifikasi secara bertahap seiring pelaksanaan skenario pengujian otomatis maupun manual.
