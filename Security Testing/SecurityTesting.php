<?php

namespace Tests\Feature;

use App\Filament\Pages\TicketBoard;
use App\Http\Middleware\IsActive;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsClient;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Relaticle\Flowforge\Board;
use Tests\Feature\Support\WhiteboxTestCase;

class SecurityTesting extends WhiteboxTestCase
{
    /**
     * TC-WB-003
     * Memblokir Client yang tidak aktif.
     */
    public function test_is_active_blocks_client_when_client_record_is_inactive(): void
    {
        $client = $this->makeClient(['is_active' => false]);

        $user = $this->makeUser([
            'type' => 'client',
            'client_id' => $client->id,
            'is_active' => true,
        ]);

        $this->actingAs($user);

        $response = app(IsActive::class)->handle(
            Request::create('/sample'),
            fn () => response('passed')
        );

        $this->assertSame(302, $response->getStatusCode());
        $this->assertFalse(Auth::check());
    }

    /**
     * TC-WB-004
     * Memblokir Employee yang tidak aktif.
     */
    public function test_is_active_blocks_inactive_employee(): void
    {
        $employee = $this->makeUser([
            'type' => 'employee',
            'is_active' => false,
        ]);

        $this->actingAs($employee);

        $response = app(IsActive::class)->handle(
            Request::create('/sample'),
            fn () => response('passed')
        );

        $this->assertSame(302, $response->getStatusCode());
        $this->assertFalse(Auth::check());
    }

    /**
     * TC-WB-005
     * Memblokir user yang belum login.
     */
    public function test_is_active_blocks_unauthenticated_request(): void
    {
        Auth::logout();

        $response = app(IsActive::class)->handle(
            Request::create('/sample'),
            fn () => response('passed')
        );

        $this->assertSame(302, $response->getStatusCode());
    }

    /**
     * TC-WB-006
     * Membatasi akses berdasarkan tipe user pada Admin Panel.
     */
    public function test_is_admin_allows_employee_and_redirects_non_employee(): void
    {
        $employee = $this->makeUser(['type' => 'employee']);

        $this->actingAs($employee);

        $allowed = app(IsAdmin::class)->handle(
            Request::create('/sample'),
            fn () => response('admin')
        );

        $this->assertSame('admin', $allowed->getContent());

        $client = $this->makeUser(['type' => 'client']);

        $this->actingAs($client);

        $denied = app(IsAdmin::class)->handle(
            Request::create('/sample'),
            fn () => response('admin')
        );

        $this->assertSame(302, $denied->getStatusCode());
        $this->assertSame(
            url('/portal'),
            $denied->headers->get('Location')
        );
    }

    /**
     * TC-WB-007
     * Membatasi akses berdasarkan tipe user pada Portal.
     */
    public function test_is_client_allows_client_and_redirects_non_client(): void
    {
        $client = $this->makeUser(['type' => 'client']);

        $this->actingAs($client);

        $allowed = app(IsClient::class)->handle(
            Request::create('/sample'),
            fn () => response('portal')
        );

        $this->assertSame('portal', $allowed->getContent());

        $employee = $this->makeUser(['type' => 'employee']);

        $this->actingAs($employee);

        $denied = app(IsClient::class)->handle(
            Request::create('/sample'),
            fn () => response('portal')
        );

        $this->assertSame(302, $denied->getStatusCode());
        $this->assertSame(
            url('/admin'),
            $denied->headers->get('Location')
        );
    }

    /**
     * TC-WB-009
     * Membatasi Ticket yang dapat dilihat Staff berdasarkan PIC.
     */
    public function test_ticket_board_query_limits_tickets_to_assigned_pic_without_all_gate(): void
    {
        $employee = $this->makeUser(['type' => 'employee']);
        $other = $this->makeUser(['type' => 'employee']);

        $this->actingAs($employee);

        $assignedTicketId = $this->insertTicket(['type' => 'support']);
        $otherTicketId = $this->insertTicket(['type' => 'support']);

        DB::table('ticket_users')->insert([
            'ticket_id' => $assignedTicketId,
            'user_id' => $employee->id,
        ]);

        DB::table('ticket_users')->insert([
            'ticket_id' => $otherTicketId,
            'user_id' => $other->id,
        ]);

        Gate::define('ticketboard.all', fn () => false);

        $tickets = app(TicketBoard::class)
            ->getEloquentQuery()
            ->get();

        $this->assertCount(1, $tickets);
        $this->assertSame(
            $assignedTicketId,
            $tickets->first()->id
        );
    }

    /**
     * TC-WB-010
     * Memeriksa konfigurasi Ticket Board terkait permission.
     */
    public function test_ticket_board_builds_columns_and_permission_dependent_actions(): void
    {
        Status::create([
            'name' => 'Open',
            'color' => '#111111',
            'default' => true,
            'order' => 1,
        ]);

        Status::create([
            'name' => 'Closed',
            'color' => '#222222',
            'default' => false,
            'order' => 2,
        ]);

        Gate::define('ticketboard.edit', fn () => true);
        Gate::define('ticketboard.all', fn () => true);

        $page = app(TicketBoard::class);
        $board = $page->board(Board::make($page));

        $this->assertCount(2, $board->getColumns());

        $this->assertSame(
            ['Open', 'Closed'],
            array_map(
                fn ($column) => $column->getLabel(),
                $board->getColumns()
            )
        );

        Gate::define('ticketboard.edit', fn () => false);

        $pageWithoutEdit = app(TicketBoard::class);
        $boardWithoutEdit = $pageWithoutEdit->board(
            Board::make($pageWithoutEdit)
        );

        $this->assertCount(2, $boardWithoutEdit->getColumns());
    }

    /**
     * TC-WB-011
     * Memeriksa Gate dan pemeriksaan akses Ticket Board.
     */
    public function test_ticket_board_declares_expected_gates_and_access_check(): void
    {
        $this->actingAs(
            $this->makeUser(['type' => 'employee'])
        );

        Gate::define('ticketboard.index', fn () => true);

        $board = app(TicketBoard::class);

        $this->assertTrue($board::canAccess());

        $this->assertArrayHasKey(
            'ticketboard.index',
            $board->defineGates()
        );

        $this->assertArrayHasKey(
            'ticketboard.all',
            $board->defineGates()
        );

        $this->assertArrayHasKey(
            'ticketboard.edit',
            $board->defineGates()
        );

        Gate::define('ticketboard.index', fn () => false);

        $this->assertFalse($board::canAccess());
    }
}
