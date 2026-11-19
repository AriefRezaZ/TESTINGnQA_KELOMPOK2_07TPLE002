**TEST SCENARIO**

**CLIENT**

| **ID**   | **Fitur**                   | **Test Skenario**                                                        |
| -------- | --------------------------- | ------------------------------------------------------------------------ |
| TS-CL-01 | Login                       | Memastikan Client berhasil login menggunakan akun yang valid             |
| TS-CL-02 | Login                       | Memastikan sistem menolak login apabila data yang dimasukkan tidak valid |
| TS-CL-03 | Membuat Ticket              | Memastikan Client dapat mengisi Form Ticket                              |
| TS-CL-04 | Submit Ticket               | Memastikan Ticket berhasil disimpan oleh sistem.                         |
| TS-CL-05 | Submit Ticket               | Memastikan sistem menangani kegagalan penyimpanan Ticket.                |
| TS-CL-06 | Melihat Status Ticket       | Memastikan Client dapat melihat status Ticket yang sudah selesai.        |
| TS-CL-07 | Melihat Status Ticket       | Memastikan Client dapat melihat status Ticket yang belum selesai.        |
| TS-CL-08 | Membuat Rating dan Feedback | Memastikan Rating dan Feedback berhasil disimpan oleh sistem.            |
| TS-CL-09 | Membuat Rating dan Feedback | Memastikan sistem menangani kegagalan penyimpanan Rating dan Feedback    |
| TS-CL-10 | Logout                      | Memastikan Client dapat logout dari sistem                               |

**STAFF**

| **ID**   | **Fitur**                   | **Test Skenario**                                                                    |
| -------- | --------------------------- | ------------------------------------------------------------------------------------ |
| TS-ST-01 | **Login**                   | Memastikan Staff berhasil login menggunakan akun yang valid.                         |
| TS-ST-02 | **Login**                   | Memastikan sistem menolak login menggunakan akun yang tidak valid.                   |
| TS-ST-03 | Melihat Ticket Board        | Memastikan Staff dapat melihat Ticket Board.                                         |
| TS-ST-04 | Menerima Permohonan Ticket  | Memastikan Staff dapat melihat permohonan Ticket yang masuk.                         |
| TS-ST-05 | Menerima Permohonan Ticket  | Memastikan sistem menampilkan kondisi ketika Staff tidak menerima permohonan Ticket. |
| TS-ST-06 | Memilih Ticket              | Memastikan Staff dapat memilih Ticket yang akan ditangani.                           |
| TS-ST-07 | Mengupdate Status Ticket    | Memastikan Staff dapat mengupdate status Ticket.                                     |
| TS-ST-08 | Mengupdate Status Ticket    | Memastikan perubahan status Ticket berhasil disimpan oleh sistem.                    |
| TS-ST-09 | Mengupdate Status Ticket    | Memastikan sistem menangani kegagalan penyimpanan perubahan status Ticket.           |
| TS-ST-10 | Melihat Status Ticket       | Memastikan Staff dapat melihat status Ticket setelah diperbarui.                     |
| TS-ST-11 | Melihat Rating dan Feedback | Memastikan Staff dapat melihat Rating dan Feedback dari Client.                      |
| TS-ST-12 | Logout                      | Memastikan Staff berhasil logout dari sistem.                                        |

**Manager**

| **ID**   | **Fitur**                   | **Test Skenario**                                                          |
| -------- | --------------------------- | -------------------------------------------------------------------------- |
| TS-MG-01 | Login                       | Memastikan Manager berhasil login menggunakan akun yang valid.             |
| TS-MG-02 | Login                       | Memastikan sistem menolak login menggunakan akun yang tidak valid.         |
| TS-MG-03 | Melihat Dashboard Statistik | Memastikan Manager dapat melihat Dashboard setelah login.                  |
| TS-MG-04 | Melihat Ticket Board        | Memastikan Manager dapat melihat Ticket Board.                             |
| TS-MG-05 | Menerima Permohonan Ticket  | Memastikan Manager dapat melihat daftar permohonan Ticket yang masuk.      |
| TS-MG-06 | Menerima Permohonan Ticket  | Memastikan sistem menampilkan kondisi ketika tidak ada permohonan Ticket.  |
| TS-MG-07 | **Memilih Ticket**          | Memastikan Manager dapat memilih Ticket yang akan diproses.                |
| TS-MG-08 | **Memilih Staff**           | Memastikan Manager dapat memilih Staff untuk menangani Ticket.             |
| TS-MG-09 | **Menentukan SLA**          | Memastikan Manager dapat menentukan SLA untuk Ticket.                      |
| TS-MG-10 | Penugasan Ticket            | Memastikan penugasan Staff dan SLA berhasil disimpan oleh sistem.          |
| TS-MG-11 | Penugasan Ticket            | Memastikan sistem menangani kegagalan penyimpanan penugasan Staff dan SLA. |
| TS-MG-12 | Melihat Status Ticket       | Memastikan Manager dapat melihat status Ticket yang telah diproses.        |
| TS-MG-13 | Logout                      | Memastikan Manager berhasil logout dari sistem.                            |