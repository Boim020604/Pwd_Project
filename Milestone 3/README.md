# M3 — Frontend UI & Asynchronous

Deliverable Milestone 03 sesuai PPT:
- Prototipe web terintegrasi.
- UI modular melalui Web Component.
- Fetch API dengan async/await.
- Penanganan loading dan error.
- Fitur login serta CRUD laporan.

## Struktur
- `public/index.html` — halaman aplikasi.
- `public/assets/style.css` — stylesheet.
- `public/assets/js/api.js` — modul request API.
- `public/assets/js/item-card.js` — Web Component kartu laporan.
- `public/assets/js/app.js` — interaksi dan alur aplikasi.
- `public/config.js` — alamat backend API.

## Integrasi dengan M2
Frontend ini membutuhkan backend dari folder `M2-Backend-API`. Jalankan backend di XAMPP pada `http://localhost/Andromeda/api`, lalu buka `http://localhost/Andromeda/public/`. Jika lokasi berbeda, sesuaikan `public/config.js`.

Folder ini merupakan deliverable frontend; untuk menjalankan keseluruhan aplikasi, gabungkan dengan backend M2 dalam satu root proyek.
