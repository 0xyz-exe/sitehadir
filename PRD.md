# PRD — SiteHadir

## Tujuan
Catat presensi harian enam karyawan outsourcing fiktif di dua site untuk demo assessment.

## Pengguna dan alur
Pengunjung demo memilih karyawan dari daftar. Check-in menyimpan timestamp server dan site penugasan. Check-out memperbarui catatan masuk hari itu satu kali. Dashboard menampilkan ringkasan serta riwayat dengan filter tanggal/site.

## Aturan
- Kode karyawan unik; karyawan terhubung ke site.
- Maksimum satu baris per karyawan per tanggal, enforced database.
- Check-out perlu record hari yang sama dan hanya terjadi sekali.
- Tanggal/waktu mengikuti konfigurasi Asia/Jakarta; request tidak menentukan timestamp atau site.
- Filter gabungan tanggal/site, reset, empty state.
- Data demo hanya fiktif; autentikasi bukan fitur assessment inti dan pemakaian nyata dilarang tanpa identity verification.

## Data model
`sites(id,name)`; `employees(id,employee_code,full_name,site_id)`; `attendances(id,employee_id,site_id,attendance_date,check_in_at,check_out_at)`. Foreign keys, unique constraints, indexes documented in migration. `site_id` in attendance records historical assignment.

## Acceptance / status
- [x] Six demo employees, two sites.
- [x] Check-in/out and DB duplicate prevention.
- [x] Jakarta time, server-owned fields.
- [x] Date + site filters, reset, empty state.
- [x] Responsive layout CSS breakpoints include 380/760 px.
- [x] PHPUnit business-flow coverage (10 tests).
- [ ] Playwright browser flows and viewport measurements.
- [ ] CI workflow, public publication, fresh-install run, real screenshots.
