# Inventaris publik dan batas migrasi

Snapshot runtime lengkap: [56 route](baseline/routes.json). Data ini dihasilkan dengan `php artisan route:list --json`, bukan daftar route yang ditulis berdasarkan tebakan.

## URL yang perlu dipertahankan

| URL | Implementasi sekarang | Kontrak migrasi |
|---|---|---|
| `/` | Home redirect ke `/home` | Pertahankan redirect |
| `/home` | Dashboard | Home publik |
| `/post` | Post | Berita, pencarian/filter/sort/pagination |
| `/post/{slug}` | ShowPost | Detail dan related/sidebar sesuai scope publik |
| `/write-work` | WriteWork | Arsip karya tulis, link ke detail artikel |
| `/our-member` | OurMember | Direktori member |
| `/contact-us` | ContactUs | Profil organisasi dan kontak |
| `/manage` | Filament manage dashboard | Tetap Filament; guest redirect login |
| `/manage/login`, `/manage/register` | Filament auth | Tetap sesi Laravel/Filament |
| `/manage/password-reset/*`, `/manage/email-verification/*` | Filament auth | Pertahankan link email dan middleware |
| `/api/instagram/posts`, `/api/instagram/profile` | Integrasi Instagram | Kontrak/error tetap divalidasi, bukan data mock diam-diam |

Nama route publik saat ini memakai `filament.persUser.pages.*`; detail memakai nama `filament.persUser.pages.post.{slug}`. Footer, navigation dan tautan management masih memakai Page::getUrl()/named route Filament. Saat provider publik dilepas, petakan seluruh pemanggil ke route baru atau compatibility adapter; URL lama, bookmark dan email tidak boleh terputus. Logout menggunakan POST dengan CSRF, bukan GET. Boundary menuju management menggunakan navigasi halaman penuh, bukan mencoba memuat halaman Filament sebagai page Inertia.

## Desain dan sumber komponen

| Area | Sumber saat ini | Kebutuhan sebelum migrasi |
|---|---|---|
| Shell/nav/brand | PersUserPanelProvider, partials/logo dan footer | Logo, warna primary `#2F4D65`, menu, dropdown About Us, locale, auth entry |
| Home | pages/dashboard.blade.php | Hero, carousel, berita terbaru, section organisasi, Instagram |
| News/karya | pages/post dan write-work.blade.php | Card, search/filter/sort, pagination, empty/loading/error state |
| Detail | pages/show-post.blade.php | Judul, metadata, body aman, share, related/sidebar |
| Member | pages/our-member.blade.php | Card, departemen/posisi nullable, filter/modal keyboard |
| Contact | pages/contact-us.blade.php | Company nullable, validasi form, submission nyata dan feedback |
| Styles | resources/css/filament/persUser/theme.css, app.css | Token warna/font/spacing; urutan import; responsive/reduced motion |
| Interaksi | Inline Blade JS/Alpine/Livewire, resources/js/app.js | Lifecycle SPA, event cleanup, back/forward, locale dan scroll |
| Management/auth | manage theme, auth Blade dan components/auth-* | Tetap Filament; tidak dipindahkan ke Vue |

Target awal mempertahankan identitas visual; redesign bukan bagian tahap 0. Komponen Vue kandidat: PublicLayout, SiteNavigation, SiteFooter, ArticleCard, SearchFilters, Pagination, ArticleBody, ShareLinks, MemberCard dan ContactForm. Ini inventaris kandidat, belum komponen yang telah dibangun.

## Baseline yang perlu dibandingkan pada pilot

Desktop 1440×1000 dan mobile 390×844: home, news, karya, detail, member, contact. Jalur interaksi: direct load → nav SPA → detail → Back, search/filter/sort → pagination, ganti locale, link management dan mobile nav. Catat console/page errors, overflow, judul kartu dan response status. Browser executable lokal belum tersedia; plugin browser-use yang kemudian dipasang mengembalikan `net::ERR_CONNECTION_REFUSED` untuk server workspace. Screenshot dan hasil interaksi belum diklaim lulus.

Bug audit tetap terbuka, termasuk translation kartu karya #68, link karya #50, lifecycle SPA #58, sort #48/#49, share #59 dan accessibility #64. Vite berhasil membangun CSS tetapi memperingatkan `@import` font setelah aturan lain; perbaiki dan verifikasi pada batch frontend.
