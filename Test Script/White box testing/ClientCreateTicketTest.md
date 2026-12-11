# Dokumentasi Feature & White Box Testing — Client Create Ticket (`ClientCreateTicketTest.php`)

Dokumen ini berisi panduan perintah pengujian, tabel pemetaan skenario, kode lengkap, serta penjelasan detail per baris untuk pengujian otomatis pembuatan tiket pada panel **Portal Client** (`tests/Feature/ClientCreateTicketTest.php`) di aplikasi **SupportTicketingSystem**.

---

## 1. Perintah Pengujian (Terminal)

Jalankan perintah berikut melalui terminal (Command Prompt / Laragon Terminal) pada direktori root proyek Laravel:

* **Menjalankan seluruh pengujian pada `ClientCreateTicketTest.php`:**
  ```bash
  php artisan test tests/Feature/ClientCreateTicketTest.php --testdox
  ```

* **Menjalankan test case spesifik (`test_client_can_submit_ticket_with_valid_description`):**
  ```bash
  php artisan test tests/Feature/ClientCreateTicketTest.php --filter=test_client_can_submit_ticket_with_valid_description --testdox
  ```

---

## 2. Tabel Pemetaan Test Case

| No | Fitur | Nama Method Pengujian | Baris Kode | Skenario & Ekspektasi Hasil Pengujian |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Buat Tiket (Portal Client) | `test_client_can_submit_ticket_with_valid_description` | `170–241` | Pengguna dengan role `client` mengisi form `CreateTicket` (`category_id`, `priority_id`, `subject`, dan `description` berformat JSON RichEditor), menekan aksi `create` tanpa error validasi, dan data tiket tersimpan di tabel `tickets`. |

---

## 3. Kode Lengkap (`tests/Feature/ClientCreateTicketTest.php`)

```php
<?php

namespace Tests\Feature;

use App\Models\Clients;
use App\Models\User;
use App\Filament\Portal\Resources\Tickets\Pages\CreateTicket;
use Filament\Facades\Filament;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class ClientCreateTicketTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(
            Filament::getPanel('portal')
        );

        Schema::create('clients', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('name');
            $table->string('code')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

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
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('priorities', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('name');
            $table->integer('level');
            $table->boolean('default')->nullable();
            $table->timestamps();
        });

        Schema::create('statuses', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('name');
            $table->string('color')->nullable();
            $table->boolean('default')->nullable();
            $table->boolean('is_closed')->nullable();
            $table->integer('order')->nullable();
            $table->timestamps();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('name');
            $table->string('code')->unique();
            $table->boolean('default')->nullable();
            $table->timestamps();
        });

        Schema::create('tickets', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('type')->default('support');
            $table->string('ticket_id')->unique();
            $table->char('client_id', 36)->nullable();
            $table->unsignedBigInteger('submitter_id')->nullable();
            $table->char('department_id', 36)->nullable();
            $table->char('category_id', 36)->nullable();
            $table->char('priority_id', 36)->nullable();
            $table->char('status_id', 36)->nullable();
            $table->string('subject');
            $table->text('full_subject')->nullable();
            $table->longText('description')->nullable();
            $table->dateTime('date_started')->nullable();
            $table->dateTime('date_registered')->nullable();
            $table->dateTime('target_closing_date')->nullable();
            $table->string('mandays')->nullable();
            $table->dateTime('closed_date')->nullable();
            $table->boolean('is_closed')->default(false);
            $table->unsignedTinyInteger('rate')->nullable();
            $table->text('rate_desc')->nullable();
            $table->dateTime('last_updated')->nullable();
            $table->string('position')->nullable();
            $table->timestamps();
        });

        Schema::create('ticket_signatures', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('ticket_id', 36);
            $table->unsignedBigInteger('user_id');
            $table->string('name');
            $table->enum('type', [
                'design_approval',
                'delivery_approval'
            ]);
            $table->longText('signature')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ticket_attachments', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('ticket_id', 36);
            $table->string('filename');
            $table->longText('path');
            $table->longText('url')->nullable();
            $table->timestamps();
        });

        Schema::create('ticket_sequences', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('prefix')->default('ID');
            $table->string('year', 4);
            $table->unsignedBigInteger('last_sequence')->default(0);
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamps();
        });

        Schema::create('p_i_c_categories', function (Blueprint $table) {
            $table->char('category_id', 36);
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
            $table->primary(['category_id', 'user_id']);
        });

        Schema::create('hexa_roles', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->string('name');
            $table->unsignedBigInteger('team_id')->nullable();
            $table->string('created_by_name')->nullable();
            $table->longText('access')->nullable();
            $table->longText('gates')->nullable();
            $table->longText('checkall')->nullable();
            $table->string('guard')->default('web');
            $table->timestamps();
        });

        Schema::create('hexa_role_user', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id');
            $table->unsignedBigInteger('user_id');
        });

        Schema::create('ticket_users', function (Blueprint $table) {
            $table->char('ticket_id', 36);
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
            $table->primary(['ticket_id', 'user_id']);
        });
    }

    public function test_client_can_submit_ticket_with_valid_description(): void
    {
        $client = Clients::create([
            'id' => '11111111-1111-4111-8111-111111111111',
            'name' => 'Test Client',
            'code' => 'TC001',
            'is_active' => true,
        ]);

        $user = User::create([
            'name' => 'Test User',
            'email' => 'client@test.com',
            'password' => Hash::make('password'),
            'type' => 'client',
            'client_id' => $client->id,
            'is_active' => true,
        ]);

        $categoryId = '22222222-2222-4222-8222-222222222222';
        $priorityId = '33333333-3333-4333-8333-333333333333';
        $statusId = '44444444-4444-4444-8444-444444444444';
        $departmentId = '55555555-5555-4555-8555-555555555555';

        \DB::table('categories')->insert([
            'id' => $categoryId,
            'name' => 'Hardware',
        ]);

        \DB::table('priorities')->insert([
            'id' => $priorityId,
            'name' => 'High',
            'level' => 1,
            'default' => true,
        ]);

        \DB::table('statuses')->insert([
            'id' => $statusId,
            'name' => 'Open',
            'default' => true,
            'is_closed' => false,
        ]);

        \DB::table('departments')->insert([
            'id' => $departmentId,
            'name' => 'IT Support',
            'code' => 'IT',
            'default' => true,
        ]);

        $this->actingAs($user);

        Livewire::test(CreateTicket::class)
            ->fillForm([
                'category_id' => $categoryId,
                'priority_id' => $priorityId,
                'subject' => 'Computer cannot connect to internet',
                'description' => [
                    ['type' => 'paragraph', 'content' => [
                        ['type' => 'text', 'text' => 'My computer cannot connect to the internet.'],
                    ]],
                ],
            ])
            ->assertHasNoFormErrors()
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('tickets', [
            'client_id' => $client->id,
            'subject' => 'Computer cannot connect to internet',
           
        ]);
    }
}
```

---

## 4. Penjelasan Detail Per Baris Kode

### Bagian Awal: Namespace, Import Dependency & Deklarasi Kelas (`Baris 1–16`)

* **Baris `1–3` (`<?php` & `namespace Tests\Feature;`):** Mendeklarasikan file PHP dan menempatkan kelas pengujian ke dalam namespace `Tests\Feature`.
* **Baris `5–13` (`use ...`):** Mengimpor model `Clients` dan `User`, halaman pembuatan tiket Portal (`App\Filament\Portal\Resources\Tickets\Pages\CreateTicket`), fasad `Filament`, `Blueprint` dan `Schema` untuk membangun struktur tabel, `Hash` untuk enkripsi password, `Livewire` untuk pengujian komponen interaktif, serta kelas induk `Tests\TestCase`.
* **Baris `15` (`class ClientCreateTicketTest extends TestCase`):** Mendefinisikan kelas pengujian fitur untuk skenario pembuatan tiket oleh klien.

---

### Bagian 1: Inisialisasi Panel Portal & Skema Database `setUp()` (`Baris 17–168`)

Method `setUp()` dijalankan otomatis sebelum metode pengujian dieksekusi:

* **Baris `19` (`parent::setUp();`):** Menjalankan inisialisasi lingkungan pengujian bawaan Laravel.
* **Baris `21–23` (`Filament::setCurrentPanel(Filament::getPanel('portal'));`):** Menetapkan panel `'portal'` sebagai panel Filament yang aktif agar konfigurasi resource, form, dan rute mengarah ke Portal Client (bukan panel `/admin`).
* **Baris `25–31` (`clients`):** Membuat tabel data perusahaan klien dengan primary key UUID `char('id', 36)`, nama perusahaan, kode unik (`code`), dan status aktif (`is_active`).
* **Baris `33–44` (`users`):** Membuat tabel akun pengguna dengan kolom `email` unik, `password`, `type` (default `'employee'`), `client_id` (*nullable* UUID), dan status `is_active`.
* **Baris `46–76` (`categories`, `priorities`, `statuses`, `departments`):** Membuat empat tabel data master yang menjadi pilihan dropdown dan nilai default saat tiket baru dibuat (`level` prioritas, `default` status/departemen, dan `is_closed`).
* **Baris `78–102` (`tickets`):** Membuat tabel utama penyimpanan tiket beserta kolom relasi (`client_id`, `submitter_id`, `department_id`, `category_id`, `priority_id`, `status_id`), detail masalah (`subject`, `full_subject`, `description`), penjadwalan SLA (`date_started`, `date_registered`, `target_closing_date`, `mandays`), status penyelesaian (`closed_date`, `is_closed`), dan penilaian pelanggan (`rate`, `rate_desc`).
* **Baris `104–125` (`ticket_signatures` & `ticket_attachments`):** Membuat tabel tanda tangan persetujuan (`design_approval`, `delivery_approval`) dan lampiran file tiket agar relasi pada model `Ticket` berjalan tanpa error.
* **Baris `127–135` (`ticket_sequences`):** Membuat tabel pencatat nomor urut otomatis tiket per tahun (`prefix`, `year`, `last_sequence`, `start_date`, `end_date`).
* **Baris `137–167` (`p_i_c_categories`, `hexa_roles`, `hexa_role_user`, `ticket_users`):** Membuat tabel pivot penugasan PIC kategori dan PIC tiket dengan *composite primary key*, serta tabel peran `filament-hexa-lite` yang dibutuhkan saat event pembuatan tiket memicu pencarian PIC.

---

### Bagian 2: Skenario Pengujian Pembuatan Tiket Client (`Baris 170–241`)

* **Baris `170` (`public function test_client_can_submit_ticket_with_valid_description(): void`):** Mendefinisikan metode pengujian utama untuk pengiriman tiket oleh klien.
* **Baris `172–177` (`Clients::create(...)`):** Membuat data perusahaan klien `'Test Client'` dengan UUID `'11111111-1111-4111-8111-111111111111'`, kode `'TC001'`, dan status aktif.
* **Baris `179–186` (`User::create(...)`):** Membuat akun pengguna klien (`'client@test.com'`) dengan `type => 'client'` yang terhubung ke `$client->id`.
* **Baris `188–217` (Pengisian Data Master via Query Builder):**
  * Menyiapkan empat UUID statis untuk kategori, prioritas, status, dan departemen (`2222...` hingga `5555...`).
  * Menyisipkan data master ke tabel `categories` (`Hardware`), `priorities` (`High`, `default => true`), `statuses` (`Open`, `default => true`, `is_closed => false`), dan `departments` (`IT Support`, `default => true`) agar hook otomatis pada model `Ticket` menemukan nilai default yang valid saat tiket dibuat.
* **Baris `219` (`$this->actingAs($user);`):** Mengautentikasi sesi pengujian sebagai akun klien yang baru dibuat. * **Baris `221–234` (`Livewire::test(CreateTicket::class)...`):** * **Baris `222–231` (`fillForm([...])`):** Mengisi field form `category_id`, `priority_id`, `subject`, serta `description` dalam struktur array dokumen *TipTap/ProseMirror* (`paragraph` dan `text`) sesuai format input komponen `RichEditor` Filament. * **Baris `232` (`assertHasNoFormErrors()`):** Memastikan tidak ada error validasi setelah pengisian data form. * **Baris `233–234` (`call('create')->assertHasNoFormErrors()`):** Memicu aksi penyimpanan tiket (`create`) pada halaman `CreateTicket` dan memastikan proses penyimpanan selesai tanpa error validasi. * **Baris `236–240` (`$this->assertDatabaseHas('tickets', [...])`):** Memverifikasi langsung ke database bahwa baris data tiket dengan `client_id` dan `subject` (`'Computer cannot connect to internet'`) telah berhasil tersimpan.
