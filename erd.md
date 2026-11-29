# Entity Relationship Diagram (ERD) — Fitur Watchlist

## Relasi Antar-Entitas
- `users` (1) ────< (N) `watchlists`
- `films` (1) ────< (N) `watchlists`

## Definisi Tabel `watchlists`

| Kolom | Tipe Data | Constraint Database | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY, AUTO_INCREMENT` | Identitas unik entri watchlist |
| `user_id` | `BIGINT UNSIGNED` | `NOT NULL, FOREIGN KEY -> users(id) ON DELETE CASCADE` | Pemilik daftar tonton |
| `film_id` | `BIGINT UNSIGNED` | `NOT NULL, FOREIGN KEY -> films(id) ON DELETE CASCADE` | Film yang ditandai prioritas |
| `status` | `VARCHAR(20)` | `NOT NULL, DEFAULT 'active'` | Status item (`active` atau `watched`) |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Waktu ditambahkan |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Waktu diperbarui |

## Aturan Integritas yang Ditegakkan Database
1. **Foreign Key Cascade:** `user_id` merujuk ke `users.id` dan `film_id` merujuk ke `films.id` dengan `ON DELETE CASCADE` agar tidak ada data yatim (*orphan records*).
2. **Composite Unique Index:** `UNIQUE (user_id, film_id)` mencegah satu pengguna menyimpan film yang sama dua kali di tingkat basis data.
3. **Non-Nullable Columns:** `user_id`, `film_id`, dan `status` wajib terisi (`NOT NULL`).