# Tahap 1 — patch Livewire (#38)

Base main setelah pemilik merge PR #70: `adaaf9d60ac1a439acd668f298340563a32c29c5`.
Branch: `fix/stage-1-livewire-security`. Tanggal: 8 Oktober 2026.

## Perubahan dan batas scope

Livewire `v3.7.1 → v3.8.10`. Hanya satu package berubah di lockfile; Laravel 12, Filament 4 dan package lain tetap pada versi base. Composer root requirement `livewire/livewire: ^3.8.3` menegakkan minimum patched untuk [GHSA-g3hc-697w-wm82](https://github.com/livewire/livewire/security/advisories/GHSA-g3hc-697w-wm82). Tetap major 3, bukan migrasi Livewire 4 atau Vue. Versi 3.8.10 merupakan stable v3 yang tersedia saat implementasi, dipilih melalui Composer solver.

Tidak ada perubahan schema, business policy, uploader atau renderer konten. Test upload di sini membuktikan kompatibilitas alur file yang valid; belum memperbaiki nama/ekstensi client di #39. HTML artikel masih perlu perbaikan #36.

## Perintah dan hasil lokal

- Composer update hanya Livewire dengan minimal-changes, lalu install dari lockfile beserta script package:discover/filament:upgrade: berhasil.
- `composer validate --strict --no-check-publish`: lulus.
- `composer audit --locked --format=json`: sebelum 65 advisory / 22 package; sesudah 64 advisory / 21 package. Advisory Livewire tidak lagi terdeteksi. Exit audit tetap 1 karena residual, bukan audit bersih; tidak ada ignore atau audit yang dinonaktifkan. Hitungan metadata dapat mencakup dua entry untuk CVE yang sama.
- PHPUnit: **62 test / 215 assertion lulus**. Enam test kompatibilitas baru menambahkan 31 assertion; 56 test batch sebelumnya tetap lulus.
- Test Livewire login valid/invalid, form karya valid/invalid, upload PNG melalui Filament hingga tersimpan di disk fake, serta pagination/search publik dan page reset.
- Pint test file lulus; Vite build berhasil (55 module), peringatan urutan CSS font @import yang sudah ada tetap tercatat.

Test menggunakan SQLite disposable, storage fake dan pencegahan request HTTP liar. Fixture gambar memakai aset logo lokal, tidak memerlukan GD atau gambar dari layanan eksternal. PHP 8.3.6 lokal; CI tahap 0 menggunakan PHP 8.3 dan Node 22.

Ini pemeriksaan response/update server Livewire, **bukan** bukti browser JavaScript, SPA back/forward, upload di web server produksi atau exploit client XSS telah diuji. Akses browser/staging masih perlu disiapkan; jangan menutup #38 hanya berdasarkan test server. Versi installed di hosting belum diketahui.

## Temuan audit tambahan

Semua 21 package residual dicatat dalam 16 issue koheren berikut, bukan satu issue besar. Bukti merupakan versi lock yang cocok dengan advisory; reachability fitur/konfigurasi aplikasi perlu ditinjau per issue.

| Issue | Scope package |
| --- | --- |
| [#71](https://github.com/ar-kun/pers-app/issues/71) | `filament/actions`, `filament/filament`, `filament/infolists`, `filament/tables` |
| [#72](https://github.com/ar-kun/pers-app/issues/72) | `laravel/framework` |
| [#73](https://github.com/ar-kun/pers-app/issues/73) | `guzzlehttp/guzzle`, `guzzlehttp/psr7` |
| [#74](https://github.com/ar-kun/pers-app/issues/74) | `league/commonmark` |
| [#75](https://github.com/ar-kun/pers-app/issues/75) | `league/flysystem` |
| [#76](https://github.com/ar-kun/pers-app/issues/76) | `phpunit/phpunit` |
| [#77](https://github.com/ar-kun/pers-app/issues/77) | `psy/psysh` |
| [#78](https://github.com/ar-kun/pers-app/issues/78) | `ueberdosis/tiptap-php` |
| [#79](https://github.com/ar-kun/pers-app/issues/79) | `symfony/html-sanitizer` |
| [#80](https://github.com/ar-kun/pers-app/issues/80) | `symfony/http-foundation` |
| [#81](https://github.com/ar-kun/pers-app/issues/81) | `symfony/http-kernel` |
| [#82](https://github.com/ar-kun/pers-app/issues/82) | `symfony/mailer`, `symfony/mime` |
| [#83](https://github.com/ar-kun/pers-app/issues/83) | `symfony/routing` |
| [#84](https://github.com/ar-kun/pers-app/issues/84) | `symfony/yaml` |
| [#85](https://github.com/ar-kun/pers-app/issues/85) | `symfony/process` |
| [#86](https://github.com/ar-kun/pers-app/issues/86) | `symfony/polyfill-intl-idn` |

Temuan baru menambah pekerjaan keamanan dependency pada tahap 1 sebelum gerbang Vue. Prioritaskan batch Filament/Laravel dan dependency sanitizer; solver bisa membutuhkan update transitif yang kemudian diverifikasi. Update terpisah tetap mengikuti major compatible dan review pemilik. PHP target hosting diperiksa sebelum menaikkan requirement; jangan menyamarkan residual hanya untuk mendapatkan check hijau.

## Setelah merge dan deploy

Pada release yang memakai lockfile baru:

```sh
composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
php artisan optimize:clear
npm ci
npm run build
composer show livewire/livewire
composer audit --locked
```

Build dapat dilakukan di CI lalu artifact dipasang sesuai deployment. Script install menerbitkan asset Filament; sesuaikan permission write deployment. Catat versi installed Livewire `v3.8.10`, lalu smoke test login/form/upload dan SPA di staging/produksi. Periksa cache asset; reload worker sesuai proses hosting jika menjalankan worker persisten. Tidak ada command deploy yang dijalankan terhadap hosting dalam batch ini.

## Review

PR batch ini tidak di-merge atau diaktifkan auto-merge. Reviewer ar-kun tetap diminta; platform GitHub dapat menolak karena author PR juga ar-kun. Pemilik melakukan review dan merge manual. #38 tetap terbuka untuk browser/staging dan verifikasi versi deployment; issue residual tidak ditutup oleh patch Livewire.

