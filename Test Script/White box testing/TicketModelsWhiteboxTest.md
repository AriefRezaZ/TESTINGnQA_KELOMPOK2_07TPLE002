# Dokumentasi White Box Testing — Eloquent Models, Events & Storage Sync (`TicketModelsWhiteboxTest.php`)

Dokumen ini berisi panduan perintah pengujian, tabel pemetaan 27 skenario uji, kode lengkap, serta penjelasan detail per baris untuk kelas pengujian **White Box Testing** (`tests/Feature/TicketModelsWhiteboxTest.php`) pada aplikasi **SupportTicketingSystem**. Kelas ini mewarisi `Tests\Feature\Support\WhiteboxTestCase` untuk menguji langsung logika internal pada model `Ticket`, `TicketSequence`, `TicketAttachment`, `Clients`, dan `User`.

---

## 1. Perintah Pengujian (Terminal)

Jalankan perintah berikut melalui terminal (Command Prompt / Laragon Terminal) pada direktori root proyek Laravel:

* **Menjalankan seluruh test case pada `TicketModelsWhiteboxTest` (27 Test Case):**
  ```bash
  php artisan test tests/Feature/TicketModelsWhiteboxTest.php --testdox
  ```

* **Menjalankan satu test case spesifik (contoh: `test_ticket_creating_generates_uuid_sequence_and_derived_fields_for_support_ticket`):**
  ```bash
  php artisan test tests/Feature/TicketModelsWhiteboxTest.php --filter=test_ticket_creating_generates_uuid_sequence_and_derived_fields_for_support_ticket --testdox
  ```

* **Menjalankan berdasarkan kelompok model/event:**
  * **Pengujian Event Pembuatan & Penugasan PIC Tiket (`creating` & `created`):**
    ```bash
    php artisan test tests/Feature/TicketModelsWhiteboxTest.php --filter="test_ticket_creat" --testdox
    ```
  * **Pengujian Event Pembaruan Status & Email Notifikasi (`updating`, `updated`, `canBeDeleted`):**
    ```bash
    php artisan test tests/Feature/TicketModelsWhiteboxTest.php --filter="test_ticket_updat|can_be_deleted" --testdox
    ```
  * **Pengujian Generator Nomor Urut (`TicketSequence`):**
    ```bash
    php artisan test tests/Feature/TicketModelsWhiteboxTest.php --filter="test_ticket_sequence_" --testdox
    ```
  * **Pengujian Manajemen File Lampiran SharePoint (`TicketAttachment`):**
    ```bash
    php artisan test tests/Feature/TicketModelsWhiteboxTest.php --filter="test_ticket_attachment_" --testdox
    ```
  * **Pengujian Integritas Hapus Data (`Clients` & `User`):**
    ```bash
    php artisan test tests/Feature/TicketModelsWhiteboxTest.php --filter="client_model|user_model" --testdox
    ```

---

## 2. Tabel Pemetaan Test Case `TicketModelsWhiteboxTest`

| No | Kelompok Model / Event | Nama Method Pengujian | Baris Kode | Jalur Logika & Hasil Assertion |
| :--- | :--- | :--- | :--- | :--- |
| 1 | `Ticket::creating` | `test_ticket_creating_generates_uuid_sequence_and_derived_fields_for_support_ticket` | `19–38` | Tiket `support` baru otomatis membuat UUID, nomor `IDyy-000001`, mengisi `submitter_id`, `full_subject`, `date_registered`, dan menambah `last_sequence` menjadi `1`. |
| 2 | `Ticket::creating` | `test_ticket_creating_does_not_generate_sequence_when_ticket_id_is_already_supplied` | `40–55` | Jika `ticket_id` diisi manual (`'MANUAL-001'`), sistem mempertahankan ID tersebut dan tidak membuat baris baru di `ticket_sequences` (`0`). |
| 3 | `Ticket::creating` | `test_ticket_creating_does_not_generate_sequence_for_non_support_ticket` | `57–72` | Jika tipe tiket bukan `'support'` (`'implementation'`), kolom `ticket_id` tetap `null` dan `TicketSequence::count()` bernilai `0`. |
| 4 | `Ticket::created` | `test_ticket_created_callback_assigns_category_pics_and_notifies_them` | `74–99` | Pembuatan tiket dengan kategori tertentu otomatis mendaftarkan user dari `p_i_c_categories` ke `ticket_users` dan mengirim notifikasi database ke PIC. |
| 5 | `Ticket::created` | `test_ticket_created_callback_notifies_manager_with_ticket_assign_permission` | `101–123` | Pembuatan tiket baru otomatis mengirim notifikasi database ke pengguna yang memiliki izin `ticket.assign` pada `hexa_roles`. |
| 6 | `Ticket::updating` | `test_ticket_updating_sets_closed_fields_when_target_status_is_closed` | `125–143` | Perubahan status tiket ke status tutup (`is_closed = true`) otomatis menyetel `is_closed = true`, mengisi `closed_date`, dan memperbarui `full_subject`. |
| 7 | `Ticket::updating` | `test_ticket_updating_clears_closed_fields_when_target_status_is_open` | `145–162` | Perubahan status tiket dari tertutup kembali ke terbuka (`is_closed = false`) otomatis mereset `is_closed = false` dan `closed_date = null`. |
| 8 | `Ticket::updated` | `test_ticket_updated_callback_sends_email_notification_when_client_submitter_and_status_changes` | `164–181` | Perubahan status tiket yang dibuat oleh user bertipe `'client'` memicu pengiriman email `TicketStatusUpdatedNotification` ke pembuat tiket. |
| 9 | `Ticket::updated` | `test_ticket_updated_callback_does_not_send_email_when_status_does_not_change` | `183–199` | Pembaruan kolom selain `status_id` (misalnya hanya mengubah `subject`) tidak mengirim notifikasi email (`assertNothingSent()`). |
| 10 | `Ticket::updated` | `test_ticket_updated_callback_does_not_send_email_when_submitter_is_not_a_client` | `201–218` | Perubahan status tiket yang dibuat oleh user bertipe `'employee'` tidak mengirim notifikasi email klien (`assertNothingSent()`). |
| 11 | `Ticket::updated` | `test_ticket_updated_callback_does_not_send_email_when_client_email_is_empty` | `220–237` | Jika pembuat tiket bertipe `'client'` memiliki alamat email kosong (`''`), sistem tidak mengirim notifikasi email (`assertNothingSent()`). |
| 12 | `Ticket::canBeDeleted` | `test_ticket_can_be_deleted_only_when_it_has_default_status` | `239–249` | `canBeDeleted()` mengembalikan `true` hanya jika status tiket memiliki `default = true`, dan `false` jika sudah berpindah status. |
| 13 | `TicketSequence` | `test_ticket_sequence_creates_first_sequence_and_returns_formatted_number` | `251–257` | Pemanggilan `TicketSequence::generate()` saat tabel kosong membuat record awal dengan format `IDyy-000001` dan `last_sequence = 1`. |
| 14 | `TicketSequence` | `test_ticket_sequence_increments_existing_valid_sequence` | `259–270` | `TicketSequence::generate()` menaikkan urutan dari `7` menjadi `8` dengan mempertahankan prefix `'HD'` (`HDyy-000008`). |
| 15 | `TicketSequence` | `test_ticket_sequence_creates_new_sequence_when_existing_period_is_not_valid` | `272–284` | Jika periode `start_date`–`end_date` pada sequence yang ada belum aktif, sistem membuat baris sequence baru mulai dari `IDyy-000001`. |
| 16 | `TicketAttachment` | `test_ticket_attachment_uploads_existing_public_file_to_sharepoint_fake_disk` | `286–303` | Saat lampiran dibuat, file dipindahkan dari disk `public` ke `sharepoint` bernama `TST-100_report.pdf`, file lokal dihapus, dan `url` diperbarui. |
| 17 | `TicketAttachment` | `test_ticket_attachment_sets_remote_name_even_when_public_file_is_missing` | `305–317` | Jika file sumber di disk `public` tidak ditemukan, kolom `path` tetap diformat menjadi `TST-101_missing.pdf` tanpa membuat file kosong di SharePoint. |
| 18 | `TicketAttachment` | `test_ticket_attachment_update_replaces_old_sharepoint_file_when_path_changes` | `319–339` | Pembaruan kolom `path` menghapus file lama (`TST-102_old.pdf`) di SharePoint dan mengunggah file baru (`TST-102_new.pdf`). |
| 19 | `TicketAttachment` | `test_ticket_attachment_delete_removes_remote_file_if_it_exists` | `341–354` | Penghapusan record `TicketAttachment` otomatis menghapus file terkait pada disk `sharepoint`. |
| 20 | `TicketAttachment` | `test_ticket_attachment_update_skips_sharepoint_work_when_path_is_unchanged` | `356–370` | Pembaruan kolom `filename` tanpa mengubah `path` mempertahankan `path` asli di SharePoint tanpa operasi file ulang. |
| 21 | `Clients` Model | `test_client_model_generates_uuid_and_allows_delete_when_unused` | `372–379` | Pembuatan `Clients` menghasilkan UUID otomatis dan mengizinkan `delete()` (`true`) jika tidak memiliki relasi tiket maupun user. |
| 22 | `Clients` Model | `test_client_model_blocks_delete_when_ticket_exists` | `381–388` | Penghapusan `Clients` dibatalkan (`delete() === false`) apabila masih ada tiket yang tertaut ke `client_id` tersebut. |
| 23 | `Clients` Model | `test_client_model_blocks_delete_when_user_exists` | `390–397` | Penghapusan `Clients` dibatalkan (`delete() === false`) apabila masih ada akun pengguna dengan `client_id` tersebut. |
| 24 | `User` Model | `test_user_model_allows_delete_when_no_ticket_relations_exist` | `399–405` | Penghapusan `User` berhasil (`true`) jika pengguna tidak memiliki keterkaitan dengan tiket mana pun. |
| 25 | `User` Model | `test_user_model_blocks_delete_when_user_is_assigned_to_ticket` | `407–415` | Penghapusan `User` ditolak (`false`) jika user masih terdaftar sebagai PIC di tabel pivot `ticket_users`. |
| 26 | `User` Model | `test_user_model_blocks_delete_when_user_has_ticket_signature` | `417–429` | Penghapusan `User` ditolak (`false`) jika user memiliki riwayat tanda tangan pada `ticket_signatures`. |
| 27 | `User` Model | `test_user_model_blocks_delete_when_user_submitted_ticket` | `431–438` | Penghapusan `User` ditolak (`false`) jika user tercatat sebagai pembuat tiket (`submitter_id`) di tabel `tickets`. |

---

## 3. Kode Lengkap (`tests/Feature/TicketModelsWhiteboxTest.php`)

```php
<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Clients;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\TicketAttachment;
use App\Models\TicketSequence;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification as LaravelNotification;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Support\WhiteboxTestCase;

class TicketModelsWhiteboxTest extends WhiteboxTestCase
{
    public function test_ticket_creating_generates_uuid_sequence_and_derived_fields_for_support_ticket(): void
    {
        $client = $this->makeClient();
        $submitter = $this->makeUser(['type' => 'client', 'client_id' => $client->id]);
        $this->actingAs($submitter);

        $ticket = Ticket::create([
            'type' => 'support',
            'ticket_id' => null,
            'client_id' => $client->id,
            'subject' => 'Cannot access email',
        ]);

        $this->assertNotEmpty($ticket->id);
        $this->assertMatchesRegularExpression('/^ID\d{2}-000001$/', $ticket->ticket_id);
        $this->assertSame($submitter->id, $ticket->submitter_id);
        $this->assertSame('[' . $client->code . '] - ' . $ticket->ticket_id . ' - Cannot access email', $ticket->full_subject);
        $this->assertNotNull($ticket->date_registered);
        $this->assertSame(1, TicketSequence::first()->last_sequence);
    }

    public function test_ticket_creating_does_not_generate_sequence_when_ticket_id_is_already_supplied(): void
    {
        $client = $this->makeClient();
        $submitter = $this->makeUser(['type' => 'client', 'client_id' => $client->id]);
        $this->actingAs($submitter);

        $ticket = Ticket::create([
            'type' => 'support',
            'ticket_id' => 'MANUAL-001',
            'client_id' => $client->id,
            'subject' => 'Manual reference',
        ]);

        $this->assertSame('MANUAL-001', $ticket->ticket_id);
        $this->assertSame(0, TicketSequence::count());
    }

    public function test_ticket_creating_does_not_generate_sequence_for_non_support_ticket(): void
    {
        $client = $this->makeClient();
        $submitter = $this->makeUser(['type' => 'client', 'client_id' => $client->id]);
        $this->actingAs($submitter);

        $ticket = Ticket::create([
            'type' => 'implementation',
            'ticket_id' => null,
            'client_id' => $client->id,
            'subject' => 'Implementation project',
        ]);

        $this->assertNull($ticket->ticket_id);
        $this->assertSame(0, TicketSequence::count());
    }

    public function test_ticket_created_callback_assigns_category_pics_and_notifies_them(): void
    {
        $client = $this->makeClient();
        $submitter = $this->makeUser(['type' => 'client', 'client_id' => $client->id]);
        $pic = $this->makeUser(['name' => 'PIC User', 'type' => 'employee']);
        $category = Category::create(['name' => 'Hardware']);
        DB::table('p_i_c_categories')->insert([
            'category_id' => $category->id,
            'user_id' => $pic->id,
        ]);
        $this->actingAs($submitter);

        $ticket = Ticket::create([
            'type' => 'support',
            'ticket_id' => 'MANUAL-002',
            'client_id' => $client->id,
            'category_id' => $category->id,
            'subject' => 'Laptop issue',
        ]);

        $this->assertDatabaseHas('ticket_users', [
            'ticket_id' => $ticket->id,
            'user_id' => $pic->id,
        ]);
        $this->assertGreaterThan(0, DB::table('notifications')->where('notifiable_id', $pic->id)->count());
    }

    public function test_ticket_created_callback_notifies_manager_with_ticket_assign_permission(): void
    {
        $client = $this->makeClient();
        $submitter = $this->makeUser(['type' => 'client', 'client_id' => $client->id]);
        $manager = $this->makeUser(['name' => 'Manager User', 'type' => 'employee']);
        $category = Category::create(['name' => 'Software']);
        $roleId = DB::table('hexa_roles')->insertGetId([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'name' => 'Ticket Manager',
            'access' => json_encode(['ticket' => ['ticket.assign']]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('hexa_role_user')->insert(['role_id' => $roleId, 'user_id' => $manager->id]);
        $this->actingAs($submitter);

        Ticket::create([
            'type' => 'support', 'ticket_id' => 'MGR-001', 'client_id' => $client->id,
            'category_id' => $category->id, 'subject' => 'Manager notification',
        ]);

        $this->assertGreaterThan(0, DB::table('notifications')->where('notifiable_id', $manager->id)->count());
    }

    public function test_ticket_updating_sets_closed_fields_when_target_status_is_closed(): void
    {
        $client = $this->makeClient();
        $submitter = $this->makeUser(['type' => 'employee']);
        $open = Status::create(['name' => 'Open', 'default' => true, 'is_closed' => false]);
        $closed = Status::create(['name' => 'Closed', 'default' => false, 'is_closed' => true]);
        $this->actingAs($submitter);

        $ticket = Ticket::create([
            'type' => 'support', 'ticket_id' => 'UPD-001', 'client_id' => $client->id,
            'status_id' => $open->id, 'subject' => 'Original subject',
        ]);

        $ticket->update(['status_id' => $closed->id, 'subject' => 'Updated subject']);

        $this->assertTrue((bool) $ticket->fresh()->is_closed);
        $this->assertNotNull($ticket->fresh()->closed_date);
        $this->assertSame('[' . $client->code . '] - UPD-001 - Updated subject', $ticket->fresh()->full_subject);
    }

    public function test_ticket_updating_clears_closed_fields_when_target_status_is_open(): void
    {
        $client = $this->makeClient();
        $submitter = $this->makeUser(['type' => 'employee']);
        $closed = Status::create(['name' => 'Closed', 'default' => true, 'is_closed' => true]);
        $open = Status::create(['name' => 'Open', 'default' => false, 'is_closed' => false]);
        $this->actingAs($submitter);

        $ticket = Ticket::create([
            'type' => 'support', 'ticket_id' => 'UPD-002', 'client_id' => $client->id,
            'status_id' => $closed->id, 'subject' => 'Closed ticket',
        ]);

        $ticket->update(['status_id' => $open->id]);

        $this->assertFalse((bool) $ticket->fresh()->is_closed);
        $this->assertNull($ticket->fresh()->closed_date);
    }

    public function test_ticket_updated_callback_sends_email_notification_when_client_submitter_and_status_changes(): void
    {
        LaravelNotification::fake();
        $client = $this->makeClient();
        $submitter = $this->makeUser(['type' => 'client', 'client_id' => $client->id]);
        $open = Status::create(['name' => 'Open', 'default' => true, 'is_closed' => false]);
        $closed = Status::create(['name' => 'Closed', 'default' => false, 'is_closed' => true]);
        $this->actingAs($submitter);

        $ticket = Ticket::create([
            'type' => 'support', 'ticket_id' => 'MAIL-001', 'client_id' => $client->id,
            'status_id' => $open->id, 'subject' => 'Mail notification test',
        ]);

        $ticket->update(['status_id' => $closed->id]);

        LaravelNotification::assertSentTo($submitter, \App\Notifications\TicketStatusUpdatedNotification::class);
    }

    public function test_ticket_updated_callback_does_not_send_email_when_status_does_not_change(): void
    {
        LaravelNotification::fake();
        $client = $this->makeClient();
        $submitter = $this->makeUser(['type' => 'client', 'client_id' => $client->id]);
        $open = Status::create(['name' => 'Open', 'default' => true, 'is_closed' => false]);
        $this->actingAs($submitter);

        $ticket = Ticket::create([
            'type' => 'support', 'ticket_id' => 'MAIL-002', 'client_id' => $client->id,
            'status_id' => $open->id, 'subject' => 'No status change',
        ]);

        $ticket->update(['subject' => 'Subject only']);

        LaravelNotification::assertNothingSent();
    }

    public function test_ticket_updated_callback_does_not_send_email_when_submitter_is_not_a_client(): void
    {
        LaravelNotification::fake();
        $client = $this->makeClient();
        $employee = $this->makeUser(['type' => 'employee']);
        $open = Status::create(['name' => 'Open', 'default' => true, 'is_closed' => false]);
        $closed = Status::create(['name' => 'Closed', 'default' => false, 'is_closed' => true]);
        $this->actingAs($employee);

        $ticket = Ticket::create([
            'type' => 'support', 'ticket_id' => 'MAIL-003', 'client_id' => $client->id,
            'status_id' => $open->id, 'subject' => 'Employee submitter',
        ]);

        $ticket->update(['status_id' => $closed->id]);

        LaravelNotification::assertNothingSent();
    }

    public function test_ticket_updated_callback_does_not_send_email_when_client_email_is_empty(): void
    {
        LaravelNotification::fake();
        $client = $this->makeClient();
        $submitter = $this->makeUser(['type' => 'client', 'client_id' => $client->id, 'email' => '']);
        $open = Status::create(['name' => 'Open', 'default' => true, 'is_closed' => false]);
        $closed = Status::create(['name' => 'Closed', 'default' => false, 'is_closed' => true]);
        $this->actingAs($submitter);

        $ticket = Ticket::create([
            'type' => 'support', 'ticket_id' => 'MAIL-004', 'client_id' => $client->id,
            'status_id' => $open->id, 'subject' => 'Empty email',
        ]);

        $ticket->update(['status_id' => $closed->id]);

        LaravelNotification::assertNothingSent();
    }

    public function test_ticket_can_be_deleted_only_when_it_has_default_status(): void
    {
        $default = Status::create(['name' => 'Open', 'default' => true, 'is_closed' => false]);
        $other = Status::create(['name' => 'In Progress', 'default' => false, 'is_closed' => false]);

        $ticketWithDefault = new Ticket(['status_id' => $default->id]);
        $ticketWithOther = new Ticket(['status_id' => $other->id]);

        $this->assertTrue($ticketWithDefault->canBeDeleted());
        $this->assertFalse($ticketWithOther->canBeDeleted());
    }

    public function test_ticket_sequence_creates_first_sequence_and_returns_formatted_number(): void
    {
        $number = TicketSequence::generate();

        $this->assertMatchesRegularExpression('/^ID\d{2}-000001$/', $number);
        $this->assertSame(1, TicketSequence::first()->last_sequence);
    }

    public function test_ticket_sequence_increments_existing_valid_sequence(): void
    {
        TicketSequence::create([
            'prefix' => 'HD', 'year' => now()->format('Y'), 'last_sequence' => 7,
            'start_date' => null, 'end_date' => null,
        ]);

        $number = TicketSequence::generate();

        $this->assertSame('HD' . now()->format('y') . '-000008', $number);
        $this->assertSame(8, TicketSequence::first()->last_sequence);
    }

    public function test_ticket_sequence_creates_new_sequence_when_existing_period_is_not_valid(): void
    {
        TicketSequence::create([
            'prefix' => 'OLD', 'year' => now()->format('Y'), 'last_sequence' => 99,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
        ]);

        $number = TicketSequence::generate();

        $this->assertSame('ID' . now()->format('y') . '-000001', $number);
        $this->assertSame(2, TicketSequence::count());
    }

    public function test_ticket_attachment_uploads_existing_public_file_to_sharepoint_fake_disk(): void
    {
        Storage::fake('public');
        Storage::fake('sharepoint');
        $ticketId = $this->insertTicket(['ticket_id' => 'TST-100']);
        Storage::disk('public')->put('report.pdf', 'file-content');

        $attachment = TicketAttachment::create([
            'ticket_id' => $ticketId, 'filename' => 'report.pdf', 'path' => 'report.pdf',
        ]);

        $remoteName = 'TST-100_report.pdf';
        Storage::disk('sharepoint')->assertExists($remoteName);
        Storage::disk('public')->assertMissing('report.pdf');
        $this->assertSame($remoteName, $attachment->path);
        $this->assertStringContainsString($remoteName, $attachment->url);
        $this->assertNotEmpty($attachment->id);
    }

    public function test_ticket_attachment_sets_remote_name_even_when_public_file_is_missing(): void
    {
        Storage::fake('public');
        Storage::fake('sharepoint');
        $ticketId = $this->insertTicket(['ticket_id' => 'TST-101']);

        $attachment = TicketAttachment::create([
            'ticket_id' => $ticketId, 'filename' => 'missing.pdf', 'path' => 'missing.pdf',
        ]);

        $this->assertSame('TST-101_missing.pdf', $attachment->path);
        Storage::disk('sharepoint')->assertMissing('TST-101_missing.pdf');
    }

    public function test_ticket_attachment_update_replaces_old_sharepoint_file_when_path_changes(): void
    {
        Storage::fake('public');
        Storage::fake('sharepoint');
        $ticketId = $this->insertTicket(['ticket_id' => 'TST-102']);
        Storage::disk('sharepoint')->put('TST-102_old.pdf', 'old-content');
        Storage::disk('public')->put('new.pdf', 'new-content');

        $attachment = TicketAttachment::create([
            'ticket_id' => $ticketId, 'filename' => 'old.pdf', 'path' => 'old.pdf',
        ]);
        // Restore the original remote file because the create callback uses the public disk only.
        Storage::disk('sharepoint')->put('TST-102_old.pdf', 'old-content');

        $attachment->update(['path' => 'new.pdf']);

        Storage::disk('sharepoint')->assertMissing('TST-102_old.pdf');
        Storage::disk('sharepoint')->assertExists('TST-102_new.pdf');
        Storage::disk('public')->assertMissing('new.pdf');
        $this->assertSame('TST-102_new.pdf', $attachment->fresh()->path);
    }

    public function test_ticket_attachment_delete_removes_remote_file_if_it_exists(): void
    {
        Storage::fake('public');
        Storage::fake('sharepoint');
        $ticketId = $this->insertTicket(['ticket_id' => 'TST-103']);
        $attachment = TicketAttachment::create([
            'ticket_id' => $ticketId, 'filename' => 'old.pdf', 'path' => 'old.pdf',
        ]);
        Storage::disk('sharepoint')->put($attachment->path, 'remote-content');

        $attachment->delete();

        Storage::disk('sharepoint')->assertMissing($attachment->path);
    }

    public function test_ticket_attachment_update_skips_sharepoint_work_when_path_is_unchanged(): void
    {
        Storage::fake('public');
        Storage::fake('sharepoint');
        $ticketId = $this->insertTicket(['ticket_id' => 'TST-104']);
        $attachment = TicketAttachment::create([
            'ticket_id' => $ticketId, 'filename' => 'old.pdf', 'path' => 'old.pdf',
        ]);
        $originalPath = $attachment->path;

        $attachment->update(['filename' => 'renamed.pdf']);

        $this->assertSame($originalPath, $attachment->fresh()->path);
        $this->assertSame('renamed.pdf', $attachment->fresh()->filename);
    }

    public function test_client_model_generates_uuid_and_allows_delete_when_unused(): void
    {
        $client = $this->makeClient();

        $this->assertNotEmpty($client->id);
        $this->assertTrue($client->delete());
        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
    }

    public function test_client_model_blocks_delete_when_ticket_exists(): void
    {
        $client = $this->makeClient();
        $this->insertTicket(['client_id' => $client->id]);

        $this->assertFalse($client->delete());
        $this->assertDatabaseHas('clients', ['id' => $client->id]);
    }

    public function test_client_model_blocks_delete_when_user_exists(): void
    {
        $client = $this->makeClient();
        $this->makeUser(['type' => 'client', 'client_id' => $client->id]);

        $this->assertFalse($client->delete());
        $this->assertDatabaseHas('clients', ['id' => $client->id]);
    }

    public function test_user_model_allows_delete_when_no_ticket_relations_exist(): void
    {
        $user = $this->makeUser();

        $this->assertTrue($user->delete());
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_user_model_blocks_delete_when_user_is_assigned_to_ticket(): void
    {
        $user = $this->makeUser();
        $ticketId = $this->insertTicket();
        DB::table('ticket_users')->insert(['ticket_id' => $ticketId, 'user_id' => $user->id]);

        $this->assertFalse($user->delete());
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_user_model_blocks_delete_when_user_has_ticket_signature(): void
    {
        $user = $this->makeUser();
        $ticketId = $this->insertTicket();
        DB::table('ticket_signatures')->insert([
            'id' => (string) \Illuminate\Support\Str::uuid(), 'ticket_id' => $ticketId,
            'user_id' => $user->id, 'name' => 'Signer', 'type' => 'design_approval',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->assertFalse($user->delete());
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_user_model_blocks_delete_when_user_submitted_ticket(): void
    {
        $user = $this->makeUser();
        $this->insertTicket(['submitter_id' => $user->id]);

        $this->assertFalse($user->delete());
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }
}
```

---

## 4. Penjelasan Detail Per Baris Kode

### Bagian Awal: Namespace, Import Dependency & Deklarasi Kelas (`Baris 1–17`)

* **Baris `1–3` (`<?php` & `namespace Tests\Feature;`):** Mendeklarasikan file PHP dan menempatkan kelas pengujian ke dalam namespace `Tests\Feature`.
* **Baris `5–15` (`use ...`):** Mengimpor tujuh model inti (`Category`, `Clients`, `Status`, `Ticket`, `TicketAttachment`, `TicketSequence`, `User`), fasad `DB`, `Notification` (dialias sebagai `LaravelNotification`), `Storage` untuk simulasi disk penyimpanan file, serta kelas induk `WhiteboxTestCase`.
* **Baris `17` (`class TicketModelsWhiteboxTest extends WhiteboxTestCase`):** Mewarisi `WhiteboxTestCase` sehingga setiap metode pengujian mendapatkan database virtual bersih (15 tabel), rute cadangan, dan helper `makeClient()`, `makeUser()`, serta `insertTicket()`.

---

### Bagian 1: Pengujian Event Pembuatan Tiket & Notifikasi PIC (`Baris 19–123`)

* **Baris `19–38` (`test_ticket_creating_generates_uuid_sequence_and_derived_fields_for_support_ticket`):** Menguji hook `Ticket::creating` saat tiket bertipe `'support'` dibuat tanpa `ticket_id`. Memastikan sistem otomatis menghasilkan UUID, nomor tiket berpola `IDyy-000001`, mengisi `submitter_id` dari user yang login, merangkai `full_subject` (`[KODE] - NO_TIKET - SUBJEK`), mengisi `date_registered`, dan menaikkan `last_sequence` menjadi `1`.
* **Baris `40–55` (`test_ticket_creating_does_not_generate_sequence_when_ticket_id_is_already_supplied`):** Menguji cabang kondisi ketika `ticket_id` sudah diisi secara eksplisit (`'MANUAL-001'`), memastikan nilai tersebut tidak ditimpa dan tabel `ticket_sequences` tetap kosong (`0`).
* **Baris `57–72` (`test_ticket_creating_does_not_generate_sequence_for_non_support_ticket`):** Menguji tiket dengan tipe `'implementation'`, memastikan penomoran otomatis khusus tiket support tidak dijalankan sehingga `ticket_id` tetap `null`.
* **Baris `74–99` (`test_ticket_created_callback_assigns_category_pics_and_notifies_them`):** Menautkan seorang pegawai (`$pic`) ke kategori `'Hardware'` di tabel `p_i_c_categories`, membuat tiket baru pada kategori tersebut, lalu memverifikasi bahwa PIC otomatis ditambahkan ke `ticket_users` dan menerima notifikasi database di tabel `notifications`.
* **Baris `101–123` (`test_ticket_created_callback_notifies_manager_with_ticket_assign_permission`):** Membuat peran pada `hexa_roles` dengan hak akses JSON `['ticket' => ['ticket.assign']]` untuk user `$manager`, lalu memastikan pembuatan tiket baru memicu pengiriman notifikasi database kepada manager tersebut.  ---  ### Bagian 2: Pengujian Pembaruan Status, Email Notifikasi & Aturan Hapus Tiket (`Baris 125–249`)  * **Baris `125–143` (`test_ticket_updating_sets_closed_fields_when_target_status_is_closed`):** Mengubah status tiket dari `Open` (`is_closed = false`) ke `Closed` (`is_closed = true`) sekaligus mengubah `subject`, lalu memverifikasi bahwa hook `updating` otomatis mengisi `is_closed = true`, mencatat `closed_date`, dan memperbarui `full_subject`. * **Baris `145–162` (`test_ticket_updating_clears_closed_fields_when_target_status_is_open`):** Menguji pembukaan kembali tiket tertutup menuju status terbuka (`is_closed = false`), memastikan `is_closed` kembali `false` dan `closed_date` direset ke `null`. * **Baris `164–181` (`test_ticket_updated_callback_sends_email_notification_when_client_submitter_and_status_changes`):** Menggunakan `LaravelNotification::fake()` untuk menyadap pengiriman email dan memverifikasi bahwa perubahan `status_id` pada tiket milik pembuat bertipe `'client'` mengirim `TicketStatusUpdatedNotification`. * **Baris `183–199` (`test_ticket_updated_callback_does_not_send_email_when_status_does_not_change`):** Mengubah kolom `subject` tanpa mengubah `status_id`, memastikan sistem tidak mengirim email (`assertNothingSent()`). * **Baris `201–218` (`test_ticket_updated_callback_does_not_send_email_when_submitter_is_not_a_client`):** Mengubah status tiket yang dibuat oleh `'employee'`, memastikan notifikasi email klien tidak terkirim (`assertNothingSent()`). * **Baris `220–237` (`test_ticket_updated_callback_does_not_send_email_when_client_email_is_empty`):** Menguji guard clause email kosong (`'email' => ''`) pada user klien, memastikan tidak ada notifikasi yang dikirim saat alamat email kosong. * **Baris `239–249` (`test_ticket_can_be_deleted_only_when_it_has_default_status`):** Membandingkan hasil `canBeDeleted()` antara tiket berstatus awal (`default = true` → `true`) dengan tiket berstatus proses (`default = false` → `false`).  ---  ### Bagian 3: Pengujian Generator Nomor Urut `TicketSequence` (`Baris 251–284`)  * **Baris `251–257` (`test_ticket_sequence_creates_first_sequence_and_returns_formatted_number`):** Memanggil `TicketSequence::generate()` pada tabel kosong dan memverifikasi pembuatan nomor pertama berformat `IDyy-000001`. * **Baris `259–270` (`test_ticket_sequence_increments_existing_valid_sequence`):** Menyiapkan sequence aktif dengan prefix `'HD'` dan `last_sequence = 7`, lalu memastikan pemanggilan `generate()` menghasilkan `'HDyy-000008'`. * **Baris `272–284` (`test_ticket_sequence_creates_new_sequence_when_existing_period_is_not_valid`):** Menyiapkan sequence lama yang rentang tanggalnya baru berlaku 5 hari ke depan (`now()->addDays(5)`), lalu memastikan `generate()` mengabaikan sequence tersebut dan membuat sequence baru mulai dari `000001`.  ---  ### Bagian 4: Pengujian Sinkronisasi File `TicketAttachment` ke SharePoint (`Baris 286–370`)  * **Baris `286–303` (`test_ticket_attachment_uploads_existing_public_file_to_sharepoint_fake_disk`):** Menaruh file dummy `report.pdf` di disk palsu `public`, membuat record `TicketAttachment`, lalu memastikan file dipindahkan ke disk `sharepoint` dengan nama `TST-100_report.pdf`, file di `public` dihapus, dan atribut `url` berisi nama file remote tersebut. * **Baris `305–317` (`test_ticket_attachment_sets_remote_name_even_when_public_file_is_missing`):** Membuat record lampiran untuk file yang tidak ada di disk `public`, memastikan `path` tetap diformat menjadi `TST-101_missing.pdf` tanpa membuat file di `sharepoint`. * **Baris `319–339` (`test_ticket_attachment_update_replaces_old_sharepoint_file_when_path_changes`):** Mengubah kolom `path` pada lampiran yang sudah ada dari `'old.pdf'` menjadi `'new.pdf'`, lalu memverifikasi bahwa file lama (`TST-102_old.pdf`) dihapus dari SharePoint dan digantikan oleh `TST-102_new.pdf`. * **Baris `341–354` (`test_ticket_attachment_delete_removes_remote_file_if_it_exists`):** Memanggil `$attachment->delete()` dan memverifikasi file terkait ikut terhapus dari disk `sharepoint`.
* **Baris `356–370` (`test_ticket_attachment_update_skips_sharepoint_work_when_path_is_unchanged`):** Memperbarui atribut `filename` tanpa mengubah `path`, memastikan jalur file SharePoint (`$originalPath`) tidak berubah.  ---  ### Bagian 5: Pengujian Proteksi Penghapusan Model `Clients` & `User` (`Baris 372–438`)  * **Baris `372–379` (`test_client_model_generates_uuid_and_allows_delete_when_unused`):** Memastikan model `Clients` otomatis mengisi UUID saat dibuat dan mengizinkan penghapusan (`true`) apabila belum memiliki data relasi. * **Baris `381–388` (`test_client_model_blocks_delete_when_ticket_exists`):** Menyisipkan tiket yang tertaut ke `$client->id` dan memverifikasi bahwa `$client->delete()` mengembalikan `false` sehingga data perusahaan tetap aman di database. * **Baris `390–397` (`test_client_model_blocks_delete_when_user_exists`):** Menautkan akun user ke `$client->id` dan memverifikasi bahwa penghapusan perusahaan klien diblokir (`false`).
* **Baris `399–405` (`test_user_model_allows_delete_when_no_ticket_relations_exist`):** Memastikan user baru tanpa riwayat tiket dapat dihapus (`true`) dari tabel `users`.
* **Baris `407–415` (`test_user_model_blocks_delete_when_user_is_assigned_to_ticket`):** Menambahkan relasi PIC pada `ticket_users` dan memverifikasi bahwa `$user->delete()` ditolak (`false`). * **Baris `417–429` (`test_user_model_blocks_delete_when_user_has_ticket_signature`):** Menambahkan record tanda tangan pada `ticket_signatures` milik `$user` dan memverifikasi bahwa penghapusan user ditolak (`false`).
* **Baris `431–438` (`test_user_model_blocks_delete_when_user_submitted_ticket`):** Menyisipkan tiket dengan `submitter_id` milik `$user` dan memverifikasi bahwa `$user->delete()` mengembalikan `false` untuk menjaga riwayat pembuat tiket.
