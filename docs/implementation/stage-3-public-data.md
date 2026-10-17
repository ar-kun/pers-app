# Tahap 3 — storage, data, dan query publik

Tanggal: 9 Oktober 2026. Branch `fix/stage-3-public-data` dari `dev@5d54809bb9ea414db90f1aad159b0c4866f44599`, setelah PR #98 di-merge pemilik. Satu PR ke dev, commit terpisah untuk 3A, 3B, 3C, dan validasi integrasi. Pemilik tetap review dan merge manual; issue tidak ditutup otomatis.

## Cakupan dan keputusan

| Batch | Issue | Implementasi |
| --- | --- | --- |
| 3A | #45 | Disk media eksplisit, URL dari disk yang sama, integer type directory, download berizin, inventaris file lama. |
| 3B | #48 #49 #51 #61 | Query arsip bersama, sorting/pagination stabil, fallback translation konsisten, constraint aktif, slug collision retry dan URL tetap. |
| 3C | #50 #52 #53 #55 | Link karya/detail/breadcrumb, scope member valid, bootstrap company singleton, izin dan target visi/misi terikat company. |

Keputusan untuk review:

- **Popular dihapus sementara.** Tidak ada views/metrik populer pada schema; sort lama dari URL juga dinormalisasi ke latest. Like/bookmark tahap 7 berbeda dari popularitas.
- **Slug tetap sejak create**, bukan hanya sejak publish. Title edit tidak mengubah URL. Existing slug tidak diubah; redirect history belum diperlukan. Slug baru digenerate terpusat dan dibatasi panjangnya, memperhitungkan trashed. Benturan unique index saat create/approve dicoba ulang dalam savepoint, dengan error validasi bila retry habis.
- **Fallback konten:** translation lengkap dalam bahasa pilihan → Indonesia → Inggris; deleted, title/content string kosong atau whitespace tidak dipilih. Unknown UI locale menggunakan prioritas Indonesia. Konten fallback diberi bahasa `lang` dan keterangan pada detail. UI tetap dalam locale pilihan. HTML kosong semantik seperti `<p></p>` merupakan validasi editorial tersendiri; resolver menguji string tersimpan yang tidak kosong.
- **Satu company aktif**, dengan history soft-deleted boleh lebih dari satu. Tidak menciptakan profil Faker pada instalasi produksi. Company pertama dibuat melalui action berizin, data kosong tetap dapat dirender.
- **Member aktif dengan department/position aktif** ditampilkan. Soft delete parent menyembunyikan anggota sampai restore/reassign. Penjelasan tersedia pada konfirmasi delete/bulk delete. Anggota tidak dihapus otomatis. Force delete parent masih mengikuti FK/database dan merupakan tindakan berbeda.

## Kontrak media

| Media | Disk / visibility | Directory / akses |
| --- | --- | --- |
| Post cover, termasuk poster approval | public / public | post-news, post-announcement, post-written-work atau post-other; match integer |
| Company logo / member photo | public / public | company-logos / members |
| Featured image Written baru | local / private | writtens/featured-images/{user_id}; hanya path milik author atau path lama record yang boleh dipertahankan |
| Rich-editor inline assets | public / public | posts/images atau writtens/images; kebijakan public yang sudah ada tetap eksplisit di helper editor |

Semua uploader memakai MIME image allowlist, limit 5 MB dan UUID dengan extension ditentukan server; tidak memakai nama/extension client. Poster post dan inline assets **memang publik sejak upload**, walau teks submission/post belum terbit. Ini bukan penyimpanan media rahasia dan dijelaskan pada form. Featured image Written tidak dipromosikan menjadi public pada approval; reviewer mengunggah poster post terpisah.

`MediaStorage` membuat URL melalui public disk, sehingga tidak bergantung default `FILESYSTEM_DISK=local` atau prefix `/storage` yang dihardcode pada Blade. Private preview menggunakan temporary URL driver Laravel/Filament. Download membaca ulang Written, memeriksa policy dan path, lalu streaming dari local; fallback public hanya untuk file legacy. Missing/invalid path 404, tanpa raw path exception. Folder per author mencegah pemasangan path privat author lain saat create/update.

## File existing: inventaris dan rekonsiliasi sebelum deploy

Perubahan uploader tidak memindahkan file lama. Tidak ada data/file produksi diakses atau dipindah pada pengerjaan ini.

1. Backup database dan **kedua** root disk, catat konfigurasi disk/URL aktual. Pause upload/editorial writes saat menyalin dan memasang constraint.
2. Jalankan `php artisan media:inventory --json` pada deployment yang benar. Command hanya membaca: cover/logo/photo/featured image termasuk trashed dan src inline image lokal pada PostTranslation/Written. External/CDN source yang bukan URL public disk tidak disalin. Report berisi ID/path, bukan isi artikel.
3. `ready` berarti file berada di destination yang benar; `copy_required` berarti ditemukan pada disk lain; `missing`, `invalid`, dan `review_both` memerlukan pemeriksaan. Exit 1 berarti ada rekonsiliasi yang diperlukan, bukan semua file hilang. Bila file ada di kedua disk, bandingkan byte/checksum sebelum memilih sumber; tidak ada overwrite otomatis.
4. Untuk post/member/company/inline public yang **sudah diperiksa dan disetujui**: copy file legacy dari root local ke root public dengan relative path sama. Jangan menyalin seluruh private root. Jangan mempromosikan featured image Written. Untuk featured image Written lama di public: copy ke local dengan relative path sama agar record lama/edit tetap terbaca. DB path tidak harus diubah. Path legacy yang masih tersimpan pada record dapat dipertahankan; penggantian baru memakai namespace author.
5. Verifikasi checksum, counts/reference, URL public, preview dan download sebagai owner/reviewer serta denial non-owner. Jangan hapus sumber sampai hasil diverifikasi dan backup tersedia. Copy featured Written ke local **tidak mencabut URL public lama**; hapus copy publik hanya setelah rekonsiliasi dan konfirmasi pemilik agar privasinya benar-benar berubah. Public inline assets tidak ikut dihapus hanya karena Written bersifat draft.
6. Jalankan `php artisan storage:link` untuk public disk local default; pastikan APP_URL, URL disk, symlink dan aturan nginx/shared hosting benar. Custom driver/CDN harus diuji sesuai konfigurasi deployment.

Media inventory bukan bukti file produksi sudah diperbaiki. Privasi file yang dahulu sudah publik tidak dapat dicabut hanya dengan perubahan disk uploader.

## Query dan translation

`PublicPosts` menyediakan query eligible, resolver locale, search, sort dan normalisasi parameter untuk kedua arsip. Detail/related/sidebar memakai scope dan relasi resolver yang sama. Title/content search hanya mencari translation yang benar-benar ditampilkan, wildcard pengguna diperlakukan literal. Subquery sorting tidak join hasil translation ke baris Post; ID/slug/timestamp Post dan total paginator tetap benar.

Sort latest/oldest menggunakan published_at DATE lalu posts.id; title/title_asc/title_desc menggunakan scalar subquery judul resolver lalu posts.id. Collation mengikuti database; tie-breaker memastikan urutan halaman stabil. Search maksimal 200 karakter, filter ID berupa positive integer terbatas, sort allowlist. Page size tetap 9. Scope publication tahap sebelumnya tetap menolak draft/pending/approved/archived/future/null-date/trashed serta record tanpa translation yang memenuhi resolver.

Migration `2026_10_09_150000...`:

- Preflight menolak duplicate **aktif** post_id/language_id sebelum DDL atau perubahan record. Tidak memilih/menghapus translation legacy secara diam-diam.
- Generated nullable `active_slot` = 1 bila deleted_at NULL; unique post_id/language_id/active_slot. Deleted history boleh berulang, active write non-repeater/race tetap dibatasi DB. Diuji pada SQLite dan pada MySQL di CI; tidak mengklaim driver lain telah diverifikasi.
- Model memberi validation error pada duplicate normal/restore. Conflicting restore tidak mengganti translation aktif.
- `deleted_with_post` menandai cascade deletion baru. Restore Post hanya memulihkan cascade, maksimal satu per bahasa, tidak menghidupkan translation yang dihapus manual. Legacy marker dibackfill hanya untuk timestamp deletion child yang sama dengan parent; history ambigu harus direview, bukan dianggap terpulihkan sempurna.

## Company dan custom actions

`CompanyActions` membaca ulang actor dan company di transaksi, menolak akun deleted/unverified/izin revoked, kemudian scope statement melalui relation company yang aktif. Company ID pada page dikunci. ID lintas company, missing, trashed, malformed atau company stale ditolak 403/404; target valid tetap bisa diedit/dihapus. Mutasi hanya menerima whitelist field, bukan company_id/language/stamp dari payload edit.

`Create:CompanyView` dan `Update:CompanyView` terpisah dari `View:CompanyView`. Vision/Mission tetap memakai create/update/delete_vision/mission masing-masing **bersama** page-view. Migration menambah dua izin pada role admin/super_admin existing tanpa me-reset permission custom. Default ShieldSeeder juga memuatnya; role user kontributor tetap lima permission Written seperti kontrak registrasi tahap 2B.

Migration `2026_10_09_160000...` menolak lebih dari satu company aktif sebelum DDL. Generated unique nullable active_slot menjamin singleton termasuk write di luar page. Create kedua ditolak dengan validasi yang ramah. Header action create hanya pada kondisi empty; edit menghidrasi logo existing. ContactUs/footer membaca company aktif yang sama dan memakai empty/null fallback.

## Deploy, preflight dan rollback

Sebelum `php artisan migrate --force`, jalankan `php artisan public-data:check --json` dan `php artisan editorial:check --json`. Preflight public-data berjalan sebelum schema baru tersedia. Duplicate aktif translation/company memerlukan rekonsiliasi pemilik: pilih record canonical, pertahankan backup/history dan relasi, verifikasi hasil, baru migrasi saat write dipause. Tidak ada auto-delete/dedup konten.

MySQL DDL tidak menjamin satu transaksi seluruh batch migrasi; bila migration company berhenti, migration translation sebelumnya mungkin sudah diterapkan. Inspeksi migration status/schema sebelum retry; jangan menganggap seluruh batch otomatis rollback.

Rollback translation menjaga lookup index post_id agar foreign key MySQL tetap valid sebelum unique index dilepas. Rollback dua migration tahap 3 melepas uniqueness dan marker restore, tidak menghapus isi company/translation. Backup metadata restore sebelum down jika perlu mempertahankannya. Dua izin company dipertahankan saat down agar customized grants tidak hilang. Rollback aplikasi yang kembali mengubah slug/menulis translation ganda perlu dikendalikan; rollback kode tidak memperbaiki data konflik yang sudah terlanjur dibuat.

## Verifikasi dan batas hasil

Validasi lokal: 216 tes / 1.157 assertion, Pint 42 file PHP, Composer strict/platform/audit dan npm audit/build lulus; nol advisory/vulnerability. Warning import-order Google Fonts yang sudah ada tetap muncul. Bukti CI final dicatat pada PR agar terikat pada SHA final. Tes tambahan meliputi disk local/public, download owner/non-owner, private cross-author path, URL/type folder, inventory read-only; sort dua bahasa/fallback/pagination/search; unique translation termasuk raw DB/restore/migration preflight; slug duplikat/trashed/URL setelah real form edit; company empty/bootstrap/logo/view-only/scoped targets/stale/revoked/atomic batch; parent member delete/restore dan link karya.

Suite MySQL integration memakai guard opt-in dan **hanya DB disposable** pers_editorial_ci. Dua tes baru memaksa barrier pada Post::creating setelah kedua proses memilih slug sama, lalu melakukan create atau approval dua Written berbeda. Tes ketiga memeriksa generated uniqueness, search fallback dan migration roundtrip pada MySQL. Empat tes concurrency editorial tahap 2 tetap dijalankan.

Browser skill/runtime canonical tidak tersedia pada sesi ini; Playwright runtime terdeteksi tetapi launch gagal karena binary Chromium tidak terpasang. Tidak ada screenshot/visual QA atau navigasi desktop/mobile aktual yang diklaim lulus. Render/interaction Filament melalui Livewire dan HTTP diuji; symlink/web-server headers, file legacy, real database migration dan browser visual tetap perlu smoke test staging. Tidak ada dependency/framework major baru, Vue belum dipasang, SMTP/provider/deploy produksi tidak diuji.

Tahap 3 implementasi siap review setelah CI lulus. Gate backend untuk Vue masih membutuhkan acceptance pemilik dan validasi deployment yang relevan. Sesudah merge dan acceptance, lanjut tahap 4 backend fitur publik, lalu fondasi/pilot Vue tahap 5 sesuai gate SSR; panel Filament tetap dipertahankan.
