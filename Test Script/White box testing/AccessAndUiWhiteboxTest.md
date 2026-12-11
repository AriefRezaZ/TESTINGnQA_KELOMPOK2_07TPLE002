# Dokumentasi White Box Testing — Access Control, UI Schema & Chart Widgets (`AccessAndUiWhiteboxTest.php`)

Dokumen ini berisi panduan perintah pengujian, tabel pemetaan skenario, kode lengkap, serta penjelasan detail per baris untuk kelas pengujian **White Box Testing** (`tests/Feature/AccessAndUiWhiteboxTest.php`) pada aplikasi **SupportTicketingSystem**. Kelas ini mewarisi fondasi `Tests\Feature\Support\WhiteboxTestCase` untuk menguji langsung struktur internal kode (jalur middleware keamanan, query dan otorisasi papan tiket, aturan penguncian komponen skema form Filament v4, serta kalkulasi data grafik dan statistik) secara terisolasi tanpa harus merender halaman web secara penuh.

---

## 1. Perintah Pengujian (Terminal)

Jalankan perintah berikut melalui terminal (Command Prompt / Laragon Terminal) pada direktori root proyek Laravel:

* **Menjalankan seluruh test case pada `AccessAndUiWhiteboxTest` (22 Test Case):**
  
```bash
  php artisan test tests/Feature/AccessAndUiWhiteboxTest.php --testdox
  
```

* **Menjalankan satu test case spesifik (contoh: `test_is_active_allows_active_employee`):**
  
```bash
  php artisan test tests/Feature/AccessAndUiWhiteboxTest.php --filter=test_is_active_allows_active_employee --testdox
  
```

* **Menjalankan berdasarkan kelompok pengujian:**
  * **Pengujian Middleware Keamanan (`IsActive`, `IsAdmin`, `IsClient`):**
    
```bash
    php artisan test tests/Feature/AccessAndUiWhiteboxTest.php --filter="test_is_" --testdox
    
```
  * **Pengujian Query, Kolom & Gate `TicketBoard`:**
    
```bash
    php artisan test tests/Feature/AccessAndUiWhiteboxTest.php --filter="test_ticket_board_" --testdox
    
```
  * **Pengujian Dashboard Portal & Struktur Form/Schema:**
    
```bash
    php artisan test tests/Feature/AccessAndUiWhiteboxTest.php --filter="form|dashboard_portal" --testdox
    
```
  * **Pengujian Kalkulasi Chart & Statistik (`BarChart`, `LineChart`, `StatsOverview`):**
    
```bash
    php artisan test tests/Feature/AccessAndUiWhiteboxTest.php --filter="chart|stats" --testdox
    
```

---

## 2. Tabel Pemetaan Test Case `AccessAndUiWhiteboxTest`

| No | Kelompok Fitur | Nama Method Pengujian | Baris Kode | Jalur Logika & Hasil Assertion |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Middleware `IsActive` | `test_is_active_allows_active_employee` | `34–42` | Pengguna `employee` dengan `is_active = true` lolos middleware `IsActive` dan menerima respons `'passed'`. |
| 2 | Middleware `IsActive` | `test_is_active_allows_active_client_with_active_client_record` | `44–53` | Pengguna `client` aktif yang terhubung ke perusahaan klien aktif (`is_active = true`) lolos middleware `IsActive`. |
| 3 | Middleware `IsActive` | `test_is_active_blocks_client_when_client_record_is_inactive` | `55–65` | Pengguna `client` aktif namun perusahaannya nonaktif (`is_active = false`) otomatis di-logout (`Auth::check() === false`) dan di-redirect (`302`). |
| 4 | Middleware `IsActive` | `test_is_active_blocks_inactive_employee` | `67–76` | Pengguna `employee` dengan `is_active = false` otomatis di-logout dan mendapat respons redirect `302`. |
| 5 | Middleware `IsActive` | `test_is_active_blocks_unauthenticated_request` | `78–85` | Permintaan tanpa sesi login (`Auth::logout()`) ditolak dengan status redirect `302`. |
| 6 | Middleware `IsAdmin` | `test_is_admin_allows_employee_and_redirects_non_employee` | `87–100` | `IsAdmin` mengizinkan `employee` (`'admin'`) dan me-redirect `client` (`302`) ke `url('/portal')`. |
| 7 | Middleware `IsClient` | `test_is_client_allows_client_and_redirects_non_client` | `102–115` | `IsClient` mengizinkan `client` (`'portal'`) dan me-redirect `employee` (`302`) ke `url('/admin')`. |
| 8 | `TicketBoard` Query | `test_ticket_board_query_returns_all_support_tickets_when_gate_allows_access` | `117–130` | Dengan gate `ticketboard.all = true`, `getEloquentQuery()` mengembalikan semua tiket `support` (2 tiket) dan menyaring keluar `implementation`. |
| 9 | `TicketBoard` Query | `test_ticket_board_query_limits_tickets_to_assigned_pic_without_all_gate` | `132–146` | Dengan gate `ticketboard.all = false`, `getEloquentQuery()` hanya menampilkan tiket milik user di tabel pivot `ticket_users` (1 tiket). |
| 10 | `TicketBoard` UI | `test_ticket_board_builds_columns_and_permission_dependent_actions` | `148–164` | `board()` membentuk 2 kolom sesuai urutan `Status` (`Open`, `Closed`) baik saat gate `ticketboard.edit` aktif maupun nonaktif. |
| 11 | `TicketBoard` Gate | `test_ticket_board_declares_expected_gates_and_access_check` | `166–179` | `defineGates()` mendaftarkan `ticketboard.index`, `ticketboard.all`, `ticketboard.edit`, dan `canAccess()` mengikuti nilai gate `ticketboard.index`. |
| 12 | `DashboardPortal` | `test_dashboard_portal_builds_create_ticket_action_and_year_title` | `181–199` | `getHeaderActions()` memuat tepat 1 aksi bernama `'createTicket'` dan `getTitle()` mengandung tahun berjalan. |
| 13 | TicketForm Schema | `test_admin_and_portal_ticket_forms_build_schema_with_required_ticket_fields` | `201–213` | `AdminTicketForm` dan `PortalTicketForm` sama-sama memuat 5 field wajib: `subject`, `description`, `category_id`, `priority_id`, `status_id`. |
| 14 | AdminTicketForm Rule | `test_admin_ticket_form_disables_subject_and_details_for_another_submitter` | `215–227` | Section `Subject & Description` dan `Ticket Details` berstatus `disabled` jika dibuka oleh pegawai selain `submitter_id`. |
| 15 | AdminTicketForm Rule | `test_admin_ticket_form_keeps_subject_and_details_enabled_for_submitter` | `229–246` | Section `Subject & Description` dan `Ticket Details` tetap aktif (`isDisabled() === false`) jika dibuka oleh pembuat tiket itu sendiri. |
| 16 | PortalTicketForm Rule | `test_portal_ticket_form_general_details_disabled_state_follows_status_default` | `248–259` | Section `General Details` aktif saat status tiket ber-flag `default = true` (`Open`) dan terkunci (`disabled`) saat berpindah ke `default = false` (`In Progress`). |
| 17 | Portal Bar Chart | `test_portal_ticket_bar_chart_counts_only_current_clients_tickets_per_status` | `261–277` | `PortalTicketBarChart` hanya menghitung tiket milik klien aktif (`[1]`), memakai warna fallback `#3b82f6`, dan bertipe `'bar'`. |
| 18 | Admin Bar Chart | `test_admin_ticket_bar_chart_counts_support_tickets_without_client_filter` | `279–294` | `AdminTicketBarChart` menjumlahkan tiket lintas klien (`[2]`), memakai warna status `#123456`, dan bertipe `'bar'`. |
| 19 | Portal Line Chart | `test_portal_ticket_line_chart_returns_twelve_months_and_filters_by_client` | `296–311` | `PortalTicketLineChart` mengembalikan 12 bulan dengan nilai bulan berjalan `1` (terfilter per `client_id`) dan bertipe `'line'`. |
| 20 | Admin Line Chart | `test_admin_ticket_line_chart_returns_twelve_months_without_client_filter` | `313–328` | `AdminTicketLineChart` mengembalikan 12 bulan dengan nilai bulan berjalan `2` (gabungan semua klien) dan bertipe `'line'`. |
| 21 | `TicketStatsOverview` | `test_ticket_stats_overview_builds_one_stat_per_status` | `330–349` | Widget statistik menghasilkan 2 objek `Stat` sesuai jumlah status (`Open` & `Closed`) untuk role `employee`. |
| 22 | `TicketStatsOverview` | `test_ticket_stats_overview_builds_stats_for_client_role_too` | `351–369` | Widget statistik menghasilkan 1 objek `Stat` sesuai jumlah status (`Open`) saat diakses oleh role `client`. |

---

## 3. Kode Lengkap (`tests/Feature/AccessAndUiWhiteboxTest.php`)

```php
<?php

namespace Tests\Feature;

use App\Filament\Pages\TicketBoard;
use App\Filament\Portal\Pages\DashboardPortal;
use App\Filament\Portal\Resources\Tickets\Schemas\TicketForm as PortalTicketForm;
use App\Filament\Resources\Tickets\Schemas\TicketForm as AdminTicketForm;
use App\Filament\Widgets\TicketBarChart as AdminTicketBarChart;
use App\Filament\Widgets\TicketLineChart as AdminTicketLineChart;
use App\Filament\Portal\Widgets\TicketBarChart as PortalTicketBarChart;
use App\Filament\Portal\Widgets\TicketLineChart as PortalTicketLineChart;
use App\Http\Middleware\IsActive;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsClient;
use App\Livewire\TicketStatsOverview;
use App\Models\Status;
use App\Models\Ticket;
use Filament\Schemas\Components\Section;
use Filament\Facades\Filament;
use Filament\Schemas\Schema;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use ReflectionMethod;
use Relaticle\Flowforge\Board;
use Tests\Feature\Support\WhiteboxTestCase;

class AccessAndUiWhiteboxTest extends WhiteboxTestCase
{
    public function test_is_active_allows_active_employee(): void
    {
        $employee = $this->makeUser(['type' => 'employee', 'is_active' => true]);
        $this->actingAs($employee);

        $response = app(IsActive::class)->handle(Request::create('/sample'), fn () => response('passed'));

        $this->assertSame('passed', $response->getContent());
    }

    public function test_is_active_allows_active_client_with_active_client_record(): void
    {
        $client = $this->makeClient(['is_active' => true]);
        $user = $this->makeUser(['type' => 'client', 'client_id' => $client->id, 'is_active' => true]);
        $this->actingAs($user);

        $response = app(IsActive::class)->handle(Request::create('/sample'), fn () => response('passed'));

        $this->assertSame('passed', $response->getContent());
    }

    public function test_is_active_blocks_client_when_client_record_is_inactive(): void
    {
        $client = $this->makeClient(['is_active' => false]);
        $user = $this->makeUser(['type' => 'client', 'client_id' => $client->id, 'is_active' => true]);
        $this->actingAs($user);

        $response = app(IsActive::class)->handle(Request::create('/sample'), fn () => response('passed'));

        $this->assertSame(302, $response->getStatusCode());
        $this->assertFalse(Auth::check());
    }

    public function test_is_active_blocks_inactive_employee(): void
    {
        $employee = $this->makeUser(['type' => 'employee', 'is_active' => false]);
        $this->actingAs($employee);

        $response = app(IsActive::class)->handle(Request::create('/sample'), fn () => response('passed'));

        $this->assertSame(302, $response->getStatusCode());
        $this->assertFalse(Auth::check());
    }

    public function test_is_active_blocks_unauthenticated_request(): void
    {
        Auth::logout();

        $response = app(IsActive::class)->handle(Request::create('/sample'), fn () => response('passed'));

        $this->assertSame(302, $response->getStatusCode());
    }

    public function test_is_admin_allows_employee_and_redirects_non_employee(): void
    {
        $employee = $this->makeUser(['type' => 'employee']);
        $this->actingAs($employee);
        $allowed = app(IsAdmin::class)->handle(Request::create('/sample'), fn () => response('admin'));
        $this->assertSame('admin', $allowed->getContent());

        $client = $this->makeUser(['type' => 'client']);
        $this->actingAs($client);
        $denied = app(IsAdmin::class)->handle(Request::create('/sample'), fn () => response('admin'));
        $this->assertSame(302, $denied->getStatusCode());
        $this->assertSame(url('/portal'), $denied->headers->get('Location'));
    }

    public function test_is_client_allows_client_and_redirects_non_client(): void
    {
        $client = $this->makeUser(['type' => 'client']);
        $this->actingAs($client);
        $allowed = app(IsClient::class)->handle(Request::create('/sample'), fn () => response('portal'));
        $this->assertSame('portal', $allowed->getContent());

        $employee = $this->makeUser(['type' => 'employee']);
        $this->actingAs($employee);
        $denied = app(IsClient::class)->handle(Request::create('/sample'), fn () => response('portal'));
        $this->assertSame(302, $denied->getStatusCode());
        $this->assertSame(url('/admin'), $denied->headers->get('Location'));
    }

    public function test_ticket_board_query_returns_all_support_tickets_when_gate_allows_access(): void
    {
        $employee = $this->makeUser(['type' => 'employee']);
        $this->actingAs($employee);
        $this->insertTicket(['type' => 'support']);
        $this->insertTicket(['type' => 'support']);
        $this->insertTicket(['type' => 'implementation']);
        Gate::define('ticketboard.all', fn () => true);

        $tickets = app(TicketBoard::class)->getEloquentQuery()->get();

        $this->assertCount(2, $tickets);
        $this->assertSame(['support'], $tickets->pluck('type')->unique()->values()->all());
    }

    public function test_ticket_board_query_limits_tickets_to_assigned_pic_without_all_gate(): void
    {
        $employee = $this->makeUser(['type' => 'employee']);
        $other = $this->makeUser(['type' => 'employee']);
        $this->actingAs($employee);
        $assignedTicketId = $this->insertTicket(['type' => 'support']);
        $otherTicketId = $this->insertTicket(['type' => 'support']);
        DB::table('ticket_users')->insert(['ticket_id' => $assignedTicketId, 'user_id' => $employee->id]);
        DB::table('ticket_users')->insert(['ticket_id' => $otherTicketId, 'user_id' => $other->id]);
        Gate::define('ticketboard.all', fn () => false);

        $tickets = app(TicketBoard::class)->getEloquentQuery()->get();

        $this->assertCount(1, $tickets);
        $this->assertSame($assignedTicketId, $tickets->first()->id);
    }

    public function test_ticket_board_builds_columns_and_permission_dependent_actions(): void
    {
        Status::create(['name' => 'Open', 'color' => '#111111', 'default' => true, 'order' => 1]);
        Status::create(['name' => 'Closed', 'color' => '#222222', 'default' => false, 'order' => 2]);
        Gate::define('ticketboard.edit', fn () => true);
        Gate::define('ticketboard.all', fn () => true);

        $page = app(TicketBoard::class);
        $board = $page->board(Board::make($page));

        $this->assertCount(2, $board->getColumns());
        $this->assertSame(['Open', 'Closed'], array_map(fn ($column) => $column->getLabel(), $board->getColumns()));

        Gate::define('ticketboard.edit', fn () => false);
        $pageWithoutEdit = app(TicketBoard::class);
        $boardWithoutEdit = $pageWithoutEdit->board(Board::make($pageWithoutEdit));
        $this->assertCount(2, $boardWithoutEdit->getColumns());
    }

    public function test_ticket_board_declares_expected_gates_and_access_check(): void
    {
        $this->actingAs($this->makeUser(['type' => 'employee']));
        Gate::define('ticketboard.index', fn () => true);
        $board = app(TicketBoard::class);

        $this->assertTrue($board::canAccess());
        $this->assertArrayHasKey('ticketboard.index', $board->defineGates());
        $this->assertArrayHasKey('ticketboard.all', $board->defineGates());
        $this->assertArrayHasKey('ticketboard.edit', $board->defineGates());

        Gate::define('ticketboard.index', fn () => false);
        $this->assertFalse($board::canAccess());
    }

    public function test_dashboard_portal_builds_create_ticket_action_and_year_title(): void
    {
        $client = $this->makeClient(['code' => 'DASH01']);
        $this->actingAs($this->makeUser(['type' => 'client', 'client_id' => $client->id]));
        DB::table('departments')->insert([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'name' => 'Default Department',
            'code' => 'DEFAULT',
            'default' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $dashboard = app(DashboardPortal::class);
        $method = new ReflectionMethod(DashboardPortal::class, 'getHeaderActions');
        $actions = $method->invoke($dashboard);

        $this->assertCount(1, $actions);
        $this->assertSame('createTicket', $actions[0]->getName());
        $this->assertStringContainsString((string) now()->year, $dashboard->getTitle());
    }

    public function test_admin_and_portal_ticket_forms_build_schema_with_required_ticket_fields(): void
    {
        $adminSchema = AdminTicketForm::configure($this->makeSchema());
        $portalSchema = PortalTicketForm::configure($this->makeSchema());

        $adminFields = $this->schemaFieldNames($adminSchema);
        $portalFields = $this->schemaFieldNames($portalSchema);

        foreach (['subject', 'description', 'category_id', 'priority_id', 'status_id'] as $field) {
            $this->assertContains($field, $adminFields, "Admin TicketForm missing {$field}");
            $this->assertContains($field, $portalFields, "Portal TicketForm missing {$field}");
        }
    }

    public function test_admin_ticket_form_disables_subject_and_details_for_another_submitter(): void
    {
        $currentUser = $this->makeUser(['type' => 'employee']);
        $otherUser = $this->makeUser(['type' => 'employee']);
        $this->actingAs($currentUser);
        $record = new Ticket(['submitter_id' => $otherUser->id]);

        $schema = AdminTicketForm::configure($this->makeSchema()->record($record));
        $subjectSection = $this->findSection($schema, 'Subject & Description');
        $detailsSection = $this->findSection($schema, 'Ticket Details');

        $this->assertTrue($subjectSection->isDisabled());
        $this->assertTrue($detailsSection->isDisabled());
    }

    public function test_admin_ticket_form_keeps_subject_and_details_enabled_for_submitter(): void
    {
        $currentUser = $this->makeUser(['type' => 'employee']);
        $this->actingAs($currentUser);

        $record = new Ticket();

        // Isi langsung agar tidak terhalang aturan mass assignment.
        $record->submitter_id = $currentUser->id;

        $schema = AdminTicketForm::configure($this->makeSchema()->record($record));

        $subjectSection = $this->findSection($schema, 'Subject & Description');
        $detailsSection = $this->findSection($schema, 'Ticket Details');

        $this->assertFalse($subjectSection->isDisabled());
        $this->assertFalse($detailsSection->isDisabled());
    }

    public function test_portal_ticket_form_general_details_disabled_state_follows_status_default(): void
    {
        $this->actingAs($this->makeUser(['type' => 'client']));
        $defaultStatus = Status::create(['name' => 'Open', 'default' => true, 'is_closed' => false]);
        $nonDefaultStatus = Status::create(['name' => 'In Progress', 'default' => false, 'is_closed' => false]);

        $enabledSchema = PortalTicketForm::configure($this->makeSchema()->record(new Ticket(['status_id' => $defaultStatus->id])));
        $disabledSchema = PortalTicketForm::configure($this->makeSchema()->record(new Ticket(['status_id' => $nonDefaultStatus->id])));

        $this->assertFalse($this->findSection($enabledSchema, 'General Details')->isDisabled());
        $this->assertTrue($this->findSection($disabledSchema, 'General Details')->isDisabled());
    }

    public function test_portal_ticket_bar_chart_counts_only_current_clients_tickets_per_status(): void
    {
        $clientA = $this->makeClient(['code' => 'A001']);
        $clientB = $this->makeClient(['code' => 'B001']);
        $user = $this->makeUser(['type' => 'client', 'client_id' => $clientA->id]);
        $this->actingAs($user);
        $status = Status::create(['name' => 'Open', 'color' => null, 'order' => 1]);
        $this->insertTicket(['client_id' => $clientA->id, 'status_id' => $status->id, 'date_registered' => now()]);
        $this->insertTicket(['client_id' => $clientB->id, 'status_id' => $status->id, 'date_registered' => now()]);

        $data = $this->invokeProtected(new PortalTicketBarChart(), 'getData');

        $this->assertSame(['Open'], $data['labels']);
        $this->assertSame([1], $data['datasets'][0]['data']);
        $this->assertSame(['#3b82f6'], $data['datasets'][0]['backgroundColor']);
        $this->assertSame('bar', $this->invokeProtected(new PortalTicketBarChart(), 'getType'));
    }

    public function test_admin_ticket_bar_chart_counts_support_tickets_without_client_filter(): void
    {
        $clientA = $this->makeClient(['code' => 'A002']);
        $clientB = $this->makeClient(['code' => 'B002']);
        $user = $this->makeUser(['type' => 'employee']);
        $this->actingAs($user);
        $status = Status::create(['name' => 'Open', 'color' => '#123456', 'order' => 1]);
        $this->insertTicket(['client_id' => $clientA->id, 'status_id' => $status->id, 'date_registered' => now()]);
        $this->insertTicket(['client_id' => $clientB->id, 'status_id' => $status->id, 'date_registered' => now()]);

        $data = $this->invokeProtected(new AdminTicketBarChart(), 'getData');

        $this->assertSame([2], $data['datasets'][0]['data']);
        $this->assertSame(['#123456'], $data['datasets'][0]['backgroundColor']);
        $this->assertSame('bar', $this->invokeProtected(new AdminTicketBarChart(), 'getType'));
    }

    public function test_portal_ticket_line_chart_returns_twelve_months_and_filters_by_client(): void
    {
        $clientA = $this->makeClient(['code' => 'A003']);
        $clientB = $this->makeClient(['code' => 'B003']);
        $user = $this->makeUser(['type' => 'client', 'client_id' => $clientA->id]);
        $this->actingAs($user);
        $this->insertTicket(['client_id' => $clientA->id, 'date_registered' => now()->startOfMonth()]);
        $this->insertTicket(['client_id' => $clientB->id, 'date_registered' => now()->startOfMonth()]);

        $data = $this->invokeProtected(new PortalTicketLineChart(), 'getData');

        $this->assertCount(12, $data['labels']);
        $this->assertCount(12, $data['datasets'][0]['data']);
        $this->assertSame(1, $data['datasets'][0]['data'][now()->month - 1]);
        $this->assertSame('line', $this->invokeProtected(new PortalTicketLineChart(), 'getType'));
    }

    public function test_admin_ticket_line_chart_returns_twelve_months_without_client_filter(): void
    {
        $clientA = $this->makeClient(['code' => 'A004']);
        $clientB = $this->makeClient(['code' => 'B004']);
        $user = $this->makeUser(['type' => 'employee']);
        $this->actingAs($user);
        $this->insertTicket(['client_id' => $clientA->id, 'date_registered' => now()->startOfMonth()]);
        $this->insertTicket(['client_id' => $clientB->id, 'date_registered' => now()->startOfMonth()]);

        $data = $this->invokeProtected(new AdminTicketLineChart(), 'getData');

        $this->assertCount(12, $data['labels']);
        $this->assertCount(12, $data['datasets'][0]['data']);
        $this->assertSame(2, $data['datasets'][0]['data'][now()->month - 1]);
        $this->assertSame('line', $this->invokeProtected(new AdminTicketLineChart(), 'getType'));
    }

    public function test_ticket_stats_overview_builds_one_stat_per_status(): void
    {
        $this->actingAs($this->makeUser(['type' => 'employee']));
        Status::create(['name' => 'Open', 'default' => true, 'is_closed' => false, 'order' => 1]);
        Status::create(['name' => 'Closed', 'default' => false, 'is_closed' => true, 'order' => 2]);

        if (Filament::getPanel('admin')) {
            Filament::setCurrentPanel(Filament::getPanel('admin'));
        }

        if (! Route::has('filament.admin.resources.tickets.index')) {
            $this->markTestSkipped('Admin TicketResource index route is not registered in this test bootstrap.');
        }

        $stats = $this->invokeProtected(new TicketStatsOverview(), 'getStats');

        $this->assertCount(2, $stats);
        $this->assertContainsOnlyInstancesOf(Stat::class, $stats);
    }

    public function test_ticket_stats_overview_builds_stats_for_client_role_too(): void
    {
        $client = $this->makeClient();
        $this->actingAs($this->makeUser(['type' => 'client', 'client_id' => $client->id]));
        Status::create(['name' => 'Open', 'default' => true, 'is_closed' => false, 'order' => 1]);

        if (Filament::getPanel('admin')) {
            Filament::setCurrentPanel(Filament::getPanel('admin'));
        }

        if (! Route::has('filament.admin.resources.tickets.index')) {
            $this->markTestSkipped('Admin TicketResource index route is not registered in this test bootstrap.');
        }

        $stats = $this->invokeProtected(new TicketStatsOverview(), 'getStats');

        $this->assertCount(1, $stats);
        $this->assertContainsOnlyInstancesOf(Stat::class, $stats);
    }

    private function findSection(Schema $schema, string $heading): Section
    {
        $walk = function ($currentSchema) use (&$walk, $heading): ?Section {
            foreach ($currentSchema->getComponents(withHidden: true) as $component) {
                if ($component instanceof Section && $component->getHeading() === $heading) {
                    return $component;
                }

                if (method_exists($component, 'getChildSchemas')) {
                    foreach ($component->getChildSchemas(withHidden: true) as $childSchema) {
                        $found = $walk($childSchema);
                        if ($found) {
                            return $found;
                        }
                    }
                }
            }

            return null;
        };

        $section = $walk($schema);
        $this->assertInstanceOf(Section::class, $section, "Section {$heading} was not found.");

        return $section;
    }

    private function schemaFieldNames($schema): array
    {
        $names = [];

        foreach ($schema->getFlatComponents() as $component) {
            if ($component instanceof \Filament\Forms\Components\Repeater) {
                continue;
            }

            if (method_exists($component, 'getName')) {
                $name = $component->getName();

                if (is_string($name) && $name !== '') {
                    $names[] = $name;
                }
            }
        }

        return array_values(array_unique($names));
    }

    private function invokeProtected(object $object, string $methodName): mixed
    {
        $method = new ReflectionMethod($object, $methodName);

        return $method->invoke($object);
    }
}
```

---

## 4. Penjelasan Detail Per Baris Kode

### Bagian Awal: Namespace, Import Dependency & Deklarasi Kelas (`Baris 1–32`)

* **Baris `1–3` (`<?php` & `namespace Tests\Feature;`):** Mendeklarasikan file PHP dan menempatkan kelas pengujian ke dalam namespace `Tests\Feature`.
* **Baris `5–18` (`use App\...`):** Mengimpor kelas-kelas inti aplikasi yang akan dibedah logikanya:
  * Halaman & Form Filament (`TicketBoard`, `DashboardPortal`, `PortalTicketForm`, `AdminTicketForm`).
  * Widget grafik untuk panel Admin dan Portal (`AdminTicketBarChart`, `AdminTicketLineChart`, `PortalTicketBarChart`, `PortalTicketLineChart`) serta kartu statistik (`TicketStatsOverview`).
  * Tiga middleware keamanan (`IsActive`, `IsAdmin`, `IsClient`) dan Eloquent Model (`Status`, `Ticket`).
* **Baris `19–30` (`use Filament\...`, `Illuminate\...`, `ReflectionMethod`, `Board`, `WhiteboxTestCase`):** Mengimpor kelas komponen skema Filament (`Section`, `Schema`), fasad Laravel (`Auth`, `DB`, `Gate`, `Route`), `ReflectionMethod` PHP untuk mengakses method `protected`, komponen kanban `Relaticle\Flowforge\Board`, serta kelas induk `WhiteboxTestCase`.
* **Baris `32` (`class AccessAndUiWhiteboxTest extends WhiteboxTestCase`):** Mewarisi `WhiteboxTestCase` sehingga setiap test otomatis mendapatkan database SQLite `:memory:` bersih, rute cadangan, dan *helper* seperti `makeUser()`, `makeClient()`, `makeSchema()`, dan `insertTicket()`.

---

### Bagian 1: Pengujian Middleware Keamanan (`Baris 34–115`)

* **Baris `34–42` (`test_is_active_allows_active_employee`):** Membuat user `employee` aktif, menjalankan `IsActive::handle()` dengan closure `fn () => response('passed')`, dan memverifikasi respons `'passed'`.
* **Baris `44–53` (`test_is_active_allows_active_client_with_active_client_record`):** Membuat perusahaan klien aktif (`is_active = true`) beserta user kliennya, lalu memastikan middleware mengizinkan akses.
* **Baris `55–65` (`test_is_active_blocks_client_when_client_record_is_inactive`):** Membuat perusahaan klien nonaktif (`is_active = false`) dengan user klien aktif; memverifikasi bahwa `IsActive` mengembalikan status HTTP `302` (redirect) dan langsung memutus sesi login (`Auth::check()` bernilai `false`).
* **Baris `67–76` (`test_is_active_blocks_inactive_employee`):** Memastikan `employee` dengan `is_active = false` diblokir (`302`) dan sesi autentikasinya dihapus.
* **Baris `78–85` (`test_is_active_blocks_unauthenticated_request`):** Memanggil `Auth::logout()` untuk menyimulasikan pengunjung anonim (*guest*) dan memastikan middleware mengembalikan status `302`.
* **Baris `87–100` (`test_is_admin_allows_employee_and_redirects_non_employee`):** Menguji dua cabang logika pada `IsAdmin`: mengizinkan user bertipe `'employee'` (`'admin'`) dan me-redirect user bertipe `'client'` (`302`) menuju `url('/portal')`.
* **Baris `102–115` (`test_is_client_allows_client_and_redirects_non_client`):** Menguji dua cabang logika pada `IsClient`: mengizinkan user bertipe `'client'` (`'portal'`) dan me-redirect user bertipe `'employee'` (`302`) menuju `url('/admin')`.

---

### Bagian 2: Pengujian Query, Kolom & Gate `TicketBoard` (`Baris 117–179`)

* **Baris `117–130` (`test_ticket_board_query_returns_all_support_tickets_when_gate_allows_access`):** Menyisipkan 2 tiket `support` dan 1 tiket `implementation`, mendefinisikan `Gate::define('ticketboard.all', fn () => true)`, lalu memverifikasi bahwa `getEloquentQuery()` mengembalikan tepat 2 tiket dan semuanya bertipe `'support'`.
* **Baris `132–146` (`test_ticket_board_query_limits_tickets_to_assigned_pic_without_all_gate`):** Menyisipkan 2 tiket `support` untuk dua pegawai berbeda pada tabel pivot `ticket_users`, menetapkan `ticketboard.all` ke `false`, dan memastikan query hanya mengembalikan 1 tiket milik pegawai yang sedang login.
* **Baris `148–164` (`test_ticket_board_builds_columns_and_permission_dependent_actions`):** Membuat dua record `Status` (`Open` urutan 1 dan `Closed` urutan 2), lalu memanggil `$page->board(Board::make($page))` untuk memastikan papan membentuk 2 kolom dengan label berurutan `['Open', 'Closed']`, baik saat gate `ticketboard.edit` bernilai `true` maupun `false`.
* **Baris `166–179` (`test_ticket_board_declares_expected_gates_and_access_check`):** Memeriksa bahwa `defineGates()` mendaftarkan kunci `ticketboard.index`, `ticketboard.all`, dan `ticketboard.edit`, serta memastikan nilai kembalian `TicketBoard::canAccess()` berubah mengikuti status gate `ticketboard.index`.

---

### Bagian 3: Pengujian Dashboard Portal & Aturan Skema Form (`Baris 181–259`)

* **Baris `181–199` (`test_dashboard_portal_builds_create_ticket_action_and_year_title`):** Menyiapkan akun klien dan departemen default, menggunakan `ReflectionMethod` untuk memanggil method `getHeaderActions()` pada `DashboardPortal`, lalu memverifikasi adanya 1 aksi bernama `'createTicket'` serta tahun berjalan pada `getTitle()`.
* **Baris `201–213` (`test_admin_and_portal_ticket_forms_build_schema_with_required_ticket_fields`):** Mengonfigurasi `AdminTicketForm` dan `PortalTicketForm` pada objek `makeSchema()`, lalu mengecek lewat `schemaFieldNames()` bahwa kelima field wajib (`subject`, `description`, `category_id`, `priority_id`, `status_id`) tersedia di kedua form.
* **Baris `215–227` (`test_admin_ticket_form_disables_subject_and_details_for_another_submitter`):** Membuat tiket dengan `submitter_id` milik pegawai lain, lalu memverifikasi bahwa section `'Subject & Description'` dan `'Ticket Details'` pada `AdminTicketForm` berstatus `isDisabled() === true`.
* **Baris `229–246` (`test_admin_ticket_form_keeps_subject_and_details_enabled_for_submitter`):** Mengisi properti `$record->submitter_id` secara langsung dengan ID pegawai yang sedang login, lalu memastikan kedua section tersebut tetap aktif (`isDisabled() === false`).
* **Baris `248–259` (`test_portal_ticket_form_general_details_disabled_state_follows_status_default`):** Membandingkan dua state tiket pada `PortalTicketForm`: section `'General Details'` tetap aktif saat tiket berstatus default (`Open`, `default = true`) dan otomatis terkunci (`disabled`) saat status tiket berubah menjadi non-default (`In Progress`, `default = false`).

---

### Bagian 4: Pengujian Kalkulasi Grafik & Widget Statistik (`Baris 261–369`)

* **Baris `261–277` (`test_portal_ticket_bar_chart_counts_only_current_clients_tickets_per_status`):** Menyisipkan masing-masing 1 tiket untuk `clientA` dan `clientB` pada status `Open` (dengan `color = null`), memanggil `getData()` pada `PortalTicketBarChart`, dan memastikan hanya tiket milik `clientA` yang terhitung (`[1]`) dengan warna default `'#3b82f6'` serta tipe grafik `'bar'`.
* **Baris `279–294` (`test_admin_ticket_bar_chart_counts_support_tickets_without_client_filter`):** Menyisipkan 2 tiket untuk dua klien berbeda pada status `Open` (`color = '#123456'`) dan memverifikasi bahwa `AdminTicketBarChart` menjumlahkan seluruh tiket (`[2]`) dengan warna `'#123456'`.
* **Baris `296–311` (`test_portal_ticket_line_chart_returns_twelve_months_and_filters_by_client`):** Memastikan `PortalTicketLineChart::getData()` menghasilkan 12 label bulan dan 12 titik data, dengan indeks bulan berjalan (`now()->month - 1`) bernilai `1` (khusus tiket `clientA`).
* **Baris `313–328` (`test_admin_ticket_line_chart_returns_twelve_months_without_client_filter`):** Memastikan `AdminTicketLineChart::getData()` menghasilkan 12 label bulan dan 12 titik data dengan indeks bulan berjalan bernilai `2` (gabungan tiket `clientA` dan `clientB`).
* **Baris `330–349` (`test_ticket_stats_overview_builds_one_stat_per_status`):** Membuat 2 status (`Open`, `Closed`), mengecek ketersediaan rute `filament.admin.resources.tickets.index` (atau melewati test dengan `markTestSkipped` jika rute belum ter-register), lalu memanggil `TicketStatsOverview::getStats()` dan memastikan hasilnya berisi 2 instance `Stat`.
* **Baris `351–369` (`test_ticket_stats_overview_builds_stats_for_client_role_too`):** Menguji widget `TicketStatsOverview` saat user yang terautentikasi bertipe `'client'` dengan 1 status (`Open`), dan memverifikasi kembalian 1 instance `Stat`.

---

### Bagian 5: Helper Internal Kelas (`Baris 371–422`)

* **Baris `371–394` (`findSection(Schema $schema, string$heading)`):** Menelusuri pohon komponen skema Filament secara rekursif (termasuk *child schemas* dan komponen tersembunyi via `withHidden: true`) untuk menemukan objek `Section` yang memiliki judul `$heading` yang sesuai. * **Baris `396–414` (`schemaFieldNames($schema)`):** Mengiterasi `getFlatComponents()` pada skema, melewati komponen `Repeater`, lalu mengumpulkan seluruh nama field unik yang tidak kosong ke dalam array.
* **Baris `416–421` (`invokeProtected(object $object, string$methodName)`):** Memanfaatkan `ReflectionMethod` bawaan PHP untuk mengeksekusi method dengan visibilitas `protected` (seperti `getData()`, `getType()`, `getStats()`, dan `getHeaderActions()`) secara langsung pada pengujian *white box*.
