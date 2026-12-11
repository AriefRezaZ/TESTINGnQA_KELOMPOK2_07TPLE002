# Dokumentasi Base Test Class — White Box Testing (`WhiteboxTestCase.php`)

Dokumen ini berisi penjelasan fungsi utama, tabel pemetaan komponen, kode lengkap, serta penjelasan detail per baris untuk kelas dasar pengujian *White Box* (`tests/Feature/Support/WhiteboxTestCase.php`) pada aplikasi **SupportTicketingSystem**. Kelas abstrak ini berfungsi sebagai fondasi (*base class*) bagi file pengujian *white box* turunannya dengan menyiapkan skema database virtual SQLite `:memory:`, *fallback routes*, wadah komponen skema Filament v4, serta *helper* pembuatan data uji (*fixture*) secara terpusat.

---

## 1. Fungsi Utama `WhiteboxTestCase`

`WhiteboxTestCase` mengambil alih empat tugas persiapan teknis secara otomatis sebelum setiap metode pengujian dijalankan:

1. **Isolasi & Pembuatan Ulang Skema Database Virtual (`createWhiteboxSchema`):** Menghapus dan membangun ulang 15 tabel inti sistem tiket di memori pada setiap siklus `setUp()` tanpa bergantung pada file *migration* dan tanpa menyentuh database produksi.
2. **Pendaftaran Rute Cadangan (`registerFallbackRoutes`):** Mendaftarkan rute sementara (`filament.admin.resources.tickets.view`, `filament.portal.pages.dashboard-portal`, dan `filament.admin.pages.dashboard`) guna mencegah `RouteNotFoundException` ketika logika backend (seperti *observer* atau notifikasi) memanggil helper `route(...)`.
3. **Wadah Pengujian Form/Schema Filament Terisolasi (`WhiteboxSchemaLivewireComponent` & `makeSchema`):** Menyediakan komponen Livewire tiruan (*stub*) yang mengimplementasikan kontrak `HasSchemas` milik Filament v4 untuk menguji properti skema (seperti visibilitas, status *disabled*, atau validasi *field*) tanpa merender halaman penuh.
4. **Penyedia Data Uji Cepat / *Fixture Helpers* (`makeClient`, `makeUser`, `insertTicket`):** Menyederhanakan pembuatan record database untuk kebutuhan pengujian unit maupun integrasi internal.

---

## 2. Tabel Pemetaan Struktur Kode

| No | Komponen / Method | Rentang Baris | Tipe | Fungsi & Tanggung Jawab |
| :--- | :--- | :--- | :--- | :--- |
| 1 | `WhiteboxSchemaLivewireComponent` | `14–22` | Class (Stub) | Komponen Livewire tiruan dengan kontrak `HasSchemas` sebagai host objek `Filament\Schemas\Schema`. |
| 2 | `WhiteboxTestCase::setUp()` | `26–32` | Method | Menjalankan inisialisasi otomatis (`createWhiteboxSchema()` dan `registerFallbackRoutes()`) sebelum setiap test case. |
| 3 | `createWhiteboxSchema()` | `34–185` | Method | Melakukan `dropIfExists` 15 tabel secara berurutan lalu membangun ulang struktur tabel lengkap beserta kunci primer dan relasinya. |
| 4 | `registerFallbackRoutes()` | `187–203` | Method | Mendaftarkan 3 rute cadangan Filament jika rute aslinya belum termuat di dalam konteks pengujian. |
| 5 | `makeSchema()` | `205–208` | Helper | Membuat instance baru `Filament\Schemas\Schema` yang terikat dengan `WhiteboxSchemaLivewireComponent`. |
| 6 | `makeClient()` | `210–217` | Helper | Membuat record perusahaan klien (`App\Models\Clients`) dengan nilai default (`Test Client`, kode `TC001`). |
| 7 | `makeUser()` | `219–228` | Helper | Membuat record pengguna (`App\Models\User`) dengan email unik (`test-<uniqid>@example.test`) dan tipe default `'employee'`. |
| 8 | `insertTicket()` | `230–243` | Helper | Menyisipkan record tiket langsung ke tabel `tickets` menggunakan Query Builder beserta UUID dan format nomor tiket `ID26-xxxxxx`. |

---

## 3. Kode Lengkap (`tests/Feature/Support/WhiteboxTestCase.php`)

```php
<?php

namespace Tests\Feature\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
use Filament\Schemas\Schema as FilamentSchema;
use Livewire\Component as LivewireComponent;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Concerns\InteractsWithSchemas;

class WhiteboxSchemaLivewireComponent extends LivewireComponent implements HasSchemas
{
    use InteractsWithSchemas;

    public function render()
    {
        return '';
    }
}

abstract class WhiteboxTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->createWhiteboxSchema();
        $this->registerFallbackRoutes();
    }

    protected function createWhiteboxSchema(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('ticket_signatures');
        Schema::dropIfExists('ticket_attachments');
        Schema::dropIfExists('ticket_users');
        Schema::dropIfExists('p_i_c_categories');
        Schema::dropIfExists('hexa_role_user');
        Schema::dropIfExists('hexa_roles');
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('ticket_sequences');
        Schema::dropIfExists('statuses');
        Schema::dropIfExists('priorities');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('users');

        Schema::create('clients', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('contact_name')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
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
            $table->integer('level')->nullable();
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

        Schema::create('ticket_sequences', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('prefix')->default('ID');
            $table->string('year', 4);
            $table->unsignedBigInteger('last_sequence')->default(0);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
        });

        Schema::create('tickets', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('type')->default('support');
            $table->string('ticket_id')->nullable()->unique();
            $table->char('client_id', 36)->nullable();
            $table->unsignedBigInteger('submitter_id')->nullable();
            $table->char('department_id', 36)->nullable();
            $table->char('category_id', 36)->nullable();
            $table->char('priority_id', 36)->nullable();
            $table->char('status_id', 36)->nullable();
            $table->string('subject')->nullable();
            $table->text('full_subject')->nullable();
            $table->longText('description')->nullable();
            $table->dateTime('date_started')->nullable();
            $table->dateTime('date_registered')->nullable();
            $table->dateTime('target_closing_date')->nullable();
            $table->string('mandays')->nullable();
            $table->dateTime('closed_date')->nullable();
            $table->boolean('is_closed')->default(false);
            $table->dateTime('last_updated')->nullable();
            $table->string('position')->nullable();
            $table->unsignedTinyInteger('rate')->nullable();
            $table->text('rate_desc')->nullable();
            $table->timestamps();
        });

        Schema::create('ticket_signatures', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('ticket_id', 36);
            $table->unsignedBigInteger('user_id');
            $table->string('name');
            $table->string('type');
            $table->longText('signature')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ticket_attachments', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('ticket_id', 36);
            $table->string('filename')->nullable();
            $table->longText('path');
            $table->longText('url')->nullable();
            $table->timestamps();
        });

        Schema::create('p_i_c_categories', function (Blueprint $table) {
            $table->char('category_id', 36);
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
            $table->primary(['category_id', 'user_id']);
        });

        Schema::create('ticket_users', function (Blueprint $table) {
            $table->char('ticket_id', 36);
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
            $table->primary(['ticket_id', 'user_id']);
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

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    protected function registerFallbackRoutes(): void
    {
        if (! Route::has('filament.admin.resources.tickets.view')) {
            Route::get('/__whitebox/admin/tickets/{record}', fn () => response('ok'))
                ->name('filament.admin.resources.tickets.view');
        }

        if (! Route::has('filament.portal.pages.dashboard-portal')) {
            Route::get('/__whitebox/portal/dashboard', fn () => response('ok'))
                ->name('filament.portal.pages.dashboard-portal');
        }

        if (! Route::has('filament.admin.pages.dashboard')) {
            Route::get('/__whitebox/admin/dashboard', fn () => response('ok'))
                ->name('filament.admin.pages.dashboard');
        }
    }

    protected function makeSchema(): FilamentSchema
    {
        return FilamentSchema::make(new WhiteboxSchemaLivewireComponent());
    }

    protected function makeClient(array $attributes = []): \App\Models\Clients
    {
        return \App\Models\Clients::create(array_merge([
            'name' => 'Test Client',
            'code' => 'TC001',
            'is_active' => true,
        ], $attributes));
    }

    protected function makeUser(array $attributes = []): \App\Models\User
    {
        return \App\Models\User::create(array_merge([
            'name' => 'Test User',
            'email' => 'test-' . uniqid() . '@example.test',
            'password' => 'password',
            'type' => 'employee',
            'is_active' => true,
        ], $attributes));
    }

    protected function insertTicket(array $attributes = []): string
    {
        $id = (string) \Illuminate\Support\Str::uuid();

        \Illuminate\Support\Facades\DB::table('tickets')->insert(array_merge([
            'id' => $id,
            'type' => 'support',
            'ticket_id' => 'ID26-' . substr(str_replace('-', '', $id), 0, 6),
            'subject' => 'Fixture ticket',
            'is_closed' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ], $attributes));

        return $id;
    }
}
```
