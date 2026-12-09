# AUTOMATION WHITE BOX TESTING

| No | Test Scenario ID | Fitur | Role | Test Case ID | Test Result | Test Evidence | Status |
| --- | --- | --- | --- | --- | --- | --- | --- |
| 1 | TS-CL-01 | Login | Client | ATC-CL-LOGIN-01 | Sistem berhasil memverifikasi Password dan mengembalikan data Client |[CL-LOGIN-01](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Evidence/AUTOMATION%20WHITE%20BOX%20TESTING/CL-LOGIN-01.png)  |  Pass|
| 2 | TS-CL-02 | Login | Client | ATC-CL-LOGIN-02 | Autentikasi gagal, sesi tetap guest (tidak terautentikasi), tidak ada akses ke panel Portal, dan pengguna tetap di halaman login dengan pesan kesalahan kredensial |[CL-LOGIN-02](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Evidence/AUTOMATION%20WHITE%20BOX%20TESTING/CL-LOGIN-02.png) |Pass  |
| 3 | TS-CL-02 | Login | Client | ATC-CL-LOGIN-03 | Autentikasi gagal, sesi tetap guest, tidak ada akses ke panel Portal, dan pengguna tetap di halaman login dengan pesan kesalahan kredensial |[CL-LOGIN-03](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Evidence/AUTOMATION%20WHITE%20BOX%20TESTING/CL-LOGIN-03.png) |Pass  |
| 4 | TS-CL-02 | Login | Client | ATC-CL-LOGIN-04 | Auth::logout() dan session()->invalidate() dijalankan sehingga pengguna menjadi guest, Notification "Access Denied" dengan pesan "Your account is inactive. Please contact the administrator." dikirim, dan request dialihkan kembali (redirect back) |[CL-LOGIN-04](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Evidence/AUTOMATION%20WHITE%20BOX%20TESTING/CL-LOGIN-04.png)  |Pass  |
| 5 | TS-CL-02 | Login | Client | ATC-CL-LOGIN-05 | Auth::logout() dan session()->invalidate() dijalankan sehingga pengguna menjadi guest, Notification "Access Denied" dengan pesan "Your client account is inactive. Please contact the administrator." dikirim, dan request dialihkan kembali (redirect back) |[CL-LOGIN-05](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Evidence/AUTOMATION%20WHITE%20BOX%20TESTING/CL-LOGIN-05.png)  |Pass  |
| 6 | TS-CL-03 | Membuat Ticket | Client | ATC-CL-TICKET-01 | Seluruh field terisi tanpa kesalahan validasi, dan field tersembunyi terisi nilai default: type = "support", client_id = client_id milik Client yang login, department_id = Department default, status_id = Status default |[CL-TICKET-01](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Evidence/AUTOMATION%20WHITE%20BOX%20TESTING/CL-LOGOUT-01.png)  |Pass  |
| 7 | TS-CL-04 | Submit Ticket | Client | ATC-CL-TICKET-02 | Data Ticket tersimpan; ticket_id terisi otomatis berformat {prefix}{yy}-{6 digit} dengan last_sequence bertambah 1; full_subject berformat "[kode Client] - ticket_id - subject"; submitter_id = id Client yang login; date_registered terisi; PIC dari Category disinkronkan ke Ticket dan Notification "New Ticket Created" dikirim ke PIC |[CL-TICKET-02]()  |Pass  |
| 8 | TS-CL-04 | Submit Ticket | Client | ATC-CL-TICKET-03 | TicketSequence baru dibuat dengan prefix "ID", year = tahun berjalan, dan last_sequence menjadi 1; Ticket tersimpan dengan ticket_id berformat "ID{yy}-000001" |CL-TICKET-03  |Pass  |
| 9 | TS-CL-05 | Submit Ticket | Client | ATC-CL-TICKET-04 | Validasi gagal dengan kesalahan required pada field yang kosong; event Ticket::creating tidak dijalankan sehingga tidak ada record baru di tabel tickets dan last_sequence pada ticket_sequences tidak berubah |CL-TICKET-04  |Pass  |
| 10 | TS-CL-05 | Submit Ticket | Client | ATC-CL-TICKET-05 | Validasi gagal dengan kesalahan batas panjang pada field Subject; tidak ada record baru di tabel tickets dan last_sequence pada ticket_sequences tidak berubah |CL-TICKET-05  |Pass  |
| 11 | TS-CL-06 | Melihat Status Ticket | Client | ATC-CL-STATUS-01 | Ticket tampil pada daftar dengan kolom Status menampilkan nama status selesai tersebut dan kolom is_closed bernilai true |CL-STATUS-01  |Pass  |
| 12 | TS-CL-07 | Melihat Status Ticket | Client | ATC-CL-STATUS-02 | Ticket tampil pada daftar dengan kolom Status menampilkan nama status belum selesai tersebut dan kolom is_closed bernilai false |CL-STATUS-02  |Pass  |
| 13 | TS-CL-07 | Melihat Status Ticket | Client | ATC-CL-STATUS-03 | Kedua Ticket tersebut tidak tampil pada daftar Ticket Client yang login |CL-STATUS-03  |Pass  |
| 14 | TS-CL-08 | Membuat Rating dan Feedback | Client | ATC-CL-RATING-01 | Kolom rate dan rate_desc pada Ticket tersimpan sesuai input dan notifikasi "Ticket ratings updated successfully!" ditampilkan; event Ticket::updating dijalankan (jalur: status->is_closed true) dan karena status_id tidak berubah, notifikasi status pada Ticket::updated tidak dikirim |CL-RATING-01  |Pass  |
| 15 | TS-CL-09 | Membuat Rating dan Feedback | Client | ATC-CL-RATING-02 | Validasi gagal dengan kesalahan required pada rate_desc; Ticket::update() tidak dipanggil, nilai rate dan rate_desc di database tidak berubah, dan notifikasi sukses tidak ditampilkan |CL-RATING-02  |Pass  |
| 16 | TS-CL-09 | Membuat Rating dan Feedback | Client | ATC-CL-RATING-03 | Validasi gagal dengan kesalahan required pada rate; Ticket::update() tidak dipanggil, nilai rate dan rate_desc di database tidak berubah, dan notifikasi sukses tidak ditampilkan |CL-RATING-03  |Pass  |
| 17 | TS-CL-10 | Logout | Client | ATC-CL-LOGOUT-01 | Sesi pengguna diakhiri (Auth menjadi guest) dan akses ke halaman Portal berikutnya memerlukan autentikasi ulang |CL-LOGOUT-01  |Pass  |
| 18 | TS-ST-01 | Login | Staff | ATC-ST-LOGIN-01 | Sistem berhasil memverifikasi Password, sesi terautentikasi sebagai Staff, dan request diteruskan ke halaman panel Admin tanpa pengalihan maupun logout |ST-LOGIN-01   |Pass  |
| 19 | TS-ST-02 | Login | Staff | ATC-ST-LOGIN-02 | Autentikasi gagal, sesi tetap guest (tidak terautentikasi), tidak ada akses ke panel Admin, dan pengguna tetap di halaman login dengan pesan kesalahan kredensial |ST-LOGIN-02   |Pass  |
| 20 | TS-ST-02 | Login | Staff | ATC-ST-LOGIN-03 | Autentikasi gagal, sesi tetap guest, tidak ada akses ke panel Admin, dan pengguna tetap di halaman login dengan pesan kesalahan kredensial |ST-LOGIN-03  |Pass  |
| 21 | TS-ST-02 | Login | Staff | ATC-ST-LOGIN-04 | Auth::logout() dan session()->invalidate() dijalankan sehingga pengguna menjadi guest, Notification "Access Denied" dengan pesan "Your account is inactive. Please contact the administrator." dikirim, dan request dialihkan kembali (redirect back) |ST-LOGIN-04   |Pass  |
| 22 | TS-ST-03 | Melihat Ticket Board | Staff | ATC-ST-BOARD-01 | Halaman Ticket Board dapat diakses dan Ticket tersebut tampil sebagai kartu pada kolom yang sesuai dengan status_id-nya |ST-BOARD-01  |Pass  |
| 23 | TS-ST-03 | Melihat Ticket Board | Staff | ATC-ST-BOARD-02 | Ticket yang Staff tersebut bukan PIC-nya dan Ticket dengan type bukan "support" tidak tampil pada Ticket Board |ST-BOARD-02  |Pass  |
| 24 | TS-ST-04 | Menerima Permohonan Ticket | Staff | ATC-ST-REQUEST-01 | Staff menerima Notification database "New Ticket Created" berisi full_subject Ticket tersebut, dan Ticket tampil pada daftar Ticket Staff karena Staff menjadi PIC pada Ticket |ST-REQUEST-01  |Pass  |
| 25 | TS-ST-05 | Menerima Permohonan Ticket | Staff | ATC-ST-REQUEST-02 | Staff tidak menerima Notification "New Ticket Created" dan Ticket tidak tampil pada daftar Ticket Staff (filter whereHas pics tidak terpenuhi) |ST-REQUEST-02  |Pass  |
| 26 | TS-ST-06 | Memilih Ticket | Staff | ATC-ST-SELECT-01 | Halaman detail Ticket berhasil dibuka dan menampilkan data Ticket yang dipilih |ST-SELECT-01  |Pass  |
| 27 | TS-ST-06 | Memilih Ticket | Staff | ATC-ST-SELECT-02 | Record tidak ditemukan (respons 404) dan detail Ticket tidak ditampilkan |ST-SELECT-02  |Pass  |
| 28 | TS-ST-07 | Mengupdate Status Ticket | Staff | ATC-ST-UPDATE-01 | Aksi tersedia dan form Status terbuka dengan nilai awal status_id sesuai status Ticket saat ini |ST-UPDATE-01  |Pass  |
| 29 | TS-ST-08 | Mengupdate Status Ticket | Staff | ATC-ST-UPDATE-02 | status_id tersimpan; is_closed = false dan closed_date = null; TicketStatusUpdatedNotification dikirim ke Client dan Notification database "Ticket Status Updated" tersimpan untuk Client; Notification "Status Updated" ditampilkan kepada Staff |ST-UPDATE-02  |Pass  |
| 30 | TS-ST-08 | Mengupdate Status Ticket | Staff | ATC-ST-UPDATE-03 | status_id tersimpan; is_closed = true dan closed_date terisi waktu saat ini; TicketStatusUpdatedNotification dikirim ke Client dan Notification database "Ticket Status Updated" tersimpan untuk Client; Notification "Status Updated" ditampilkan kepada Staff |ST-UPDATE-03  |Pass  |
| 31 | TS-ST-08 | Mengupdate Status Ticket | Staff | ATC-ST-UPDATE-04 | status_id tersimpan, tetapi TicketStatusUpdatedNotification dan Notification database kepada Client tidak dikirim; Notification "Status Updated" tetap ditampilkan kepada Staff |ST-UPDATE-04  |Pass  |
| 32 | TS-ST-09 | Mengupdate Status Ticket | Staff | ATC-ST-UPDATE-05 | Validasi gagal dengan kesalahan required pada status_id; $record->update() tidak dipanggil, status_id di database tidak berubah, tidak ada notifikasi ke Client, dan Notification "Status Updated" tidak ditampilkan |ST-UPDATE-05  |Pass  |
| 33 | TS-ST-10 | Melihat Status Ticket | Staff | ATC-ST-STATUS-01 | Ticket tampil pada kolom Ticket Board sesuai status_id yang baru (bukan kolom status lama), dan kolom Status pada daftar Ticket menampilkan nama status yang baru |ST-STATUS-01  |Pass  |
| 34 | TS-ST-11 | Melihat Rating dan Feedback | Staff | ATC-ST-RATING-01 | Nilai rate dan rate_desc dari Client tampil pada bagian Ratings (field dalam keadaan disabled) dan pada kolom rate serta Rating Description di daftar Ticket |ST-RATING-01  |Pass  |
| 35 | TS-ST-12 | Logout | Staff | ATC-ST-LOGOUT-01 | Sesi pengguna diakhiri (Auth menjadi guest) dan akses ke halaman panel Admin berikutnya memerlukan autentikasi ulang |ST-LOGOUT-01  |Pass  |
| 36 | TS-MG-01 | Login | Manager | ATC-MG-LOGIN-01 | Sistem berhasil memverifikasi Password, sesi terautentikasi sebagai Manager, dan request diteruskan ke halaman panel Admin tanpa pengalihan maupun logout |MG-LOGIN-01  |Pass  |
| 37 | TS-MG-02 | Login | Manager | ATC-MG-LOGIN-02 | Autentikasi gagal, sesi tetap guest (tidak terautentikasi), tidak ada akses ke panel Admin, dan pengguna tetap di halaman login dengan pesan kesalahan kredensial |MG-LOGIN-02  |Pass  |
| 38 | TS-MG-02 | Login | Manager | ATC-MG-LOGIN-03 | Autentikasi gagal, sesi tetap guest, tidak ada akses ke panel Admin, dan pengguna tetap di halaman login dengan pesan kesalahan kredensial |MG-LOGIN-03  |Pass  |
| 39 | TS-MG-02 | Login | Manager | ATC-MG-LOGIN-04 | Auth::logout() dan session()->invalidate() dijalankan sehingga pengguna menjadi guest, Notification "Access Denied" dengan pesan "Your account is inactive. Please contact the administrator." dikirim, dan request dialihkan kembali (redirect back) |MG-LOGIN-04  |Pass  |
| 40 | TS-MG-03 | Melihat Dashboard Statistik | Manager | ATC-MG-DASH-01 | Dashboard tampil dengan statistik jumlah Ticket (type = support) per status dari seluruh Client, dan widget TicketBarChart, TicketLineChart, TicketPriorityChart, TicketCategoryChart, TechnicianPerformanceChart, serta TechnicianRatingChart ditampilkan |MG-DASH-01  |Pass  |
| 41 | TS-MG-04 | Melihat Ticket Board | Manager | ATC-MG-BOARD-01 | Halaman Ticket Board dapat diakses; Ticket type "support" tampil sebagai kartu pada kolom sesuai status_id walaupun Manager bukan PIC, dan Ticket dengan type bukan "support" tidak tampil |MG-BOARD-01  |Pass  |
| 42 | TS-MG-05 | Menerima Permohonan Ticket | Manager | ATC-MG-REQUEST-01 | Manager menerima Notification database "New Ticket Created" berisi full_subject Ticket tersebut, dan Ticket tampil pada daftar Ticket walaupun Manager bukan PIC |MG-REQUEST-01  |Pass  |
| 43 | TS-MG-05 | Menerima Permohonan Ticket | Manager | ATC-MG-REQUEST-02 | Manager menerima tepat satu Notification database "New Ticket Created" (tidak ganda) dan Ticket tampil pada daftar Ticket |MG-REQUEST-02  |Pass  |
| 44 | TS-MG-06 | Menerima Permohonan Ticket | Manager | ATC-MG-REQUEST-03 | Daftar Ticket dan Ticket Board tampil tanpa error dengan 0 record, dan tidak ada Notification "New Ticket Created" baru untuk Manager |MG-REQUEST-03  |Pass  |
| 45 | TS-MG-07 | Memilih Ticket | Manager | ATC-MG-SELECT-01 | Halaman detail Ticket berhasil dibuka dan menampilkan data Ticket yang dipilih |MG-SELECT-01  |Pass  |
| 46 | TS-MG-08 | Memilih Staff | Manager | ATC-MG-STAFF-01 | Field pics tidak dalam keadaan disabled dan Staff yang dipilih diterima form tanpa kesalahan validasi |MG-STAFF-01   |Pass  |
| 47 | TS-MG-09 | Menentukan SLA | Manager | ATC-MG-SLA-01 | Ketiga field tidak dalam keadaan disabled dan nilai yang diisi diterima form tanpa kesalahan validasi |MG-SLA-01  |Pass  |
| 48 | TS-MG-10 | Penugasan Ticket | Manager | ATC-MG-ASSIGN-01 | Relasi pics tersimpan sesuai pilihan; date_started, target_closing_date, dan mandays tersimpan; is_closed tetap false dan closed_date tetap null; tidak ada notifikasi status ke Client karena status_id tidak berubah |-MG-ASSIGN-01   |Pass  |
| 49 | TS-MG-11 | Penugasan Ticket | Manager | ATC-MG-ASSIGN-02 | Validasi gagal dengan kesalahan batas panjang pada field mandays; perubahan pics dan SLA tidak tersimpan dan nilai di database tidak berubah |-MG-ASSIGN-02   |Pass  |
| 50 | TS-MG-12 | Melihat Status Ticket | Manager | ATC-MG-STATUS-01 | Ticket tampil pada daftar dengan kolom Status (status.name) dan PIC (pics.name), serta sebagai kartu pada kolom Ticket Board sesuai status_id dengan badge PIC |MG-STATUS-01  |Pass  |
| 51 | TS-MG-13 | Logout | Manager | ATC-MG-LOGOUT-01 | Sesi pengguna diakhiri (Auth menjadi guest) dan akses ke halaman panel Admin berikutnya memerlukan autentikasi ulang |MG-LOGOUT-01  |Pass  |
| 52 | TS-WB-001 | IsActive.php | Employee | TC-WB-001 | Employee aktif berhasil melewati middleware. | WB-001 | Pass |
| 53 | TS-WB-002 | IsActive.php | Client | TC-WB-002 | Client aktif berhasil melewati middleware. | WB-002 | Pass |
| 54 | TS-WB-003 | IsActive.php | Client | TC-WB-003 | Client tidak aktif berhasil diblokir. | WB-003 | Pass |
| 55 | TS-WB-004 | IsActive.php | Employee | TC-WB-004 | Employee tidak aktif berhasil diblokir. | WB-004 | Pass |
| 56 | TS-WB-005 | IsActive.php | Guest | TC-WB-005 | User tanpa autentikasi berhasil diblokir. | WB-005 | Pass |
| 57 | TS-WB-006 | IsAdmin.php | Employee / Client | TC-WB-006 | Hak akses dan pengalihan halaman berjalan sesuai kondisi. | WB-006 | Pass |
| 58 | TS-WB-007 | IsClient.php | Client / Employee | TC-WB-007 | Hak akses dan pengalihan halaman berjalan sesuai kondisi. | WB-007 | Pass |
| 59 | TS-WB-008 | TicketBoard.php | Employee | TC-WB-008 | Query berhasil mengembalikan seluruh Support Ticket. | WB-008 | Pass |
| 60 | TS-WB-009 | TicketBoard.php | Staff | TC-WB-009 | Query berhasil membatasi Ticket berdasarkan PIC. | WB-009 | Pass |
| 61 | TS-WB-010 | TicketBoard.php | Employee | TC-WB-010 | Kolom dan action berhasil dibentuk sesuai permission. | WB-010 | Pass |
| 62 | TS-WB-011 | TicketBoard.php | Employee | TC-WB-011 | Definisi Gate dan pemeriksaan akses berhasil diperiksa. | WB-011 | Pass |
| 63 | TS-WB-012 | DashboardPortal.php | Client | TC-WB-012 | Action pembuatan Ticket dan judul tahun berhasil dibentuk. | WB-012 | Pass |
| 64 | TS-WB-013 | TicketForm.php (Admin & Portal) | Employee / Client | TC-WB-013 | Field yang diperlukan berhasil ditemukan pada kedua form. | WB-013 | Pass |
| 65 | TS-WB-014 | TicketForm.php (Admin) | Employee | TC-WB-014 | Kedua bagian form berhasil dinonaktifkan. | WB-014 | Pass |
| 66 | TS-WB-015 | TicketForm.php (Admin) | Employee | TC-WB-015 | Kedua bagian form berhasil tetap aktif. | WB-015 | Pass |
| 67 | TS-WB-016 | TicketForm.php (Portal) | Client | TC-WB-016 | Kondisi disabled berhasil diperiksa sesuai status default. | WB-016 | Pass |
| 68 | TS-WB-017 | TicketBarChart.php (Portal) | Client | TC-WB-017 | Data grafik berhasil difilter berdasarkan client dan status. | WB-017 | Pass |
| 69 | TS-WB-018 | TicketBarChart.php (Admin) | Employee | TC-WB-018 | Data grafik berhasil dihitung tanpa filter client. | WB-018 | Pass |
| 70 | TS-WB-019 | TicketLineChart.php (Portal) | Client | TC-WB-019 | Data 12 bulan berhasil dihasilkan dan difilter berdasarkan client. | WB-019 | Pass |
| 71 | TS-WB-020 | TicketLineChart.php (Admin) | Employee | TC-WB-020 | Data 12 bulan berhasil dihasilkan tanpa filter client. | WB-020 | Pass |
| 72 | TS-WB-021 | TicketStatsOverview.php | Employee | TC-WB-021 | Statistik berhasil dibentuk untuk setiap status. | WB-021 | Pass |
| 73 | TS-WB-022 | TicketStatsOverview.php | Client | TC-WB-022 | Statistik berhasil dibentuk untuk role client. | WB-022 | Pass |
| 74 | TS-WB-TKT-01 | Ticket.php | System | TC-WB-TKT-01 | UUID, nomor sequence, dan field turunan berhasil dibuat. | WB-TKT-01 | Pass |
| 75 | TS-WB-TKT-02 | Ticket.php | System | TC-WB-TKT-02 | Sequence baru tidak dibuat ketika Ticket ID sudah tersedia. | WB-TKT-02 | Pass |
| 76 | TS-WB-TKT-03 | Ticket.php | System | TC-WB-TKT-03 | Sequence tidak dibuat untuk jenis Ticket selain Support Ticket. | WB-TKT-03 | Pass |
| 77 | TS-WB-TKT-04 | Ticket.php | System | TC-WB-TKT-04 | PIC berhasil ditetapkan dan notifikasi dikirim. | WB-TKT-04 | Pass |
| 78 | TS-WB-TKT-05 | Ticket.php | System | TC-WB-TKT-05 | Notifikasi berhasil dikirim kepada Manager yang memiliki izin. | WB-TKT-05 | Pass |
| 79 | TS-WB-TKT-06 | Ticket.php | System | TC-WB-TKT-06 | Field penutupan berhasil diisi. | WB-TKT-06 | Pass |
| 80 | TS-WB-TKT-07 | Ticket.php | System | TC-WB-TKT-07 | Field penutupan berhasil dikosongkan. | WB-TKT-07 | Pass |
| 81 | TS-WB-TKT-08 | Ticket.php | System | TC-WB-TKT-08 | Email notifikasi berhasil dikirim ketika status berubah. | WB-TKT-08 | Pass |
| 82 | TS-WB-TKT-09 | Ticket.php | System | TC-WB-TKT-09 | Email tidak dikirim ketika status tidak berubah. | WB-TKT-09 | Pass |
| 83 | TS-WB-TKT-10 | Ticket.php | System | TC-WB-TKT-10 | Email tidak dikirim untuk Ticket dengan pembuat bukan Client. | WB-TKT-10 | Pass |
| 84 | TS-WB-TKT-11 | Ticket.php | System | TC-WB-TKT-11 | Email tidak dikirim ketika alamat email Client kosong. | WB-TKT-11 | Pass |
| 85 | TS-WB-TKT-12 | Ticket.php | System | TC-WB-TKT-12 | Aturan penghapusan Ticket sesuai dengan status default. | WB-TKT-12 | Pass |
| 86 | TS-WB-SEQ-01 | TicketSequence.php | System | TC-WB-SEQ-01 | Sequence pertama berhasil dibuat dan nomor Ticket dihasilkan sesuai format. | WB-SEQ-01 | Pass |
| 87 | TS-WB-SEQ-02 | TicketSequence.php | System | TC-WB-SEQ-02 | Sequence yang masih valid berhasil ditambahkan. | WB-SEQ-02 | Pass |
| 88 | TS-WB-SEQ-03 | TicketSequence.php | System | TC-WB-SEQ-03 | Sequence baru berhasil dibuat untuk periode yang berlaku. | WB-SEQ-03 | Pass |
| 89 | TS-WB-ATT-01 | TicketAttachment.php | System | TC-WB-ATT-01 | File berhasil diunggah ke penyimpanan SharePoint tiruan (fake disk). | WB-ATT-01 | Pass |
| 90 | TS-WB-ATT-02 | TicketAttachment.php | System | TC-WB-ATT-02 | Nama file remote berhasil ditetapkan meskipun file publik tidak ditemukan. | WB-ATT-02 | Pass |
| 91 | TS-WB-ATT-03 | TicketAttachment.php | System | TC-WB-ATT-03 | File lama berhasil diganti ketika path berubah. | WB-ATT-03 | Pass |
| 92 | TS-WB-ATT-04 | TicketAttachment.php | System | TC-WB-ATT-04 | File remote berhasil dihapus. | WB-ATT-04 | Pass |
| 93 | TS-WB-ATT-05 | TicketAttachment.php | System | TC-WB-ATT-05 | Proses SharePoint tidak dijalankan ketika path tidak berubah. | WB-ATT-05 | Pass |
| 94 | TS-WB-CL-01 | Clients.php | System | TC-WB-CL-01 | UUID berhasil dibuat dan Client dapat dihapus ketika tidak memiliki relasi. | WB-CL-01 | Pass |
| 95 | TS-WB-CL-02 | Clients.php | System | TC-WB-CL-02 | Penghapusan Client ditolak ketika masih memiliki Ticket. | WB-CL-02 | Pass |
| 96 | TS-WB-CL-03 | Clients.php | System | TC-WB-CL-03 | Penghapusan Client ditolak ketika masih memiliki User. | WB-CL-03 | Pass |
| 97 | TS-WB-USR-01 | User.php | System | TC-WB-USR-01 | User berhasil diizinkan untuk dihapus ketika tidak memiliki relasi Ticket. | WB-USR-01 | Pass |
| 98 | TS-WB-USR-02 | User.php | System | TC-WB-USR-02 | Penghapusan User ditolak ketika User ditugaskan pada Ticket. | WB-USR-02 | Pass |
| 99 | TS-WB-USR-03 | User.php | System | TC-WB-USR-03 | Penghapusan User ditolak ketika User memiliki relasi tanda tangan Ticket. | WB-USR-03 | Pass |
| 100 | TS-WB-USR-04 | User.php | System | TC-WB-USR-04 | Penghapusan User ditolak ketika User merupakan pengirim Ticket. | WB-USR-04 | Pass |
