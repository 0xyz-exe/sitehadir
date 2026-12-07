# Status pengerjaan

- Aplikasi presensi: enam karyawan fiktif, dua lokasi, aturan check-in/out dan constraint unik di database.
- Filter tanggal/lokasi tervalidasi di server; database tetap mencegah check-in ganda saat request bersamaan.
- CSS dipisah dari Blade dan dikompilasi oleh Vite; tidak ada JavaScript aplikasi.
- Tes: PHPUnit 8 lulus (28 assertions); Playwright 2 lulus; lebar 320–1440 px.
- `composer validate`, `composer audit`, npm audit, Pint, Blade view cache, dan Vite production build lulus.
- Rilis publik: https://github.com/0xyz-exe/sitehadir
- Catatan: autentikasi/verifikasi identitas belum tersedia; bukan untuk penggunaan produksi.
