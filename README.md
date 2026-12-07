# SiteHadir

Sistem presensi karyawan outsourcing berbasis lokasi kerja. Demo assessment dengan enam karyawan fiktif di Site A dan Site B.

![Dashboard desktop lokal](docs/screenshots/dashboard-desktop.png)

## Fitur

- Absen masuk/pulang memakai timestamp server (Asia/Jakarta).
- Riwayat presensi, filter tanggal/site, dan empty state.
- Constraint unik database mencegah presensi ganda per karyawan per hari.
- UI responsif, pesan status, CSRF Laravel.
- Site penugasan tersalin ke record untuk mempertahankan histori.

## Pemetaan persyaratan

| Persyaratan assessment | Implementasi |
|---|---|
| Enam karyawan fiktif, dua site | Seeder `DatabaseSeeder` |
| Check-in/out, waktu server, site penugasan | `AttendanceController`; timezone `Asia/Jakarta` |
| Cegah duplikasi harian | unique `(employee_id, attendance_date)` di DB |
| Filter tanggal/site, reset, empty state | Dashboard presensi |
| UI responsif | Breakpoints + Playwright pada 320–1440 px |
| AI disclosure, keamanan, keterbatasan | Bagian keamanan di bawah dan dokumen `SECURITY.md` |

## Teknologi dan arsitektur

Laravel 13, PHP 8.4+, Blade, CSS biasa, SQLite. `AttendanceController` menangani aksi dan halaman; Eloquent mengakses `employees`, `sites`, `attendances`. Database menerapkan foreign key, unique `(employee_id, attendance_date)`, indeks `(attendance_date, site_id)`. Timestamp ditampilkan dalam WIB.

```mermaid
erDiagram
  SITES ||--o{ EMPLOYEES : assigns
  SITES ||--o{ ATTENDANCES : records
  EMPLOYEES ||--o{ ATTENDANCES : has
  SITES { int id PK string name }
  EMPLOYEES { int id PK string employee_code UK string full_name int site_id FK }
  ATTENDANCES { int id PK int employee_id FK int site_id FK date attendance_date datetime check_in_at datetime check_out_at }
```

Schema merinci `created_at`/`updated_at`; attendance unique per employee+date, index date+site.

## Screenshots

Semua gambar di bawah diambil dengan Playwright dari aplikasi lokal yang berjalan, menggunakan identitas fiktif; bukan demo ter-host.

| Tampilan | Cuplikan |
|---|---|
| Desktop | ![Dashboard desktop](docs/screenshots/dashboard-desktop.png) |
| Mobile 390px | ![Dashboard mobile](docs/screenshots/dashboard-mobile.png) |
| Check-in sukses | ![Check-in](docs/screenshots/successful-check-in.png) |
| Check-out sukses | ![Check-out](docs/screenshots/successful-check-out.png) |
| Histori/filter | ![Histori](docs/screenshots/history-filters.png) |

## Instalasi lokal

Prasyarat: PHP 8.4+ (`pdo_sqlite`), Composer 2, Node.js/npm.

```sh
git clone https://github.com/0xyz-exe/sitehadir.git
cd sitehadir
composer install
cp .env.example .env
php artisan key:generate
# Migration membuat SQLite file bila belum ada.
php artisan migrate --seed
npm ci --ignore-scripts
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Pilih karyawan untuk mencatat presensi. Seeder memuat data fiktif. Tidak ada login; jangan gunakan untuk kehadiran sungguhan.

## Pengujian

```sh
php artisan test
php artisan migrate:fresh --seed
npm run build
npm run e2e
```

Verifikasi lokal pasca-rapi: PHPUnit **9 passed, 36 assertions**; Playwright **2 passed**, termasuk check-in/out, filter, persistence, responsif 320/375/768/1024/1440 px dan tanpa overflow; view cache dan production build berhasil.

- `composer validate`: manifest valid.
- `composer audit`: tidak menemukan advisori kerentanan.
- `npm audit`: 0 vulnerabilities; `npm ci --ignore-scripts` berhasil.
- Pint `--test`: passed via `php vendor/laravel/pint/builds/pint --test` setelah merapikan dua format.
- CI GitHub Actions terakhir lulus pada commit `f657246`: https://github.com/0xyz-exe/sitehadir/actions/runs/47767691870. Perubahan refactor di worktree ini belum dipush atau diuji oleh CI.

## Dokumentasi rujukan

- [Laravel 13 — Migrations](https://laravel.com/docs/13.x/migrations)
- [Laravel 13 — Validation](https://laravel.com/docs/13.x/validation)
- [Laravel 13 — CSRF protection](https://laravel.com/docs/13.x/csrf)
- [Playwright — Documentation](https://playwright.dev/docs/intro)

## Keamanan dan batasan

Validasi ID sisi server, ORM parameterized, Blade escaping, CSRF Laravel. Unique constraint mencegah race duplikat check-in; check-out berupa update bersyarat atomik. Tidak ada autentikasi, verifikasi identitas, atau RBAC; siapa pun dapat memilih karyawan pada demo. Site tidak memverifikasi lokasi fisik. Sebelum penggunaan produksi, tambahkan autentikasi, otorisasi admin, audit/retensi data, HTTPS, dan konfigurasi secret produksi.

Dokumen: [PRD](PRD.md), [Security](SECURITY.md), [Styleguide](STYLEGUIDE.md), [Tech stack](TECHSTACK.md), [Task status](TASK.md), [Skills](SKILLS.md), [Interview guide](INTERVIEW-GUIDE.md), [Assessment submission draft](ASSESSMENT-SUBMISSION.md).

## AI assistance

Dikembangkan dengan bantuan AI, diizinkan oleh brief assessment.
