# System Overview – Support Ticketing System

## 1. Informasi Sistem

| Informasi | Keterangan |
|---|---|
| Nama Aplikasi | Support Ticketing System |
| Jenis Aplikasi | Sistem Manajemen Layanan IT & Aset Berbasis Web |
| Framework | Laravel (dengan Filament & Livewire) |
| Bahasa Pemrograman | PHP |
| Tujuan Dokumen | Memberikan gambaran umum sistem sebagai dasar aktivitas Software Testing dan Quality Assurance |

1. Deskripsi Sistem
Support Ticketing System merupakan aplikasi berbasis web yang digunakan untuk mendukung pengelolaan layanan bantuan teknis (IT Support), mulai dari pencatatan permohonan bantuan, pengelolaan Ticket, penugasan Staff, hingga pemantauan status penyelesaian Ticket. Aplikasi ini menyediakan dua antarmuka utama yang disesuaikan dengan peran pengguna, yaitu Panel Admin untuk tim internal yang terdiri dari Manager dan Staff, serta Portal Client untuk pelanggan atau klien dalam mengajukan permohonan bantuan dan memantau status Ticket.
2. Tujuan Aplikasi
Berdasarkan fitur yang tersedia pada sistem, Support Ticketing System ditujukan untuk mendukung pengelolaan layanan bantuan teknis (IT Support) secara terpusat. Aktivitas yang didukung meliputi:
•	Pengajuan permohonan bantuan teknis (Ticket) oleh Client.
•	Pemantauan status dan perkembangan Ticket oleh Client dan tim internal.
•	Pengelolaan Ticket oleh Staff, termasuk penerimaan permohonan dan pembaruan status Ticket.
•	Pengelolaan penugasan Staff dan penentuan SLA oleh Manager.
•	Penyajian Dashboard dan statistik Ticket untuk membantu Manager memantau aktivitas layanan.
•	Pemberian Rating dan Feedback oleh Client terhadap layanan yang diterima.
3. Role Pengguna
Support Ticketing System memiliki tiga role pengguna dengan hak akses yang berbeda, yaitu:
No.	Role	Deskripsi
1	Manager	Pengguna dari tim internal yang memiliki kewenangan untuk mengelola konfigurasi aplikasi, akun User, penugasan Ticket, SLA, serta memantau aktivitas layanan.
2	Staff	Pengguna dari tim internal yang bertugas menangani Ticket, menerima permohonan bantuan, memperbarui status Ticket, serta mengelola Article.
3	Client	Pengguna dari pihak pelanggan atau klien yang dapat mengajukan Ticket, memantau status penyelesaian, serta memberikan Rating dan Feedback.

4. Fitur Sistem
Fitur sistem dikelompokkan berdasarkan role pengguna. Daftar berikut disusun mengikuti pembagian fitur dan hak akses pada matriks yang menjadi acuan.
4.1 Fitur untuk Manager
No.	Fitur	Deskripsi
1	Login / Logout	Memungkinkan Manager masuk dan keluar dari sistem menggunakan akun yang terdaftar.
2	Melihat Dashboard dan Statistik	Menampilkan ringkasan dan statistik Ticket, seperti jumlah Open, Ongoing, Testing, dan Done Tickets, serta grafik Ticket.
3	Mengubah Profil	Memungkinkan Manager melihat dan memperbarui informasi profil akun.
4	Melihat Calendar	Menampilkan informasi aktivitas atau jadwal melalui kalender.
5	Melihat Ticket Board / List Ticket	Menampilkan daftar Ticket yang tercatat dalam sistem.
6	Menerima Permohonan Ticket	Memungkinkan Manager memproses permohonan Ticket yang diajukan Client.
7	Mengelola Setup Aplikasi	Memungkinkan Manager mengelola pengaturan aplikasi.
8	Mengelola Akun User	Memungkinkan Manager mengelola akun pengguna sistem.
9	Mengubah SLA	Memungkinkan Manager menentukan atau memperbarui SLA dalam proses penugasan Staff.
10	Melihat Status Ticket	Memungkinkan Manager memantau status dan perkembangan Ticket.
11	Melihat Article	Memungkinkan Manager melihat Article yang tersedia dalam sistem.
12	Melihat Knowledge Base	Memungkinkan Manager mengakses informasi pada Knowledge Base.
13	Melihat Rating dan Feedback	Memungkinkan Manager melihat penilaian dan masukan yang diberikan Client.
14	Menerima Notifikasi	Memungkinkan Manager menerima pemberitahuan terkait aktivitas dalam sistem.

4.2 Fitur untuk Staff
No.	Fitur	Deskripsi
1	Login / Logout	Memungkinkan Staff masuk dan keluar dari sistem menggunakan akun yang terdaftar.
2	Mengubah Profil	Memungkinkan Staff melihat dan memperbarui informasi profil akun.
3	Melihat Calendar	Menampilkan informasi aktivitas atau jadwal melalui kalender.
4	Melihat Ticket Board / List Ticket	Menampilkan daftar Ticket yang tersedia untuk ditangani.
5	Menerima Permohonan Ticket	Memungkinkan Staff menerima permohonan Ticket untuk ditangani.
6	Mengupdate Status Ticket	Memungkinkan Staff memperbarui status Ticket sesuai perkembangan penanganan.
7	Melihat Status Ticket	Memungkinkan Staff melihat status dan perkembangan Ticket.
8	Membuat dan Update Article	Memungkinkan Staff membuat Article baru dan memperbarui Article yang tersedia.
9	Melihat Article	Memungkinkan Staff melihat Article yang tersedia dalam sistem.
10	Melihat Knowledge Base	Memungkinkan Staff mengakses informasi pada Knowledge Base.
11	Melihat Rating dan Feedback	Memungkinkan Staff melihat penilaian dan masukan yang diberikan Client.
12	Menerima Notifikasi	Memungkinkan Staff menerima pemberitahuan terkait aktivitas dalam sistem.

4.3 Fitur untuk Client
No.	Fitur	Deskripsi
1	Login / Logout	Memungkinkan Client masuk dan keluar dari sistem menggunakan akun yang terdaftar.
2	Melihat Dashboard dan Statistik	Menampilkan ringkasan aktivitas Ticket Client melalui grafik Ticket.
3	Mengubah Profil	Memungkinkan Client melihat dan memperbarui informasi profil akun.
4	Membuat Ticket	Memungkinkan Client mengajukan permohonan bantuan teknis melalui formulir Ticket.
5	Melihat Status Ticket	Memungkinkan Client memantau status dan perkembangan Ticket yang telah diajukan.
6	Melihat Article	Memungkinkan Client melihat Article yang tersedia dalam sistem.
7	Melihat Knowledge Base	Memungkinkan Client mengakses informasi pada Knowledge Base.
8	Membuat Rating dan Feedback	Memungkinkan Client memberikan penilaian dan masukan terhadap layanan yang diterima.
9	Menerima Notifikasi	Memungkinkan Client menerima pemberitahuan terkait aktivitas Ticket.

5. Ringkasan Hak Akses
Tabel berikut merangkum pembagian hak akses fitur berdasarkan masing-masing role pengguna.
No.	Fitur	Manager	Staff	Client
1	Login / Logout	✓	✓	✓
2	Melihat Dashboard dan Statistik	✓	–	✓
3	Mengubah Profil	✓	✓	✓
4	Melihat Calendar	✓	✓	–
5	Melihat Ticket Board / List Ticket	✓	✓	–
6	Membuat Ticket	–	–	✓
7	Menerima Permohonan Ticket	✓	✓	–
8	Mengelola Setup Aplikasi	✓	–	–
9	Mengelola Akun User	✓	–	–
10	Mengubah SLA	✓	–	–
11	Mengupdate Status Ticket	–	✓	–
12	Melihat Status Ticket	✓	✓	✓
13	Membuat dan Update Article	–	✓	–
14	Melihat Article	✓	✓	✓
15	Melihat Knowledge Base	✓	✓	✓
16	Membuat Rating dan Feedback	–	–	✓
17	Melihat Rating dan Feedback	✓	✓	–
18	Menerima Notifikasi	✓	✓	✓

6. Alur Kerja Sistem
Secara umum, proses layanan dimulai ketika Client mengajukan permohonan bantuan melalui fitur Membuat Ticket. Permohonan tersebut kemudian diproses oleh tim internal. Manager mengelola penugasan Staff dan menentukan SLA, sedangkan Staff menangani Ticket serta memperbarui status sesuai perkembangan pekerjaan. Client dan tim internal dapat memantau status Ticket melalui sistem. Setelah layanan diterima, Client dapat memberikan Rating dan Feedback.
Alur rinci dan percabangan proses dapat dijelaskan lebih lanjut melalui diagram alur kerja atau flowchart sistem.
Catatan Penyelarasan
Dokumen ini disusun berdasarkan daftar fitur dan pembagian hak akses yang tercantum pada rangkuman matriks dalam pembahasan. Sebelum dijadikan dokumen final, nama fitur, deskripsi, dan tanda hak akses perlu dicocokkan kembali dengan file Matriks Role & Permission serta implementasi aplikasi. Khusus fitur Calendar, Setup Aplikasi, Article, Knowledge Base, Rating dan Feedback untuk Staff, serta Notifikasi, pastikan seluruhnya memang tersedia dan sesuai dengan hak akses aktual.
