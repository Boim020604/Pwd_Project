# M2 — Backend API & Keamanan Sisi Server

Deliverable Milestone 02 sesuai PPT:
- RESTful API PHP untuk autentikasi dan CRUD laporan.
- Autentikasi JWT untuk endpoint privat.
- Prepared statement, validasi, dan sanitasi input.
- Dokumentasi endpoint dan skenario error 4xx/5xx.
- Koleksi Postman untuk pengujian.

## Struktur
- `api/` — endpoint auth, categories, items, dan bootstrap.
- `config/` — koneksi MySQL.
- `sql_pwd.txt` — skema database proyek.
- `postman/` — koleksi request API.
- `MILESTONE_02_BACKEND_API.md` — dokumentasi API.

## Menjalankan lokal
Letakkan isi folder ini pada direktori proyek Andromeda di XAMPP sehingga `api/`, `config/`, dan `sql_pwd.txt` berada pada root proyek. Import SQL ke database `project_pwd`. Atur `JWT_SECRET` pada environment PHP (minimal 32 karakter). Jalankan Apache dan MySQL.

Base URL contoh: `http://localhost/Andromeda/api`.

Catatan: jalankan seluruh request Postman dan lampirkan hasil aktual sebagai bukti. Dokumentasi test case bukan bukti bahwa semua test sudah dijalankan.
