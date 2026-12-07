# Kebutuhan produk — SiteHadir

## Tujuan dan pengguna
Demo assessment untuk pencatatan kehadiran enam karyawan outsourcing fiktif pada dua lokasi. Pengguna demo memilih karyawan dari daftar; sistem merekam masuk dan memperbarui catatan saat pulang.

## Aturan bisnis
- Kode karyawan unik; setiap karyawan terhubung ke lokasi.
- Maksimal satu catatan per karyawan per tanggal—dibatasi database.
- Pulang hanya dapat dicatat setelah masuk pada tanggal yang sama, satu kali.
- Server menentukan waktu WIB dan lokasi berdasarkan penugasan, bukan input browser.
- Riwayat mendukung filter tanggal/lokasi, reset, dan tampilan kosong.
- Tidak ada login atau verifikasi identitas. Data hanya fiktif; aplikasi bukan untuk absensi nyata.

## Data
`sites`, `employees`, `attendances` memakai foreign key. Kode karyawan dan pasangan karyawan+tanggal unik; attendance menyimpan lokasi saat pencatatan agar histori tidak berubah bila penugasan diperbarui.

## Kriteria dan bukti
- [x] 6 karyawan fiktif, 2 lokasi; check-in/out dan validasi backend.
- [x] Proteksi duplikasi di database; tanggal/waktu server `Asia/Jakarta`.
- [x] Filter tanggal/lokasi, reset, empty state, layout responsif.
- [x] 9 tes PHPUnit (36 assertions) dan 2 tes Playwright lulus pada ukuran 320–1440 px.
- [x] CI lulus pada commit `f657246`: https://github.com/0xyz-exe/sitehadir/actions/runs/47767691870. Refactor lokal setelahnya belum masuk CI.
- [x] Screenshot nyata tersimpan di `docs/screenshots/`.
- [ ] Autentikasi, identifikasi karyawan, dan validasi lokasi fisik—di luar cakupan demo.
- [ ] Deployment live; tidak tersedia hosting gratis dengan penyimpanan persisten yang diverifikasi.
