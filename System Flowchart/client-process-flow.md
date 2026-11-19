# Client Process Flow

## Purpose

Dokumen ini menjelaskan alur utama Client dalam membuat tiket support dan memantau perkembangan tiket melalui Client Portal.

## High-Level Process Flow

```mermaid
flowchart TD
    A([Start]) --> B[Access Client Portal]
    B --> C[Login]
    C --> D[Open Client Dashboard]
    D --> E{Select Activity}
    E -->|Create Ticket| F[Submit Support Request]
    F --> G[System Registers Ticket]
    G --> H[View Ticket Information]
    E -->|View Tickets| I[Review Existing Tickets]
    I --> J[View Ticket Details and Status]
    H --> K[Monitor Ticket Progress]
    J --> K
    K --> L[Logout]
    L --> M([End])
```

## Process Description

1. Client membuka Client Portal dan melakukan login.
2. Client mengakses dashboard.
3. Client dapat memilih untuk membuat tiket baru atau melihat tiket yang sudah ada.
4. Untuk membuat tiket, Client mengisi informasi permintaan support dan mengirimkannya.
5. Sistem mendaftarkan tiket dan menampilkan informasi tiket.
6. Untuk memantau tiket, Client membuka daftar tiket dan melihat detail serta statusnya.
7. Client memantau perkembangan penanganan tiket.
8. Client melakukan logout setelah aktivitas selesai.

## Notes

Client hanya dapat melihat tiket yang terkait dengan Client ID miliknya. Form pengajuan tiket menyediakan informasi seperti kategori, prioritas, subjek, dan deskripsi.
