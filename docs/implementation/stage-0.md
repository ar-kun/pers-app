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
| Visual desktop/mobile dan SPA | Belum terverifikasi | Chromium lokal gagal diunduh; browser-use tidak dapat menjangkau server workspace (`net::ERR_CONNECTION_REFUSED`) |
| Hosting Vue SSR | Belum terverifikasi | Belum ada informasi hosting atau proses Node produksi |

CI GitHub pada commit `f344bb8de2a4fb273eb49902eb56abb8da031fa8` berhasil: [run PR](https://github.com/ar-kun/pers-app/actions/runs/37766046554) dan [run push](https://github.com/ar-kun/pers-app/actions/runs/37765965357). Log job mengonfirmasi 40 test / 72 assertion serta build dan upload artifact berhasil. [Artifact route/JUnit](https://github.com/ar-kun/pers-app/actions/runs/37766046554/artifacts/11543783778) memiliki retensi 14 hari; snapshot route yang dikomit tetap tersedia setelah artifact kedaluwarsa.

Plugin browser-use telah dicoba pada `http://127.0.0.1:8080/home` setelah server lokal dijalankan ulang. Browser plugin mengembalikan `net::ERR_CONNECTION_REFUSED`; server workspace tidak dapat dijangkau dari browser itu. Tidak ada screenshot atau navigasi SPA yang diklaim berhasil. Tidak ada deployment/tunnel publik yang dibuat.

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

Tahap 1 dimulai dari main yang diperbarui setelah pemilik mereview dan merge PR ini. Prioritas tahap 1: #35–#39, #43, #42 dan #68; tiap perbaikan harus memiliki regression test bermakna dan PR terpisah atau batch koheren. Tahap 0 tidak menutup issue tersebut. Test editorial, ownership, status dan query publik di #62 ditambahkan bersama perbaikannya, bukan diganti oleh smoke test ini.

Frontend publik baru boleh dipilotkan setelah policy, publikasi, translation dan kontrak data stabil. #67 tetap terbuka sampai pilot dan keputusan hosting terbukti. Laravel/Filament management serta workspace kontributor dipertahankan. Tidak ada dependency Vue/Inertia yang dipasang dalam tahap ini.

Pemilik menjadi satu-satunya pihak yang merge. Jika koneksi GitHub membuat PR sebagai `ar-kun`, platform melarang permintaan review kepada author sendiri; laporkan keterbatasan itu tanpa mengklaim reviewer berhasil ditambahkan.

## Status review

[PR #69](https://github.com/ar-kun/pers-app/pull/69) terbuka, belum merge dan auto-merge tidak aktif. Permintaan reviewer `ar-kun` telah dicoba; GitHub menolak dengan HTTP 422: `Review cannot be requested from pull request author.` Koneksi membuat PR sebagai `ar-kun`, sehingga reviewer belum dapat ditambahkan. Pemeriksaan dan merge tetap dilakukan manual oleh pemilik.

Tahap 0 menghasilkan fondasi test/CI/inventaris; baseline visual dan keputusan hosting produksi masih pending. Tahap ini tidak dinyatakan memenuhi gerbang visual/hosting untuk pilot Vue.
