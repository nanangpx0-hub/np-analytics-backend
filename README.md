# NP Analytics Backend

Backend terpisah untuk sinkronisasi data dan admin panel (PHP 8.2 compatible).

## Prasyarat
- PHP 8.2+
- Composer
- MySQL 8+

## Setup Singkat
1. Masuk ke folder backend:
   ```bash
   cd backend
   ```
2. Install dependency:
   ```bash
   composer install
   ```
3. Konfigurasi environment:
   ```bash
   cp .env.example .env
   ```
   Edit `.env`:
   - `DB_*` untuk MySQL
   - `SYNC_API_KEY` untuk proteksi API
   - `ADMIN_EMAIL` dan `ADMIN_PASSWORD` untuk user admin awal
4. Generate key dan migrate:
   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   ```
5. Jalankan server:
   ```bash
   php artisan serve
   ```

## Admin Panel
Buka: `http://localhost:8000/login`

## Sync API
Semua endpoint memakai header `X-SYNC-KEY` dengan nilai `SYNC_API_KEY`.

- Pull: `GET /api/sync/pull?since=ISO8601`
- Push: `POST /api/sync/push`

## Catatan
- Data yang dihapus akan **soft delete** dan tetap disinkronkan melalui `deleted_at`.
- Mobile app dapat melakukan add/edit lokal lalu `push` ke backend.
