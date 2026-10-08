# Preflight hosting dan gerbang frontend

Arah arsitektur: Laravel backend + Filament management/contributor + Vue 3/Inertia untuk publik. Tahap 0 hanya menyiapkan batas dan kontrak. SSR adalah kebutuhan yang harus dibuktikan sebelum pilihan frontend final; hosting saat ini belum diketahui.

| Pemeriksaan sebelum pilot/release | Bukti yang dibutuhkan | Status tahap 0 |
|---|---|---|
| Laravel | PHP compatible, ekstensi, DB engine/version, document root public | PHP lokal diuji; produksi belum diverifikasi |
| Build Vue | Node 22+, install lockfile dan build di CI | CI disiapkan; belum ada Vue |
| SSR | Proses Node persisten, process manager, restart/health check, koneksi Laravel → SSR | Belum diketahui |
| Queue/mail | Worker, retry/failed jobs, SMTP/provider dan delivery staging | Belum diverifikasi |
| Scheduler | Cron `schedule:run`, timezone dan tugas publikasi | Belum diverifikasi |
| Media | Disk write/read, URL publik, storage link/object storage dan backup | Belum diverifikasi |
| Release | TLS, environment config/cache, migration compatible, rollback artifact | Belum diverifikasi |
| SEO publik | HTML artikel tersedia sebelum JS, canonical/meta/sitemap/hreflang | Belum diimplementasikan |

Jika hosting dapat menjalankan SSR: pilot archive/detail dengan Vue + Inertia SSR, lalu uji HTML tanpa JS dan fallback saat SSR unavailable. Jika tidak: tentukan upgrade hosting atau alternatif rendering server Laravel untuk halaman SEO; jangan memilih SPA client-only otomatis. Keputusan ini harus tercatat dalam PR pilot bersama bukti hosting.

## Urutan gerbang

1. Merge manual tahap 0 setelah review pemilik.
2. Perbaiki keamanan dan otorisasi, kemudian alur editorial, query publik/translation/media dengan regression test (#35–#55 dan #68 sesuai roadmap).
3. Lengkapi layanan/fitur publik dan integrasi yang dibutuhkan, serta kontrak data dan metadata.
4. Jalankan pilot Vue/Inertia (#67) pada archive/detail: URL lama, locale, pagination, SEO, auth boundary, visual desktop/mobile, console, keyboard dan back/forward.
5. Migrasikan halaman publik bertahap sesudah pilot diterima. Pertahankan Filament manage. Lepas provider/asset publik lama hanya setelah seluruh route/pemanggil kompatibel.
6. UAT staging, DB produksi yang sesuai, pengiriman mail/media/SSR, rollback, lalu release dengan review dan merge pemilik.

Setiap tahap/batch menggunakan branch baru dan PR; tahap berikutnya mengambil main setelah merge manual. Tidak ada auto-merge. #62 tetap terbuka sampai cakupan regression relevan lengkap; #67 sampai pilot/arsitektur diterima. Gerbang yang belum terbukti tidak diberi label selesai hanya karena build lokal berhasil.
