# API TESTING
### Detail Test : [Test Documentation - API Testing](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Documentation/Excel/Test%20Documentation%20API%20Testing.xlsx)

| No | Test Scenario ID | Fitur | Role | UAT Test Case ID | Test Result | Test Evidence | Status |
|---|---|---|---|---|---|---|---|
| 1 | API-01 | Pemeriksaan ketersediaan endpoint API | N/A | TC-API-01 | Tidak ditemukan REST API internal pada aplikasi berdasarkan pemeriksaan routing Laravel. | [TC-API-01a](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Evidence/API%20Testing/TC-API-01a.png), [TC-API-01b](https://github.com/AriefRezaZ/TESTINGnQA_KELOMPOK2_07TPLE002/blob/main/Test%20Evidence/API%20Testing/TC-API-01b.png) | N/A |
| 2 | API-02 | Mengambil daftar Ticket (GET) | Client | TC-API-02 | N/A | N/A | Not Run |
| 3 | API-03 | Membuat Ticket baru (POST) | Client | TC-API-03 | N/A | N/A | Not Run |
| 4 | API-04 | Membuat Ticket tanpa Subject (POST) | Client | TC-API-04| N/A | N/A | Not Run |
| 5 | API-05 | Melihat detail Ticket (GET) | Client | TC-API-05 | N/A | N/A | Not Run |
| 6 | API-06 | Mengakses Ticket milik Client lain (GET) | Client | TC-API-06 | N/A | N/A | Not Run |
| 7 | API-07 | Memperbarui status Ticket (PATCH) | Staff | TC-API-07 | N/A | N/A | Not Run |
| 8 | API-08 | Memperbarui penugasan Ticket (PATCH) | Manager | TC-API-08 | N/A | N/A | Not Run |
| 9 | API-09 | Mengakses API tanpa autentikasi | N/A | TC-API-09 | N/A | N/A | Not Run |
| 10 | API-10 | Mengakses API dengan role yang tidak sesuai | Client | TC-API-10 | N/A | N/A | Not Run |