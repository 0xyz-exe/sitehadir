# SiteHadir

Aplikasi demo presensi karyawan untuk Site A dan Site B, menggunakan data enam karyawan fiktif.

![Dashboard desktop](docs/screenshots/dashboard-desktop.png)

## Fitur

- Check-in dan check-out menggunakan waktu server dalam zona `Asia/Jakarta`.
- Riwayat presensi dengan filter tanggal dan lokasi.
- Constraint unik mencegah presensi ganda per karyawan per hari.
- Tampilan responsif dan pesan status.
- Lokasi kerja disimpan pada catatan presensi.

## Stack dan data

Laravel 13, PHP 8.4+, Blade, CSS, SQLite, Vite, PHPUnit, Playwright. `AttendanceController` menangani permintaan; Eloquent mengakses tabel `sites`, `employees`, dan `attendances`.

Setiap karyawan terkait dengan lokasi. Catatan presensi menyimpan karyawan, lokasi, tanggal, waktu masuk dan waktu pulang. Database memakai foreign key serta unique constraint pada `(employee_id, attendance_date)`.

```mermaid
erDiagram
  SITES ||--o{ EMPLOYEES : assigns
  SITES ||--o{ ATTENDANCES : records
  EMPLOYEES ||--o{ ATTENDANCES : has
  SITES { int id PK string name }
  EMPLOYEES { int id PK string employee_code UK string full_name int site_id FK }
  ATTENDANCES { int id PK int employee_id FK int site_id FK date attendance_date datetime check_in_at datetime check_out_at }
```

## Screenshot

Cuplikan diambil dengan Playwright dari aplikasi lokal menggunakan data fiktif.

| Tampilan | Screenshot |
|---|---|
| Desktop | ![Dashboard desktop](docs/screenshots/dashboard-desktop.png) |
| Mobile | ![Dashboard mobile](docs/screenshots/dashboard-mobile.png) |
| Check-in | ![Check-in berhasil](docs/screenshots/successful-check-in.png) |
| Check-out | ![Check-out berhasil](docs/screenshots/successful-check-out.png) |
| Riwayat dan filter | ![Riwayat presensi](docs/screenshots/history-filters.png) |

## Instalasi lokal

Prasyarat: PHP 8.4+ dengan `pdo_sqlite`, Composer 2, Node.js, dan npm.

```sh
git clone https://github.com/0xyz-exe/sitehadir.git
cd sitehadir
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm ci --ignore-scripts
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`, lalu pilih karyawan. Seeder menambahkan data fiktif.

## Pengujian

```sh
php artisan test
php vendor/laravel/pint/builds/pint --test
npm run build
npm run e2e
```

Hasil verifikasi lokal terakhir yang tercatat: PHPUnit **9 tes, 36 assertions**; Playwright **2 tes**; Pint dan build Vite lulus. GitHub Actions lulus pada commit `aa69b931713001d1aa8ee150acbb82ce12d5a8ec` ([hasil CI](https://github.com/0xyz-exe/sitehadir/actions/runs/47778361487)). Run tersebut terjadi sebelum pembaruan README ini.

## Keamanan dan batasan

Input divalidasi di server. Eloquent menggunakan parameter query, Blade meng-escape output, dan form dilindungi CSRF. Constraint unik mencegah check-in ganda; check-out hanya mengubah catatan yang belum memiliki waktu pulang.

Aplikasi tidak menyediakan login, pembatasan peran, verifikasi identitas, atau pemeriksaan lokasi fisik. Gunakan sebagai demo dengan data fiktif, bukan untuk presensi produksi.

AI digunakan sebagai alat bantu pengembangan.

## Referensi

- [Laravel 13: Migrations](https://laravel.com/docs/13.x/migrations)
- [Laravel 13: Validation](https://laravel.com/docs/13.x/validation)
- [Laravel 13: CSRF protection](https://laravel.com/docs/13.x/csrf)
- [Playwright documentation](https://playwright.dev/docs/intro)
