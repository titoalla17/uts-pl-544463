# PRD: Daftar Tonton Prioritas (Priority Watchlist)

## 1. Masalah
Pengguna aplikasi **FilmKu UTS** sering menyimpan banyak katalog film sehingga kesulitan menentukan film mana yang benar-benar akan ditonton dalam waktu dekat. Tanpa pembatasan daftar prioritas, daftar tontonan menumpuk tanpa eksekusi dan pengguna juga kerap menandai film yang belum rilis sehingga tidak bisa langsung ditonton.

## 2. Penggunanya Siapa
Pengguna terautentikasi (*logged-in user*) pada aplikasi FilmKu UTS yang mengelola koleksi film pribadinya melalui antarmuka web maupun API.

## 3. Out of Scope
- Berbagi daftar watchlist ke pengguna lain (publik/sosial).
- Pengingat jadwal tonton via email atau notifikasi push.
- Pengurutan ulang (*drag-and-drop ranking*) manual antar-item watchlist.

## 4. Acceptance Criteria
1. **Batas Maksimal 3 Film Aktif:** Pengguna hanya dapat memiliki maksimal 3 item watchlist berstatus `active` secara bersamaan. Permintaan `POST /api/watchlist` ke-4 ketika sudah terdapat 3 item aktif wajib ditolak dengan kode status **422 Unprocessable Entity** dan pesan error yang jelas.
2. **Larangan Film Belum Rilis (Aturan Bisnis Khusus):** Film dengan `tahun_rilis` lebih besar dari tahun berjalan saat ini (film mendatang) tidak diizinkan masuk ke Watchlist Prioritas dan wajib ditolak dengan kode status **422 Unprocessable Entity**.
3. **Pencegahan Duplikasi & Isolasi Kepemilikan:** Pengguna tidak dapat menambahkan `film_id` yang sama lebih dari sekali ke dalam watchlist miliknya (ditolak **422 Unprocessable Entity**), dan permintaan tanpa token autentikasi valid ditolak dengan **401 Unauthorized**.