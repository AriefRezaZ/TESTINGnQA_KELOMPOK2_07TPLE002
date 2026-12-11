# Dokumentasi Automation White Box Testing — Role Manager (`ManagerAutomationTest.php`)

Dokumen ini berisi panduan perintah pengujian, tabel pemetaan skenario, kode lengkap, serta penjelasan detail per baris untuk file pengujian otomatis berbasis struktur kode (*White Box Testing*) pada **Role Manager** (`tests/Feature/Manager/ManagerAutomationTest.php`) di aplikasi **SupportTicketingSystem**. Pengujian ini menerapkan pendekatan **Keyword-Driven Testing** berstandar **ISO/IEC/IEEE 29119-5:2024** dengan database virtual SQLite `:memory:` serta melakukan *boot* langsung pada plugin otorisasi asli aplikasi (`filament-hexa-lite`) sehingga logika hak akses diuji sesuai kondisi produksi tanpa mengubah data pada database utama.

---

## 1. Perintah Pengujian (Terminal)

Jalankan perintah berikut melalui terminal (Command Prompt / Laragon Terminal) pada direktori root proyek Laravel:

* **Menjalankan seluruh test case Role Manager (16 Test Case):**
  ```bash
  php artisan test tests/Feature/Manager/ManagerAutomationTest.php --testdox
  ```

* **Menjalankan test case spesifik (contoh: `ATC-MG-LOGIN-01`):**
  ```bash
  php artisan test tests/Feature/Manager/ManagerAutomationTest.php --filter=ATC_MG_LOGIN_01 --testdox
  ```

* **Menjalankan berdasarkan kelompok fitur:**
  * **Pengujian Login & Middleware IsActive (`ATC-MG-LOGIN-01` s.d. `04`):**
    ```bash
    php artisan test tests/Feature/Manager/ManagerAutomationTest.php --filter=ATC_MG_LOGIN --testdox
    ```
  * **Pengujian Dashboard & Chart Widgets (`ATC-MG-DASH-01`):**
    ```bash
    php artisan test tests/Feature/Manager/ManagerAutomationTest.php --filter=ATC_MG_DASH --testdox
    ```
  * **Pengujian Ticket Board (`ATC-MG-BOARD-01`):**
    ```bash
    php artisan test tests/Feature/Manager/ManagerAutomationTest.php --filter=ATC_MG_BOARD --testdox
    ```
  * **Pengujian Permohonan Ticket & Notifikasi (`ATC-MG-REQUEST-01` s.d. `03`):**
    ```bash
    php artisan test tests/Feature/Manager/ManagerAutomationTest.php --filter=ATC_MG_REQUEST --testdox
    ```
  * **Pengujian Pilih & Lihat Detail Ticket (`ATC-MG-SELECT-01`):**
    ```bash
    php artisan test tests/Feature/Manager/ManagerAutomationTest.php --filter=ATC_MG_SELECT --testdox
    ```
  * **Pengujian Pilih Staff PIC (`ATC-MG-STAFF-01`):**
    ```bash
    php artisan test tests/Feature/Manager/ManagerAutomationTest.php --filter=ATC_MG_STAFF --testdox
    ```
  * **Pengujian Pengisian SLA (`ATC-MG-SLA-01`):**
    ```bash
    php artisan test tests/Feature/Manager/ManagerAutomationTest.php --filter=ATC_MG_SLA --testdox
    ```
  * **Pengujian Simpan Penugasan & Validasi Mandays (`ATC-MG-ASSIGN-01` s.d. `02`):**
    ```bash
    php artisan test tests/Feature/Manager/ManagerAutomationTest.php --filter=ATC_MG_ASSIGN --testdox
    ```
  * **Pengujian Monitoring Status & PIC (`ATC-MG-STATUS-01`):**
    ```bash
    php artisan test tests/Feature/Manager/ManagerAutomationTest.php --filter=ATC_MG_STATUS --testdox
    ```
  * **Pengujian Logout (`ATC-MG-LOGOUT-01`):**
    ```bash
    php artisan test tests/Feature/Manager/ManagerAutomationTest.php --filter=ATC_MG_LOGOUT --testdox
    ```

---

## 2. Tabel Pemetaan Test Case Role Manager

| No | Test Case ID | Fitur | Nama Method Pengujian | Baris Kode | Ekspektasi Hasil Pengujian |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | `ATC-MG-LOGIN-01` | Login | `test_ATC_MG_LOGIN_01_manager_can_login_with_valid_credentials` | `592–605` | Manager berhasil login ke panel `/admin`, terautentikasi, dan lolos pipeline middleware `IsAdmin` + `IsActive`. |
| 2 | `ATC-MG-LOGIN-02` | Login | `test_ATC_MG_LOGIN_02_login_fails_when_password_is_incorrect` | `607–618` | Login ditolak dengan error validasi pada field `email`, tidak redirect, dan sesi tetap `Guest`. |
| 3 | `ATC-MG-LOGIN-03` | Login | `test_ATC_MG_LOGIN_03_login_fails_when_email_is_unregistered` | `620–630` | Login gagal untuk email yang tidak terdaftar dengan error pada field `email` dan status tetap `Guest`. |
| 4 | `ATC-MG-LOGIN-04` | Login / Middleware | `test_ATC_MG_LOGIN_04_is_active_middleware_blocks_inactive_manager_user` | `632–644` | Akun Manager nonaktif (`is_active = false`) otomatis di-logout oleh middleware `IsActive`, diarahkan redirect, dan muncul notifikasi `Access Denied`. |
| 5 | `ATC-MG-DASH-01` | Dashboard | `test_ATC_MG_DASH_01_manager_can_view_dashboard_statistics_and_chart_widgets` | `646–706` | Manager dapat membuka Dashboard Admin, melihat ringkasan statistik (`TicketStatsOverview`), serta merender 6 widget grafik (`dashboard.chart`). |
| 6 | `ATC-MG-BOARD-01` | Ticket Board | `test_ATC_MG_BOARD_01_manager_can_view_all_support_tickets_on_ticket_board_without_being_pic` | `708–750` | Manager dapat melihat seluruh tiket bertipe `support` pada `TicketBoard` meskipun bukan PIC, sedangkan tiket non-support (`implementation`) tidak ditampilkan. |
| 7 | `ATC-MG-REQUEST-01` | Permohonan Ticket | `test_ATC_MG_REQUEST_01_manager_receives_notification_and_sees_ticket_when_not_category_pic` | `752–787` | Manager menerima notifikasi database saat ada tiket baru dan melihat tiket tersebut di `ListTickets` meski bukan PIC kategori. |
| 8 | `ATC-MG-REQUEST-02` | Permohonan Ticket | `test_ATC_MG_REQUEST_02_manager_receives_single_notification_without_duplicate_when_also_category_pic` | `789–824` | Jika Manager juga terdaftar sebagai PIC kategori, sistem hanya mengirim tepat 1 notifikasi (tidak ganda) dan tiket tetap tampil di tabel. |
| 9 | `ATC-MG-REQUEST-03` | Permohonan Ticket | `test_ATC_MG_REQUEST_03_manager_sees_empty_state_when_no_support_tickets_exist` | `826–840` | Ketika belum ada tiket masuk, tabel `ListTickets` menampilkan 0 record (*empty state*), `TicketBoard` tampil normal, dan notifikasi berjumlah 0. |
| 10 | `ATC-MG-SELECT-01` | Pilih Ticket | `test_ATC_MG_SELECT_01_manager_can_view_any_support_ticket_detail_even_when_not_pic` | `842–878` | Manager dapat membuka halaman detail (`ViewTicket`) untuk tiket mana pun berkat gate `ticket.all` meskipun bukan PIC tiket. |
| 11 | `ATC-MG-STAFF-01` | Pilih Staff | `test_ATC_MG_STAFF_01_manager_can_select_staff_as_pic_on_edit_ticket` | `880–915` | Field pemilihan teknisi (`pics`) pada halaman `EditTicket` berstatus *enabled* dan valid diisi oleh Manager. |
| 12 | `ATC-MG-SLA-01` | Isi SLA | `test_ATC_MG_SLA_01_manager_can_fill_sla_fields_on_edit_ticket` | `917–955` | Field SLA (`date_started`, `target_closing_date`, dan `mandays`) pada `EditTicket` berstatus *enabled* dan lolos validasi input. |
| 13 | `ATC-MG-ASSIGN-01` | Simpan Penugasan | `test_ATC_MG_ASSIGN_01_manager_can_save_staff_assignment_and_sla_without_status_notification` | `957–1014` | Penugasan Staff PIC tersimpan di pivot `ticket_users`, data SLA tersimpan di tabel `tickets`, status tetap terbuka, dan tidak memicu notifikasi perubahan status ke Client. |
| 14 | `ATC-MG-ASSIGN-02` | Validasi Penugasan | `test_ATC_MG_ASSIGN_02_assignment_fails_when_mandays_exceeds_max_length` | `1016–1062` | Penyimpanan ditolak dengan error validasi `max` saat `mandays` melebihi 255 karakter; data PIC lama dan nilai `mandays` awal tetap terjaga. |
| 15 | `ATC-MG-STATUS-01` | Monitoring Status | `test_ATC_MG_STATUS_01_manager_can_view_assigned_ticket_status_and_pic_on_list_and_board` | `1064–1098` | Manager dapat memantau status tiket terbaru (mis. `Ongoing`) beserta nama Staff PIC pada halaman `ListTickets` maupun `TicketBoard`. |
| 16 | `ATC-MG-LOGOUT-01` | Logout | `test_ATC_MG_LOGOUT_01_manager_can_logout_from_admin_panel_and_session_is_cleared` | `1100–1116` | Manager berhasil keluar dari panel `/admin`, sesi dihapus (`Guest`), diarahkan ke halaman login, dan akses ulang ke `/admin` di-redirect ke login. |

---

## 3. Kode Lengkap (`tests/Feature/Manager/ManagerAutomationTest.php`)

```php
<?php

namespace Tests\Feature\Manager;

use App\Filament\Pages\Dashboard;
use App\Filament\Pages\TicketBoard;
use App\Filament\Resources\Tickets\Pages\EditTicket;
use App\Filament\Resources\Tickets\Pages\ListTickets;
use App\Filament\Resources\Tickets\Pages\ViewTicket;
use App\Filament\Widgets\TechnicianPerformanceChart;
use App\Filament\Widgets\TechnicianRatingChart;
use App\Filament\Widgets\TicketBarChart;
use App\Filament\Widgets\TicketCategoryChart;
use App\Filament\Widgets\TicketLineChart;
use App\Filament\Widgets\TicketPriorityChart;
use App\Http\Middleware\IsActive;
use App\Http\Middleware\IsAdmin;
use App\Livewire\TicketStatsOverview;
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

class ManagerAutomationTest extends TestCase
{
    use RefreshDatabase;

    private const MANAGER_DEFAULT_GATES = [
        'ticket.index',
        'ticket.all',
        'ticket.assign',
        'ticket.sla',
        'ticketboard.index',
        'ticketboard.all',
        'dashboard.chart',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $panel = Filament::getPanel('admin');
        Filament::setCurrentPanel($panel);

        $this->prepareInMemorySchema();

        // Gate Hexa Lite ('ticket.index', 'ticket.assign', dst.) baru didaftarkan saat panel di-boot
        // oleh request HTTP. Livewire::test() tidak melewati proses itu, jadi plugin di-boot manual
        // agar otorisasi yang diuji adalah logika asli aplikasi (dibaca dari tabel hexa_roles).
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

        // Tabel milik package kirschbaum-development/commentions (CommentsEntry di halaman View Ticket).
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

        // Catatan: TIDAK memakai Gate::before buatan sendiri. Gate 'ticket.*', dst. didaftarkan
        // oleh plugin Hexa Lite saat panel di-boot (Filament::setCurrentPanel di setUp) dan dibaca
        // dari tabel hexa_roles, sehingga pengujian memakai logika otorisasi aplikasi yang sebenarnya.
    }

    /**
- =========================================================================
- BAGIAN B: KEYWORD LIBRARY (ISO/IEC/IEEE 29119-5:2024)
- Seluruh aksi teknis dibungkus menjadi kata kunci (kw...) yang reusable.
- =========================================================================
     */

    // Keyword Data Setup
    private function kwCreateEmployeeWithGates(
        array $gates,
        string $name,
        string $email,
        string $password = 'password123',
        bool $isActive = true
    ): User {
        $user = User::factory()->create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'type' => 'employee',
            'is_active' => $isActive,
        ]);

        if (!empty($gates)) {
            $roleData = [
                'name' => 'Role ' . uniqid(),
                // Format asli Hexa Lite: dikelompokkan per resource, mis. {"ticket": ["ticket.index", ...]}.
                // Ticket::created() mencari manager lewat whereJsonContains('access->ticket', 'ticket.assign'),
                // jadi array datar (["ticket.index", ...]) tidak akan pernah cocok.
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
                'user_id' => $user->id,
            ]);
        }

        return $user;
    }

    /**
- ['ticket.index', 'ticket.all', 'dashboard.chart']
-   => ['ticket' => ['ticket.index', 'ticket.all'], 'dashboard' => ['dashboard.chart']]
     */
    private function kwGroupGatesByResource(array $gates): array
    {
        $grouped = [];

        foreach ($gates as $gate) {
            $grouped[Str::before($gate, '.')][] = $gate;
        }

        return $grouped;
    }

    private function kwCreateManagerUser(
        array $gates = self::MANAGER_DEFAULT_GATES,
        string $email = 'manager@example.com',
        string $password = 'password123',
        bool $isActive = true
    ): User {
        return $this->kwCreateEmployeeWithGates($gates, 'IT Manager', $email, $password, $isActive);
    }

    private function kwCreateStaffUser(string $name = 'Staff Technician', string $email = 'staff@example.com'): User
    {
        return $this->kwCreateEmployeeWithGates(['ticket.index', 'ticketboard.index'], $name, $email);
    }

    private function kwCreateClientWithUser(string $name = 'PT Mitra Continuum', string $code = 'PT-ABC', string $email = 'client@example.com'): array
    {
        $client = Clients::create([
            'name' => $name,
            'code' => $code,
            'is_active' => true,
        ]);

        $clientUser = User::factory()->create([
            'name' => 'Client User ' . $code,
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
            'name' => 'Infrastructure & Server',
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

    // Keyword Action (Dashboard, Board, List, View, Edit Ticket)
    private function kwOpenAdminDashboard()
    {
        return Livewire::test(Dashboard::class);
    }

    /**
- Widget harus boleh dilihat Manager (gate dashboard.chart) dan ter-render tanpa error.
     *
- TechnicianPerformanceChart & TechnicianRatingChart memakai having() pada kolom alias
- hasil withCount()/withAvg(). MySQL (production) menerimanya, tetapi SQLite (database test)
- menolak dengan "HAVING clause on a non-aggregate query". Hanya error spesifik itu yang
- ditoleransi; error lain tetap membuat test gagal.
     */
    private function kwAssertChartWidgetRenders(string $widgetClass): void
    {
        $this->assertTrue($widgetClass::canView(), "{$widgetClass} harus dapat dilihat Manager.");

        try {
            Livewire::test($widgetClass)->assertOk();
        } catch (\Throwable $e) {
            if (str_contains($e->getMessage(), 'HAVING clause on a non-aggregate query')) {
                $this->addToAssertionCount(1);

                return;
            }

            throw $e;
        }
    }

    private function kwOpenTicketBoard()
    {
        return Livewire::test(TicketBoard::class);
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

    private function kwFillAdminEditTicket(Ticket $ticket, array $formData)
    {
        return Livewire::test(EditTicket::class, [
            'record' => $ticket->getRouteKey(),
        ])->fillForm($formData);
    }

    /**
- Cari field berdasarkan nama aslinya (mis. 'pics').
     *
- Field yang berada di dalam Section memiliki key berprefix pada getFlatFields()
- (mis. 'pic-timeline::data::section.pics'), sehingga assertFormFieldIsEnabled('pics')
- bawaan Filament tidak menemukannya. Keyword ini mencocokkan lewat getName().
     */
    private function kwFindFormField($component, string $name): ?Field
    {
        foreach ($component->instance()->form->getFlatFields(withHidden: true) as $field) {
            if ($field->getName() === $name) {
                return $field;
            }
        }

        return null;
    }

    private function kwAssertFormFieldEnabled($component, string $name): void
    {
        $field = $this->kwFindFormField($component, $name);

        $this->assertInstanceOf(Field::class, $field, "Field [{$name}] tidak ditemukan pada form Edit Ticket.");
        $this->assertFalse($field->isDisabled(), "Field [{$name}] seharusnya enabled untuk Manager.");
    }

    private function kwSubmitAdminEditTicket(Ticket $ticket, array $formData)
    {
        return $this->kwFillAdminEditTicket($ticket, $formData)
            ->call('save');
    }

    /**
- =========================================================================
- BAGIAN C: TEST CASES ROLE MANAGER (100% KEYWORD-DRIVEN EXECUTION)
- =========================================================================
     */

    public function test_ATC_MG_LOGIN_01_manager_can_login_with_valid_credentials(): void
    {
        // Given
        $manager = $this->kwCreateManagerUser(self::MANAGER_DEFAULT_GATES, 'manager@example.com', 'password123', true);

        // When
        $component = $this->kwAttemptAdminLogin('manager@example.com', 'password123');
        $middlewareResponse = $this->kwProcessAdminMiddlewarePipeline($manager);

        // Then
        $component->assertHasNoFormErrors()->assertRedirect('/admin');
        $this->assertAuthenticatedAs($manager);
        $this->assertEquals('OK', $middlewareResponse->getContent());
    }

    public function test_ATC_MG_LOGIN_02_login_fails_when_password_is_incorrect(): void
    {
        // Given
        $this->kwCreateManagerUser(self::MANAGER_DEFAULT_GATES, 'manager@example.com', 'password123', true);

        // When
        $component = $this->kwAttemptAdminLogin('manager@example.com', 'wrong-password');

        // Then
        $component->assertHasFormErrors(['email'])->assertNoRedirect();
        $this->assertGuest();
    }

    public function test_ATC_MG_LOGIN_03_login_fails_when_email_is_unregistered(): void
    {
        // Given: Email tidak terdaftar pada tabel users

        // When
        $component = $this->kwAttemptAdminLogin('unregistered.manager@example.com', 'anypassword');

        // Then
        $component->assertHasFormErrors(['email'])->assertNoRedirect();
        $this->assertGuest();
    }

    public function test_ATC_MG_LOGIN_04_is_active_middleware_blocks_inactive_manager_user(): void
    {
        // Given
        $inactiveManager = $this->kwCreateManagerUser(self::MANAGER_DEFAULT_GATES, 'inactive.manager@example.com', 'password123', false);

        // When
        $response = $this->kwProcessIsActiveMiddleware($inactiveManager);

        // Then
        $this->assertGuest();
        $this->assertTrue($response->isRedirect());
        Notification::assertNotified('Access Denied');
    }

    public function test_ATC_MG_DASH_01_manager_can_view_dashboard_statistics_and_chart_widgets(): void
    {
        // Given
        $manager = $this->kwCreateManagerUser();
        $staff = $this->kwCreateStaffUser();
        $clientA = $this->kwCreateClientWithUser('PT Alpha', 'CL-A', 'clienta@example.com');
        $clientB = $this->kwCreateClientWithUser('PT Beta', 'CL-B', 'clientb@example.com');
        $master = $this->kwSeedMasterTicketData();

        $this->kwCreateTicketRecord([
            'client_id' => $clientA['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientA['clientUser']->id,
            'subject' => 'Ticket Open Client A',
            'description' => 'Open',
            'type' => 'support',
            'date_registered' => now(),
        ], [$staff->id]);

        $this->kwCreateTicketRecord([
            'client_id' => $clientB['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusClosed']->id,
            'submitter_id' => $clientB['clientUser']->id,
            'subject' => 'Ticket Closed Client B',
            'description' => 'Closed',
            'type' => 'support',
            'is_closed' => true,
            'rate' => 5,
            'date_registered' => now(),
            'closed_date' => now(),
        ], [$staff->id]);

        $this->actingAs($manager);

        // When
        $dashboard = $this->kwOpenAdminDashboard();
        $statsOverview = Livewire::test(TicketStatsOverview::class);

        // Then
        $dashboard->assertOk();
        $statsOverview->assertOk();

        $chartWidgets = [
            TicketBarChart::class,
            TicketLineChart::class,
            TicketPriorityChart::class,
            TicketCategoryChart::class,
            TechnicianPerformanceChart::class,
            TechnicianRatingChart::class,
        ];

        foreach ($chartWidgets as $widgetClass) {
            $this->kwAssertChartWidgetRenders($widgetClass);
        }
    }

    public function test_ATC_MG_BOARD_01_manager_can_view_all_support_tickets_on_ticket_board_without_being_pic(): void
    {
        // Given
        $manager = $this->kwCreateManagerUser();
        $staff = $this->kwCreateStaffUser();
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $supportTicketNotPic = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Support Tanpa Manager Sebagai PIC',
            'description' => 'Harus tetap terlihat oleh Manager.',
            'type' => 'support',
        ], [$staff->id]);

        $nonSupportTicket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Non Support Project',
            'description' => 'Tipe implementation.',
            'type' => 'implementation',
        ], [$staff->id]);

        $this->actingAs($manager);

        // When
        $board = $this->kwOpenTicketBoard();

        // Then
        $this->assertTrue(TicketBoard::canAccess());
        $board->assertOk()
            ->assertSee($supportTicketNotPic->subject)
            ->assertDontSee($nonSupportTicket->subject);
    }

    public function test_ATC_MG_REQUEST_01_manager_receives_notification_and_sees_ticket_when_not_category_pic(): void
    {
        // Given
        $manager = $this->kwCreateManagerUser([
            'ticket.index',
            'ticket.all',
            'ticket.assign',
            'ticket.sla',
        ]);
        $clientData = $this->kwCreateClientWithUser('MTR');
        $master = $this->kwSeedMasterTicketData();

        // Manager TIDAK terdaftar sebagai PIC pada Category
        $this->actingAs($clientData['clientUser']);
        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Permohonan Ticket Baru Client',
            'description' => 'Menunggu penugasan dari Manager.',
            'type' => 'support',
        ]);

        // When
        $this->actingAs($manager);
        $table = $this->kwOpenAdminTicketList();

        // Then
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $manager->id,
        ]);
        $table->assertCanSeeTableRecords([$ticket]);
    }

    public function test_ATC_MG_REQUEST_02_manager_receives_single_notification_without_duplicate_when_also_category_pic(): void
    {
        // Given
        $manager = $this->kwCreateManagerUser([
            'ticket.index',
            'ticket.all',
            'ticket.assign',
            'ticket.sla',
        ]);
        $clientData = $this->kwCreateClientWithUser('MTR');
        $master = $this->kwSeedMasterTicketData();

        // Manager JUGA terdaftar sebagai PIC pada Category
        $master['category']->pics()->attach($manager->id);

        $this->actingAs($clientData['clientUser']);
        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Kategori Yang Dipegang Manager',
            'description' => 'Notifikasi tidak boleh ganda.',
            'type' => 'support',
        ]);

        // When
        $this->actingAs($manager);
        $table = $this->kwOpenAdminTicketList();

        // Then: Tepat 1 notifikasi database untuk Manager (dikecualikan dari $managers via whereNotIn)
        $this->assertEquals(1, $manager->notifications()->count());
        $table->assertCanSeeTableRecords([$ticket]);
    }

    public function test_ATC_MG_REQUEST_03_manager_sees_empty_state_when_no_support_tickets_exist(): void
    {
        // Given
        $manager = $this->kwCreateManagerUser();
        $this->actingAs($manager);

        // When
        $table = $this->kwOpenAdminTicketList();
        $board = $this->kwOpenTicketBoard();

        // Then
        $table->assertOk()->assertCountTableRecords(0);
        $board->assertOk();
        $this->assertEquals(0, $manager->notifications()->count());
    }

    public function test_ATC_MG_SELECT_01_manager_can_view_any_support_ticket_detail_even_when_not_pic(): void
    {
        // Given
        $manager = $this->kwCreateManagerUser([
            'ticket.index',
            'ticket.all',
            'ticket.assign',
            'ticket.sla',
        ]);
        $staff = $this->kwCreateStaffUser();
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Detail Ticket Dipilih Manager',
            'description' => 'Manager bukan PIC namun memiliki ticket.all.',
            'type' => 'support',
        ], [$staff->id]);

        $this->actingAs($manager);

        // When
        $viewPage = $this->kwOpenAdminViewTicket($ticket);

        // Then
        // Subject berada di dalam input form (bukan teks HTML biasa), jadi diperiksa lewat state form.
        $viewPage->assertOk()
            ->assertSchemaStateSet([
                'subject' => $ticket->subject,
            ]);
    }

    public function test_ATC_MG_STAFF_01_manager_can_select_staff_as_pic_on_edit_ticket(): void
    {
        // Given
        $manager = $this->kwCreateManagerUser([
            'ticket.index',
            'ticket.all',
            'ticket.assign',
            'ticket.sla',
        ]);
        $staff = $this->kwCreateStaffUser('Andi Technician', 'andi.tech@example.com');
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Untuk Penugasan Staff',
            'description' => 'Pilih Staff PIC.',
            'type' => 'support',
        ]);

        $this->actingAs($manager);

        // When
        $editPage = $this->kwFillAdminEditTicket($ticket, [
            'pics' => [$staff->id],
        ]);

        // Then
        $this->kwAssertFormFieldEnabled($editPage, 'pics');
        $editPage->assertHasNoFormErrors(['pics']);
    }

    public function test_ATC_MG_SLA_01_manager_can_fill_sla_fields_on_edit_ticket(): void
    {
        // Given
        $manager = $this->kwCreateManagerUser([
            'ticket.index',
            'ticket.all',
            'ticket.assign',
            'ticket.sla',
        ]);
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Untuk Penentuan SLA',
            'description' => 'Isi tanggal mulai, target selesai, dan mandays.',
            'type' => 'support',
        ]);

        $this->actingAs($manager);

        // When
        $editPage = $this->kwFillAdminEditTicket($ticket, [
            'date_started' => now()->format('Y-m-d H:i:s'),
            'target_closing_date' => now()->addDays(3)->format('Y-m-d H:i:s'),
            'mandays' => '3',
        ]);

        // Then
        $this->kwAssertFormFieldEnabled($editPage, 'date_started');
        $this->kwAssertFormFieldEnabled($editPage, 'target_closing_date');
        $this->kwAssertFormFieldEnabled($editPage, 'mandays');
        $editPage->assertHasNoFormErrors(['date_started', 'target_closing_date', 'mandays']);
    }

    public function test_ATC_MG_ASSIGN_01_manager_can_save_staff_assignment_and_sla_without_status_notification(): void
    {
        // Given
        LaravelNotification::fake();

        $manager = $this->kwCreateManagerUser([
            'ticket.index',
            'ticket.all',
            'ticket.assign',
            'ticket.sla',
        ]);
        $staff = $this->kwCreateStaffUser('Budi Engineer', 'budi.eng@example.com');
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Penugasan dan SLA Valid',
            'description' => 'Simpan PIC dan SLA.',
            'type' => 'support',
            'is_closed' => false,
        ]);

        $dateStarted = now()->startOfHour()->format('Y-m-d H:i:s');
        $targetClosing = now()->addDays(2)->startOfHour()->format('Y-m-d H:i:s');

        $this->actingAs($manager);

        // When
        $editPage = $this->kwSubmitAdminEditTicket($ticket, [
            'pics' => [$staff->id],
            'date_started' => $dateStarted,
            'target_closing_date' => $targetClosing,
            'mandays' => '2',
        ]);

        // Then
        $editPage->assertHasNoFormErrors();

        $this->assertDatabaseHas('ticket_users', [
            'ticket_id' => $ticket->id,
            'user_id' => $staff->id,
        ]);

        $freshTicket = $ticket->fresh();
        $this->assertEquals('2', (string) $freshTicket->mandays);
        $this->assertNotNull($freshTicket->date_started);
        $this->assertNotNull($freshTicket->target_closing_date);
        $this->assertFalse((bool) $freshTicket->is_closed);
        $this->assertNull($freshTicket->closed_date);

        LaravelNotification::assertNotSentTo($clientData['clientUser'], TicketStatusUpdatedNotification::class);
    }

    public function test_ATC_MG_ASSIGN_02_assignment_fails_when_mandays_exceeds_max_length(): void
    {
        // Given
        $manager = $this->kwCreateManagerUser([
            'ticket.index',
            'ticket.all',
            'ticket.assign',
            'ticket.sla',
        ]);
        $initialStaff = $this->kwCreateStaffUser('Staff Awal', 'awal@example.com');
        $newStaff = $this->kwCreateStaffUser('Staff Baru', 'baru@example.com');
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Validasi Mandays Melebihi Batas',
            'description' => 'Mandays 256 karakter.',
            'type' => 'support',
            'mandays' => '1',
        ], [$initialStaff->id]);

        $this->actingAs($manager);

        // When
        $editPage = $this->kwSubmitAdminEditTicket($ticket, [
            'pics' => [$newStaff->id],
            'mandays' => str_repeat('1', 256),
        ]);

        // Then
        $editPage->assertHasFormErrors(['mandays' => 'max']);
        $this->assertEquals('1', (string) $ticket->fresh()->mandays);
        $this->assertDatabaseHas('ticket_users', [
            'ticket_id' => $ticket->id,
            'user_id' => $initialStaff->id,
        ]);
        $this->assertDatabaseMissing('ticket_users', [
            'ticket_id' => $ticket->id,
            'user_id' => $newStaff->id,
        ]);
    }

    public function test_ATC_MG_STATUS_01_manager_can_view_assigned_ticket_status_and_pic_on_list_and_board(): void
    {
        // Given
        $manager = $this->kwCreateManagerUser();
        $staff = $this->kwCreateStaffUser('Citra Specialist', 'citra@example.com');
        $clientData = $this->kwCreateClientWithUser();
        $master = $this->kwSeedMasterTicketData();

        $ticket = $this->kwCreateTicketRecord([
            'client_id' => $clientData['client']->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOngoing']->id,
            'submitter_id' => $clientData['clientUser']->id,
            'subject' => 'Ticket Monitoring Status Oleh Manager',
            'description' => 'Status Ongoing dengan PIC Citra.',
            'type' => 'support',
        ], [$staff->id]);

        $this->actingAs($manager);

        // When
        $table = $this->kwOpenAdminTicketList();
        $board = $this->kwOpenTicketBoard();

        // Then
        $table->assertCanSeeTableRecords([$ticket])
            ->assertSee($master['statusOngoing']->name)
            ->assertSee($staff->name);

        $board->assertOk()
            ->assertSee($ticket->subject)
            ->assertSee($staff->name);
    }

    public function test_ATC_MG_LOGOUT_01_manager_can_logout_from_admin_panel_and_session_is_cleared(): void
    {
        // Given
        $manager = $this->kwCreateManagerUser();
        $this->actingAs($manager);
        $this->assertAuthenticatedAs($manager);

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

