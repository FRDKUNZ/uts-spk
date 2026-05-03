# SPK Penentuan Lokasi Strategis Cabang Cafe

Website dashboard Laravel untuk menentukan lokasi terbaik pembukaan cabang cafe menggunakan kombinasi metode AHP dan WP.

## Fitur

- Dashboard publik tanpa login.
- CRUD kriteria dengan tipe `benefit` atau `cost`.
- Input matriks AHP 4x4, normalisasi, eigen vector, CI, CR, dan validasi `CR < 0.1`.
- CRUD alternatif lokasi cafe.
- Input penilaian alternatif per kriteria.
- Perhitungan Weighted Product otomatis: nilai S, nilai V, dan ranking.
- Dashboard visual, laporan PDF, dan API JSON `/api/hasil`.

## Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Konfigurasi MySQL pada `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spk_lokasi_cafe
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan:

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

## Rumus

AHP:

- Matriks perbandingan berpasangan disimpan di tabel `ahp_matriks`.
- Normalisasi kolom: `nilai_ij / total_kolom_j`.
- Bobot prioritas: rata-rata setiap baris matriks normalisasi.
- `CI = (lambda_max - n) / (n - 1)`.
- `CR = CI / RI`, dengan `RI(4) = 0.90`.
- Bobot kriteria hanya diperbarui ketika `CR < 0.1`.

WP:

- Bobot berasal dari hasil AHP.
- Kriteria `benefit` memakai pangkat positif.
- Kriteria `cost` memakai pangkat negatif.
- `S_i = product(x_ij ^ w_j)`.
- `V_i = S_i / sum(S_i)`.

## Struktur Utama

- `app/Services/AhpService.php`: logika matriks, normalisasi, eigen vector, CI, CR.
- `app/Services/WpService.php`: logika nilai S, nilai V, ranking, persist hasil.
- `app/Http/Controllers`: controller MVC dan API.
- `database/migrations/2026_05_03_000001_create_spk_tables.php`: tabel SPK.
- `database/seeders/DatabaseSeeder.php`: data dummy pengujian.
