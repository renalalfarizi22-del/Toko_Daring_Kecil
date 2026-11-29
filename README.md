# TokoAman – Aplikasi Web Toko Daring Kecil (Laravel + SQLite)

**TokoAman** adalah aplikasi web toko daring kecil (katalog produk dan pemesanan) berbasis **PHP + Laravel + SQLite** yang disusun dalam **dua proyek terpisah** untuk mendemonstrasikan kondisi sebelum dan sesudah pengamanan aplikasi web:

- [`vulnerable/`](vulnerable/) — **Versi Rentan**: sengaja mempertahankan celah SQL Injection (Syarat 8), Stored XSS via `{!! ... !!}` (Syarat 9), dan IDOR pada `/pesanan/{id}` (Syarat 10) untuk keperluan pengujian lokal.
- [`secure/`](secure/) — **Versi Aman**: menerapkan hashing `bcrypt` + salt unik (Syarat 2), enkripsi alamat `AES-256-GCM` (Syarat 3), kueri berparameter Eloquent (Syarat 8), auto-escaping Blade `{{ ... }}` + middleware `SecurityHeaders` (Syarat 9), serta proteksi IDOR `403`, `EnsureAdmin`, dan hardening cookie sesi (Syarat 10).

> [!CAUTION]
> **Peringatan Keamanan:** Jangan pernah menjalankan `vulnerable/` pada alamat publik (`0.0.0.0`) atau mengunggahnya ke server/VM produksi. Versi rentan **wajib** hanya dijalankan secara lokal pada `127.0.0.1` (`--host=127.0.0.1 --port=8001`). Jangan pernah meng-commit `.env`, `*.sqlite`, atau kunci rahasia ke repositori.

---

## 1. Prasyarat Lingkungan

- **PHP 8.2+** (teruji pada PHP 8.3.37) dengan ekstensi aktif:
  - `pdo_sqlite`
  - `sqlite3`
  - `openssl`
  - `mbstring`, `fileinfo`, `curl`, `zip`
- **Composer 2.x**
- **Laravel Framework 13.x** (terpasang via `composer install`)

---

## 2. Cara Setup Awal (Lokal)

Lakukan langkah berikut untuk **masing-masing** folder (`vulnerable/` dan `secure/`).

### A. Setup `vulnerable/`

```bash
cd vulnerable
composer install
cp .env.example .env
php artisan key:generate
```

Buat berkas database SQLite kosong lalu jalankan migrasi dan seeder:

```bash
# Linux / macOS / Git Bash
touch database/database.sqlite

# Windows PowerShell
# New-Item -ItemType File -Path database/database.sqlite -Force | Out-Null

php artisan migrate --seed
```

### B. Setup `secure/`

```bash
cd secure
composer install
cp .env.example .env
php artisan key:generate
```

> [!NOTE]
> Di `secure/.env.example`, `SESSION_SECURE_COOKIE=true` disiapkan untuk deployment HTTPS. Jika menguji secara lokal melalui HTTP (`http://127.0.0.1:8000`), ubah sementara di `secure/.env` menjadi:
> ```env
> SESSION_SECURE_COOKIE=false
> ```

Buat berkas database SQLite lalu jalankan migrasi dan seeder:

```bash
# Linux / macOS / Git Bash
touch database/database.sqlite

# Windows PowerShell
# New-Item -ItemType File -Path database/database.sqlite -Force | Out-Null

php artisan migrate --seed
```

---

## 3. Menjalankan Kedua Proyek Secara Lokal

Buka dua terminal terpisah:

- **Versi Rentan (`127.0.0.1:8001`):**
  ```bash
  cd vulnerable
  php artisan serve --host=127.0.0.1 --port=8001
  ```
  Akses di browser: `http://127.0.0.1:8001`

- **Versi Aman (`127.0.0.1:8000`):**
  ```bash
  cd secure
  php artisan serve --host=127.0.0.1 --port=8000
  ```
  Akses di browser: `http://127.0.0.1:8000`

---

## 4. Akun Uji Fiktif (DatabaseSeeder)

Kedua proyek menggunakan akun uji fiktif yang sama setelah `php artisan migrate --seed`:

| Username | Email | Password Uji | Peran (`role`) | Keterangan |
| --- | --- | --- | --- | --- |
| `admin` | `admin@tokoaman.local` | `AdminToko123!` | `admin` | Mengelola semua produk (`/admin/produk`) & pesanan (`/admin/pesanan`) |
| `pelanggan_a` | `pelanggan_a@tokoaman.local` | `Pelanggan123!` | `customer` | Pelanggan uji 1 (dipakai menguji IDOR ke `/pesanan/5`) |
| `pelanggan_b` | `pelanggan_b@tokoaman.local` | `Pelanggan123!` | `customer` | Pelanggan uji 2 (pemilik pesanan `#5` untuk uji IDOR) |

> Password `pelanggan_a` dan `pelanggan_b` sengaja sama untuk membuktikan bahwa `bcrypt` menghasilkan `password_hash` yang berbeda karena salt unik per pengguna.

---

## 5. Perbedaan `vulnerable/` vs `secure/` & Skenario Demo

| Aspek Keamanan | `vulnerable/` (Sebelum) | `secure/` (Sesudah) |
| --- | --- | --- |
| **Syarat 2 (Password)** | `Hash::make` saat seed/register, tetapi bypass login lewat SQLi | `Hash::make` (`bcrypt`), minimal 8 karakter (`AppServiceProvider`), `Hash::check` + `User::where()` |
| **Syarat 3 (Alamat Pengiriman)** | Disimpan plaintext ke `shipping_address_enc` | Dienkripsi **AES-256-GCM** (`nonce 12B + tag 16B + ciphertext`) via `app/Services/AddressCipher.php` memakai `APP_KEY` |
| **Syarat 8 (SQL Injection)** | Raw SQL concatenation di `AuthController` dan `ProductController` | Eloquent ORM berparameter (`where(...)`, `like`), admin dilindungi middleware `EnsureAdmin` |
| **Syarat 9 (XSS & Headers)** | `{!! $order->note !!}` di view pesanan (`orders/show`, `orders/index`, `admin/orders/index`) | Auto-escaping `{{ $order->note }}` di seluruh Blade + middleware global `SecurityHeaders` (`CSP`, `nosniff`, `X-Frame-Options: DENY`) |
| **Syarat 10 (IDOR & Sesi)** | `/pesanan/{id}` tidak memeriksa `user_id` maupun peran | Cek kepemilikan (`$order->user_id === $user->id \|\| $user->role === 'admin'`, selain itu `403`); cookie `http_only => true`, `same_site => 'lax'`, `secure => env('SESSION_SECURE_COOKIE', true)`; regenerasi sesi saat login & `invalidate()` saat logout |

### Ringkasan Skenario Demo Sebelum vs Sesudah
1. **SQL Injection (`' OR '1'='1`):**
   - Pada `vulnerable`: masukkan `' OR '1'='1` di `/login` (password sembarang) → berhasil masuk sebagai `admin`; masukkan `' OR '1'='1` atau `UNION SELECT` di `/produk?q=...` → memanipulasi hasil pencarian.
   - Pada `secure`: payload yang sama pada `/login` ditolak (`Username atau password salah`) dan pada `/produk?q=...` diperlakukan sebagai teks pencarian biasa.
2. **Stored XSS (`<script>alert('XSS')</script>`):**
   - Pada `vulnerable`: buat pesanan dengan `note` berisi `<script>alert('XSS')</script>`, lalu buka detail pesanan → skrip tereksekusi di browser.
   - Pada `secure`: teks tampil aman sebagai `&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;` dan dibatasi `Content-Security-Policy`.
3. **IDOR (`/pesanan/5`):**
   - Pada `vulnerable`: login sebagai `pelanggan_a`, buka `/pesanan/5` → data dan alamat `pelanggan_b` terbuka (`200 OK`).
   - Pada `secure`: login sebagai `pelanggan_a`, buka `/pesanan/5` → ditolak dengan HTTP `403 Forbidden`.

---

## 6. Menjalankan Pengujian Otomatis (`php artisan test`)

Kedua proyek dilengkapi Feature Test PHPUnit (`VulnerabilityDemoTest` pada `vulnerable/` dan `SecurityTest` pada `secure/`):

```bash
# Uji pembuktian celah pada versi rentan (6 tests)
cd vulnerable
php artisan test

# Uji seluruh kontrol keamanan pada versi aman (8 tests)
cd ../secure
php artisan test
```

---

## 7. Panduan Ringkas Siap Deploy (`secure/` ke VM Ubuntu + Nginx + PHP-FPM)

Saat memindahkan aplikasi ke VM produksi (konfigurasi Nginx, HTTPS self-signed, `ufw`, SSH, dan `backup.sh` dilakukan di tingkat OS VM):

1. Salin **hanya direktori `secure/`** ke VM (jangan salin `vulnerable/`).
2. Jalankan instalasi dependensi produksi:
   ```bash
   composer install --no-dev --optimize-autoloader
   cp .env.example .env
   php artisan key:generate
   ```
3. Sesuaikan `.env` produksi:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://<host-atau-ip-vm>`
   - `DB_CONNECTION=sqlite`
   - `DB_DATABASE=/opt/app/data/tokoaman.db` (atau path absolut file SQLite pada VM)
   - `DB_FOREIGN_KEYS=true`
   - `SESSION_SECURE_COOKIE=true`
4. Siapkan database & cache Laravel:
   ```bash
   php artisan migrate --force
   # Opsional jika ingin memuat akun uji awal:
   # php artisan db:seed --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
5. Arahkan `root` Nginx ke direktori `secure/public`, jalankan PHP-FPM sebagai akun layanan non-root (`appsvc`), dan batasi izin akses `.env` serta berkas database SQLite (`chmod 600` untuk `.env` dan izin non-world-readable untuk berkas SQLite).

---

## 8. Referensi Dokumentasi Proyek

- [PRD_TokoAman_230170042.md](PRD_TokoAman_230170042.md) — Spesifikasi kebutuhan fungsional dan 10 syarat keamanan.
- [docs/WEB_ARCHITECTURE.md](docs/WEB_ARCHITECTURE.md) — Arsitektur web, skema SQLite, dan peta route.
- [docs/TICKETS.md](docs/TICKETS.md) — Indeks 12 ticket pengembangan web (`WEB-01` – `WEB-12`).
