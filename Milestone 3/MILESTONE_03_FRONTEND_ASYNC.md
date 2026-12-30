# MILESTONE 03 — Frontend UI & Asynchronous

### 1. Implementasi
Frontend prototipe tersedia pada folder `public/`. Halaman dibuat responsif dengan identitas visual Andromeda dan terhubung ke API menggunakan Fetch API serta `async/await`.

### 2. Komponen modular
- `public/index.html`: struktur halaman dan form.
- `public/assets/style.css`: gaya visual terpisah.
- `public/assets/js/api.js`: modul komunikasi HTTP, header JWT, dan penanganan response.
- `public/assets/js/item-card.js`: Web Component `<item-card>` untuk menampilkan satu laporan secara terenkapsulasi.
- `public/assets/js/app.js`: pengendali login/registrasi, pencarian, filter, CRUD, dan status UI.

### 3. Fitur prototipe
- Registrasi dan login.
- Token JWT disimpan sementara pada `sessionStorage`.
- Membaca laporan dan kategori dari server.
- Pencarian berdasarkan judul/lokasi serta filter jenis hilang/temuan.
- Membuat laporan baru.
- Mengubah judul, deskripsi, dan lokasi laporan milik pengguna.
- Menghapus laporan milik pengguna.
- Status loading, pesan kosong, serta pesan error ditampilkan pada halaman.

### 4. Alur asinkron
1. Pengguna melakukan login melalui form.
2. Browser mengirim JSON ke endpoint autentikasi.
3. API memvalidasi akun dan mengembalikan JWT.
4. Modul API menyertakan JWT pada request privat.
5. Fetch API mengambil data tanpa reload halaman.
6. Web Component merender kartu laporan dan menampilkan tombol edit/hapus untuk pemilik.

### 5. Pengujian fungsional
| Uji | Hasil yang diharapkan |
|---|---|
| Login valid | Masuk ke workspace |
| Login salah | Pesan kesalahan tampil |
| Muat laporan | Kartu laporan tampil tanpa reload |
| Cari/filter | Daftar berubah sesuai kriteria |
| Tambah laporan | Laporan baru tampil setelah refresh data async |
| Edit laporan sendiri | Data berubah |
| Hapus laporan sendiri | Kartu hilang dari daftar |
| Token kedaluwarsa | API mengembalikan 401 dan UI menampilkan pesan |

### 6. Batasan prototipe
Form edit menggunakan `prompt()` bawaan browser. Upload gambar, klaim kepemilikan, notifikasi, dan panel admin belum dimasukkan ke antarmuka API tahap ini; fitur pada aplikasi PHP awal tetap tersedia di folder utama.
