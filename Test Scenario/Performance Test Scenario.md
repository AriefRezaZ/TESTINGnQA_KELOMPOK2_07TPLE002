# Performance & Load Test Scenarios

## Tujuan

Dokumen ini mendefinisikan skenario pengujian performa dan beban untuk Support Ticketing System yang diakses melalui website Continuum.

## Preconditions

- URL environment pengujian telah dikonfirmasi.
- Pengujian beban telah mendapat persetujuan pemilik aplikasi.
- Tersedia akun uji Employee/Manager dan Client.
- Dataset uji mencakup ticket dalam beberapa status, beberapa Client, dan beberapa PIC.
- Monitoring aplikasi/server/database telah disiapkan jika akses tersedia.

## Test Scenarios

| Scenario ID | Category | Test Scenario | Expected Result | Priority |
|---|---|---|---|---|
| PTS-001 | Baseline | Mengukur waktu akses halaman entry point Continuum dan navigasi menuju portal. | Halaman dapat dimuat; response time dan page load time tercatat sebagai baseline. | High |
| PTS-002 | Baseline | Mengukur waktu pemuatan halaman login Admin dan Client. | Kedua halaman login dapat diakses secara stabil dan metrik response/page load tercatat. | High |
| PTS-003 | Performance | Mengukur performa login dan pemuatan Admin Dashboard beserta widget statistik/chart. | Login dan dashboard berhasil dimuat; latency, error, dan waktu pemuatan widget tercatat. | High |
| PTS-004 | Performance | Mengukur performa Ticket Board saat memuat ticket dalam jumlah data uji yang meningkat. | Ticket Board dapat dimuat dan waktu respons tidak mengalami degradasi di luar target yang disepakati. | High |
| PTS-005 | Performance | Mengukur performa pencarian dan filter Ticket Board berdasarkan Client, Priority, PIC, dan tanggal registrasi. | Hasil pencarian/filter ditampilkan dengan benar dan waktu respons tercatat. | Medium |
| PTS-006 | Performance | Mengukur performa halaman daftar dan detail ticket pada Admin Portal. | Daftar/detail ticket dapat dimuat tanpa error dan waktu respons tercatat. | High |
| PTS-007 | Performance | Mengukur performa login dan pemuatan Client Dashboard beserta statistik/chart. | Client Dashboard memuat data sesuai Client yang login dan metrik performa tercatat. | High |
| PTS-008 | Performance | Mengukur performa daftar ticket Client, pencarian, filter status/tanggal, dan detail ticket. | Data ticket milik Client dapat ditampilkan dengan benar dan waktu respons tercatat. | High |
| PTS-009 | Performance | Mengukur performa submit Create Ticket pada Client Portal dengan jumlah transaksi uji terbatas. | Ticket uji tersimpan satu kali per transaksi valid, tidak terjadi duplikasi, dan waktu proses tercatat. | High |
| PTS-010 | Load | Menjalankan beban normal dengan beberapa virtual users yang mengakses Admin Portal dan Client Portal secara bersamaan. | Aplikasi tetap dapat digunakan; response time dan error rate berada dalam kriteria yang disepakati. | High |
| PTS-011 | Load | Meningkatkan concurrent users secara bertahap pada halaman dashboard, Ticket Board, dan daftar ticket. | Perubahan response time, throughput, dan error rate dapat diamati pada setiap tingkat beban. | High |
| PTS-012 | Load | Menjalankan mixed workload yang menggabungkan aktivitas baca dan transaksi ticket dalam proporsi terkontrol. | Sistem memproses aktivitas bersamaan tanpa kegagalan transaksi atau inkonsistensi data. | High |
| PTS-013 | Stress | Meningkatkan jumlah virtual users secara bertahap hingga sistem menunjukkan degradasi atau batas uji tercapai. | Titik degradasi, error rate, dan batas kapasitas teramati; sistem dapat dipulihkan setelah beban dihentikan. | High |
| PTS-014 | Spike | Meningkatkan virtual users secara mendadak dari beban rendah ke beban tinggi. | Respons sistem terhadap lonjakan tercatat; aplikasi pulih setelah lonjakan berakhir. | Medium |
| PTS-015 | Endurance | Mempertahankan beban pengguna secara konstan selama periode yang ditentukan. | Tidak terjadi peningkatan latency/error secara terus-menerus atau indikasi kebocoran resource yang dapat diamati. | Medium |
| PTS-016 | Recovery | Mengamati performa aplikasi setelah stress/spike test dihentikan. | Aplikasi kembali merespons secara normal dan transaksi uji tidak meninggalkan kondisi data yang tidak konsisten. | High |

## Catatan

- Skenario mengacu pada area aplikasi yang ditemukan pada source code: halaman entry point, panel `/admin`, panel `/portal`, dashboard, Ticket Board, serta resource ticket.
- Admin Dashboard dan Client Dashboard menampilkan widget statistik/chart. Performa widget perlu diamati karena beberapa widget menjalankan query agregasi/count terhadap data ticket.
- Ticket Board mendukung pencarian dan filter Client, Priority, PIC, serta tanggal registrasi.
- Daftar ticket Client dibatasi berdasarkan Client ID pengguna yang login.
- Scenario Create Ticket merupakan pengujian tulis data. Jalankan hanya dengan akun/data uji pada environment yang disetujui.

