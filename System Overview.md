# **SYSTEM OVERVIEW**

## **SUPPORT TICKETING SYSTEM**

### 1. Deskripsi Sistem

Support Ticketing System merupakan aplikasi berbasis web yang digunakan untuk mendukung pengelolaan layanan bantuan teknis (IT Support), mulai dari pencatatan permohonan bantuan, pengelolaan Ticket, penugasan Staff, hingga pemantauan status penyelesaian Ticket. Aplikasi ini menyediakan dua antarmuka utama yang disesuaikan dengan peran pengguna, yaitu Panel Admin untuk tim internal yang terdiri dari Manager dan Staff, serta Portal Client untuk pelanggan atau klien dalam mengajukan permohonan bantuan dan memantau status Ticket.

### 2. Tujuan Aplikasi

Berdasarkan fitur yang tersedia pada sistem, Support Ticketing System ditujukan untuk mendukung pengelolaan layanan bantuan teknis (IT Support) secara terpusat. Aktivitas yang didukung meliputi:

- Pengajuan permohonan bantuan teknis (Ticket) oleh Client.
- Pemantauan status dan perkembangan Ticket oleh Client dan tim internal.
- Pengelolaan Ticket oleh Staff, termasuk penerimaan permohonan dan pembaruan status Ticket.
- Pengelolaan penugasan Staff dan penentuan SLA oleh Manager.
- Penyajian Dashboard dan statistik Ticket untuk membantu Manager memantau aktivitas layanan.
- Pemberian Rating dan Feedback oleh Client terhadap layanan yang diterima.

### 3. Role dan Hak Akses Pengguna

Setiap role dan hak akses pengguna pada Support Ticketing System berbeda - beda sesuai dengan tugas dan tanggung jawabnya. 
Rincian pembagian hak akses untuk masing-masing role, yaitu Manager, Staff, dan Client, dapat dilihat pada dokumen [Matriks Role & Permission](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Matriks%20dan%20Use%20Case/Matriks%20dan%20Use%20Case.md).

### 4. Fitur Sistem

Support Ticketing System menyediakan berbagai fitur untuk mendukung pengelolaan layanan bantuan teknis (IT Support). Fitur-fitur yang tersedia meliputi:

- Autentikasi Pengguna – Login dan Logout.
- Dashboard dan Statistik – Menampilkan ringkasan aktivitas dan statistik Ticket.
- Pengelolaan Profil – Melihat dan memperbarui informasi profil pengguna.
- Calendar – Menampilkan informasi aktivitas atau jadwal melalui kalender.
- Pengelolaan Ticket – Membuat Ticket, melihat Ticket Board/List Ticket, menerima permohonan Ticket, serta memantau status Ticket.
- Pengelolaan Penugasan dan SLA – Mengatur penugasan Staff dan menentukan SLA untuk penanganan Ticket.
- Pengelolaan Status Ticket – Memperbarui status Ticket sesuai perkembangan penanganan.
- Pengelolaan Setup Aplikasi – Mengelola pengaturan aplikasi.
- Pengelolaan Akun User – Mengelola akun pengguna sistem.
- Pengelolaan Article – Membuat, memperbarui, dan melihat Article.
- Knowledge Base – Menyediakan akses terhadap informasi yang tersedia pada Knowledge Base.
- Rating dan Feedback – Memberikan serta melihat penilaian dan masukan terhadap layanan.
- Notifikasi – Menyampaikan pemberitahuan terkait aktivitas dalam sistem.

### 5. Alur Kerja Sistem

Secara umum, proses layanan dimulai ketika Client mengajukan permohonan bantuan melalui fitur Membuat Ticket. Permohonan tersebut kemudian diproses oleh tim internal. Manager mengelola penugasan Staff dan menentukan SLA, sedangkan Staff menangani Ticket serta memperbarui status sesuai perkembangan pekerjaan. Client dan tim internal dapat memantau status Ticket melalui sistem. Setelah layanan diterima, Client dapat memberikan Rating dan Feedback.

Alur rinci dan percabangan proses dapat dijelaskan lebih lanjut melalui diagram alur kerja atau flowchart sistem sbb:

- [Flowchart Client](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/System%20Flowchart/new-client-process-flow.md)
- [Flowchart Staff](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/System%20Flowchart/new-staff-process-flow.md)
- [Flowchart Manager](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/System%20Flowchart/new-manager-process-flow.md)

### 6. Dokumen Pengujian

Perencanaan pengujian perangkat lunak pada Support Ticketing System didokumentasikan dalam **Test Plan** yang mencakup tujuan, ruang lingkup, strategi, lingkungan, tools, serta jadwal dan kriteria pengujian.

Dokumen Test Plan dapat dilihat melalui tautan berikut:

- [Test Plan – Support Ticketing System](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Plan/Test%20Plan.md)

Dokumen tersebut menjadi acuan dalam pelaksanaan pengujian, mulai dari penyusunan Test Scenario dan Test Case hingga pelaksanaan serta pelaporan hasil pengujian.

