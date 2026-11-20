# Performance & Load Test Cases

## Tujuan

Dokumen ini berisi langkah pengujian terperinci untuk menjalankan Performance Testing dan Load Testing pada Support Ticketing System.

## Konfigurasi Umum

| Parameter | Nilai / Ketentuan |
|---|---|
| Target Website | `https://continuum.co.id/` sebagai entry point; URL portal aktual harus dikonfirmasi. |
| Admin Portal Path | `/admin/login` |
| Client Portal Path | `/portal/login` |
| Test Environment | Staging/test environment yang disetujui. |
| Load Testing Tool | Apache JMeter atau k6. |
| Browser Measurement | Chrome DevTools / Lighthouse bila diperlukan. |
| Test Accounts | Akun Employee/Admin dan Client khusus pengujian. |
| Test Data | Data Client dan ticket sintetis/dummy. |
| Test Date / Tester | Diisi saat eksekusi. |

## Kriteria Awal

Target berikut adalah usulan awal, bukan SLA resmi. Konfirmasi dengan pemilik aplikasi sebelum eksekusi.

- P95 page load halaman sederhana: maksimal 3 detik.
- P95 response time request dinamis utama: maksimal 2 detik pada beban normal.
- Error rate pada beban normal: di bawah 1%.
- Tidak ada duplikasi transaksi atau inkonsistensi data.
- Throughput dan kapasitas maksimum dicatat sebagai hasil pengukuran, bukan diasumsikan.

## Test Cases

### PTC-001 — Baseline Entry Point

| Field | Detail |
|---|---|
| Scenario ID | PTS-001 |
| Objective | Mendapatkan baseline waktu akses halaman awal Support Ticketing System. |
| Preconditions | Environment dapat diakses dan tidak ada pengujian lain yang membebani server. |
| Load Configuration | 1 virtual user; 5 menit; request berulang dengan jeda wajar. |
| Test Steps | 1. Jalankan browser atau HTTP test client. 2. Akses `https://continuum.co.id/`. 3. Catat TTFB, total page load, ukuran transfer, dan status HTTP. 4. Ulangi sesuai durasi baseline. |
| Expected Result | Halaman berhasil dimuat tanpa error; nilai rata-rata, median, P90/P95, dan error rate tercatat. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | Screenshot DevTools/Lighthouse dan hasil report JMeter/k6. |

### PTC-002 — Baseline Halaman Login Portal

| Field | Detail |
|---|---|
| Scenario ID | PTS-002 |
| Objective | Mengukur performa halaman login Admin dan Client. |
| Preconditions | Path portal telah dikonfirmasi; akun uji tersedia; session/cookie dikelola oleh tool. |
| Load Configuration | 1–2 virtual users; 5 menit; ukur `/admin/login` dan `/portal/login` secara terpisah. |
| Test Steps | 1. Akses halaman login Admin. 2. Catat status HTTP, TTFB, dan waktu load. 3. Ulangi untuk halaman login Client. 4. Bandingkan hasil kedua halaman. |
| Expected Result | Kedua halaman login berhasil dimuat; metrik waktu dan error tercatat. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | Hasil request dan screenshot browser. |

### PTC-003 — Login dan Admin Dashboard

| Field | Detail |
|---|---|
| Scenario ID | PTS-003 |
| Objective | Mengukur waktu autentikasi dan pemuatan Admin Dashboard beserta widget statistik/chart. |
| Preconditions | Akun Employee/Admin uji aktif dan memiliki permission dashboard yang sesuai. |
| Load Configuration | Baseline 1 user; kemudian 5 users untuk pemeriksaan awal. |
| Test Steps | 1. Buka `/admin/login`. 2. Login dengan akun uji. 3. Tunggu dashboard dan widget selesai dimuat. 4. Catat waktu login, waktu dashboard, waktu request widget, dan error. 5. Ulangi dengan akun uji berbeda untuk beban multi-user. |
| Expected Result | Login berhasil; dashboard dan widget yang diizinkan tampil; tidak ada error server; metrik tiap bagian tercatat. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | Network log, screenshot dashboard, dan load-test report. |

### PTC-004 — Ticket Board dengan Dataset Bertingkat

| Field | Detail |
|---|---|
| Scenario ID | PTS-004 |
| Objective | Mengukur performa Ticket Board pada jumlah ticket yang berbeda. |
| Preconditions | Akun Employee memiliki permission `ticketboard.index`; dataset uji sudah disiapkan. |
| Load Configuration | Dataset contoh: 100, 500, dan 1.000 ticket support atau jumlah lain yang disepakati; 1–5 users. |
| Test Steps | 1. Login ke Admin Portal. 2. Buka Ticket Board. 3. Catat waktu sampai board dan kolom status tampil. 4. Ulangi pada setiap ukuran dataset. 5. Catat jumlah record dan waktu respons. |
| Expected Result | Ticket Board menampilkan ticket yang sesuai hak akses; waktu respons dan perubahan performa antar dataset tercatat. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | Dataset setup, screenshot Ticket Board, request log, dan report. |

### PTC-005 — Pencarian dan Filter Ticket Board

| Field | Detail |
|---|---|
| Scenario ID | PTS-005 |
| Objective | Mengukur waktu respons pencarian dan filter pada Ticket Board. |
| Preconditions | Dataset memiliki variasi Client, Priority, PIC, tanggal registrasi, dan subject. |
| Load Configuration | 1–10 virtual users; gunakan filter yang sama untuk perbandingan. |
| Test Steps | 1. Login dan buka Ticket Board. 2. Jalankan pencarian berdasarkan kata kunci subject. 3. Terapkan filter Client. 4. Ulangi untuk Priority, PIC, dan rentang tanggal. 5. Catat waktu setiap interaksi dan pastikan hasil sesuai filter. |
| Expected Result | Hasil pencarian/filter benar; waktu respons tiap interaksi tercatat; tidak ada error. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | Screenshot filter, network log, dan report. |

### PTC-006 — Daftar dan Detail Ticket Admin

| Field | Detail |
|---|---|
| Scenario ID | PTS-006 |
| Objective | Mengukur performa halaman daftar dan detail ticket pada Admin Portal. |
| Preconditions | Akun uji memiliki permission `ticket.index`; tersedia ticket yang dapat diakses akun tersebut. |
| Load Configuration | 1–10 virtual users; variasikan jumlah data ticket. |
| Test Steps | 1. Login Admin Portal. 2. Buka halaman daftar ticket. 3. Catat waktu load tabel. 4. Gunakan pencarian/pagination/filter yang tersedia. 5. Buka detail satu ticket dan catat waktu load. |
| Expected Result | Daftar dan detail ticket dimuat dengan benar sesuai akses; response time dan error rate tercatat. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | Screenshot, network log, dan report. |

### PTC-007 — Client Dashboard

| Field | Detail |
|---|---|
| Scenario ID | PTS-007 |
| Objective | Mengukur performa Client Dashboard beserta widget statistik/chart. |
| Preconditions | Akun Client uji aktif dan terhubung ke Client ID yang memiliki data ticket. |
| Load Configuration | 1 user baseline; dilanjutkan 5–10 users. |
| Test Steps | 1. Buka `/portal/login`. 2. Login sebagai Client. 3. Tunggu dashboard dan widget selesai dimuat. 4. Catat waktu login, waktu dashboard, request statistik/chart, dan error. |
| Expected Result | Dashboard tampil dengan statistik sesuai Client yang login; metrik waktu dan error tercatat. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | Screenshot dashboard, network log, dan report. |

### PTC-008 — Daftar, Filter, dan Detail Ticket Client

| Field | Detail |
|---|---|
| Scenario ID | PTS-008 |
| Objective | Mengukur performa akses daftar ticket, filter, dan detail pada Client Portal. |
| Preconditions | Akun Client uji memiliki beberapa ticket dengan variasi status dan tanggal. |
| Load Configuration | 1–10 virtual users; variasikan jumlah ticket per Client. |
| Test Steps | 1. Login Client Portal. 2. Buka daftar ticket. 3. Catat waktu load. 4. Terapkan filter status dan tanggal registrasi. 5. Cari ticket berdasarkan subject/ID. 6. Buka detail ticket. 7. Catat waktu tiap interaksi. |
| Expected Result | Hanya ticket milik Client yang tampil; pencarian/filter/detail bekerja benar; metrik waktu tercatat. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | Screenshot, network log, dan report. |

### PTC-009 — Submit Create Ticket

| Field | Detail |
|---|---|
| Scenario ID | PTS-009 |
| Objective | Mengukur performa transaksi pembuatan ticket dan memastikan transaksi tidak terduplikasi. |
| Preconditions | Staging/test environment; akun Client uji; Category, Priority, dan Department default tersedia; email/notifikasi diarahkan ke penerima uji atau dinonaktifkan sesuai persetujuan. |
| Load Configuration | Mulai 1 user; maksimum 5 concurrent users untuk uji awal; batasi jumlah transaksi. |
| Test Steps | 1. Login Client Portal. 2. Buka Create Ticket. 3. Isi Category, Priority, Subject unik, dan Description. 4. Submit satu kali. 5. Catat waktu respons. 6. Periksa bahwa satu ticket dibuat untuk satu transaksi. 7. Ulangi dengan data unik dan jumlah terbatas. |
| Expected Result | Ticket berhasil disimpan; satu request menghasilkan satu record; Ticket ID terbentuk; tidak ada data duplikat atau error. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | Ticket ID uji, timestamp, network log, dan report. |

### PTC-010 — Normal Concurrent Load

| Field | Detail |
|---|---|
| Scenario ID | PTS-010 |
| Objective | Mengukur performa saat Admin dan Client mengakses aplikasi secara bersamaan pada beban normal. |
| Preconditions | Staging/test environment; akun uji berbeda; dataset representatif; monitoring aktif. |
| Load Configuration | 5–10 VU selama 10 menit; campuran akses login, dashboard, daftar ticket, Ticket Board, dan detail ticket. |
| Test Steps | 1. Konfigurasikan skenario VU sesuai proporsi pengguna. 2. Jalankan ramp-up bertahap. 3. Pertahankan beban selama 10 menit. 4. Catat response time, P95, throughput, error rate, CPU/memory jika tersedia. 5. Verifikasi aplikasi masih dapat digunakan setelah test. |
| Expected Result | Alur utama berhasil; error rate <1% dan P95 memenuhi target awal yang disepakati; tidak ada inkonsistensi data. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | JMeter/k6 summary, monitoring server, dan log error. |

### PTC-011 — Step Load / Increasing Concurrent Users

| Field | Detail |
|---|---|
| Scenario ID | PTS-011 |
| Objective | Mengamati dampak peningkatan pengguna bersamaan terhadap response time dan throughput. |
| Preconditions | Staging/test environment dan persetujuan pemilik aplikasi. |
| Load Configuration | Tahap 5, 10, 25, lalu 50 VU; masing-masing 5–10 menit; hentikan jika ambang keselamatan terlampaui. |
| Test Steps | 1. Mulai dari 5 VU. 2. Catat metrik. 3. Naikkan ke 10, 25, dan 50 VU secara bertahap. 4. Pada tiap tahap catat P50/P90/P95, throughput, error rate, dan resource server. 5. Hentikan kenaikan jika sistem tidak stabil. |
| Expected Result | Titik saat latency meningkat tajam atau error bertambah dapat diidentifikasi; hasil setiap tahap terdokumentasi. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | Grafik VU, latency, throughput, error rate, dan monitoring server. |

### PTC-012 — Mixed Workload

| Field | Detail |
|---|---|
| Scenario ID | PTS-012 |
| Objective | Menguji kombinasi aktivitas baca dan tulis yang mewakili penggunaan aplikasi. |
| Preconditions | Staging/test environment; akun uji; data uji; mekanisme notifikasi/email aman untuk test. |
| Load Configuration | Contoh 10 VU: 40% Client membaca dashboard/daftar/detail, 30% Employee membuka Ticket Board/daftar/detail, 20% pencarian/filter, 10% create ticket terbatas. |
| Test Steps | 1. Siapkan kelompok virtual users sesuai proporsi. 2. Jalankan seluruh aktivitas bersamaan. 3. Pertahankan 10–15 menit. 4. Catat latency, throughput, error rate, dan hasil transaksi. 5. Verifikasi record ticket yang dibuat. |
| Expected Result | Aktivitas baca dan tulis berjalan sesuai fungsi; tidak ada duplikasi ticket atau inkonsistensi data; metrik tercatat. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | Load profile, transaction log, verifikasi data, dan report. |

### PTC-013 — Stress Test

| Field | Detail |
|---|---|
| Scenario ID | PTS-013 |
| Objective | Menemukan titik degradasi dan batas kapasitas sistem secara terkontrol. |
| Preconditions | Wajib staging/performance environment; izin eksplisit; monitoring dan prosedur stop tersedia. |
| Load Configuration | Mulai 10 VU, naik 10 VU setiap 2–3 menit; batas maksimum ditentukan bersama pemilik sistem. |
| Test Steps | 1. Mulai beban rendah. 2. Tingkatkan VU bertahap. 3. Pantau P95, error rate, throughput, CPU/memory, dan database connections. 4. Hentikan saat batas error/latency/resource tercapai. 5. Kurangi beban dan verifikasi pemulihan. |
| Expected Result | Batas degradasi dapat diidentifikasi tanpa dampak pada production; sistem dapat dipulihkan. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | Grafik beban dan metrik, timestamp stop, log aplikasi/server. |

### PTC-014 — Spike Test

| Field | Detail |
|---|---|
| Scenario ID | PTS-014 |
| Objective | Mengukur respons sistem terhadap lonjakan pengguna secara tiba-tiba. |
| Preconditions | Wajib staging/performance environment dan izin eksplisit. |
| Load Configuration | 5 VU ke 50 VU dalam 10–30 detik; tahan 5 menit; lalu turunkan kembali ke 5 VU. |
| Test Steps | 1. Jalankan baseline 5 VU. 2. Naikkan cepat ke 50 VU. 3. Pantau latency, throughput, error rate, dan resource. 4. Pertahankan 5 menit jika aman. 5. Turunkan beban dan amati pemulihan. |
| Expected Result | Dampak lonjakan dan waktu pemulihan tercatat; tidak terjadi kerusakan atau inkonsistensi data. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | Grafik VU/latency/error dan monitoring server. |

### PTC-015 — Endurance Test

| Field | Detail |
|---|---|
| Scenario ID | PTS-015 |
| Objective | Memeriksa kestabilan aplikasi pada beban konstan dalam periode lebih panjang. |
| Preconditions | Wajib staging/performance environment; monitoring resource aktif. |
| Load Configuration | 10–25 VU selama 30–60 menit; aktivitas baca dominan dan transaksi tulis terbatas. |
| Test Steps | 1. Jalankan beban sesuai profil. 2. Pertahankan beban selama periode uji. 3. Ambil sampel latency, error, CPU/memory, dan koneksi DB secara berkala. 4. Bandingkan metrik awal dan akhir. |
| Expected Result | Tidak ada tren kenaikan latency/error yang tidak wajar atau indikasi resource terus bertambah tanpa pulih. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | Grafik time-series dan report akhir. |

### PTC-016 — Recovery Test

| Field | Detail |
|---|---|
| Scenario ID | PTS-016 |
| Objective | Memastikan aplikasi kembali stabil setelah pengujian stress atau spike dihentikan. |
| Preconditions | Dilakukan setelah PTC-013 atau PTC-014 pada environment uji. |
| Load Configuration | Setelah beban dihentikan, jalankan 1–2 VU selama 5–10 menit. |
| Test Steps | 1. Hentikan seluruh virtual users. 2. Tunggu request aktif selesai. 3. Akses login, dashboard, daftar ticket, dan detail ticket. 4. Catat response time dan error. 5. Verifikasi tidak ada transaksi uji yang tertinggal dalam keadaan tidak konsisten. |
| Expected Result | Aplikasi kembali merespons normal sesuai baseline yang disepakati; fungsi utama dapat digunakan kembali. |
| Actual Result / Status | Diisi saat eksekusi / Not Run. |
| Evidence | Perbandingan baseline vs recovery, log aplikasi, dan verifikasi data uji. |

## Execution Result Template

| Test Case ID | Actual Response / P95 | Throughput | Error Rate | Concurrent Users | Result | Evidence |
|---|---:|---:|---:|---:|---|---|
| PTC-001 | TBD | TBD | TBD | 1 | Not Run | TBD |
| PTC-002 | TBD | TBD | TBD | 1–2 | Not Run | TBD |
| PTC-003 | TBD | TBD | TBD | TBD | Not Run | TBD |
| PTC-004 | TBD | TBD | TBD | 1–5 | Not Run | TBD |
| PTC-005 | TBD | TBD | TBD | 1–10 | Not Run | TBD |
| PTC-006 | TBD | TBD | TBD | 1–10 | Not Run | TBD |
| PTC-007 | TBD | TBD | TBD | 1–10 | Not Run | TBD |
| PTC-008 | TBD | TBD | TBD | 1–10 | Not Run | TBD |
| PTC-009 | TBD | TBD | TBD | 1–5 | Not Run | TBD |
| PTC-010 | TBD | TBD | TBD | 5–10 | Not Run | TBD |
| PTC-011 | TBD | TBD | TBD | Step load | Not Run | TBD |
| PTC-012 | TBD | TBD | TBD | 10 | Not Run | TBD |
| PTC-013 | TBD | TBD | TBD | Increasing | Not Run | TBD |
| PTC-014 | TBD | TBD | TBD | 5 → 50 | Not Run | TBD |
| PTC-015 | TBD | TBD | TBD | 10–25 | Not Run | TBD |
| PTC-016 | TBD | TBD | TBD | 1–2 | Not Run | TBD |

## Notes

- `TBD` berarti belum diukur; jangan mengisi hasil aktual sebelum test benar-benar dijalankan.
- Simpan file hasil JMeter/k6, screenshot browser, grafik monitoring, dan log sebagai evidence.
- Gunakan data uji dan akun khusus. Jangan mengirim beban stress/spike ke production tanpa izin tertulis.
- Request Filament/Livewire yang memerlukan session, CSRF token, dan state harus direkam atau disimulasikan dengan benar. Mengulang request dinamis tanpa session yang valid tidak mewakili aktivitas pengguna sesungguhnya.
