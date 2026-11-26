# UAT (USER ACCEPTANCE TESTING)

| No | Test Scenario ID | Fitur | Role | UAT Test Case ID | Test Result | Test Evidence | Status | User Feedback |
|---|---|---|---|---|---|---|---|---|
| 1 | TS-CL-01 | Login | Client | UAT-CL-01 | Login berhasil dan Dashboard Client tampil setelah proses autentikasi. | [UAT 1](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Evidence/UAT/UAT%201.png) | Pass | Ok |
| 2 | TS-CL-02 | Login | Client | UAT-CL-02 | Login tidak berhasil, terdapat informasi "These credential do not match our records" | [UAT 2a](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Evidence/UAT/UAT%202a.png), [UAT 2b](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Evidence/UAT/UAT%202b.png) | Pass | Ok |
| 3 | TS-CL-03 | Membuat Ticket | Client | UAT-CL-03 | Seluruh isian form dapat dipilih/diinput dan ditampilkan | UAT 3 | Pass | Ok |
| 4 | TS-CL-04 | Submit Ticket | Client | UAT-CL-04 | Form dapat disimpan oleh sistem | UAT 4 | Pass | Ok |
| 5 | TS-CL-05 | Submit Ticket | Client | UAT-CL-05 | Pada pengecekan input mandatory (*) meskipun description tidak diisi namun tetap bisa Create | UAT 5a, UAT 5b, UAT 5c, UAT 5d | Fail | Descrition harus di mandatory |
| 6 | TS-CL-06 | Melihat Status Ticket | Client | UAT-CL-06 | Client dapat melihat status selesai dan melihat detail | UAT 6a, UAT 6b | Pass | Ok |
| 7 | TS-CL-07 | Melihat Status Ticket | Client | UAT-CL-07 | Client dapat melihat status belum selesai dan melihat detail | UAT 7a, UAT 7b | Pass | Ok |
| 8 | TS-CL-08 | Membuat Rating dan Feedback | Client | UAT-CL-08 | Sistem berhasil menyimpan input dan memberikan konfirmasi | UAT 8a, UAT 8b | Pass | Ok |
| 9 | TS-CL-09 | Membuat Rating dan Feedback | Client | UAT-CL-09 | | | Not Run | |
| 10 | TS-CL-10 | Logout | Client | UAT-CL-10 | Sistem menampilkan tombol Sign out untuk keluar dan berhasil berpindah ke halaman utama login | UAT 10 | Pass | Ok |
| 11 | TS-ST-01 | Login | Staff | UAT-ST-01 | Login berhasil dan Dashboard Staff tampil setelah proses autentikasi. | UAT 11 | Pass | Ok |
| 12 | TS-ST-02 | Login | Staff | UAT-ST-02 | Login tidak berhasil, terdapat informasi "These credential do not match our records" | UAT 12a, UAT 12b | Pass | Ok |
| 13 | TS-ST-03 | Melihat Ticket Board | Staff | UAT-ST-03 | Ticket board berhasil ditampilkan dalam sistem | UAT 13 | Pass | Ok |
| 14 | TS-ST-04 | Menerima Permohonan Ticket | Staff | UAT-ST-04 | Daftar permohonan ticket tampil dalam sistem | UAT 14 | Pass | Ok |
| 15 | TS-ST-05 | Menerima Permohonan Ticket | Staff | UAT-ST-05 | | | Not Run | |
| 16 | TS-ST-06 | Memilih Ticket | Staff | UAT-ST-06 | Sistem menampilkan informasi detail tiket | UAT 16a, UAT 16b | Pass | Ok |
| 17 | TS-ST-07 | Mengupdate Status Ticket | Staff | UAT-ST-07 | Sistem berhasil menyimpan pilihan perubahan status dan memberikan konfirmasi/ informasi | UAT 17a, UAT 17b | Pass | Ok |
| 18 | TS-ST-08 | Mengupdate Status Ticket | Staff | UAT-ST-08 | Sistem tidak lagi menampilkan ticket yang sudah selesai diupdate dengan kategori "Done" | UAT 18 | Pass | Ok |
| 19 | TS-ST-09 | Mengupdate Status Ticket | Staff | UAT-ST-09 | | | Not Run | |
| 20 | TS-ST-10 | Melihat Status Ticket | Staff | UAT-ST-10 | Sistem menampilkan perbaruan status | UAT 20 | Pass | Ok |
| 21 | TS-ST-11 | Melihat Rating dan Feedback | Staff | UAT-ST-11 | Sistem menampilkan Rating dan Feedback | UAT 21 | Pass | Ok |
| 22 | TS-ST-12 | Logout | Staff | UAT-ST-12 | Sistem menampilkan tombol Sign out untuk keluar dan berhasil berpindah ke halaman utama login | UAT 22 | Pass | Ok |
| 23 | TS-MG-01 | Login | Manager | UAT-MG-01 | Login berhasil dan Dashboard Client tampil setelah proses autentikasi. | UAT 23 | Pass | Ok |
| 24 | TS-MG-02 | Login | Manager | UAT-MG-02 | Login tidak berhasil, terdapat informasi "These credential do not match our records" | UAT 24a, UAT 24b | Pass | Ok |
| 25 | TS-MG-03 | Melihat Dashboard Statistik | Manager | UAT-MG-03 | Dashboard berhasil tampil | UAT 25 | Pass | Ok |
| 26 | TS-MG-04 | Melihat Ticket Board | Manager | UAT-MG-04 | Ticket board berhasil ditampilkan dalam sistem | UAT 26 | Pass | Ok |
| 27 | TS-MG-05 | Menerima Permohonan Ticket | Manager | UAT-MG-05 | Daftar permohonan ticket tampil dalam sistem | UAT 27 | Pass | Ok |
| 28 | TS-MG-06 | Menerima Permohonan Ticket | Manager | UAT-MG-06 | | | Not Run | |
| 29 | TS-MG-07 | Memilih Ticket | Manager | UAT-MG-07 | Ticket dapat dipilih, dan dapat ditampilkan rinciannya menggunakan tombol edit. Meskipun begitu pada checbox hanya berfungsi sebagai penanda bukan pemilihan list | UAT 29a, UAT 29b | Fail | Fungsi checkbox pada sistem saat ini hanya berfungsi sebagai penanda dan tidak dapat digunakan untuk membuka atau melakukan pengeditan. Sebaiknya, tombol Edit yang saat ini berada di posisi belakang dipindahkan ke posisi depan untuk menggantikan checkbox agar lebih mudah diakses oleh pengguna. |
| 30 | TS-MG-08 | Memilih Staff | Manager | UAT-MG-08 | List staff tampil dalam sistem dan dapat dipilih | UAT 30 | Pass | |
| 31 | TS-MG-09 | Menentukan SLA | Manager | UAT-MG-09 | SLA dapat ditentukan dengan mengisi tanggal perkiraan awal dan akhir pengerjaan | UAT 31 | Pass | Ok |
| 32 | TS-MG-10 | Penugasan Ticket | Manager | UAT-MG-10 | Penugasan dan SLA dapat disimpan oleh sistem | UAT 32a, UAT 32b | Pass | Ok |
| 33 | TS-MG-11 | Penugasan Ticket | Manager | UAT-MG-11 | Sistem menampilkan informasi kegagalan penyimpanan "Please enter a valid value. The field is incomplete or has an invalid date". Namun begitu, saat pengisian mandays dibuat minus tetap dapat tersimpan | UAT 33a, UAT 33b, UAT 33c | Fail | Mandays seharusnya terisi otomatis ketika tanggal awal dan akhir ditentukan |
| 34 | TS-MG-12 | Melihat Status Ticket | Manager | UAT-MG-12 | Sistem menampilkan status terbaru | UAT 34 | Pass | Ok |
| 35 | TS-MG-13 | Logout | Manager | UAT-MG-13 | Sistem menampilkan tombol Sign out untuk keluar dan berhasil berpindah ke halaman utama login | UAT 35 | Pass | Ok |
