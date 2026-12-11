# Dokumentasi Feature Testing — Client Ticket Flow (`ClientTicketFlowTest.php`)

Dokumen ini berisi panduan perintah pengujian, tabel pemetaan 10 skenario uji (`TS-CL-01` hingga `TS-CL-10`), kode lengkap, serta penjelasan detail per baris untuk pengujian alur lengkap pengguna role **Client** (`tests/Feature/ClientTicketFlowTest.php`).

---

## 1. Perintah Pengujian (Terminal)

Jalankan perintah berikut melalui terminal (Command Prompt / Laragon Terminal) pada direktori root proyek Laravel:

* **Menjalankan seluruh test case pada `ClientTicketFlowTest.php` (`TS-CL-01` s.d. `TS-CL-10`):**
  ```bash
  php artisan test tests/Feature/ClientTicketFlowTest.php --testdox
  ```

* **Menjalankan satu skenario spesifik berdasarkan ID Test Scenario:**
  * **TS-CL-01 (Login Valid):**
    ```bash
    php artisan test tests/Feature/ClientTicketFlowTest.php --filter=test_ts_cl_01 --testdox
    ```
  * **TS-CL-02 (Login Tidak Valid):**
    ```bash
    php artisan test tests/Feature/ClientTicketFlowTest.php --filter=test_ts_cl_02 --testdox
    ```
  * **TS-CL-03 (Akses Form Ticket):**
    ```bash
    php artisan test tests/Feature/ClientTicketFlowTest.php --filter=test_ts_cl_03 --testdox
    ```
  * **TS-CL-04 (Simpan Ticket Berhasil):**
    ```bash
    php artisan test tests/Feature/ClientTicketFlowTest.php --filter=test_ts_cl_04 --testdox
    ```
  * **TS-CL-05 (Validasi Gagal Simpan Ticket):**
    ```bash
    php artisan test tests/Feature/ClientTicketFlowTest.php --filter=test_ts_cl_05 --testdox
    ```
  * **TS-CL-06 (Lihat Status Ticket Selesai):**
    ```bash
    php artisan test tests/Feature/ClientTicketFlowTest.php --filter=test_ts_cl_06 --testdox
    ```
  * **TS-CL-07 (Lihat Status Ticket Belum Selesai):**
    ```bash
    php artisan test tests/Feature/ClientTicketFlowTest.php --filter=test_ts_cl_07 --testdox
    ```
  * **TS-CL-08 (Simpan Rating & Feedback):**
    ```bash
    php artisan test tests/Feature/ClientTicketFlowTest.php --filter=test_ts_cl_08 --testdox
    ```
  * **TS-CL-09 (Validasi Gagal Rating & Feedback):**
    ```bash
    php artisan test tests/Feature/ClientTicketFlowTest.php --filter=test_ts_cl_09 --testdox
    ```
  * **TS-CL-10 (Logout Client):**
    ```bash
    php artisan test tests/Feature/ClientTicketFlowTest.php --filter=test_ts_cl_10 --testdox
    ```

---

## 2. Tabel Pemetaan Test Case (`TS-CL-01` – `TS-CL-10`)

| No | Test Scenario ID | Fitur | Nama Method Pengujian | Baris Kode | Ekspektasi Hasil Pengujian |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | `TS-CL-01` | Login Client | `test_ts_cl_01_client_can_login_with_valid_credentials` | `15–33` | Client berhasil login dengan email & password valid, terautentikasi (`assertAuthenticatedAs`), dan diarahkan ke `/dashboard`. |
| 2 | `TS-CL-02` | Login Client | `test_ts_cl_02_client_cannot_login_with_invalid_credentials` | `35–53` | Sistem menolak password salah, mempertahankan status guest (`assertGuest`), redirect kembali ke `/login`, dan mengembalikan error sesi. |
| 3 | `TS-CL-03` | Buat Tiket | `test_ts_cl_03_client_can_access_create_ticket_form` | `55–66` | Client yang sudah login dapat membuka halaman form pembuatan tiket (`/tickets/create`) dengan status HTTP `200 OK`. |
| 4 | `TS-CL-04` | Buat Tiket | `test_ts_cl_04_ticket_is_successfully_saved` | `68–86` | Pengiriman payload tiket valid (`subject`, `description`, `priority`) berhasil tanpa error dan tersimpan di tabel `tickets`. |
| 5 | `TS-CL-05` | Buat Tiket | `test_ts_cl_05_system_handles_ticket_submission_failure` | `88–100` | Pengiriman form kosong memicu error validasi (`assertSessionHasErrors`) dan tidak menambah baris pada tabel `tickets` (`0` record). |
| 6 | `TS-CL-06` | Status Tiket | `test_ts_cl_06_client_can_view_completed_ticket_status` | `102–121` | Client dapat membuka detail tiket berstatus `closed` (`/tickets/{id}`) dan melihat judul tiket selesai (`200 OK`). |
| 7 | `TS-CL-07` | Status Tiket | `test_ts_cl_07_client_can_view_unfinished_ticket_status` | `123–141` | Client dapat membuka detail tiket berstatus `open` (`/tickets/{id}`) dan melihat informasi tiket yang sedang diproses (`200 OK`). |
| 8 | `TS-CL-08` | Rating & Feedback | `test_ts_cl_08_rating_and_feedback_successfully_saved` | `143–167` | Pengiriman `rating` (5) dan `feedback` pada tiket berstatus `closed` berhasil tanpa error dan tersimpan di database. |
| 9 | `TS-CL-09` | Rating & Feedback | `test_ts_cl_09_system_handles_rating_and_feedback_failure` | `169–189` | Pengiriman payload `rating` dan `feedback` kosong memicu pesan error validasi sesi (`assertSessionHasErrors`). |
| 10 | `TS-CL-10` | Logout Client | `test_ts_cl_10_client_can_logout` | `191–202` | Client yang mengirim permintaan `POST /logout` berhasil keluar (`assertGuest`) dan diarahkan ke halaman utama (`/`). |

---

## 3. Kode Lengkap (`tests/Feature/ClientTicketFlowTest.php`)

```php
<?php

namespace Tests\Feature;

use App\Models\User;
// Sesuaikan import Model di bawah ini dengan nama model yang ada di folder app/Models Anda:
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientTicketFlowTest extends TestCase
{
    use RefreshDatabase;

    /**
- TS-CL-01: Memastikan Client berhasil login menggunakan akun yang valid
     */
    public function test_ts_cl_01_client_can_login_with_valid_credentials(): void
    {
        // Sesuaikan kolom role/is_admin jika tabel users Anda membedakan role client
        $client = User::factory()->create([
            'email' => 'psasri19@gmail.com',
            'password' => bcrypt('Continuum1@'),
        ]);

        $response = $this->post('/login', [
            'email' => 'psasri19@gmail.com',
            'password' => 'Continuum1@',
        ]);

        $this->assertAuthenticatedAs($client);
        $response->assertRedirect('/dashboard'); // Sesuaikan dengan URL tujuan setelah login
    }

    /**
- TS-CL-02: Memastikan sistem menolak login apabila data yang dimasukkan tidak valid
     */
    public function test_ts_cl_02_client_cannot_login_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'client@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'client@example.com',
            'password' => 'salah_password',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors();
    }

    /**
- TS-CL-03: Memastikan Client dapat mengisi (mengakses halaman) Form Ticket
     */
    public function test_ts_cl_03_client_can_access_create_ticket_form(): void
    {
        $client = User::factory()->create();

        // Sesuaikan URL route form pembuatan ticket (misal: /tickets/create)
        $response = $this->actingAs($client)->get('/tickets/create');

        $response->assertStatus(200);
    }

    /**
- TS-CL-04: Memastikan Ticket berhasil disimpan oleh sistem
     */
    public function test_ts_cl_04_ticket_is_successfully_saved(): void
    {
        $client = User::factory()->create();

        // Sesuaikan URL POST dan field form yang diwajibkan oleh controller Anda
        $response = $this->actingAs($client)->post('/tickets', [
            'subject' => 'Kendala Login Aplikasi',
            'description' => 'Saya tidak bisa mengakses halaman laporan.',
            'priority' => 'high',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tickets', [
            'subject' => 'Kendala Login Aplikasi',
        ]);
    }

    /**
- TS-CL-05: Memastikan sistem menangani kegagalan penyimpanan Ticket (validasi kosong/salah)
     */
    public function test_ts_cl_05_system_handles_ticket_submission_failure(): void
    {
        $client = User::factory()->create();

        // Mengirim payload kosong untuk memicu kegagalan validasi
        $response = $this->actingAs($client)->post('/tickets', []);

        $response->assertSessionHasErrors();
        $this->assertDatabaseCount('tickets', 0);
    }

    /**
- TS-CL-06: Memastikan Client dapat melihat status Ticket yang sudah selesai
     */
    public function test_ts_cl_06_client_can_view_completed_ticket_status(): void
    {
        $client = User::factory()->create();

        // Buat data dummy tiket dengan status selesai (sesuaikan nama kolom & value status)
        $ticket = Ticket::create([
            'user_id' => $client->id,
            'subject' => 'Tiket Selesai',
            'description' => 'Sudah diperbaiki',
            'status' => 'closed', // atau 'completed' / 'resolved'
        ]);

        $response = $this->actingAs($client)->get('/tickets/' . $ticket->id);

        $response->assertStatus(200);
        $response->assertSee('Tiket Selesai');
    }

    /**
- TS-CL-07: Memastikan Client dapat melihat status Ticket yang belum selesai
     */
    public function test_ts_cl_07_client_can_view_unfinished_ticket_status(): void
    {
        $client = User::factory()->create();

        $ticket = Ticket::create([
            'user_id' => $client->id,
            'subject' => 'Tiket Proses',
            'description' => 'Sedang ditangani',
            'status' => 'open', // atau 'pending' / 'in_progress'
        ]);

        $response = $this->actingAs($client)->get('/tickets/' . $ticket->id);

        $response->assertStatus(200);
        $response->assertSee('Tiket Proses');
    }

    /**
- TS-CL-08: Memastikan Rating dan Feedback berhasil disimpan oleh sistem
     */
    public function test_ts_cl_08_rating_and_feedback_successfully_saved(): void
    {
        $client = User::factory()->create();
        $ticket = Ticket::create([
            'user_id' => $client->id,
            'subject' => 'Tiket untuk Dinilai',
            'description' => 'Selesai',
            'status' => 'closed',
        ]);

        // Sesuaikan endpoint & nama kolom tabel rating/feedback Anda
        $response = $this->actingAs($client)->post("/tickets/{$ticket->id}/feedback", [
            'rating' => 5,
            'feedback' => 'Penanganan sangat cepat dan membantu.',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('feedbacks', [
            'ticket_id' => $ticket->id,
            'rating' => 5,
        ]);
    }

    /**
- TS-CL-09: Memastikan sistem menangani kegagalan penyimpanan Rating dan Feedback
     */
    public function test_ts_cl_09_system_handles_rating_and_feedback_failure(): void
    {
        $client = User::factory()->create();
        $ticket = Ticket::create([
            'user_id' => $client->id,
            'subject' => 'Tiket Gagal Dinilai',
            'description' => 'Selesai',
            'status' => 'closed',
        ]);

        // Kirim data tidak valid (misal rating kosong atau di luar rentang 1-5)
        $response = $this->actingAs($client)->post("/tickets/{$ticket->id}/feedback", [
            'rating' => '',
            'feedback' => '',
        ]);

        $response->assertSessionHasErrors();
    }

    /**
- TS-CL-10: Memastikan Client dapat logout dari sistem
     */
    public function test_ts_cl_10_client_can_logout(): void
    {
        $client = User::factory()->create();

        $response = $this->actingAs($client)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
```

---

## 4. Penjelasan Detail Per Baris Kode

### Bagian Awal: Namespace, Import Dependency & Konfigurasi Database (`Baris 1–14`)

* **Baris `1–3` (`<?php` & `namespace Tests\Feature;`):** Mendeklarasikan file PHP dan menempatkan kelas pengujian ke dalam namespace `Tests\Feature`.
* **Baris `5–9` (`use ...`):** Mengimpor model `User` dan `Ticket`, trait `RefreshDatabase` untuk migrasi serta pembersihan database otomatis antar-pengujian, dan kelas induk `Tests\TestCase`.
* **Baris `11–13` (`class ClientTicketFlowTest extends TestCase` & `use RefreshDatabase;`):** Mendefinisikan kelas pengujian alur fitur Client dan mengaktifkan isolasi database berbasis *migration* pada setiap skenario.

---

### Bagian 1: Pengujian Autentikasi Login Client (`Baris 15–53`)

* **Baris `15–33` (`TS-CL-01` — `test_ts_cl_01_client_can_login_with_valid_credentials`):**
  * **Baris `21–24`:** Membuat akun uji menggunakan `User::factory()->create()` dengan email `'psasri19@gmail.com'` dan password terenkripsi `bcrypt('Continuum1@')`.
  * **Baris `26–29`:** Mengirim permintaan HTTP `POST` ke endpoint `/login` dengan kredensial yang valid.
  * **Baris `31–32`:** Memastikan pengguna berhasil terautentikasi sebagai `$client` (`assertAuthenticatedAs`) dan dialihkan ke `/dashboard` (`assertRedirect`). * **Baris `35–53` (`TS-CL-02` — `test_ts_cl_02_client_cannot_login_with_invalid_credentials`):** * **Baris `40–43`:** Membuat user uji `'client@example.com'` dengan password `'password123'`. * **Baris `45–48`:** Mengirimkan percobaan login dari halaman `/login` menggunakan password yang salah (`'salah_password'`). * **Baris `50–52`:** Memverifikasi bahwa sesi tetap berstatus tamu (`assertGuest`), diarahkan kembali ke `/login`, dan membawa pesan error validasi (`assertSessionHasErrors`).  ---  ### Bagian 2: Pengujian Akses Form & Pengiriman Tiket (`Baris 55–100`)  * **Baris `55–66` (`TS-CL-03` — `test_ts_cl_03_client_can_access_create_ticket_form`):** * **Baris `60–65`:** Mengautentikasi user via `actingAs($client)` dan melakukan request `GET /tickets/create`, lalu memastikan halaman form terbuka normal (`assertStatus(200)`).
* **Baris `68–86` (`TS-CL-04` — `test_ts_cl_04_ticket_is_successfully_saved`):**
  * **Baris `76–80`:** Mengirim data tiket baru melalui `POST /tickets` berisi `subject`, `description`, dan `priority`.
  * **Baris `82–85`:** Memverifikasi tidak ada error validasi (`assertSessionHasNoErrors`) dan data tiket dengan subjek `'Kendala Login Aplikasi'` tersimpan di tabel `tickets` (`assertDatabaseHas`).
* **Baris `88–100` (`TS-CL-05` — `test_ts_cl_05_system_handles_ticket_submission_failure`):**
  * **Baris `96–99`:** Mengirim array kosong `[]` ke endpoint `POST /tickets`, lalu memastikan sistem menolak dengan error validasi (`assertSessionHasErrors`) dan jumlah baris di tabel `tickets` tetap `0` (`assertDatabaseCount`).

---

### Bagian 3: Pengujian Pemantauan Status Tiket (`Baris 102–141`)

* **Baris `102–121` (`TS-CL-06` — `test_ts_cl_06_client_can_view_completed_ticket_status`):**
  * **Baris `110–115`:** Membuat record dummy `Ticket` milik `$client` dengan status selesai (`'status' => 'closed'`).
  * **Baris `117–120`:** Mengakses halaman detail tiket `GET /tickets/{id}`, lalu memverifikasi status HTTP `200` dan kemunculan teks `'Tiket Selesai'` di layar (`assertSee`).
* **Baris `123–141` (`TS-CL-07` — `test_ts_cl_07_client_can_view_unfinished_ticket_status`):**
  * **Baris `130–135`:** Membuat record dummy `Ticket` milik `$client` dengan status aktif/belum selesai (`'status' => 'open'`).
  * **Baris `137–140`:** Mengakses halaman detail tiket `GET /tickets/{id}` dan memverifikasi bahwa status `200` serta teks `'Tiket Proses'` tampil dengan benar.

---

### Bagian 4: Pengujian Rating, Feedback & Logout (`Baris 143–202`)

* **Baris `143–167` (`TS-CL-08` — `test_ts_cl_08_rating_and_feedback_successfully_saved`):**
  * **Baris `149–154`:** Menyiapkan akun klien dan tiket berstatus `'closed'` yang siap dinilai.
  * **Baris `157–160`:** Mengirimkan skor `rating => 5` dan komentar `feedback` ke endpoint `POST /tickets/{id}/feedback`.
  * **Baris `162–166`:** Memastikan proses berjalan tanpa error dan baris ulasan tersimpan di tabel `feedbacks` (`assertDatabaseHas`).
* **Baris `169–189` (`TS-CL-09` — `test_ts_cl_09_system_handles_rating_and_feedback_failure`):**
  * **Baris `183–188`:** Mengirim nilai kosong (`''`) untuk field `rating` dan `feedback` pada tiket berstatus `'closed'`, lalu memverifikasi bahwa sistem menolaknya dengan error sesi (`assertSessionHasErrors`).
* **Baris `191–202` (`TS-CL-10` — `test_ts_cl_10_client_can_logout`):**
  * **Baris `196–201`:** Mengirimkan request `POST /logout` menggunakan sesi `$client`, lalu memastikan sesi terhapus (`assertGuest`) dan pengguna diarahkan kembali ke halaman beranda (`/`).
