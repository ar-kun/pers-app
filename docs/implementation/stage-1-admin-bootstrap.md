# Tahap 1 — batch bootstrap admin (#35)

Base: main setelah pemilik merge PR #69, commit `c590e4446e3ca649bdc837f77ad99db7e1965d3b`.
Branch: `fix/stage-1-admin-bootstrap`. Batch ini memenuhi perbaikan source untuk #35; tahap 1 keseluruhan belum selesai. Patch dependency #38, sanitasi #36, upload #39 serta batch 1B/1C tetap terpisah.

## Perilaku baru

- DatabaseSeeder hanya membuat role/permission dan reference data. Tidak menggunakan UserFactory atau membuat akun privileged/password bawaan.
- Lima reference seeder (language/type/category/status/position) memakai insertOrIgnore pada ID tetap. Seed ulang tidak menabrak primary key, mengganti nama yang telah diedit, atau memulihkan data soft-deleted. Record baru tidak lagi mengklaim user ID 1 sebagai creator/updater.
- ShieldSeeder tetap menyelaraskan permission role sesuai definisi source, seperti sebelumnya; seed bukan cara mempertahankan perubahan permission manual di database.
- DevelopmentSeeder dan delapan demo seeder turunannya hanya dapat berjalan di APP_ENV=local/testing, termasuk bila dipanggil langsung dengan `db:seed --class=... --force`. Factory demo hanya untuk database development disposable; development seed bukan seeder idempotent dan bukan setup produksi.
- `app:bootstrap-admin` membuat admin pertama melalui prompt. Name/email tervalidasi, email dinormalisasi lowercase, password dikonfirmasi, minimal 16 karakter dan maksimal 72 byte agar tidak terpotong oleh bcrypt.
- Password menggunakan input tersembunyi tanpa fallback ke input terlihat, selalu di-hash, tidak diterima sebagai argument/option, dan tidak ditampilkan pada output. `--no-interaction` ditolak.
- Role super_admin dengan guard web harus sudah ada. User dan assignment role berada dalam transaction; rollback bila assignment gagal. Command menolak super admin kedua dan email milik akun existing (case-insensitive), tanpa mempromosikan atau mengganti password akun tersebut.
- Default email belum terverifikasi. `--verified` hanya untuk operator yang sudah memastikan kepemilikan email; tidak mengirim email atau menandai verified secara otomatis.

## Instalasi baru setelah deploy

Jalankan dari terminal tepercaya pada environment/database yang benar. Migrasi normal mengikuti prosedur deploy; jangan gunakan migrate:fresh untuk data existing.

```sh
php artisan migrate --force
php artisan db:seed --force
php artisan app:bootstrap-admin
```

Masukkan nama, email, password baru dan konfirmasi lewat prompt. Login Filament tetap mengikuti email-verification middleware. Jika operator sudah memverifikasi kepemilikan email admin secara terpisah, gunakan:

```sh
php artisan app:bootstrap-admin --verified
```

Bila role belum di-seed, jalankan reference seed dahulu. Bila super admin sudah ada, gunakan alur pengelolaan/reset password yang berizin; command ini bukan reset atau recovery akun. Pipeline non-interaktif tidak membuat admin melalui command ini. Terminal yang tidak mendukung password tersembunyi ditolak.

## Deployment existing

Perubahan source **tidak** menghapus, mereset, menurunkan role atau merotasi akun seed yang sudah berada di hosting. Pemilik harus memeriksa akun privileged existing dan mengganti kredensial bawaan melalui alur berizin bila pernah dipakai; jangan menganggap akun lama aman setelah PR di-merge. Kredensial lama tidak dituliskan ulang dalam dokumen ini.

Seed reference baru mempertahankan ID tetap. Jika ID sudah dipakai data lain, nilai existing dipertahankan; pemetaan data semacam itu perlu diperiksa sebelum deploy. Tidak ada migration schema atau backfill userstamp dalam batch ini.

## Bukti verifikasi

Test gagal pada source lama: repeated default seed menabrak unique email, production demo seed tidak dibatasi, dan command bootstrap belum tersedia. Setelah perubahan:

- PHPUnit lokal: **56 test / 184 assertion lulus** (16 regression case baru; 40 baseline sebelumnya tetap lulus).
- Test fresh seed dua kali tanpa user/default admin, menjaga credential existing dan reference edited/soft-deleted.
- Test seluruh sembilan demo seeder ditolak di production sebelum mutasi, serta development seed berjalan di testing.
- Test bootstrap hashing/role/default verification dan explicit verified; name/email/password invalid, konfirmasi mismatch, batas byte password, email existing, admin kedua, role hilang, non-interactive dan rollback assignment gagal.
- Pint dijalankan pada command, seeders dan test. Lockfile/dependency/frontend tidak berubah; CI PR menjalankan full suite dan build melalui workflow tahap 0.

Database test SQLite disposable, bukan produksi. Row lock pada role digunakan untuk menyerialkan command bootstrap pada database yang mendukungnya; concurrency MySQL belum diuji di lingkungan ini. Mail delivery, browser login produksi, hosting dan rotasi akun existing tetap perlu verifikasi deployment. Tidak ada perubahan renderer, sehingga baseline visual yang pending dari tahap 0 tetap pending.

## Review dan kelanjutan

PR batch ini direview dan di-merge manual oleh pemilik. Request reviewer ar-kun tetap dicoba; koneksi dengan author ar-kun dapat ditolak GitHub karena self-review. Tidak ada auto-merge. #35 tidak ditutup sebelum pemilik menerima PR; acceptance hosting/rotasi dibedakan dari test source.

Sesudah merge batch ini, lanjutkan patch dependency #38, kemudian sanitasi #36 dan upload #39 sesuai batch 1A. Tahap 1B menangani #37/#43, lalu tahap 1C #42/#68. Vue belum dimulai sebelum gerbang backend terpenuhi.
