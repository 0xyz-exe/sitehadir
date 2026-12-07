# Panduan interview

- **Arsitektur:** route memilih `AttendanceController`; controller validasi/memanggil Eloquent; Blade merender tampilan; migration mendefinisikan constraint SQLite.
- **Relasi:** employee belongs to site; attendance belongs to employee dan site. Site disalin ke attendance agar rekam historis tidak ikut berubah saat penugasan berganti.
- **Duplikasi:** unique `(employee_id, attendance_date)` membatasi satu baris/hari pada tingkat DB, termasuk race request.
- **Waktu:** `now()` dari server; `config/app.php` mengatur `Asia/Jakarta`. Form tidak dapat menetapkan timestamp.
- **Check-out:** update bersyarat pada karyawan/hari ini dengan checkout null; request bersaing hanya satu yang mengubah baris.
- **Filter:** query Eloquent parameterized pada tanggal dan site.
- **Keamanan:** Blade escaping melindungi output, Eloquent melindungi SQL parameter, Laravel CSRF token melindungi POST.
- **Tes:** `RefreshDatabase` memakai SQLite in-memory; test data seed; endpoint diuji melalui feature requests.
- **Demonstrasi:** jalankan migration/seed, buka dashboard, pilih Andi, check-in, filter tanggal+Site A, check-out, tunjukkan record dan tes duplicate.
- **Keterbatasan:** belum autentikasi, RBAC, lokasi fisik, Playwright, CI, deployment. Database demo bukan untuk data real.
