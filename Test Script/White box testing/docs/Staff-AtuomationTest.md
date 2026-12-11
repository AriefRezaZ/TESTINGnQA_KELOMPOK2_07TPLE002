# Dokumentasi Automation White Box Testing — Role Staff (`StaffAutomationTest.php`)

Dokumen ini berisi panduan perintah pengujian, tabel pemetaan skenario, kode lengkap, serta penjelasan detail per baris untuk file pengujian otomatis berbasis struktur kode (*White Box Testing*) pada **Role Staff** (`tests/Feature/Staff/StaffAutomationTest.php`) di aplikasi **SupportTicketingSystem**. Pengujian ini menerapkan pendekatan **Keyword-Driven Testing** berstandar **ISO/IEC/IEEE 29119-5:2024** dengan database virtual SQLite `:memory:` serta melakukan *boot* langsung pada plugin otorisasi asli aplikasi (`filament-hexa-lite`) sehingga pembatasan hak akses PIC dan pembaruan status diuji sesuai logika produksi.

---

## 1. Perintah Pengujian (Terminal)

Jalankan perintah berikut melalui terminal (Command Prompt / Laragon Terminal) pada direktori root proyek Laravel:

* **Menjalankan seluruh test case Role Staff (18 Test Case):**
  ```bash
  php artisan test tests/Feature/Staff/StaffAutomationTest.php --testdox
  ```

* **Menjalankan test case spesifik (contoh: `ATC-ST-LOGIN-01`):**
  ```bash
  php artisan test tests/Feature/Staff/StaffAutomationTest.php --filter=ATC_ST_LOGIN_01 --testdox
  ```

* **Menjalankan berdasarkan kelompok fitur:**
  * **Pengujian Login & Middleware IsActive (`ATC-ST-LOGIN-01` s.d. `04`):**
    ```bash
    php artisan test tests/Feature/Staff/StaffAutomationTest.php --filter=ATC_ST_LOGIN --testdox
    ```
  * **Pengujian Ticket Board (`ATC-ST-BOARD-01` s.d. `02`):**
    ```bash
    php artisan test tests/Feature/Staff/StaffAutomationTest.php --filter=ATC_ST_BOARD --testdox
    ```
  * **Pengujian Permohonan Ticket & Notifikasi PIC Kategori (`ATC-ST-REQUEST-01` s.d. `02`):**
    ```bash
    php artisan test tests/Feature/Staff/StaffAutomationTest.php --filter=ATC_ST_REQUEST --testdox
    ```
  * **Pengujian Pilih & Lihat Detail Ticket (`ATC-ST-SELECT-01` s.d. `02`):**
    ```bash
    php artisan test tests/Feature/Staff/StaffAutomationTest.php --filter=ATC_ST_SELECT --testdox
    ```
  * **Pengujian Update Status Ticket (`ATC-ST-UPDATE-01` s.d. `05`):**
    ```bash
    php artisan test tests/Feature/Staff/StaffAutomationTest.php --filter=ATC_ST_UPDATE --testdox
    ```
  * **Pengujian Tampilan Status Terkini (`ATC-ST-STATUS-01`):**
    ```bash
    php artisan test tests/Feature/Staff/StaffAutomationTest.php --filter=ATC_ST_STATUS --testdox
    ```
  * **Pengujian Rating & Feedback Client (`ATC-ST-RATING-01`):**
    ```bash
    php artisan test tests/Feature/Staff/StaffAutomationTest.php --filter=ATC_ST_RATING --testdox
    ```
  * **Pengujian Logout (`ATC-ST-LOGOUT-01`):**
    ```bash
    php artisan test tests/Feature/Staff/StaffAutomationTest.php --filter=ATC_ST_LOGOUT --testdox
    ```

---

## 2. Tabel Pemetaan Test Case Role Staff

| No | Test Case ID | Fitur | Nama Method Pengujian | Baris Kode | Ekspektasi Hasil Pengujian |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | `ATC-ST-LOGIN-01` | Login | `test_ATC_ST_LOGIN_01_staff_can_login_with_valid_credentials` | `507–520` | Staff berhasil login ke panel `/admin`, terautentikasi, dan lolos pipeline middleware `IsAdmin` + `IsActive`. |
| 2 | `ATC-ST-LOGIN-02` | Login | `test_ATC_ST_LOGIN_02_login_fails_when_password_is_incorrect` | `522–533` | Login ditolak dengan error validasi pada field `email`, tidak redirect, dan sesi tetap `Guest`. |
| 3 | `ATC-ST-LOGIN-03` | Login | `test_ATC_ST_LOGIN_03_login_fails_when_email_is_unregistered` | `535–545` | Login gagal untuk email yang tidak terdaftar dengan error pada field `email` dan status tetap `Guest`. |
| 4 | `ATC-ST-LOGIN-04` | Login / Middleware | `test_ATC_ST_LOGIN_04_is_active_middleware_blocks_inactive_staff_user` | `547–559` | Akun Staff nonaktif (`is_active = false`) otomatis di-logout oleh middleware `IsActive`, diarahkan redirect, dan muncul notifikasi `Access Denied`. |
| 5 | `ATC-ST-BOARD-01` | Ticket Board | `test_ATC_ST_BOARD_01_staff_can_view_assigned_support_tickets_on_ticket_board` | `561–588` | Staff dapat mengakses `TicketBoard` dan melihat tiket bertipe `support` di mana Staff tersebut terdaftar sebagai PIC. |
| 6 | `ATC-ST-BOARD-02` | Ticket Board | `test_ATC_ST_BOARD_02_staff_cannot_see_unassigned_or_non_support_tickets_on_ticket_board` | `590–631` | Staff tidak dapat melihat tiket milik Staff lain maupun tiket bertipe non-support (`implementation`) pada `TicketBoard`. |
| 7 | `ATC-ST-REQUEST-01` | Permohonan Ticket | `test_ATC_ST_REQUEST_01_staff_receives_notification_and_sees_ticket_when_assigned_as_category_pic` | `633–670` | Ketika Client membuat tiket baru pada kategori yang dipegang Staff, Staff otomatis terpasang di `ticket_users`, menerima notifikasi database, dan melihat tiket di `ListTickets`. |
| 8 | `ATC-ST-REQUEST-02` | Permohonan Ticket | `test_ATC_ST_REQUEST_02_staff_does_not_receive_notification_or_see_ticket_when_not_category_pic` | `672–709` | Ketika Client membuat tiket pada kategori milik PIC lain, Staff tidak masuk ke `ticket_users`, tidak menerima notifikasi, dan tiket tidak muncul di `ListTickets`. |
| 9 | `ATC-ST-SELECT-01` | Pilih Ticket | `test_ATC_ST_SELECT_01_staff_can_view_assigned_ticket_detail` | `711–737` | Staff dapat membuka halaman detail (`ViewTicket`) untuk tiket yang ditugaskan kepadanya dengan state `subject` yang sesuai. |
| 10 | `ATC-ST-SELECT-02` | Pilih Ticket | `test_ATC_ST_SELECT_02_staff_gets_404_when_opening_unassigned_ticket_detail` | `739–773` | Staff mendapatkan respons HTTP `404 Not Found` saat mencoba mengakses URL detail tiket yang bukan menjadi tanggung jawabnya. |
| 11 | `ATC-ST-UPDATE-01` | Update Status | `test_ATC_ST_UPDATE_01_staff_can_open_update_status_action_on_ticket_board` | `775–805` | Staff yang memiliki gate `ticketboard.edit` dapat membuka modal aksi `update_status` pada `TicketBoard` dengan nilai awal `status_id` tiket terisi otomatis. |
| 12 | `ATC-ST-UPDATE-02` | Update Status | `test_ATC_ST_UPDATE_02_staff_can_update_ticket_status_to_non_closed_and_notifies_client` | `807–844` | Staff dapat mengubah status tiket menjadi status aktif (mis. `Ongoing`), muncul notifikasi `Status Updated`, `is_closed` tetap `false`, dan `TicketStatusUpdatedNotification` dikirim ke Client. |
| 13 | `ATC-ST-UPDATE-03` | Update Status | `test_ATC_ST_UPDATE_03_staff_can_update_ticket_status_to_closed_and_sets_closed_date` | `846–883` | Staff dapat mengubah status tiket menjadi selesai (`Done`), `is_closed` otomatis berubah menjadi `true`, `closed_date` terisi, dan notifikasi dikirim ke Client. |
| 14 | `ATC-ST-UPDATE-04` | Update Status | `test_ATC_ST_UPDATE_04_staff_updates_status_for_employee_submitted_ticket_without_client_notification` | `885–921` | Jika tiket diajukan oleh pengguna internal (`employee`), pembaruan status oleh Staff berhasil disimpan tanpa mengirimkan notifikasi status ke akun Client. |
| 15 | `ATC-ST-UPDATE-05` | Validasi Update Status | `test_ATC_ST_UPDATE_05_status_update_fails_when_status_field_is_empty` | `923–955` | Pembaruan status ditolak dengan error validasi `['status_id' => 'required']` saat field status dikosongkan (`null`), status awal tetap bertahan, dan tidak ada notifikasi terkirim. |
| 16 | `ATC-ST-STATUS-01` | Status Ticket | `test_ATC_ST_STATUS_01_staff_can_view_updated_ticket_status_on_board_and_list` | `957–988` | Setelah status tiket diperbarui menjadi `Ongoing`, perubahan status tersebut tampil konsisten pada `TicketBoard` dan `ListTickets`. |
| 17 | `ATC-ST-RATING-01` | Rating & Feedback | `test_ATC_ST_RATING_01_staff_can_view_client_rating_and_feedback` | `990–1028` | Staff dapat melihat nilai `rate` dan ulasan `rate_desc` dari Client pada `ViewTicket` (dengan field `rate_desc` terkunci `disabled` agar read-only) maupun di `ListTickets`. |
| 18 | `ATC-ST-LOGOUT-01` | Logout | `test_ATC_ST_LOGOUT_01_staff_can_logout_from_admin_panel_and_session_is_cleared` | `1030–1046` | Staff berhasil keluar dari panel `/admin`, sesi dihapus (`Guest`), diarahkan ke halaman login, dan akses ulang ke `/admin` di-redirect ke login. |

---

## 3. Kode Lengkap (`tests/Feature/Staff/StaffAutomationTest.php`)

```php
<?php

namespace Tests\Feature\Staff;

use App\Filament\Pages\TicketBoard;
use App\Filament\Resources\Tickets\Pages\ListTickets;
use App\Filament\Resources\Tickets\Pages\ViewTicket;
use App\Http\Middleware\IsActive;
use App\Http\Middleware\IsAdmin;
use App\Models\Category;
use App\Models\Clients;
use App\Models\Departments;
use App\Models\Priority;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketStatusUpdatedNotification;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Filament\Forms\Components\Field;
use Filament\Notifications\Notification;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification as LaravelNotification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class StaffAutomationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $panel = Filament::getPanel('admin');
        Filament::setCurrentPanel($panel);
        $this->prepareInMemorySchema();

        // Gate Hexa Lite hanya didaftarkan saat plugin boot (tidak berjalan di Livewire::test)
        $panel->getPlugin('filament-hexa-lite')->boot($panel);
    }

    /**
- =========================================================================
- BAGIAN A: INISIALISASI SKEMA DATABASE SEMENTARA & GATE HEXA LITE
- =========================================================================
     */
    private function prepareInMemorySchema(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'type')) {
                $table->string('type')->default('employee');
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
            if (!Schema::hasColumn('users', 'client_id')) {
                $table->string('client_id')->nullable();
            }
        });

        if (!Schema::hasTable('clients')) {
            Schema::create('clients', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('name');
                $table->string('code');
                $table->string('contact_name')->nullable();
                $table->string('contact_email')->nullable();
                $table->string('contact_phone')->nullable();
                $table->text('address')->nullable();
                $table->text('notes')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('departments')) {
            Schema::create('departments', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('name');
                $table->string('code')->nullable();
                $table->boolean('default')->default(false);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('name');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('p_i_c_categories')) {
            Schema::create('p_i_c_categories', function (Blueprint $table) {
                $table->id();
                $table->string('category_id');
                $table->unsignedBigInteger('user_id');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('priorities')) {
            Schema::create('priorities', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('name');
                $table->integer('level')->default(1);
                $table->boolean('default')->default(false);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('statuses')) {
            Schema::create('statuses', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('name');
                $table->string('color')->nullable();
                $table->boolean('default')->default(false);
                $table->integer('order')->default(1);
                $table->boolean('is_closed')->default(false);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('ticket_sequences')) {
            Schema::create('ticket_sequences', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('prefix');
                $table->string('year');
                $table->integer('last_sequence')->default(0);
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('tickets')) {
            Schema::create('tickets', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('ticket_id')->nullable();
                $table->string('client_id')->nullable();
                $table->string('department_id')->nullable();
                $table->string('category_id')->nullable();
                $table->string('priority_id')->nullable();
                $table->string('status_id')->nullable();
                $table->unsignedBigInteger('submitter_id')->nullable();
                $table->unsignedBigInteger('pic_id')->nullable();
                $table->string('subject');
                $table->string('full_subject')->nullable();
                $table->text('description')->nullable();
                $table->dateTime('date_registered')->nullable();
                $table->dateTime('date_started')->nullable();
                $table->dateTime('target_closing_date')->nullable();
                $table->string('mandays')->nullable();
                $table->dateTime('closed_date')->nullable();
                $table->boolean('is_closed')->default(false);
                $table->dateTime('last_updated')->nullable();
                $table->string('type')->default('support');
                $table->integer('rate')->nullable();
                $table->text('rate_desc')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('ticket_signatures')) {
            Schema::create('ticket_signatures', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('ticket_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('type')->nullable();
                $table->string('name')->nullable();
                $table->text('signature')->nullable();
                $table->dateTime('signed_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('ticket_attachments')) {
            Schema::create('ticket_attachments', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('ticket_id')->nullable();
                $table->string('filename')->nullable();
                $table->string('path')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('ticket_users')) {
            Schema::create('ticket_users', function (Blueprint $table) {
                $table->id();
                $table->string('ticket_id');
                $table->unsignedBigInteger('user_id');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('type');
                $table->morphs('notifiable');
                $table->text('data');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }

        $commentsTable = config('commentions.tables.comments', 'comments');
        if (!Schema::hasTable($commentsTable)) {
            Schema::create($commentsTable, function (Blueprint $table) {
                $table->id();
                $table->morphs('author');
                $table->morphs('commentable');
                $table->text('body');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('hexa_roles')) {
            Schema::create('hexa_roles', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->nullable();
                $table->string('name');
                $table->string('guard')->default('web');
                $table->json('access')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('hexa_role_user')) {
            Schema::create('hexa_role_user', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('role_id');
                $table->unsignedBigInteger('user_id');
            });
        }
    }

    /**
- =========================================================================
- BAGIAN B: KEYWORD LIBRARY (ISO/IEC/IEEE 29119-5:2024)
- Seluruh aksi teknis dibungkus menjadi kata kunci (kw...) yang reusable.
- =========================================================================
     */

    // Keyword Data Setup
    private function kwCreateStaffUser(
        array $gates = ['ticket.index', 'ticketboard.index', 'ticketboard.edit'],
        string $email = 'staff@example.com',
        string $password = 'password123',
        bool $isActive = true
    ): User {
        $staff = User::factory()->create([
            'name' => 'Staff Support',
            'email' => $email,
            'password' => Hash::make($password),
            'type' => 'employee',
            'is_active' => $isActive,
        ]);

        if (!empty($gates)) {
            $roleData = [
                'name' => 'Staff Role ' . uniqid(),
                'access' => json_encode($this->kwGroupGatesByResource($gates)),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('hexa_roles', 'uuid')) {
                $roleData['uuid'] = (string) Str::uuid();
            }

            if (Schema::hasColumn('hexa_roles', 'guard')) {
                $roleData['guard'] = 'web';
            }

            $roleId = DB::table('hexa_roles')->insertGetId($roleData);

            DB::table('hexa_role_user')->insert([
                'role_id' => $roleId,
                'user_id' => $staff->id,
            ]);
        }

        return $staff;
    }

    private function kwGroupGatesByResource(array $gates): array
    {
        $grouped = [];
        foreach ($gates as $gate) {
            $grouped[Str::before($gate, '.')][] = $gate;
        }

        return $grouped;
    }

    private function kwFindFormField($component, string $name): ?Field
    {
        foreach ($component->instance()->form->getFlatFields(withHidden: true) as $field) {
            if ($field->getName() === $name) {
                return $field;
            }
        }

        return null;
    }

    private function kwAssertFormFieldDisabled($component, string $name): void
    {
        $field = $this->kwFindFormField($component, $name);
        $this->assertInstanceOf(Field::class, $field, "Field [{$name}] tidak ditemukan pada form.");
        $this->assertTrue($field->isDisabled(), "Field [{$name}] seharusnya disabled.");
    }

    private function kwCreateClientWithUser(string $code = 'PT-ABC', string $email = 'client@example.com'): array
    {
        $client = Clients::create([
            'name' => 'PT Mitra Continuum',
            'code' => $code,
            'is_active' => true,
        ]);

        $clientUser = User::factory()->create([
            'name' => 'Client User',
            'email' => $email,
            'password' => Hash::make('password123'),
            'type' => 'client',
            'client_id' => $client->id,
            'is_active' => true,
        ]);

        return compact('client', 'clientUser');
    }

    private function kwSeedMasterTicketData(): array
    {
        $department = Departments::create([
            'name' => 'IT Support',
            'code' => 'ITS',
            'default' => true,
        ]);

        $statusOpen = Status::create([
            'name' => 'Open',
            'color' => 'info',
            'default' => true,
            'order' => 1,
            'is_closed' => false,
        ]);

        $statusOngoing = Status::create([
            'name' => 'Ongoing',
            'color' => 'warning',
            'default' => false,
            'order' => 2,
            'is_closed' => false,
        ]);

        $statusClosed = Status::create([
            'name' => 'Done',
            'color' => 'success',
            'default' => false,
            'order' => 3,
            'is_closed' => true,
        ]);

        $priority = Priority::create([
            'name' => 'High',
            'level' => 1,
            'default' => true,
        ]);

        $category = Category::create([
            'name' => 'Network & VPN',
        ]);

        return compact('department', 'statusOpen', 'statusOngoing', 'statusClosed', 'priority', 'category');
    }

    private function kwCreateTicketRecord(array $attributes, array $picIds = []): Ticket
    {
        $wasGuest = !Auth::check();

        if ($wasGuest && !empty($attributes['submitter_id'])) {
            Auth::loginUsingId($attributes['submitter_id']);
        }

        try {
            $ticket = Ticket::create($attributes);
        } finally {
            if ($wasGuest && Auth::check()) {
                Auth::logout();
            }
        }

        if (!empty($picIds)) {
            $ticket->pics()->sync($picIds);
        }

        return $ticket;
    }

    // Keyword Action (Autentikasi & Middleware Admin)
    private function kwAttemptAdminLogin(string $email, string $password)
    {
        return Livewire::test(Login::class)
            ->fillForm([
                'email' => $email,
                'password' => $password,
            ])
            ->call('authenticate');
    }

    private function kwProcessAdminMiddlewarePipeline(User $user, string $url = '/admin')
    {
        $this->actingAs($user);

        $isAdmin = new IsAdmin();
        $isActive = new IsActive();

        $request = Request::create($url, 'GET');
        $request->setLaravelSession(app('session.store'));

        return $isAdmin->handle(
            $request,
            fn(Request $req) => $isActive->handle($req, fn() => response('OK'))
        );
    }

    private function kwProcessIsActiveMiddleware(User $user, string $url = '/admin')
    {
        $this->actingAs($user);

        $middleware = new IsActive();
        $request = Request::create($url, 'GET');
        $request->setLaravelSession(app('session.store'));

        return $middleware->handle($request, fn() => response('OK'));
    }

    private function kwAttemptAdminLogout()
    {
        $previousEnv = config('app.env');
        config(['app.env' => 'local']);

        try {
            return $this->withoutMiddleware([
                VerifyCsrfToken::class,
                ValidateCsrfToken::class,
            ])->post(route('filament.admin.auth.logout'));
        } finally {
            config(['app.env' => $previousEnv]);
        }
    }

    // Keyword Action (Ticket Board & Ticket Resource)
    private function kwOpenTicketBoard()
    {
        return Livewire::test(TicketBoard::class);
    }

    private function kwOpenUpdateStatusActionOnBoard(Ticket $ticket)
    {
        return Livewire::test(TicketBoard::class)
            ->mountAction('update_status', arguments: ['recordKey' => $ticket->id]);
    }

    private function kwSubmitUpdateStatusOnBoard(Ticket $ticket, ?string $statusId)
    {
        return Livewire::test(TicketBoard::class)
            ->callAction('update_status', data: [
                'status_id' => $statusId,
            ], arguments: [
                'recordKey' => $ticket->id,
            ]);
    }

    private function kwOpenAdminTicketList()
    {
        return Livewire::test(ListTickets::class);
    }

    private function kwOpenAdminViewTicket(Ticket $ticket)
    {
        return Livewire::test(ViewTicket::class, [
            'record' => $ticket->getRouteKey(),
        ]);
    }

    /**
- =========================================================================
- BAGIAN C: TEST CASES ROLE STAFF (100% KEYWORD-DRIVEN EXECUTION)
- =========================================================================
     */

    public function test_ATC_ST_LOGIN_01_staff_can_login_with_valid_credentials(): void
    {
        // Given
        $staff = $this->kwCreateStaffUser(['ticket.index'], 'staff@example.com', 'password123', true);

        // When
        $component = $this->kwAttemptAdminLogin('staff@example.com', 'password123');
        $middlewareResponse = $this->kwProcessAdminMiddlewarePipeline($staff);

        // Then
        $component->assertHasNoFormErrors()->assertRedirect('/admin');
        $this->assertAuthenticatedAs($staff);
        $this->assertEquals('OK', $middlewareResponse->getContent());
    }

    public function test_ATC_ST_LOGIN_02_login_fails_when_password_is_incorrect(): void
    {
        // Given
        $this->kwCreateStaffUser(['ticket.index'], 'staff@example.com', 'password123', true);

        // When
        $component = $this->kwAttemptAdminLogin('staff@example.com', 'wrong-password');

        // Then
        $component->assertHasFormErrors(['email'])->assertNoRedirect();
        $this->assertGuest();
    }

    public function test_ATC_ST_LOGIN_03_login_fails_when_email_is_unregistered(): void
    {
        // Given: Email tidak terdaftar pada tabel users

        // When
        $component = $this->kwAttemptAdminLogin('unregistered.staff@example.com', 'anypassword');

        // Then
        $component->assertHasFormErrors(['email'])->assertNoRedirect();
        $this->assertGuest();
    }

    public function test_ATC_ST_LOGIN_04_is_active_middleware_blocks_inactive_staff_user(): void
    {
        // Given
        $inactiveStaff = $this->kwCreateStaffUser(['ticket.index'], 'inactive.staff@example.com', 'password123', false);

        // When
        $response = $this->kwProcessIsActiveMiddleware($inactiveStaff);

        // Then
        $this->assertGuest();
        $this->assertTrue($response->isRedirect());
        Notification::assertNotified('Access Denied');
    }

    public function test_ATC_ST_BOARD_01_staff_can_view_assigned_support_tickets_on_ticket_board(): void
    {
        // Given
        $staff = $this->kwCreateStaffUser(['ticket.index', 'ticketboard.index']);
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $assignedTicket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Kendala Server Aplikasi Utama',
            'description' => 'Server tidak merespons.',
            'type' => 'support',
        ], [$staff->id]);

        $this->actingAs($staff);

        // When
        $board = $this->kwOpenTicketBoard();

        // Then
        $this->assertTrue(TicketBoard::canAccess());
        $board->assertOk()->assertSee($assignedTicket->subject);
    }

    public function test_ATC_ST_BOARD_02_staff_cannot_see_unassigned_or_non_support_tickets_on_ticket_board(): void
    {
        // Given
        $staff = $this->kwCreateStaffUser(['ticket.index', 'ticketboard.index']);
        $otherStaff = $this->kwCreateStaffUser(['ticket.index'], 'other.staff@example.com');
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $unassignedTicket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Milik Staff Lain',
            'description' => 'Bukan PIC',
            'type' => 'support',
        ], [$otherStaff->id]);

        $nonSupportTicket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Implementasi Modul Baru',
            'description' => 'Tipe bukan support',
            'type' => 'implementation',
        ], [$staff->id]);

        $this->actingAs($staff);

        // When
        $board = $this->kwOpenTicketBoard();

        // Then
        $board->assertOk()
            ->assertDontSee($unassignedTicket->subject)
            ->assertDontSee($nonSupportTicket->subject);
    }

    public function test_ATC_ST_REQUEST_01_staff_receives_notification_and_sees_ticket_when_assigned_as_category_pic(): void
    {
        // Given
        $staff = $this->kwCreateStaffUser(['ticket.index']);
        $clientData = $this->kwCreateClientWithUser('CTM');
        $master = $this->kwSeedMasterTicketData();

        // Daftarkan Staff sebagai PIC pada Category
        $master['category']->pics()->attach($staff->id);

        // Client membuat Ticket baru (memicu Ticket::created)
        $this->actingAs($clientData['clientUser']);
        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Gangguan Jaringan VPN Cabang',
            'description' => 'Mohon pengecekan tunnel VPN.',
            'type' => 'support',
        ]);

        // When: Staff membuka daftar Ticket
        $this->actingAs($staff);
        $table = $this->kwOpenAdminTicketList();

        // Then
        $this->assertDatabaseHas('ticket_users', [
            'ticket_id' => $ticket->id,
            'user_id' => $staff->id,
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $staff->id,
        ]);
        $table->assertCanSeeTableRecords([$ticket]);
    }

    public function test_ATC_ST_REQUEST_02_staff_does_not_receive_notification_or_see_ticket_when_not_category_pic(): void
    {
        // Given
        $staff = $this->kwCreateStaffUser(['ticket.index']);
        $otherPic = $this->kwCreateStaffUser(['ticket.index'], 'pic.lain@example.com');
        $clientData = $this->kwCreateClientWithUser('CTM');
        $master = $this->kwSeedMasterTicketData();

        // Category hanya memiliki PIC lain, bukan $staff
        $master['category']->pics()->attach($otherPic->id);

        $this->actingAs($clientData['clientUser']);
        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Permintaan Akses Folder Keuangan',
            'description' => 'Ticket kategori lain.',
            'type' => 'support',
        ]);

        // When: Staff membuka daftar Ticket
        $this->actingAs($staff);
        $table = $this->kwOpenAdminTicketList();

        // Then
        $this->assertDatabaseMissing('ticket_users', [
            'ticket_id' => $ticket->id,
            'user_id' => $staff->id,
        ]);
        $this->assertDatabaseMissing('notifications', [
            'notifiable_id' => $staff->id,
        ]);
        $table->assertCanNotSeeTableRecords([$ticket]);
    }

    public function test_ATC_ST_SELECT_01_staff_can_view_assigned_ticket_detail(): void
    {
        // Given
        $staff = $this->kwCreateStaffUser(['ticket.index']);
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $assignedTicket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Detail Ticket Penugasan Staff',
            'description' => 'Rincian kendala teknis.',
            'type' => 'support',
        ], [$staff->id]);

        $this->actingAs($staff);

        // When
        $viewPage = $this->kwOpenAdminViewTicket($assignedTicket);

        // Then
        $viewPage->assertOk()->assertSchemaStateSet(['subject' => $assignedTicket->subject]);
    }

    public function test_ATC_ST_SELECT_02_staff_gets_404_when_opening_unassigned_ticket_detail(): void
    {
        // Given
        $staff = $this->kwCreateStaffUser(['ticket.index']);
        $otherStaff = $this->kwCreateStaffUser(['ticket.index'], 'other.pic@example.com');
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $unassignedTicket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Rahasia Divisi Lain',
            'description' => 'Staff bukan PIC.',
            'type' => 'support',
        ], [$otherStaff->id]);

        $this->actingAs($staff);

        // User bukan FilamentUser, sehingga middleware Authenticate Filament memberi 403
        // jika APP_ENV bukan 'local'. Env diset 'local' sementara agar request mencapai query resource.
        $previousEnv = config('app.env');
        config(['app.env' => 'local']);

        try {
            // When & Then
            $this->get(ViewTicket::getUrl(['record' => $unassignedTicket]))
                ->assertNotFound();
        } finally {
            config(['app.env' => $previousEnv]);
        }
    }

    public function test_ATC_ST_UPDATE_01_staff_can_open_update_status_action_on_ticket_board(): void
    {
        // Given
        $staff = $this->kwCreateStaffUser(['ticket.index', 'ticketboard.index', 'ticketboard.edit']);
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Untuk Update Status',
            'description' => 'Testing modal update_status.',
            'type' => 'support',
        ], [$staff->id]);

        $this->actingAs($staff);

        // When
        $board = $this->kwOpenUpdateStatusActionOnBoard($ticket);

        // Then
        $this->assertTrue(hexa()->can('ticketboard.edit'));
        $board->assertActionMounted('update_status')
            ->assertActionDataSet([
                'status_id' => $master['statusOpen']->id,
            ]);
    }

    public function test_ATC_ST_UPDATE_02_staff_can_update_ticket_status_to_non_closed_and_notifies_client(): void
    {
        // Given
        LaravelNotification::fake();

        $staff = $this->kwCreateStaffUser(['ticket.index', 'ticketboard.index', 'ticketboard.edit']);
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Diproses Ke Ongoing',
            'description' => 'Sedang dikerjakan.',
            'type' => 'support',
        ], [$staff->id]);

        $this->actingAs($staff);

        // When
        $board = $this->kwSubmitUpdateStatusOnBoard($ticket, $master['statusOngoing']->id);

        // Then
        $board->assertHasNoActionErrors()
            ->assertNotified('Status Updated');

        $freshTicket = $ticket->fresh();
        $this->assertEquals($master['statusOngoing']->id, $freshTicket->status_id);
        $this->assertFalse((bool) $freshTicket->is_closed);
        $this->assertNull($freshTicket->closed_date);

        // Notification::fake() menahan pengiriman, jadi verifikasinya lewat assertSentTo (bukan tabel notifications)
        LaravelNotification::assertSentTo($clientData['clientUser'], TicketStatusUpdatedNotification::class);
    }

    public function test_ATC_ST_UPDATE_03_staff_can_update_ticket_status_to_closed_and_sets_closed_date(): void
    {
        // Given
        LaravelNotification::fake();

        $staff = $this->kwCreateStaffUser(['ticket.index', 'ticketboard.index', 'ticketboard.edit']);
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOngoing']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Selesai Dikerjakan',
            'description' => 'Penanganan selesai.',
            'type' => 'support',
        ], [$staff->id]);

        $this->actingAs($staff);

        // When
        $board = $this->kwSubmitUpdateStatusOnBoard($ticket, $master['statusClosed']->id);

        // Then
        $board->assertHasNoActionErrors()
            ->assertNotified('Status Updated');

        $freshTicket = $ticket->fresh();
        $this->assertEquals($master['statusClosed']->id, $freshTicket->status_id);
        $this->assertTrue((bool) $freshTicket->is_closed);
        $this->assertNotNull($freshTicket->closed_date);

        // Notification::fake() menahan pengiriman, jadi verifikasinya lewat assertSentTo (bukan tabel notifications)
        LaravelNotification::assertSentTo($clientData['clientUser'], TicketStatusUpdatedNotification::class);
    }

    public function test_ATC_ST_UPDATE_04_staff_updates_status_for_employee_submitted_ticket_without_client_notification(): void
    {
        // Given
        LaravelNotification::fake();

        $staff = $this->kwCreateStaffUser(['ticket.index', 'ticketboard.index', 'ticketboard.edit']);
        $employeeSubmitter = $this->kwCreateStaffUser(['ticket.index'], 'submitter.emp@example.com');
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $employeeSubmitter->id,
            'subject' => 'Ticket Internal Diajukan Employee',
            'description' => 'Ticket dibuat oleh internal.',
            'type' => 'support',
        ], [$staff->id]);

        $this->actingAs($staff);

        // When
        $board = $this->kwSubmitUpdateStatusOnBoard($ticket, $master['statusOngoing']->id);

        // Then
        $board->assertHasNoActionErrors()
            ->assertNotified('Status Updated');

        $this->assertEquals($master['statusOngoing']->id, $ticket->fresh()->status_id);
        LaravelNotification::assertNothingSent();
        $this->assertDatabaseMissing('notifications', [
            'notifiable_id' => $clientData['clientUser']->id,
        ]);
    }

    public function test_ATC_ST_UPDATE_05_status_update_fails_when_status_field_is_empty(): void
    {
        // Given
        LaravelNotification::fake();

        $staff = $this->kwCreateStaffUser(['ticket.index', 'ticketboard.index', 'ticketboard.edit']);
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Validasi Status Kosong',
            'description' => 'Field status dikosongkan.',
            'type' => 'support',
        ], [$staff->id]);

        $this->actingAs($staff);

        // When
        $board = $this->kwSubmitUpdateStatusOnBoard($ticket, null);

        // Then
        $board->assertHasActionErrors(['status_id' => 'required'])
            ->assertNotNotified('Status Updated');

        $this->assertEquals($master['statusOpen']->id, $ticket->fresh()->status_id);
        LaravelNotification::assertNothingSent();
    }

    public function test_ATC_ST_STATUS_01_staff_can_view_updated_ticket_status_on_board_and_list(): void
    {
        // Given
        $staff = $this->kwCreateStaffUser(['ticket.index', 'ticketboard.index', 'ticketboard.edit']);
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Verifikasi Status Terbaru',
            'description' => 'Cek board dan list.',
            'type' => 'support',
        ], [$staff->id]);

        $this->actingAs($staff);
        $this->kwSubmitUpdateStatusOnBoard($ticket, $master['statusOngoing']->id);

        // When
        $board = $this->kwOpenTicketBoard();
        $table = $this->kwOpenAdminTicketList();

        // Then
        $this->assertEquals($master['statusOngoing']->id, $ticket->fresh()->status_id);
        $board->assertOk()->assertSee($ticket->subject);
        $table->assertCanSeeTableRecords([$ticket])
            ->assertSee($master['statusOngoing']->name);
    }

    public function test_ATC_ST_RATING_01_staff_can_view_client_rating_and_feedback(): void
    {
        // Given
        $staff = $this->kwCreateStaffUser(['ticket.index']);
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $ratedTicket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusClosed']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Dengan Rating Client',
            'description' => 'Sudah selesai dan dinilai.',
            'type' => 'support',
            'is_closed' => true,
            'rate' => 5,
            'rate_desc' => 'Penanganan sangat cepat dan ramah.',
        ], [$staff->id]);

        $this->actingAs($staff);

        // When
        $viewPage = $this->kwOpenAdminViewTicket($ratedTicket);
        $table = $this->kwOpenAdminTicketList();

        // Then
        $viewPage->assertOk()
            ->assertSchemaStateSet([
                'rate' => 5,
                'rate_desc' => 'Penanganan sangat cepat dan ramah.',
            ]);
        $this->kwAssertFormFieldDisabled($viewPage, 'rate_desc');

        $table->assertCanSeeTableRecords([$ratedTicket])
            ->assertSee('Penanganan sangat cepat dan ramah.');
    }

    public function test_ATC_ST_LOGOUT_01_staff_can_logout_from_admin_panel_and_session_is_cleared(): void
    {
        // Given
        $staff = $this->kwCreateStaffUser(['ticket.index']);
        $this->actingAs($staff);
        $this->assertAuthenticatedAs($staff);

        // When
        $response = $this->kwAttemptAdminLogout();

        // Then
        $this->assertGuest();
        $response->assertRedirect(route('filament.admin.auth.login'));

        $this->get('/admin')->assertRedirect(route('filament.admin.auth.login'));
        $this->assertGuest();
    }
}
```

---

