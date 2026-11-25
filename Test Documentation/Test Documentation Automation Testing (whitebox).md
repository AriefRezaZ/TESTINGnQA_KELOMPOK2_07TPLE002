# Dokumentasi Automated Testing — Support Ticketing System

Dokumentasi ini berisi spesifikasi dan daftar lengkap *automated test suite* untuk sistem **Support Ticketing System** yang mencakup seluruh alur fungsional pada tiga peran pengguna utama: **Client**, **Staff**, dan **Manager**.

Pengujian otomatis dirancang menggunakan pendekatan **Keyword-Driven Testing (KDT)** yang mengacu pada standar **ISO/IEC/IEEE 29119-5:2024** dengan memanfaatkan **PHPUnit**, **Laravel Feature Testing**, **Livewire Testing**, dan **Filament Panel Testing**.

---

## 1. Ringkasan Cakupan Pengujian

| Role | Lokasi File Test | Panel Target | Fokus Pengujian Utama |
| :--- | :--- | :--- | :--- |
| **Client** | `tests/Feature/Client/ClientAutomationTest.php` | Client Panel (`/client`) | Autentikasi Client, pembuatan tiket baru, isolasi data antar-perusahaan (*tenant isolation*), tanda tangan digital (*signature*), pemberian rating & ulasan tiket selesai, serta logout. |
| **Staff** | `tests/Feature/Staff/StaffAutomationTest.php` | Admin Panel (`/admin`) | Autentikasi Staff & middleware `IsActive`, visibilitas *Ticket Board* khusus tiket *support* yang ditugaskan, notifikasi otomatis sebagai *Category PIC*, pembaruan status tiket (*Ongoing* & *Done*), notifikasi ke Client, tampilan *read-only* rating, serta logout. |
| **Manager** | `tests/Feature/Manager/ManagerAutomationTest.php` | Admin Panel (`/admin`) | Autentikasi Manager, akses penuh statistik & *chart widgets* Dashboard, visibilitas seluruh tiket lintas PIC, pencegahan duplikasi notifikasi, penugasan teknisi (*PIC*), pengaturan SLA (*date_started*, *target_closing_date*, *mandays*), monitoring status, serta logout. |

---

## 2. Arsitektur Pengujian (ISO/IEC/IEEE 29119-5:2024)

Setiap file pengujian dibagi menjadi tiga lapisan modular untuk memisahkan logika teknis dari skenario bisnis:

1. **Bagian A — Inisialisasi Skema Database (`prepareInMemorySchema`)**
   Menjalankan pengujian secara terisolasi menggunakan database SQLite `:memory:` (`RefreshDatabase`) dengan membangun tabel relasional yang dibutuhkan (`users`, `clients`, `departments`, `categories`, `p_i_c_categories`, `priorities`, `statuses`, `ticket_sequences`, `tickets`, `ticket_users`, `ticket_signatures`, `ticket_attachments`, `notifications`, `hexa_roles`, dan `hexa_role_user`).
2. **Bagian B — Keyword Library (`kw...`)**
   Membungkus seluruh aksi teknis berulang menjadi *reusable keywords*, antara lain:
   - *Data Setup Keywords*: `kwCreateClientWithUser`, `kwCreateStaffUser`, `kwCreateManagerUser`, `kwSeedMasterTicketData`, `kwCreateTicketRecord`.
   - *Authentication & Middleware Keywords*: `kwAttemptAdminLogin`, `kwProcessAdminMiddlewarePipeline`, `kwProcessIsActiveMiddleware`, `kwAttemptAdminLogout`.
   - *UI & Action Keywords*: `kwOpenAdminDashboard`, `kwOpenTicketBoard`, `kwOpenAdminTicketList`, `kwOpenAdminViewTicket`, `kwSubmitUpdateStatusOnBoard`, `kwSubmitAdminEditTicket`.
3. **Bagian C — Test Cases (`Given-When-Then`)**
   Mengeksekusi skenario positif (*positive path*) dan skenario negatif/validasi (*negative path*) secara deklaratif menggunakan kata kunci dari Bagian B.

---

## 3. Struktur Direktori Test

```text
tests/
└── Feature/
    ├── Client/
    │   └── ClientAutomationTest.php
    ├── Staff/
    │   └── StaffAutomationTest.php
    └── Manager/
        └── ManagerAutomationTest.php
```

---

## 4. Matriks Hak Akses (Hexa Lite Gates)

Konfigurasi *role-based access control* pada pengujian menggunakan paket **Hexa Lite** dengan pembagian *gates* sebagai berikut:

| Permission Gate | Deskripsi Hak Akses | Staff | Manager |
| :--- | :--- | :---: | :---: |
| `ticket.index` | Mengakses daftar dan detail tiket | ✅ | ✅ |
| `ticket.all` | Melihat seluruh tiket tanpa harus terdaftar sebagai PIC | ❌ | ✅ |
| `ticket.assign` | Menugaskan Staff/teknisi sebagai PIC pada tiket | ❌ | ✅ |
| `ticket.sla` | Mengisi parameter SLA (*date_started*, *target_closing_date*, *mandays*) | ❌ | ✅ |
| `ticketboard.index` | Mengakses halaman Kanban *Ticket Board* | ✅ | ✅ |
| `ticketboard.edit` | Mengubah status tiket melalui aksi *Update Status* di *Ticket Board* | ✅ | Opsional |
| `ticketboard.all` | Melihat seluruh kartu tiket *support* di *Ticket Board* | ❌ | ✅ |
| `dashboard.chart` | Melihat seluruh *chart* & statistik performa pada halaman *Dashboard* | ❌ | ✅ |

---

## 5. Daftar Lengkap Test Case

### 5.1. Role Client (`ClientAutomationTest.php`)

Pengujian berfokus pada alur *self-service* pengguna eksternal (Client) pada portal `/client`:

| ID Test Case | Modul | Skenario Pengujian | Ekspektasi Hasil |
| :--- | :--- | :--- | :--- |
| `ATC_CL_LOGIN_01` | Authentication | Login Client dengan email & password valid | Autentikasi berhasil dan diarahkan ke panel Client (`/client`). |
| `ATC_CL_LOGIN_02` | Authentication | Login gagal dengan password salah | Autentikasi ditolak, muncul pesan error validasi, status tetap *guest*. |
| `ATC_CL_LOGIN_03` | Authentication | Login gagal dengan email tidak terdaftar | Autentikasi ditolak, muncul pesan error validasi, tidak terjadi *redirect*. |
| `ATC_CL_LOGIN_04` | Access Control | Akun Client dengan status `is_active = false` diblokir middleware | Sesi dibatalkan, diarahkan keluar dengan notifikasi *Access Denied*. |
| `ATC_CL_CREATE_01` | Ticket Creation | Client membuat tiket *support* baru dengan data valid | Tiket tersimpan dengan nomor urut otomatis, status default *Open*, dan notifikasi terkirim ke PIC/Manager. |
| `ATC_CL_CREATE_02` | Ticket Creation | Validasi gagal saat field wajib (*subject* / *category* / *description*) kosong | Form menampilkan error *required* dan tiket tidak tersimpan ke database. |
| `ATC_CL_LIST_01` | Ticket Monitoring | Client hanya dapat melihat daftar tiket milik perusahaannya (`client_id`) | Tiket milik Client lain tidak tampil pada tabel maupun halaman detail (*tenant isolation*). |
| `ATC_CL_RATING_01` | Rating & Sign-off | Client memberikan rating (`1–5`), ulasan, dan tanda tangan pada tiket berstatus *Closed* | Data `rate`, `rate_desc`, dan rekaman `ticket_signatures` tersimpan dengan valid. |
| `ATC_CL_LOGOUT_01` | Authentication | Client melakukan logout dari portal Client | Sesi dihapus (*guest*) dan akses ulang ke `/client` diarahkan ke halaman login. |

---

### 5.2. Role Staff (`StaffAutomationTest.php` — 18 Test Cases)

| ID Test Case | Modul | Nama Method Test | Skenario & Ekspektasi Hasil |
| :--- | :--- | :--- | :--- |
| `ATC_ST_LOGIN_01` | Authentication | `test_ATC_ST_LOGIN_01_staff_can_login_with_valid_credentials` | Staff berhasil login ke `/admin` dan lolos pipeline middleware `IsAdmin` serta `IsActive`. |
| `ATC_ST_LOGIN_02` | Authentication | `test_ATC_ST_LOGIN_02_login_fails_when_password_is_incorrect` | Login ditolak ketika password salah, muncul error pada field `email`. |
| `ATC_ST_LOGIN_03` | Authentication | `test_ATC_ST_LOGIN_03_login_fails_when_email_is_unregistered` | Login ditolak ketika email tidak terdaftar di tabel `users`. |
| `ATC_ST_LOGIN_04` | Access Control | `test_ATC_ST_LOGIN_04_is_active_middleware_blocks_inactive_staff_user` | Middleware `IsActive` memblokir Staff nonaktif (`is_active = false`) dengan notifikasi *Access Denied*. |
| `ATC_ST_BOARD_01` | Ticket Board | `test_ATC_ST_BOARD_01_staff_can_view_assigned_support_tickets_on_ticket_board` | Staff dapat membuka *Ticket Board* dan melihat tiket bertipe `support` yang ditugaskan kepadanya. |
| `ATC_ST_BOARD_02` | Ticket Board | `test_ATC_ST_BOARD_02_staff_cannot_see_unassigned_or_non_support_tickets_on_ticket_board` | Staff tidak melihat tiket milik Staff lain maupun tiket non-`support` (misal `implementation`). |
| `ATC_ST_REQUEST_01` | Notification & PIC | `test_ATC_ST_REQUEST_01_staff_receives_notification_and_sees_ticket_when_assigned_as_category_pic` | Saat Client membuat tiket pada kategori yang dipegang Staff, Staff otomatis ter-assign di `ticket_users` dan menerima notifikasi database. |
| `ATC_ST_REQUEST_02` | Notification & PIC | `test_ATC_ST_REQUEST_02_staff_does_not_receive_notification_or_see_ticket_when_not_category_pic` | Staff yang bukan *Category PIC* tidak menerima notifikasi dan tidak melihat tiket tersebut di daftar tiket. |
| `ATC_ST_SELECT_01` | Ticket Detail | `test_ATC_ST_SELECT_01_staff_can_view_assigned_ticket_detail` | Staff dapat membuka halaman detail (`ViewTicket`) untuk tiket yang ditugaskan kepadanya. |
| `ATC_ST_SELECT_02` | Ticket Detail | `test_ATC_ST_SELECT_02_staff_gets_404_when_opening_unassigned_ticket_detail` | Staff mendapatkan respons **404 Not Found** saat mencoba mengakses URL detail tiket yang bukan penugasannya. |
| `ATC_ST_UPDATE_01` | Status Update | `test_ATC_ST_UPDATE_01_staff_can_open_update_status_action_on_ticket_board` | Staff dengan gate `ticketboard.edit` dapat membuka modal aksi `update_status` dengan nilai awal status saat ini. |
| `ATC_ST_UPDATE_02` | Status Update | `test_ATC_ST_UPDATE_02_staff_can_update_ticket_status_to_non_closed_and_notifies_client` | Pembaruan status ke *Ongoing* (`is_closed = false`) mempertahankan `closed_date = null` dan mengirim `TicketStatusUpdatedNotification` ke Client. |
| `ATC_ST_UPDATE_03` | Status Update | `test_ATC_ST_UPDATE_03_staff_can_update_ticket_status_to_closed_and_sets_closed_date` | Pembaruan status ke *Done* (`is_closed = true`) otomatis mengatur `is_closed = true`, mengisi `closed_date`, dan mengirim notifikasi ke Client. |
| `ATC_ST_UPDATE_04` | Status Update | `test_ATC_ST_UPDATE_04_staff_updates_status_for_employee_submitted_ticket_without_client_notification` | Jika tiket dibuat oleh internal `employee`, pembaruan status tidak mengirim notifikasi ke akun Client. |
| `ATC_ST_UPDATE_05` | Status Update | `test_ATC_ST_UPDATE_05_status_update_fails_when_status_field_is_empty` | Validasi gagal (`status_id => required`) jika field status dikosongkan dan status tiket tidak berubah. |
| `ATC_ST_STATUS_01` | Status Sync | `test_ATC_ST_STATUS_01_staff_can_view_updated_ticket_status_on_board_and_list` | Status tiket terbaru setelah diperbarui tampil konsisten di halaman *Ticket Board* maupun *List Tickets*. |
| `ATC_ST_RATING_01` | Rating View | `test_ATC_ST_RATING_01_staff_can_view_client_rating_and_feedback` | Staff dapat melihat nilai `rate` dan `rate_desc` dari Client pada halaman detail & tabel dalam mode *read-only* (*disabled*). |
| `ATC_ST_LOGOUT_01` | Authentication | `test_ATC_ST_LOGOUT_01_staff_can_logout_from_admin_panel_and_session_is_cleared` | Staff berhasil logout dari `/admin`, sesi dihapus (*guest*), dan akses ulang ke `/admin` diarahkan ke halaman login. |

---

### 5.3. Role Manager (`ManagerAutomationTest.php` — 16 Test Cases)

| ID Test Case | Modul | Nama Method Test | Skenario & Ekspektasi Hasil |
| :--- | :--- | :--- | :--- |
| `ATC_MG_LOGIN_01` | Authentication | `test_ATC_MG_LOGIN_01_manager_can_login_with_valid_credentials` | Manager berhasil login ke `/admin` dan lolos pipeline middleware `IsAdmin` serta `IsActive`. |
| `ATC_MG_LOGIN_02` | Authentication | `test_ATC_MG_LOGIN_02_login_fails_when_password_is_incorrect` | Login ditolak ketika password salah, muncul error validasi pada field `email`. |
| `ATC_MG_LOGIN_03` | Authentication | `test_ATC_MG_LOGIN_03_login_fails_when_email_is_unregistered` | Login ditolak ketika email tidak terdaftar di database. |
| `ATC_MG_LOGIN_04` | Access Control | `test_ATC_MG_LOGIN_04_is_active_middleware_blocks_inactive_manager_user` | Middleware `IsActive` memblokir Manager nonaktif (`is_active = false`) dengan notifikasi *Access Denied*. |
| `ATC_MG_DASH_01` | Dashboard | `test_ATC_MG_DASH_01_manager_can_view_dashboard_statistics_and_chart_widgets` | Manager dapat memuat halaman `Dashboard`, `TicketStatsOverview`, serta ke-6 *chart widgets* (`TicketBarChart`, `TicketLineChart`, `TicketPriorityChart`, `TicketCategoryChart`, `TechnicianPerformanceChart`, `TechnicianRatingChart`). |
| `ATC_MG_BOARD_01` | Ticket Board | `test_ATC_MG_BOARD_01_manager_can_view_all_support_tickets_on_ticket_board_without_being_pic` | Dengan gate `ticketboard.all`, Manager melihat seluruh tiket bertipe `support` meskipun bukan PIC, dan tiket non-`support` tetap terfilter. |
| `ATC_MG_REQUEST_01` | Notification | `test_ATC_MG_REQUEST_01_manager_receives_notification_and_sees_ticket_when_not_category_pic` | Manager menerima notifikasi database dan dapat melihat tiket baru meskipun tidak terdaftar sebagai *Category PIC*. |
| `ATC_MG_REQUEST_02` | Notification | `test_ATC_MG_REQUEST_02_manager_receives_single_notification_without_duplicate_when_also_category_pic` | Jika Manager juga merangkap sebagai *Category PIC*, sistem hanya mengirim **tepat 1 notifikasi** (tanpa duplikasi). |
| `ATC_MG_REQUEST_03` | Empty State | `test_ATC_MG_REQUEST_03_manager_sees_empty_state_when_no_support_tickets_exist` | Halaman daftar tiket dan *Ticket Board* tampil normal (*0 records*) tanpa error saat belum ada tiket masuk. |
| `ATC_MG_SELECT_01` | Ticket Detail | `test_ATC_MG_SELECT_01_manager_can_view_any_support_ticket_detail_even_when_not_pic` | Dengan gate `ticket.all`, Manager dapat membuka detail tiket manapun meskipun bukan PIC tiket tersebut. |
| `ATC_MG_STAFF_01` | PIC Assignment | `test_ATC_MG_STAFF_01_manager_can_select_staff_as_pic_on_edit_ticket` | Dengan gate `ticket.assign`, field `pics` aktif (*enabled*) pada form `EditTicket` dan dapat diisi daftar Staff. |
| `ATC_MG_SLA_01` | SLA Management | `test_ATC_MG_SLA_01_manager_can_fill_sla_fields_on_edit_ticket` | Dengan gate `ticket.sla`, field `date_started`, `target_closing_date`, dan `mandays` aktif dan dapat diisi pada form `EditTicket`. |
| `ATC_MG_ASSIGN_01` | Assignment & SLA | `test_ATC_MG_ASSIGN_01_manager_can_save_staff_assignment_and_sla_without_status_notification` | Penyimpanan penugasan PIC dan parameter SLA berhasil tersimpan ke `ticket_users` dan `tickets` tanpa memicu notifikasi perubahan status ke Client. |
| `ATC_MG_ASSIGN_02` | Assignment & SLA | `test_ATC_MG_ASSIGN_02_assignment_fails_when_mandays_exceeds_max_length` | Validasi gagal (`mandays => max`) jika input melebihi 255 karakter, dan data PIC awal tetap terjaga. |
| `ATC_MG_STATUS_01` | Monitoring | `test_ATC_MG_STATUS_01_manager_can_view_assigned_ticket_status_and_pic_on_list_and_board` | Manager dapat memantau status terkini dan nama Staff PIC pada halaman *List Tickets* maupun *Ticket Board*. |
| `ATC_MG_LOGOUT_01` | Authentication | `test_ATC_MG_LOGOUT_01_manager_can_logout_from_admin_panel_and_session_is_cleared` | Manager berhasil logout dari `/admin`, sesi dihapus (*guest*), dan akses ulang diarahkan ke halaman login. |

---

## 6. Panduan Menjalankan Automated Test

Jalankan perintah berikut melalui terminal pada direktori root proyek:

### Menjalankan Seluruh Test Suite (Client, Staff, & Manager)
```bash
php artisan test --testdox
```

### Menjalankan Pengujian Spesifik per Role
```bash
# Pengujian Role Client
php artisan test --filter=ClientAutomationTest --testdox

# Pengujian Role Staff
php artisan test --filter=StaffAutomationTest --testdox

# Pengujian Role Manager
php artisan test --filter=ManagerAutomationTest --testdox
```

### Menjalankan Satu Skenario Spesifik (Contoh)
```bash
php artisan test --filter=test_ATC_MG_ASSIGN_01_manager_can_save_staff_assignment_and_sla_without_status_notification
```

---

## 7. Integrasi CI/CD GitHub Actions (Opsional)

Untuk menjalankan seluruh *automated test* secara otomatis setiap kali terdapat *push* atau *pull request* ke GitHub, tambahkan file `.github/workflows/laravel-tests.yml`:

```yaml
name: Laravel Automated Tests

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main, develop ]

jobs:
  automated-tests:
    runs-on: ubuntu-latest

    steps:
      - name: Checkout Repository
        uses: actions/checkout@v4

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.3'
          extensions: mbstring, pdo, pdo_sqlite, sqlite3, xml, bcmath

      - name: Install Composer Dependencies
        run: composer install --no-interaction --prefer-dist --optimize-autoloader

      - name: Prepare Environment
        run: |
          cp .env.example .env
          php artisan key:generate

      - name: Run Client, Staff, and Manager Automation Tests
        run: php artisan test --testdox
```
