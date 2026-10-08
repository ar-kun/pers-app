# Usulan kontrak perilaku

Dokumen ini membedakan implementasi yang diamati dan target yang **diusulkan untuk review**. Matriks ini bukan bukti policy sudah benar dan bukan persetujuan atas semua keputusan produk.

## Role dan akses

Sekarang: seeder memberikan `super_admin` akses luas; `admin` mendapat CRUD beberapa resource serta `review_writtens`, `publish_posts`, `archive_posts`; `user` mendapat CRUD Written. Scope ownership/status dan pembatasan target privileged masih perlu diperbaiki. `panel_user` tersedia di konfigurasi Shield tetapi assignment registrasi belum lengkap. Provider management memakai middleware verifikasi email; `canAccessPanel()` yang selalu true sendiri bukan bukti bypass verifikasi. Tidak ada role reviewer baru: review merupakan capability.

| Aktor | Target akses | Larangan/gerbang |
|---|---|---|
| Guest | Konten layak publik; registrasi/login/contact sesuai validasi | Tidak mengakses management/resource editorial |
| Kontributor terverifikasi | Buat, baca karya sendiri; edit Draft/Revision Needed; submit | Tidak mengubah pemilik/status lewat input; tidak edit karya orang lain |
| Pemegang review_writtens | Antrean Pending sesuai policy; review dengan catatan | Tidak memperoleh publish atau akses user privileged otomatis |
| Admin/editor | Kelola konten sesuai capability publish/archive | Tidak mengubah/impersonasi super_admin; scope target ditegakkan server |
| Super admin | Kelola akses dan konfigurasi sesuai policy | Aksi destructive tetap tervalidasi dan tercatat |

Registration harus menetapkan role kontributor yang valid. Semua record/action dicek server-side; menyembunyikan tombol tidak cukup. Regression tests wajib membandingkan owner/non-owner, admin/super_admin dan email verified/unverified. Referensi #37, #40, #41, #44, #54.

## Status editorial

ID sekarang: Draft=1, Pending=2, Revision Needed=3, Approved=4, Published=5, Rejected=6, Archived=7. Pertahankan ID saat refactor agar data lama tidak salah diinterpretasikan.

| Transisi target | Aktor | Invariant |
|---|---|---|
| Draft / Revision Needed → Pending | Owner | Payload valid; tidak memilih status bebas |
| Pending → Revision Needed / Rejected / Approved | Reviewer berizin | Catatan keputusan, status asal diperiksa |
| Approved → Published | Publisher berizin | Post dan tanggal terbit valid; transaction; retry idempotent |
| Published → Archived | Publisher berizin | Scope publik menghilangkan seluruh salinan yang terkait |

Belum diputuskan: arsip boleh dipublish ulang, bagaimana revisi konten yang sudah published, dan apakah satu Written boleh mempunyai beberapa Post. Relasi sekarang `hasMany`; jangan menambah unique constraint satu-ke-satu sebelum keputusan dan pemeriksaan data. `published_at` saat ini DATE; penjadwalan sampai jam belum menjadi kontrak. Referensi #46/#47.

## Data publik, locale, slug dan HTML

Target scope tunggal dipakai archive, detail, related, sidebar, sitemap dan payload Vue: status Published, tanggal valid tidak melampaui hari saat ini, tidak soft-deleted, translation layak tampil. Draft/pending/future/archived tidak bocor lewat detail maupun relasi. Test batas tanggal dan timezone aplikasi. Referensi #42.

Language ID sekarang EN=1 (`en`) dan ID=2 (`id`). Proposal fallback: requested locale → `APP_FALLBACK_LOCALE`; bila kedua translation tidak ada, jangan menampilkan artikel kosong (keluarkan dari listing, detail 404). Search, sort dan payload harus memakai pemilihan translation yang sama tanpa join menggandakan post. Hreflang hanya untuk locale tersedia. Validasi tidak ada translation aktif ganda. Ini proposal yang perlu review bersama #61, belum fallback baru yang diimplementasikan.

Slug unik dan stabil setelah publish; edit judul tidak otomatis mengganti URL. Perubahan slug eksplisit membutuhkan redirect dari URL lama. Strategi uniqueness dan restore soft-deleted record harus diuji bersama #51. Gunakan slug artikel yang sama lintas locale sampai desain localized URL disepakati.

Sanitasi HTML rich text dengan allowlist server-side sebelum dianggap aman untuk rendering. Vue `v-html` tidak menghilangkan risiko XSS. Image URL harus berasal dari disk/config yang sama dengan upload; filename/extension ditentukan server. Referensi #36/#39/#45.

## Kontrak frontend yang direncanakan

Payload Inertia memakai DTO/transformer eksplisit, bukan seluruh model: article slug/title/excerpt/body aman/published date/image URL/author publik/category/locale; pagination links dan filter aktif; related sudah scoped. Jangan membocorkan email user, token atau field editorial internal. Validasi request dan query service tetap Laravel. Filament tetap memakai service/policy yang sama.

Kontak harus menyimpan/mengirim pesan nyata dengan validasi dan feedback; jangan sukses palsu (#56). Like/bookmark/newsletter masih keputusan produk dan implementasi tahap fitur (#65/#66). Integrasi Instagram harus membedakan data asli, mock dan outage (#60). Smoke test tahap 0 tidak membuktikan integrasi ini.
