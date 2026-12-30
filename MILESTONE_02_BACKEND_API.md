# MILESTONE 02 — Backend API & Keamanan Sisi Server
## Proyek Andromeda — Lost & Found

### 1. Tujuan
Menyediakan RESTful API PHP untuk autentikasi pengguna dan pengelolaan laporan barang hilang/temuan. API memakai JSON, HTTP method, status code, prepared statement, validasi input, serta JWT untuk endpoint privat.

### 2. Endpoint API
Base URL lokal: `http://localhost/Andromeda/api`

| Method | Endpoint | Akses | Fungsi |
|---|---|---|---|
| POST | `/auth.php?action=register` | Publik | Registrasi pengguna |
| POST | `/auth.php?action=login` | Publik | Login dan memperoleh JWT |
| GET | `/categories.php` | JWT | Mengambil kategori barang |
| GET | `/items.php` | JWT | Membaca laporan; mendukung `q` dan `type` |
| POST | `/items.php` | JWT | Membuat laporan |
| PUT | `/items.php?id={id}` | JWT + pemilik | Memperbarui laporan |
| DELETE | `/items.php?id={id}` | JWT + pemilik | Menghapus laporan |

### 3. Format permintaan
Login:
```json
{"email":"user@example.com","password":"passwordku"}
```
Pembuatan laporan:
```json
{
  "title":"Dompet hitam",
  "description":"Dompet kulit hitam dengan kartu identitas",
  "type":"lost",
  "category_id":3,
  "location":"Perpustakaan Kampus",
  "whatsapp_number":"081234567890",
  "incident_date":"2026-12-29 10:00:00"
}
```
Endpoint privat menggunakan header:
`Authorization: Bearer <JWT>`

### 4. Keamanan
- Password disimpan menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`.
- JWT ditandatangani dengan HMAC-SHA256 dan memiliki masa berlaku 1 jam.
- Semua query yang menerima input menggunakan prepared statement.
- Validasi tipe laporan, panjang teks, email, nomor WhatsApp, dan field wajib.
- Pengguna hanya dapat mengubah/menghapus laporan miliknya sendiri.
- Header `X-Content-Type-Options: nosniff` dan `Cache-Control: no-store`.
- Frontend memasukkan data teks melalui `textContent`, bukan HTML mentah, untuk mengurangi risiko XSS.
- Rahasia JWT dan kredensial database disimpan sebagai environment variable.

### 5. Skenario pengujian Postman
1. Register dengan data valid → `201 Created`.
2. Register email yang sudah digunakan → `409 Conflict`.
3. Login dengan kredensial valid → `200 OK` dan token.
4. Login password salah → `401 Unauthorized`.
5. GET categories tanpa token → `401 Unauthorized`.
6. GET items dengan token → `200 OK`.
7. POST item dengan field wajib kosong → `422 Unprocessable Entity`.
8. POST item valid → `201 Created`.
9. PUT/DELETE ID yang bukan milik pengguna → `404 Not Found`.
10. Method yang tidak didukung → `405 Method Not Allowed`.
11. JSON tidak valid → `400 Bad Request`.
12. Koneksi database gagal / konfigurasi server salah → `500 Internal Server Error`.

### 6. Catatan
Pengujian skenario di atas merupakan daftar test case yang harus dijalankan di Postman/Insomnia. Simpan hasil aktual (response dan status code) sebagai bukti praktikum; jangan mengklaim pengujian berhasil sebelum dijalankan.
