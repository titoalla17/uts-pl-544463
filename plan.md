# Rencana Implementasi Fitur Watchlist Prioritas (`plan.md`)

1. **Spesifikasi Produk (`PRD.md`):** Mendefinisikan masalah, target pengguna, batasan ruang lingkup (*out of scope*), dan 3 *acceptance criteria* yang dapat diuji kegagalannya.
2. **Desain Basis Data & Migrasi (`erd.md` & `migration`):** Merancang relasi tabel `watchlists` beserta batasan integritas (`foreign key`, `not null`, dan `unique(user_id, film_id)`).
3. **Kontrak API & Rencana Kerja (`openapi.yaml` & `plan.md`):** Mendokumentasikan skema request/response (200, 201, 401, 422) serta memecah pengerjaan ke dalam unit commit yang terukur.
4. **Penulisan Pengujian Otomatis Lebih Dulu (`WatchlistTest.php`):** Membuat *feature test* untuk seluruh *acceptance criteria* (kuota maksimal 3 item, larangan film belum rilis, dan duplikasi) serta memverifikasi status tes gagal (*Red*) sebelum kode produksi ditulis.
5. **Implementasi Backend API (`Watchlist` Model, Controller, & Route):** Mengimplementasikan logika validasi dan aturan bisnis pada endpoint `GET /api/watchlist` dan `POST /api/watchlist` hingga seluruh pengujian lulus (*Green*) tanpa mengubah berkas tes.
6. **Integrasi Antarmuka Pengguna (`frontend`):** Menambahkan tombol dan tampilan daftar Watchlist Prioritas pada frontend serta memverifikasinya berjalan melalui Docker Compose.