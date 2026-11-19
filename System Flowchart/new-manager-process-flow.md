# Manager Process Flow

## Diagram Alur Proses

Berikut merupakan flowchart proses Manager dalam memantau permohonan ticket, menentukan Staff yang menangani ticket, dan menetapkan SLA pada aplikasi Support Ticketing System.

![Manager Process Flow](images/Manager_flowchart.png)

## Deskripsi Singkat

1. Manager memulai proses dengan melakukan login.
2. Sistem memeriksa apakah login berhasil. Jika tidak berhasil, Manager kembali ke proses login.
3. Jika login berhasil, Manager melihat Dashboard Statistik.
4. Manager melihat Ticket Board untuk memantau permohonan ticket.
5. Manager memeriksa apakah terdapat permohonan. Jika belum ada, Manager kembali memantau Ticket Board.
6. Jika terdapat permohonan, Manager menerima permohonan ticket.
7. Manager memilih ticket yang akan diproses.
8. Manager memilih Staff yang akan menangani ticket.
9. Manager menentukan SLA untuk ticket tersebut.
10. Sistem memeriksa apakah data berhasil disimpan. Jika belum berhasil, proses penyimpanan perlu diulangi.
11. Jika berhasil disimpan, Manager melihat status ticket.
12. Manager memeriksa apakah masih ada ticket lain. Jika masih ada, Manager kembali ke Ticket Board.
13. Jika tidak ada ticket lain, Manager melakukan logout dan proses selesai.

