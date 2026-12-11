# Dokumentasi Automation White Box Testing — Role Client (`ClientAutomationTest.php`)

Dokumentasi ini berisi kode lengkap serta penjelasan **per baris** untuk pengujian otomatis (*Automation White Box Testing*) pada **Role Client** di panel Portal Filament (`SupportTicketingSystem`). Pengujian menerapkan pendekatan **Keyword-Driven Testing** berstandar **ISO/IEC/IEEE 29119-5:2024** dengan isolasi database virtual **SQLite `:memory:`**.

---

## Cara Menjalankan Pengujian

1. **Menjalankan seluruh test case Role Client (17 skenario):**
   ```bash
   php artisan test tests/Feature/Client/ClientAutomationTest.php --testdox
   ```

2. **Menjalankan satu test case spesifik berdasarkan Test Case ID:**
   ```bash
   php artisan test tests/Feature/Client/ClientAutomationTest.php --filter=ATC_CL_LOGIN_01 --testdox
   ```

3. **Menjalankan per kelompok fitur:**
   ```bash
   # Seluruh pengujian Login & Middleware IsActive (ATC-CL-LOGIN-01 s.d. 05)
   php artisan test tests/Feature/Client/ClientAutomationTest.php --filter=ATC_CL_LOGIN --testdox

   # Seluruh pengujian Buat & Submit Ticket (ATC-CL-TICKET-01 s.d. 05)
   php artisan test tests/Feature/Client/ClientAutomationTest.php --filter=ATC_CL_TICKET --testdox

   # Seluruh pengujian Lihat Status Ticket (ATC-CL-STATUS-01 s.d. 03)
   php artisan test tests/Feature/Client/ClientAutomationTest.php --filter=ATC_CL_STATUS --testdox

   # Seluruh pengujian Rating & Feedback (ATC-CL-RATING-01 s.d. 03)
   php artisan test tests/Feature/Client/ClientAutomationTest.php --filter=ATC_CL_RATING --testdox

   # Pengujian Logout (ATC-CL-LOGOUT-01)
   php artisan test tests/Feature/Client/ClientAutomationTest.php --filter=ATC_CL_LOGOUT --testdox
   ```

---

## Kode Lengkap (`tests/Feature/Client/ClientAutomationTest.php`)

```php
<?php

namespace Tests\Feature\Client;

use App\Filament\Portal\Pages\TicketRatings;
use App\Filament\Portal\Resources\Tickets\Pages\CreateTicket;
use App\Filament\Portal\Resources\Tickets\Pages\ListTickets;
use App\Http\Middleware\IsActive;
use App\Models\Category;
use App\Models\Clients;
use App\Models\Departments;
use App\Models\Priority;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\TicketSequence;
use App\Models\User;
use App\Notifications\TicketStatusUpdatedNotification;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification as LaravelNotification;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class ClientAutomationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    

        Filament::setCurrentPanel(Filament::getPanel('portal'));
        $this->prepareInMemorySchema();
    }

    /**
- =========================================================================
- BAGIAN A: INISIALISASI SKEMA DATABASE SEMENTARA (SQLite :memory:)
- =========================================================================
     */
    private function prepareInMemorySchema(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'type')) {
                $table->string('type')->default('client');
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
                $table->integer('mandays')->nullable();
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

        if (!Schema::hasTable('hexa_roles')) {
            Schema::create('hexa_roles', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->json('access')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('hexa_role_user')) {
            Schema::create('hexa_role_user', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('role_id');
                $table->unsignedBigInteger('user_id');
                $table->timestamps();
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
    private function kwCreateClientCompany(bool $isActive = true, string $code = 'PT-ABC'): Clients
    {
        return Clients::create([
            'name' => 'PT Mitra Continuum',
            'code' => $code,
            'is_active' => $isActive,
        ]);
    }

    private function kwCreateClientUser(
        Clients $client,
        string $email = 'client@example.com',
        string $password = 'password123',
        bool $isActive = true
    ): User {
        return User::factory()->create([
            'name' => 'Client User',
            'email' => $email,
            'password' => Hash::make($password),
            'type' => 'client',
            'client_id' => $client->id,
            'is_active' => $isActive,
        ]);
    }

    private function kwCreateEmployeeUser(string $email = 'staff@example.com'): User
    {
        return User::factory()->create([
            'name' => 'Staff PIC',
            'email' => $email,
            'password' => Hash::make('password123'),
            'type' => 'employee',
            'is_active' => true,
        ]);
    }

    private function kwSeedMasterTicketData(bool $attachPic = true): array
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

        $statusClosed = Status::create([
            'name' => 'Closed',
            'color' => 'success',
            'default' => false,
            'order' => 2,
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

        $pic = null;
        if ($attachPic) {
            $pic = $this->kwCreateEmployeeUser();
            $category->pics()->attach($pic->id);
        }

        return compact('department', 'statusOpen', 'statusClosed', 'priority', 'category', 'pic');
    }

    private function kwCreateTicketRecord(array $attributes): Ticket
    {
        return Ticket::create($attributes);
    }

    // Keyword Action (Autentikasi & Middleware)
    private function kwAttemptPortalLogin(string $email, string $password)
    {
        return Livewire::test(Login::class)
            ->fillForm([
                'email' => $email,
                'password' => $password,
            ])
            ->call('authenticate');
    }

    private function kwProcessIsActiveMiddleware(User $user, string $url = '/portal')
    {
        $this->actingAs($user);

        $middleware = new IsActive();
        $request = Request::create($url, 'GET');
        $request->setLaravelSession(app('session.store'));

        return $middleware->handle($request, fn() => response('OK'));
    }

    private function kwAttemptPortalLogout()
    {
        $previousEnv = config('app.env');
        config(['app.env' => 'local']);

        try {
            return $this->withoutMiddleware([
                VerifyCsrfToken::class,
                ValidateCsrfToken::class,
            ])->post(route('filament.portal.auth.logout'));
        } finally {
            config(['app.env' => $previousEnv]);
        }
    }

    // Keyword Action (Ticket & Rating)
    private function kwFillPortalTicketForm(array $formData)
    {
        // Konversi string description ke struktur array TipTap milik RichEditor Filament v4
        if (!empty($formData['description']) && is_string($formData['description'])) {
            $formData['description'] = [
                'type' => 'doc',
                'content' => [
                    [
                        'type' => 'paragraph',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => strip_tags($formData['description']),
                            ],
                        ],
                    ],
                ],
            ];
        }

        return Livewire::test(CreateTicket::class)
            ->fillForm($formData);
    }

    private function kwSubmitPortalTicket(array $formData)
    {
        return $this->kwFillPortalTicketForm($formData)
            ->call('create');
    }

    private function kwOpenClientTicketList()
    {
        return Livewire::test(ListTickets::class);
    }

    private function kwSubmitTicketRating(Ticket $ticket, array $ratingData)
    {
        return Livewire::test(TicketRatings::class)
            ->callTableAction('ratings', $ticket, data: $ratingData);
    }

    /**
- =========================================================================
- BAGIAN C: TEST CASES ROLE CLIENT (100% KEYWORD-DRIVEN EXECUTION)
- =========================================================================
     */

    public function test_ATC_CL_LOGIN_01_client_can_login_with_valid_credentials(): void
    {
        // Given
        $client = $this->kwCreateClientCompany(true);
        $user = $this->kwCreateClientUser($client, 'client@example.com', 'password123', true);

        // When
        $component = $this->kwAttemptPortalLogin('client@example.com', 'password123');

        // Then
        $component->assertHasNoFormErrors()->assertRedirect('/portal');
        $this->assertAuthenticatedAs($user);
    }

    public function test_ATC_CL_LOGIN_02_login_fails_when_password_is_incorrect(): void
    {
        // Given
        $client = $this->kwCreateClientCompany(true);
        $this->kwCreateClientUser($client, 'client@example.com', 'password123', true);

        // When
        $component = $this->kwAttemptPortalLogin('client@example.com', 'wrong-password');

        // Then
        $component->assertHasFormErrors(['email'])->assertNoRedirect();
        $this->assertGuest();
    }

    public function test_ATC_CL_LOGIN_03_login_fails_when_email_is_unregistered(): void
    {
        // Given: Email tidak terdaftar

        // When
        $component = $this->kwAttemptPortalLogin('unregistered@example.com', 'anypassword');

        // Then
        $component->assertHasFormErrors(['email'])->assertNoRedirect();
        $this->assertGuest();
    }

    public function test_ATC_CL_LOGIN_04_is_active_middleware_blocks_inactive_client_user(): void
    {
        // Given
        $client = $this->kwCreateClientCompany(true);
        $inactiveUser = $this->kwCreateClientUser($client, 'inactive@example.com', 'password123', false);

        // When
        $response = $this->kwProcessIsActiveMiddleware($inactiveUser);

        // Then
        $this->assertGuest();
        $this->assertTrue($response->isRedirect());
        Notification::assertNotified('Access Denied');
    }

    public function test_ATC_CL_LOGIN_05_is_active_middleware_blocks_user_when_client_company_is_inactive(): void
    {
        // Given
        $inactiveClient = $this->kwCreateClientCompany(false);
        $user = $this->kwCreateClientUser($inactiveClient, 'client@example.com', 'password123', true);

        // When
        $response = $this->kwProcessIsActiveMiddleware($user);

        // Then
        $this->assertGuest();
        $this->assertTrue($response->isRedirect());
    }

    public function test_ATC_CL_TICKET_01_client_can_fill_ticket_form_with_hidden_defaults(): void
    {
        // Given
        $client = $this->kwCreateClientCompany(true);
        $user = $this->kwCreateClientUser($client);
        $master = $this->kwSeedMasterTicketData(false);
        $this->actingAs($user);

        // When
        $component = $this->kwFillPortalTicketForm([
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'subject' => 'Kendala Koneksi VPN Kantor Cabang',
            'description' => '<p>Tidak dapat terhubung ke server VPN sejak pagi.</p>',
        ]);

        // Then
        $component->assertHasNoFormErrors()
            ->assertFormSet([
                'type' => 'support',
                'client_id' => $client->id,
                'department_id' => $master['department']->id,
                'status_id' => $master['statusOpen']->id,
                'category_id' => $master['category']->id,
                'priority_id' => $master['priority']->id,
                'subject' => 'Kendala Koneksi VPN Kantor Cabang',
            ]);
    }

    public function test_ATC_CL_TICKET_02_ticket_saved_with_existing_sequence_and_notifies_pic(): void
    {
        // Given
        $client = $this->kwCreateClientCompany(true, 'CTM');
        $user = $this->kwCreateClientUser($client);
        $master = $this->kwSeedMasterTicketData(true);

        $currentYear = now()->format('Y');
        $shortYear = now()->format('y');

        $sequence = TicketSequence::create([
            'prefix' => 'ID',
            'year' => $currentYear,
            'last_sequence' => 10,
            'start_date' => now()->startOfYear()->toDateString(),
            'end_date' => now()->endOfYear()->toDateString(),
        ]);

        $this->actingAs($user);

        // When
        $component = $this->kwSubmitPortalTicket([
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'subject' => 'Permintaan Reset Password Email',
            'description' => '<p>Mohon bantu reset akun email divisi operasional.</p>',
        ]);

        // Then
        $component->assertHasNoFormErrors();

        $expectedTicketCode = sprintf('ID%s-000011', $shortYear);
        $ticket = Ticket::where('ticket_id', $expectedTicketCode)->first();

        $this->assertNotNull($ticket);
        $this->assertEquals("[CTM] - {$expectedTicketCode} - Permintaan Reset Password Email", $ticket->full_subject);
        $this->assertEquals($user->id, $ticket->submitter_id);
        $this->assertNotNull($ticket->date_registered);
        $this->assertEquals(11, $sequence->fresh()->last_sequence);

        $this->assertDatabaseHas('ticket_users', [
            'ticket_id' => $ticket->id,
            'user_id' => $master['pic']->id,
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $master['pic']->id,
        ]);
    }

    public function test_ATC_CL_TICKET_03_ticket_saved_creates_new_sequence_when_none_exists(): void
    {
        // Given
        $client = $this->kwCreateClientCompany(true, 'ABC');
        $user = $this->kwCreateClientUser($client);
        $master = $this->kwSeedMasterTicketData(false);
        $this->actingAs($user);

        $currentYear = now()->format('Y');
        $shortYear = now()->format('y');

        // When
        $component = $this->kwSubmitPortalTicket([
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'subject' => 'Instalasi Aplikasi Baru',
            'description' => '<p>Butuh instalasi software akuntansi pada PC admin.</p>',
        ]);

        // Then
        $component->assertHasNoFormErrors();

        $this->assertDatabaseHas('ticket_sequences', [
            'prefix' => 'ID',
            'year' => $currentYear,
            'last_sequence' => 1,
        ]);

        $expectedTicketCode = sprintf('ID%s-000001', $shortYear);
        $this->assertDatabaseHas('tickets', [
            'ticket_id' => $expectedTicketCode,
            'subject' => 'Instalasi Aplikasi Baru',
        ]);
    }

    public function test_ATC_CL_TICKET_04_ticket_submission_fails_when_required_field_is_empty(): void
    {
        // Given
        $client = $this->kwCreateClientCompany(true);
        $user = $this->kwCreateClientUser($client);
        $master = $this->kwSeedMasterTicketData(false);
        $this->actingAs($user);

        // When
        $component = $this->kwSubmitPortalTicket([
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'subject' => '',
            'description' => '<p>Deskripsi terisi namun subjek kosong.</p>',
        ]);

        // Then
        $component->assertHasFormErrors(['subject' => 'required']);
        $this->assertDatabaseCount('tickets', 0);
        $this->assertDatabaseCount('ticket_sequences', 0);
    }

    public function test_ATC_CL_TICKET_05_ticket_submission_fails_when_subject_exceeds_max_length(): void
    {
        // Given
        $client = $this->kwCreateClientCompany(true);
        $user = $this->kwCreateClientUser($client);
        $master = $this->kwSeedMasterTicketData(false);
        $this->actingAs($user);

        $longSubject = str_repeat('A', 256);

        // When
        $component = $this->kwSubmitPortalTicket([
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'subject' => $longSubject,
            'description' => '<p>Deskripsi valid.</p>',
        ]);

        // Then
        $component->assertHasFormErrors(['subject' => 'max']);
        $this->assertDatabaseCount('tickets', 0);
        $this->assertDatabaseCount('ticket_sequences', 0);
    }

    public function test_ATC_CL_STATUS_01_client_can_view_closed_tickets_in_list(): void
    {
        // Given
        $client = $this->kwCreateClientCompany(true);
        $user = $this->kwCreateClientUser($client);
        $master = $this->kwSeedMasterTicketData(false);
        $this->actingAs($user);

        $closedTicket = $this->kwCreateTicketRecord([
            'client_id' => $client->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusClosed']->id,
            'subject' => 'Ticket Selesai Ditangani',
            'description' => 'Selesai',
            'type' => 'support',
            'is_closed' => true,
        ]);

        // When
        $table = $this->kwOpenClientTicketList();

        // Then
        $table->assertCanSeeTableRecords([$closedTicket]);
        $this->assertTrue((bool) $closedTicket->fresh()->is_closed);
        $this->assertEquals('Closed', $closedTicket->status->name);
    }

    public function test_ATC_CL_STATUS_02_client_can_view_open_tickets_in_list(): void
    {
        // Given
        $client = $this->kwCreateClientCompany(true);
        $user = $this->kwCreateClientUser($client);
        $master = $this->kwSeedMasterTicketData(false);
        $this->actingAs($user);

        $openTicket = $this->kwCreateTicketRecord([
            'client_id' => $client->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'subject' => 'Ticket Masih Diproses',
            'description' => 'Dalam proses',
            'type' => 'support',
            'is_closed' => false,
        ]);

        // When
        $table = $this->kwOpenClientTicketList();

        // Then
        $table->assertCanSeeTableRecords([$openTicket]);
        $this->assertFalse((bool) $openTicket->fresh()->is_closed);
        $this->assertEquals('Open', $openTicket->status->name);
    }

    public function test_ATC_CL_STATUS_03_client_cannot_see_other_clients_or_non_support_tickets(): void
    {
        // Given
        $clientA = $this->kwCreateClientCompany(true, 'CL-A');
        $clientB = $this->kwCreateClientCompany(true, 'CL-B');
        $userA = $this->kwCreateClientUser($clientA, 'usera@example.com');
        $master = $this->kwSeedMasterTicketData(false);
        $this->actingAs($userA);

        $otherClientTicket = $this->kwCreateTicketRecord([
            'client_id' => $clientB->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'subject' => 'Ticket Milik Client B',
            'description' => 'Rahasia Client B',
            'type' => 'support',
        ]);

        $implementationTicket = $this->kwCreateTicketRecord([
            'client_id' => $clientA->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusOpen']->id,
            'subject' => 'Ticket Tipe Implementation',
            'description' => 'Bukan support',
            'type' => 'implementation',
        ]);

        // When
        $table = $this->kwOpenClientTicketList();

        // Then
        $table->assertCanNotSeeTableRecords([$otherClientTicket, $implementationTicket]);
    }

    public function test_ATC_CL_RATING_01_client_can_submit_rating_and_feedback_on_closed_ticket(): void
    {
        // Given
        LaravelNotification::fake();

        $client = $this->kwCreateClientCompany(true);
        $user = $this->kwCreateClientUser($client);
        $master = $this->kwSeedMasterTicketData(false);
        $this->actingAs($user);

        $closedTicket = $this->kwCreateTicketRecord([
            'client_id' => $client->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusClosed']->id,
            'subject' => 'Ticket Siap Dinilai',
            'description' => 'Selesai',
            'type' => 'support',
            'is_closed' => true,
        ]);

        // When
        $component = $this->kwSubmitTicketRating($closedTicket, [
            'rate' => 5,
            'rate_desc' => 'Penanganan sangat cepat dan solutif.',
        ]);

        // Then
        $component->assertHasNoTableActionErrors()
            ->assertNotified('Ticket ratings updated successfully!');

        $this->assertDatabaseHas('tickets', [
            'id' => $closedTicket->id,
            'rate' => 5,
            'rate_desc' => 'Penanganan sangat cepat dan solutif.',
        ]);

        LaravelNotification::assertNotSentTo($user, TicketStatusUpdatedNotification::class);
    }

    public function test_ATC_CL_RATING_02_rating_submission_fails_when_rate_desc_is_empty(): void
    {
        // Given
        $client = $this->kwCreateClientCompany(true);
        $user = $this->kwCreateClientUser($client);
        $master = $this->kwSeedMasterTicketData(false);
        $this->actingAs($user);

        $closedTicket = $this->kwCreateTicketRecord([
            'client_id' => $client->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusClosed']->id,
            'subject' => 'Ticket Validasi Deskripsi Rating',
            'description' => 'Selesai',
            'type' => 'support',
            'is_closed' => true,
            'rate' => null,
            'rate_desc' => null,
        ]);

        // When
        $component = $this->kwSubmitTicketRating($closedTicket, [
            'rate' => 4,
            'rate_desc' => '',
        ]);

        // Then
        $component->assertHasTableActionErrors(['rate_desc' => 'required']);
        $this->assertNull($closedTicket->fresh()->rate);
        $this->assertNull($closedTicket->fresh()->rate_desc);
    }

    public function test_ATC_CL_RATING_03_rating_submission_fails_when_rate_is_empty(): void
    {
        // Given
        $client = $this->kwCreateClientCompany(true);
        $user = $this->kwCreateClientUser($client);
        $master = $this->kwSeedMasterTicketData(false);
        $this->actingAs($user);

        $closedTicket = $this->kwCreateTicketRecord([
            'client_id' => $client->id,
            'department_id' => $master['department']->id,
            'category_id' => $master['category']->id,
            'priority_id' => $master['priority']->id,
            'status_id' => $master['statusClosed']->id,
            'subject' => 'Ticket Validasi Nilai Rating',
            'description' => 'Selesai',
            'type' => 'support',
            'is_closed' => true,
            'rate' => null,
            'rate_desc' => null,
        ]);

        // When
        $component = $this->kwSubmitTicketRating($closedTicket, [
            'rate' => null,
            'rate_desc' => 'Ulasan terisi namun nilai bintang kosong.',
        ]);

        // Then
        $component->assertHasTableActionErrors(['rate' => 'required']);
        $this->assertNull($closedTicket->fresh()->rate);
        $this->assertNull($closedTicket->fresh()->rate_desc);
    }

    public function test_ATC_CL_LOGOUT_01_client_can_logout_from_portal_and_session_is_cleared(): void
    {
        // Given
        $client = $this->kwCreateClientCompany(true);
        $user = $this->kwCreateClientUser($client);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);

        // When
        $response = $this->kwAttemptPortalLogout();

        // Then
        $this->assertGuest();
        $response->assertRedirect(route('filament.portal.auth.login'));

        $this->followingRedirects()->get('/portal')->assertOk();
        $this->assertGuest();
    }
}
```

---

## Ringkasan Pemetaan Test Case Per Baris

| No | Test Case ID | Rentang Baris | Nama Method | Jalur Logika & Hasil Assertion |
| --- | --- | --- | --- | --- |
| 1 | `ATC-CL-LOGIN-01` | Baris 407–419 | `test_ATC_CL_LOGIN_01_client_can_login_with_valid_credentials` | Login kredensial valid -> redirect ke `/portal` & sesi terautentikasi. |
| 2 | `ATC-CL-LOGIN-02` | Baris 421–433 | `test_ATC_CL_LOGIN_02_login_fails_when_password_is_incorrect` | Password salah -> error validasi `email`, tanpa redirect, sesi tetap `guest`. |
| 3 | `ATC-CL-LOGIN-03` | Baris 435–445 | `test_ATC_CL_LOGIN_03_login_fails_when_email_is_unregistered` | Email tidak terdaftar -> error validasi `email`, tanpa redirect, sesi tetap `guest`. |
| 4 | `ATC-CL-LOGIN-04` | Baris 447–460 | `test_ATC_CL_LOGIN_04_is_active_middleware_blocks_inactive_client_user` | `users.is_active = false` -> `IsActive` memutus sesi (`guest`), redirect, kirim notifikasi `"Access Denied"`. |
| 5 | `ATC-CL-LOGIN-05` | Baris 462–474 | `test_ATC_CL_LOGIN_05_is_active_middleware_blocks_user_when_client_company_is_inactive` | `clients.is_active = false` -> `IsActive` memutus sesi (`guest`) & mengembalikan redirect. |
| 6 | `ATC-CL-TICKET-01` | Baris 476–503 | `test_ATC_CL_TICKET_01_client_can_fill_ticket_form_with_hidden_defaults` | Pengisian form `CreateTicket` mengisi field tersembunyi default (`type`, `client_id`, `department_id`, `status_id`). |
| 7 | `ATC-CL-TICKET-02` | Baris 505–552 | `test_ATC_CL_TICKET_02_ticket_saved_with_existing_sequence_and_notifies_pic` | Sequence tahun berjalan ada -> `last_sequence` bertambah +1, `full_subject` terformat, PIC disinkronkan & dinotifikasi. |
| 8 | `ATC-CL-TICKET-03` | Baris 554–587 | `test_ATC_CL_TICKET_03_ticket_saved_creates_new_sequence_when_none_exists` | Sequence belum ada -> otomatis membuat `TicketSequence` baru (`prefix = ID`, `last_sequence = 1`, kode `ID{yy}-000001`). |
| 9 | `ATC-CL-TICKET-04` | Baris 589–609 | `test_ATC_CL_TICKET_04_ticket_submission_fails_when_required_field_is_empty` | `subject` kosong -> gagal validasi `required`, `tickets` & `ticket_sequences` tetap 0 baris. |
| 10 | `ATC-CL-TICKET-05` | Baris 611–633 | `test_ATC_CL_TICKET_05_ticket_submission_fails_when_subject_exceeds_max_length` | `subject` 256 karakter -> gagal validasi `max`, `tickets` & `ticket_sequences` tetap 0 baris. |
| 11 | `ATC-CL-STATUS-01` | Baris 635–662 | `test_ATC_CL_STATUS_01_client_can_view_closed_tickets_in_list` | Tiket selesai (`is_closed = true`, status `Closed`) tampil pada tabel `ListTickets` Client. |
| 12 | `ATC-CL-STATUS-02` | Baris 664–691 | `test_ATC_CL_STATUS_02_client_can_view_open_tickets_in_list` | Tiket aktif (`is_closed = false`, status `Open`) tampil pada tabel `ListTickets` Client. |
| 13 | `ATC-CL-STATUS-03` | Baris 693–729 | `test_ATC_CL_STATUS_03_client_cannot_see_other_clients_or_non_support_tickets` | Query scope menyembunyikan tiket milik Client lain dan tiket bertipe non-`support` (`implementation`). |
| 14 | `ATC-CL-RATING-01` | Baris 731–770 | `test_ATC_CL_RATING_01_client_can_submit_rating_and_feedback_on_closed_ticket` | Simpan `rate` & `rate_desc` pada tiket `Closed`, tampil notifikasi sukses, tanpa mengirim email perubahan status. |
| 15 | `ATC-CL-RATING-02` | Baris 772–804 | `test_ATC_CL_RATING_02_rating_submission_fails_when_rate_desc_is_empty` | `rate_desc` kosong -> gagal validasi `required`, nilai di database tetap `null`. |
| 16 | `ATC-CL-RATING-03` | Baris 806–838 | `test_ATC_CL_RATING_03_rating_submission_fails_when_rate_is_empty` | `rate` kosong -> gagal validasi `required`, nilai di database tetap `null`. |
| 17 | `ATC-CL-LOGOUT-01` | Baris 840–857 | `test_ATC_CL_LOGOUT_01_client_can_logout_from_portal_and_session_is_cleared` | POST logout Portal -> sesi terhapus (`guest`), redirect ke login, dan akses `/portal` berikutnya terblokir. |

---


    * **Baris 852–856 (`Then`)**: Memastikan sesi berakhir (`assertGuest`), diarahkan ke halaman login Portal (`route('filament.portal.auth.login')`), dan akses ulang ke `/portal` tidak mengembalikan sesi terautentikasi.
* **Baris 858**: `}` — Penutup deklarasi kelas `ClientAutomationTest`.
