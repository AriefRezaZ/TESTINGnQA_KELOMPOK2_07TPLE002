# Dokumentasi Feature & White Box Testing — Client Login (`ClientLoginTest.php`)

Dokumen ini berisi panduan perintah pengujian, tabel pemetaan skenario, kode lengkap, serta penjelasan detail per baris untuk pengujian otomatis proses login dan otorisasi akses panel **Portal Client** (`tests/Feature/ClientLoginTest.php`) pada aplikasi **SupportTicketingSystem**.

---

## 1. Perintah Pengujian (Terminal)

Jalankan perintah berikut melalui terminal (Command Prompt / Laragon Terminal) pada direktori root proyek Laravel:

* **Menjalankan seluruh pengujian pada `ClientLoginTest.php` (4 Test Case):**
  ```bash
  php artisan test tests/Feature/ClientLoginTest.php --testdox
  ```

* **Menjalankan satu test case spesifik:**
  * **Test 1 — Login dengan kredensial valid:**
    ```bash
    php artisan test tests/Feature/ClientLoginTest.php --filter=test_client_can_login_with_valid_credentials --testdox
    ```
  * **Test 2 — Login dengan password salah:**
    ```bash
    php artisan test tests/Feature/ClientLoginTest.php --filter=test_client_cannot_login_with_wrong_password --testdox
    ```
  * **Test 3 — Login dengan email tidak terdaftar:**
    ```bash
    php artisan test tests/Feature/ClientLoginTest.php --filter=test_client_cannot_login_with_unregistered_email --testdox
    ```
  * **Test 4 — User aktif tetapi perusahaan Client nonaktif:**
    ```bash
    php artisan test tests/Feature/ClientLoginTest.php --filter=test_client_cannot_access_portal_when_client_is_inactive --testdox
    ```

---

## 2. Tabel Pemetaan Test Case

| No | Fitur | Nama Method Pengujian | Baris Kode | Skenario & Ekspektasi Hasil Pengujian |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Login Portal Client | `test_client_can_login_with_valid_credentials` | `53–78` | Client aktif dengan email dan password yang benar berhasil melewati `Login::authenticate()` tanpa error dan terautentikasi pada guard `'web'`. |
| 2 | Login Portal Client | `test_client_cannot_login_with_wrong_password` | `80–105` | Client dengan email terdaftar namun password salah memicu error validasi (`assertHasErrors`) dan status sesi tetap guest (`assertGuest('web')`). |
| 3 | Login Portal Client | `test_client_cannot_login_with_unregistered_email` | `107–117` | Percobaan login menggunakan email yang tidak ada di database memicu error validasi (`assertHasErrors`) dan gagal masuk (`assertGuest('web')`). |
| 4 | Otorisasi Panel Portal | `test_client_cannot_access_portal_when_client_is_inactive` | `119–141` | Akun user dengan `is_active = true` yang terhubung ke perusahaan `Clients` berstatus `is_active = false` ditolak saat mengakses `/portal` dengan status `403 Forbidden`. |

---

## 3. Kode Lengkap (`tests/Feature/ClientLoginTest.php`)

```php
<?php

namespace Tests\Feature;

use App\Models\Clients;
use App\Models\User;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class ClientLoginTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Menggunakan Panel Portal
        Filament::setCurrentPanel(
            Filament::getPanel('portal')
        );

        // Membuat tabel clients
        Schema::create('clients', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('name');
            $table->string('code')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Membuat tabel users
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->string('type')->default('employee');
            $table->char('client_id', 36)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('client_id')
                ->references('id')
                ->on('clients');
        });
    }

    // Test 1: Login dengan kredensial valid
    public function test_client_can_login_with_valid_credentials(): void
    {
        $client = Clients::create([
            'name' => 'Client Testing',
            'code' => 'CL-TEST-001',
            'is_active' => true,
        ]);

        $user = User::create([
            'name' => 'User Testing',
            'email' => 'clienttest@example.com',
            'password' => 'Password123!',
            'type' => 'client',
            'client_id' => $client->id,
            'is_active' => true,
        ]);

        Livewire::test(Login::class)
            ->set('data.email', 'clienttest@example.com')
            ->set('data.password', 'Password123!')
            ->call('authenticate')
            ->assertHasNoErrors();

        $this->assertAuthenticatedAs($user, 'web');
    }

    // Test 2: Login dengan password salah
    public function test_client_cannot_login_with_wrong_password(): void
    {
        $client = Clients::create([
            'name' => 'Client Testing',
            'code' => 'CL-TEST-002',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'User Testing',
            'email' => 'clienttest2@example.com',
            'password' => 'Password123!',
            'type' => 'client',
            'client_id' => $client->id,
            'is_active' => true,
        ]);

        Livewire::test(Login::class)
            ->set('data.email', 'clienttest2@example.com')
            ->set('data.password', 'PasswordSalah123!')
            ->call('authenticate')
            ->assertHasErrors();

        $this->assertGuest('web');
    }

    // Test 3: Login dengan email tidak terdaftar
    public function test_client_cannot_login_with_unregistered_email(): void
    {
        Livewire::test(Login::class)
            ->set('data.email', 'tidakterdaftar@example.com')
            ->set('data.password', 'Password123!')
            ->call('authenticate')
            ->assertHasErrors();

        $this->assertGuest('web');
    }

    // Test 4: User aktif, tetapi Client tidak aktif
    public function test_client_cannot_access_portal_when_client_is_inactive(): void
    {
        $client = Clients::create([
            'name' => 'Client Testing',
            'code' => 'CL-TEST-004',
            'is_active' => false,
        ]);

        $user = User::create([
            'name' => 'User Testing',
            'email' => 'clienttest4@example.com',
            'password' => 'Password123!',
            'type' => 'client',
            'client_id' => $client->id,
            'is_active' => true,
        ]);

        $this->actingAs($user, 'web')
            ->get('/portal')
            ->assertForbidden();
        
    }

}
```

---

## 4. Penjelasan Detail Per Baris Kode

### Bagian Awal: Namespace, Import Dependency & Deklarasi Kelas (`Baris 1–15`)

* **Baris `1–3` (`<?php` & `namespace Tests\Feature;`):** Mendeklarasikan file PHP dan menempatkan kelas pengujian ke dalam namespace `Tests\Feature`.
* **Baris `5–12` (`use ...`):** Mengimpor model `Clients` dan `User`, halaman autentikasi bawaan Filament (`Filament\Auth\Pages\Login`), fasad `Filament`, `Blueprint` dan `Schema` untuk mendefinisikan struktur tabel, `Livewire` untuk pengujian komponen form login, serta kelas dasar `Tests\TestCase`.
* **Baris `14–15` (`class ClientLoginTest extends TestCase`):** Mendefinisikan kelas pengujian fitur untuk skenario login dan akses portal bagi pengguna dengan role Client.

---

### Bagian 1: Persiapan Lingkungan Panel & Skema Database `setUp()` (`Baris 16–51`)

Method `setUp()` dijalankan otomatis sebelum setiap method `test_...()` dieksekusi:

* **Baris `18` (`parent::setUp();`):** Menjalankan inisialisasi lingkungan pengujian bawaan Laravel.
* **Baris `21–23` (`Filament::setCurrentPanel(Filament::getPanel('portal'));`):** Menetapkan panel `'portal'` sebagai panel aktif Filament agar komponen `Login` menggunakan konfigurasi guard dan aturan akses milik Portal Client.
* **Baris `26–32` (`Schema::create('clients', ...)`):** Membuat tabel `clients` di database pengujian dengan kolom UUID `id` (`char(36)` primary key), `name`, `code` unik, status `is_active` (default `true`), serta kolom `timestamps`.
* **Baris `35–50` (`Schema::create('users', ...)`):**
  * **Baris `36–45`:** Membuat tabel `users` lengkap dengan kolom `id`, `name`, `email` unik, `email_verified_at`, `password`, `remember_token`, `type` (default `'employee'`), `client_id` (*nullable* UUID), `is_active`, dan `timestamps`.
  * **Baris `47–49` (`$table->foreign('client_id')...`):** Mendefinisikan relasi *foreign key* dari kolom `users.client_id` yang merujuk ke `clients.id` untuk menjaga integritas relasi antara akun pengguna dan perusahaan kliennya.

---

### Bagian 2: Test 1 — Login dengan Kredensial Valid (`Baris 53–78`)

* **Baris `54` (`public function test_client_can_login_with_valid_credentials(): void`):** Mendeklarasikan skenario pengujian jalur positif (*happy path*) untuk login klien.
* **Baris `56–60` (`Clients::create([...])`):** Membuat perusahaan klien `'Client Testing'` (`CL-TEST-001`) dengan status aktif (`'is_active' => true`).
* **Baris `62–69` (`User::create([...])`):** Membuat akun pengguna `'clienttest@example.com'` bertipe `'client'`, terhubung ke `$client->id`, dan berstatus aktif. Password `'Password123!'` otomatis di-hash melalui cast model `User`.
* **Baris `71–75` (`Livewire::test(Login::class)...`):** Menguji komponen halaman `Login` milik Filament dengan mengisi `data.email` dan `data.password` yang sesuai, memanggil aksi `authenticate`, lalu memastikan tidak ada pesan error validasi (`assertHasNoErrors()`).
* **Baris `77` (`$this->assertAuthenticatedAs($user, 'web');`):** Memastikan pengguna benar-benar tercatat masuk ke dalam sesi autentikasi pada guard `'web'`.

---

### Bagian 3: Test 2 — Login dengan Password Salah (`Baris 80–105`)

* **Baris `81` (`public function test_client_cannot_login_with_wrong_password(): void`):** Mendeklarasikan pengujian negatif saat password yang dimasukkan tidak cocok.
* **Baris `83–96`:** Membuat data perusahaan klien `'CL-TEST-002'` dan akun pengguna `'clienttest2@example.com'` dengan password asli `'Password123!'`.
* **Baris `98–102` (`Livewire::test(Login::class)...`):** Mengisi email yang benar namun dengan password salah (`'PasswordSalah123!'`), memanggil `authenticate`, dan memverifikasi bahwa sistem memunculkan error autentikasi (`assertHasErrors()`).
* **Baris `104` (`$this->assertGuest('web');`):** Memastikan tidak ada sesi login yang terbentuk pada guard `'web'`.

---

### Bagian 4: Test 3 — Login dengan Email Tidak Terdaftar (`Baris 107–117`)

* **Baris `108` (`public function test_client_cannot_login_with_unregistered_email(): void`):** Mendeklarasikan pengujian negatif saat email yang diinputkan tidak tersimpan di tabel `users`.
* **Baris `110–114` (`Livewire::test(Login::class)...`):** Mengirimkan `'tidakterdaftar@example.com'` ke aksi `authenticate` dan memverifikasi munculnya error validasi (`assertHasErrors()`).
* **Baris `116` (`$this->assertGuest('web');`):** Memastikan status pengguna tetap sebagai tamu (*unauthenticated*).

---

### Bagian 5: Test 4 — User Aktif, tetapi Perusahaan Client Tidak Aktif (`Baris 119–141`)

* **Baris `120` (`public function test_client_cannot_access_portal_when_client_is_inactive(): void`):** Mendeklarasikan pengujian batas otorisasi saat akun individu aktif tetapi status perusahaan kliennya dinonaktifkan.
* **Baris `122–126` (`Clients::create([...])`):** Membuat perusahaan klien `'CL-TEST-004'` dengan status nonaktif (`'is_active' => false`).
* **Baris `128–135` (`User::create([...])`):** Membuat akun user `'clienttest4@example.com'` bertipe `'client'` dengan status user `'is_active' => true` yang tertaut ke perusahaan nonaktif tersebut.
* **Baris `137–139` (`$this->actingAs($user, 'web')->get('/portal')->assertForbidden();`):** Menyimulasikan permintaan HTTP `GET` ke rute `/portal` menggunakan sesi user tersebut dan memverifikasi bahwa server menolak akses dengan status kode **`403 Forbidden`**.
