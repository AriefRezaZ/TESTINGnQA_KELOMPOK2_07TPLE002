# System Overview – Syaban Mart

## 1. Informasi Sistem

| Informasi | Keterangan |
|---|---|
| Nama Aplikasi | Syaban Mart |
| Jenis Aplikasi | Sistem Manajemen Toko Berbasis Web |
| Website | https://syabanmart.my.id/ |
| Repository Source Code | https://github.com/palgun-29/SyabanMart_FINAL |
| Framework | Laravel |
| Bahasa Pemrograman | PHP |
| Tujuan Dokumen | Memberikan gambaran umum sistem sebagai dasar aktivitas Software Testing dan Quality Assurance |

## 2. Pendahuluan

Syaban Mart merupakan aplikasi berbasis web yang digunakan untuk mendukung pengelolaan aktivitas operasional toko. Aplikasi ini menyediakan sejumlah fitur yang berkaitan dengan pengelolaan data barang dan supplier, transaksi penjualan dan pembelian, pengelolaan persediaan, notifikasi stok, dashboard, serta laporan.

Dokumen ini disusun dari perspektif Software Quality Assurance (QA) untuk memberikan pemahaman awal mengenai sistem yang akan diuji. Informasi dalam dokumen ini menjadi landasan untuk menentukan ruang lingkup pengujian, mengidentifikasi kebutuhan sistem, menyusun strategi pengujian, dan merancang test scenario serta test case.

## 3. Tujuan Aplikasi

Berdasarkan fitur yang tercantum dalam dokumentasi Use Case, Syaban Mart ditujukan untuk mendukung aktivitas pengelolaan toko melalui sistem terpusat. Aktivitas yang didukung meliputi:

- Pengelolaan data barang dan supplier.
- Pencatatan transaksi penjualan.
- Pencatatan transaksi pembelian.
- Pemantauan dan pencatatan persediaan melalui proses stok opname.
- Penyediaan notifikasi terkait stok.
- Penyajian dashboard dan laporan penjualan maupun stok.

## 4. Gambaran Umum Fitur

Berdasarkan dokumen Use Case, fitur Syaban Mart dapat dikelompokkan sebagai berikut.

| No. | Modul | Deskripsi |
|---:|---|---|
| 1 | Authentication | Menyediakan fungsi login dan logout bagi pengguna. |
| 2 | Barang | Menyediakan fungsi pengelolaan data barang serta akses untuk melihat data barang. |
| 3 | Dashboard | Menyediakan halaman dashboard yang dapat diakses oleh Manager, Admin, dan Kasir. |
| 4 | Laporan | Menyediakan fungsi melihat dan mencetak laporan penjualan, mencetak struk, serta melihat laporan stok sesuai hak akses. |
| 5 | Notifikasi | Menyediakan fungsi melihat, menandai, dan menghapus notifikasi stok. |
| 6 | Pembelian | Menyediakan fungsi membuat transaksi pembelian dan melihat daftar pembelian. |
| 7 | Stok Opname | Menyediakan fungsi melihat data dan melakukan stok opname. |
| 8 | Supplier | Menyediakan fungsi CRUD data supplier. |
| 9 | Transaksi Penjualan | Menyediakan fungsi CRUD penjualan sesuai hak akses pengguna. |

## 5. Pengguna Sistem

Dokumentasi Use Case mengidentifikasi tiga jenis pengguna utama:

| Aktor | Gambaran Peran |
|---|---|
| Manager | Pengguna yang memiliki akses ke fitur pengelolaan toko, transaksi, laporan, dan pemantauan sesuai matriks hak akses. |
| Admin | Pengguna yang memiliki akses ke sejumlah fitur pengelolaan data, pembelian, stok opname, dan notifikasi. |
| Kasir | Pengguna yang memiliki akses ke dashboard, melihat data barang, dan menjalankan aktivitas penjualan serta fitur terkait sesuai matriks hak akses. |

## 6. Gambaran Teknologi dan Struktur Aplikasi

Berdasarkan struktur repository source code, aplikasi menggunakan framework Laravel dan bahasa pemrograman PHP. Struktur yang ditemukan menunjukkan pemisahan beberapa komponen aplikasi, antara lain:

| Komponen | Lokasi pada Repository | Fungsi Umum |
|---|---|---|
| Routing Web | `routes/web.php` | Mendefinisikan halaman dan route fitur aplikasi. |
| Routing API | `routes/api.php` | Menyediakan definisi endpoint API. |
| Controllers | `app/Http/Controllers` | Menangani proses aplikasi untuk fitur-fitur terkait. |
| Views | `resources/views` | Menyediakan tampilan antarmuka aplikasi. |
| Models | `app/Models` | Merepresentasikan dan mengelola data aplikasi. |
| Database Migrations | `database/migrations` | Mendefinisikan perubahan dan struktur tabel database. |
| Tests | `tests/` | Lokasi pengujian yang tersedia di repository; isi dan cakupannya perlu ditinjau lebih lanjut. |

Beberapa kelompok controller yang tercantum dalam repository meliputi Auth, Barang, Dashboard, Laporan, Notifikasi, Pembelian, StockOpname, Supplier, dan Transaksi.

**Informasi teknologi yang masih perlu diperiksa lebih lanjut:**
- Jenis dan versi database yang digunakan.
- Versi Laravel dan PHP.
- Konfigurasi server dan deployment.
- Library atau layanan pihak ketiga yang digunakan.
- Cakupan automated test yang sudah tersedia.
- Integrasi eksternal, apabila ada.

## 7. Alur Proses Program

Bagian ini menjelaskan urutan proses utama Syaban Mart secara bertahap berdasarkan fitur dan Use Case yang tercantum dalam dokumentasi. Uraian ini merupakan gambaran proses tingkat tinggi untuk membantu tim QA memahami interaksi pengguna dengan sistem. Detail validasi dan aturan bisnis tertentu perlu dicocokkan kembali dengan aplikasi dan source code.

### 7.1 Proses Login dan Logout

1. Pengguna membuka website Syaban Mart.
2. Sistem menampilkan halaman login.
3. Pengguna memasukkan email dan password.
4. Pengguna mengirimkan data login.
5. Sistem memeriksa data autentikasi.
6. Jika autentikasi berhasil, pengguna dapat masuk ke aplikasi sesuai role yang dimilikinya.
7. Pengguna menjalankan fitur yang tersedia sesuai hak akses.
8. Ketika selesai menggunakan aplikasi, pengguna memilih fungsi logout.
9. Sistem mengakhiri sesi pengguna dan mengarahkan pengguna keluar dari aplikasi.

### 7.2 Proses Pengelolaan Data Barang

1. Manager atau Admin membuka menu pengelolaan barang.
2. Sistem menampilkan daftar data barang.
3. Pengguna dapat memilih tindakan yang tersedia, yaitu menambahkan, melihat, mengubah, atau menghapus data barang.
4. Untuk menambahkan barang, pengguna mengisi informasi barang lalu menyimpan data.
5. Untuk mengubah barang, pengguna memilih data barang dan memperbarui informasi yang diperlukan.
6. Untuk menghapus barang, pengguna memilih data barang yang akan dihapus dan menjalankan tindakan penghapusan.
7. Sistem memproses tindakan dan menampilkan hasilnya.
8. Kasir dapat mengakses data barang untuk keperluan melihat informasi barang sesuai hak aksesnya.

### 7.3 Proses Pengelolaan Data Supplier

1. Manager atau Admin membuka menu Supplier.
2. Sistem menampilkan daftar supplier.
3. Pengguna memilih tindakan tambah, lihat, ubah, atau hapus data supplier.
4. Untuk menambahkan supplier, pengguna mengisi informasi supplier dan menyimpan data.
5. Untuk mengubah supplier, pengguna memilih data supplier dan memperbarui informasi yang diperlukan.
6. Untuk menghapus supplier, pengguna memilih data supplier yang akan dihapus.
7. Sistem memproses tindakan dan menampilkan hasilnya.

### 7.4 Proses Transaksi Penjualan

1. Manager atau Kasir membuka menu transaksi penjualan.
2. Sistem menampilkan halaman transaksi penjualan.
3. Pengguna memilih barang yang akan dijual.
4. Pengguna memasukkan jumlah atau kuantitas barang.
5. Pengguna dapat menambahkan barang lain ke dalam transaksi.
6. Sistem memproses item-item yang dipilih dan menghitung subtotal serta total transaksi.
7. Sistem memvalidasi data transaksi, termasuk ketersediaan barang dan kecukupan stok.
8. Jika data tidak memenuhi validasi, sistem menampilkan informasi kesalahan dan transaksi tidak dilanjutkan sesuai hasil validasi.
9. Jika data memenuhi validasi, sistem menyimpan item transaksi.
10. Sistem mengurangi stok barang berdasarkan kuantitas yang terjual.
11. Sistem menampilkan hasil transaksi.
12. Pengguna dapat melanjutkan aktivitas lain atau mengakses fungsi terkait transaksi, seperti melihat detail atau mencetak struk sesuai hak akses.

**Catatan proses:** Berdasarkan ringkasan implementasi yang ditinjau, satu transaksi dapat terdiri dari beberapa item yang memiliki nomor transaksi sama. Pembatalan transaksi juga dijelaskan sebagai proses yang membatalkan item-item terkait dan mengembalikan stok. Detail kondisi dan mekanisme pembatalan perlu diuji lebih lanjut.

### 7.5 Proses Transaksi Pembelian

1. Manager atau Admin membuka menu Pembelian.
2. Sistem menampilkan halaman atau daftar transaksi pembelian.
3. Pengguna memilih fungsi untuk membuat transaksi pembelian.
4. Pengguna mengisi informasi transaksi pembelian sesuai field yang tersedia pada aplikasi.
5. Pengguna menyimpan transaksi pembelian.
6. Sistem memproses dan menyimpan transaksi.
7. Sistem menampilkan hasil atau informasi transaksi pembelian.
8. Pengguna dapat membuka daftar pembelian untuk melihat transaksi yang telah tercatat.

**Catatan proses:** Urutan detail pemilihan supplier, barang, kuantitas, harga, serta dampak transaksi terhadap stok perlu diverifikasi melalui aplikasi dan source code sebelum ditetapkan sebagai alur final.

### 7.6 Proses Stok Opname

1. Manager atau Admin membuka menu Stok Opname.
2. Sistem menampilkan data stok opname.
3. Pengguna memilih fungsi untuk melakukan stok opname.
4. Pengguna melakukan proses pencatatan atau pemeriksaan stok sesuai fasilitas yang tersedia pada aplikasi.
5. Pengguna mengirim atau menyimpan hasil stok opname.
6. Sistem memproses data stok opname.
7. Sistem menampilkan hasil proses atau data stok opname yang tersimpan.

**Catatan proses:** Detail pengisian stok aktual, perhitungan selisih, persetujuan, dan perubahan stok perlu dikonfirmasi melalui pemeriksaan aplikasi atau source code.

### 7.7 Proses Notifikasi Stok

1. Manager atau Admin membuka menu Notifikasi.
2. Sistem menampilkan daftar notifikasi stok.
3. Pengguna memilih notifikasi yang ingin ditinjau.
4. Pengguna dapat menandai notifikasi sesuai fungsi yang tersedia.
5. Pengguna dapat menghapus notifikasi yang dipilih.
6. Sistem memproses tindakan dan memperbarui tampilan daftar notifikasi.

### 7.8 Proses Laporan dan Cetak Struk

1. Manager atau Kasir membuka menu laporan sesuai hak akses.
2. Sistem menampilkan pilihan atau halaman laporan yang tersedia.
3. Pengguna memilih laporan penjualan atau fungsi laporan lainnya yang diizinkan.
4. Sistem menampilkan informasi laporan.
5. Pengguna dapat menjalankan fungsi cetak laporan penjualan jika tersedia untuk role tersebut.
6. Untuk transaksi penjualan, pengguna dapat memilih fungsi cetak struk sesuai hak akses.
7. Sistem menyiapkan keluaran laporan atau struk untuk ditampilkan atau dicetak.

Manager dan Kasir tercantum memiliki akses ke laporan penjualan dan pencetakan struk, sedangkan laporan stok tercantum tersedia untuk Manager dan Admin.

### 7.9 Proses Melihat Dashboard

1. Pengguna berhasil login ke aplikasi.
2. Sistem mengarahkan pengguna ke dashboard.
3. Sistem menampilkan informasi dashboard yang tersedia.
4. Pengguna melihat informasi ringkasan sesuai tampilan dan hak akses role masing-masing.
5. Pengguna dapat memilih menu lain untuk melanjutkan aktivitas.

## 8. Konteks Pengujian QA

Dari perspektif QA, Syaban Mart akan dievaluasi berdasarkan fitur dan karakteristik kualitas yang relevan dengan ruang lingkup proyek.

Aktivitas pengujian yang direncanakan dalam proyek ini meliputi:

- **White-box Testing:** Unit Testing dan Integration Testing untuk memeriksa logika internal serta interaksi antarbagian sistem.
- **Black-box Testing:** Functional Testing, Usability Testing, dan Security Testing untuk mengevaluasi perilaku aplikasi dari sisi pengguna.
- **Performance Testing:** Load Testing dan Stress Testing untuk mengevaluasi perilaku sistem pada kondisi beban tertentu.
- **User Acceptance Testing (UAT):** Pengujian untuk menilai kesesuaian aplikasi terhadap kebutuhan pengguna.

Daftar tersebut merupakan rencana pengujian proyek. Pelaksanaan dan hasil masing-masing jenis pengujian akan dicatat pada dokumen terpisah.

---

**Status Dokumen:** Draft – perlu ditinjau dan diverifikasi.

**Catatan QA:** Alur proses pada dokumen ini merupakan ringkasan tingkat tinggi berdasarkan informasi yang tersedia. Sebelum dijadikan dasar final untuk test scenario dan test case, setiap langkah perlu diverifikasi terhadap perilaku aktual aplikasi dan implementasi source code.
