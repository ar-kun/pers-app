# Tahap 0 — baseline dan kontrak implementasi

Tanggal: 8 Oktober 2026. Sumber: `main` pada `ffc9b93c38becaafc0b43aefad7b6169716a95f1`.
Branch: `chore/stage-0-baseline-20261008`. Referensi: #62 dan #67, keduanya tetap terbuka.

Tahap ini menyiapkan pengukuran awal dan usulan kontrak untuk direview pemilik. Tidak ada perbaikan perilaku produk, migrasi Vue, atau perubahan dependency lockfile. Audit lengkap dan roadmap tetap dikirim di luar repository; dokumen ini hanya hasil implementasi tahap 0.

## Hasil dan batas verifikasi

| Pemeriksaan | Hasil lokal | Batas |
|---|---|---|
| Composer install dari lockfile | Berhasil, 165 package | PHP 8.3.6, Composer 2.8.12 |
| Composer validate --strict --no-check-publish | Lulus | Tidak menyatakan dependency bebas advisory |
| PHPUnit seluruh suite | 40 test, 72 assertion, lulus | SQLite in-memory; belum membuktikan perilaku MySQL produksi |
| Test baseline baru | 9 test | Render guest, redirect dan slug tidak ditemukan; belum menguji seluruh editorial/otorisasi |
| npm ci dan npm run build | Berhasil | Node 24.19.0 lokal; CI menggunakan Node 22 |
| Vite build | 55 module | Peringatan urutan Google Playfair CSS `@import` masih ada |
| Route runtime | 56 route | Termasuk route framework/integrasi; bukan semuanya halaman publik |
| Visual desktop/mobile dan SPA | Belum terverifikasi | Playwright tersedia, binary Chromium tidak tersedia; download browser gagal berupa arsip tidak valid |
| Hosting Vue SSR | Belum terverifikasi | Belum ada informasi hosting atau proses Node produksi |

Baseline render visual yang belum tersedia harus dilengkapi pada lingkungan dengan browser sebelum pilot Vue dibandingkan. Fixture lokal menggunakan database SQLite terpisah, company contoh dan dua artikel Published berbahasa Indonesia/Inggris. Tidak ada akun privileged atau data produksi. HTTP smoke test yang lulus tidak menggantikan pengujian JavaScript, tampilan responsif, editor, upload, mail atau Instagram.

## Perubahan

- `tests/Feature/PublicBaselineTest.php`: database disposable melalui RefreshDatabase dan pencegahan request HTTP liar. Memeriksa home, root redirect, arsip kosong, member kosong, contact dengan company fixture, slug hilang, guest management redirect dan form login/register.
- Workflow CI mempertahankan nama check yang ada, memasang PHP 8.3 dan Node 22, memasang dependency dari lockfile, membangun Vite, mengekspor route dan menjalankan PHPUnit. Artifact route/JUnit disimpan 14 hari termasuk saat gagal.
- CI memakai SQLite in-memory sesuai phpunit.xml. Startup MySQL, database berbeda dan seeder akun privileged dari workflow lama dihapus. Ini tidak mengubah konfigurasi database produk.
- `AGENTS.md` menyimpan aturan branch per tahap, PR, permintaan review `ar-kun`, dan larangan merge/auto-merge/push implementasi ke main.

## Reproduksi

Gunakan PHP 8.3 dengan ekstensi Composer/Laravel yang diperlukan, Node 22 dan dependency lockfile. Salin `.env.example` ke `.env` disposable, jangan gunakan database berisi data.

```sh
composer install --no-interaction --prefer-dist
composer validate --strict --no-check-publish
npm ci
npm run build
php artisan key:generate
php artisan route:list --json
./vendor/bin/phpunit
./vendor/bin/pint --test tests/Feature/PublicBaselineTest.php
```

Test database mengikuti `phpunit.xml` (SQLite `:memory:`). Workflow merupakan sumber perintah CI lengkap. Runtime portabel, fixture visual, cache dan output build lokal tidak dimasukkan ke commit.

## Dokumen tahap 0

- [Inventaris publik dan komponen](public-inventory.md)
- [Usulan kontrak role, status dan data](behavior-contracts.md)
- [Preflight hosting dan gerbang frontend](hosting-preflight.md)
- [Snapshot route runtime](baseline/routes.json)

## Gerbang menuju tahap berikutnya

Tahap 1 dimulai dari main yang diperbarui setelah pemilik mereview dan merge PR ini. Prioritas keamanan: #35–#39, #43 dan #54; tiap perbaikan harus memiliki regression test bermakna dan PR terpisah atau batch koheren. Tahap 0 tidak menutup issue tersebut. Test editorial, ownership, status dan query publik di #62 ditambahkan bersama perbaikannya, bukan diganti oleh smoke test ini.

Frontend publik baru boleh dipilotkan setelah policy, publikasi, translation dan kontrak data stabil. #67 tetap terbuka sampai pilot dan keputusan hosting terbukti. Laravel/Filament management serta workspace kontributor dipertahankan. Tidak ada dependency Vue/Inertia yang dipasang dalam tahap ini.

Pemilik menjadi satu-satunya pihak yang merge. Jika koneksi GitHub membuat PR sebagai `ar-kun`, platform melarang permintaan review kepada author sendiri; laporkan keterbatasan itu tanpa mengklaim reviewer berhasil ditambahkan.
