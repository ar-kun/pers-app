# Tahap 4 — fitur publik nyata

17 Oktober 2026. Branch `fix/stage-4-public-features` dibuat dari `dev@4659fdc7abdb3b918a825e17c823c6eb4eb06c44` setelah PR #99 di-merge pemilik. Satu PR ke dev dengan commit per batch; tidak ada merge atau auto-merge. Panel management/contributor tetap Filament; Vue belum dipasang.

| Batch | Issue | Hasil |
| --- | --- | --- |
| 4A | #56 | Form home dan kontak memakai endpoint/service bersama, menyimpan pesan nyata di inbox Filament, memiliki validasi, throttle, honeypot dan idempotensi. |
| 4B | #57 | Berita home berasal dari CMS melalui query publik bersama, dengan fallback bahasa, link detail, tanggal nyata, empty state dan carousel 0/1/2 item. |
| 4C | #60 | Instagram memisahkan data fresh/empty/stale/unavailable, memakai API professional account yang dikonfigurasi, cache canonical, lock, cooldown, invalidation dan input validation. Tidak ada runtime mock feed. |

## Kontak: kontrak dan keputusan

**Penerimaan = tersimpan di database**, bukan bukti email terkirim. Tidak bergantung SMTP, tidak mengirim email otomatis atau notifikasi eksternal. Pengelola membaca/menindaklanjuti melalui Contact inbox di manage, dengan status unread/read/resolved. Fitur mail delivery dapat ditambahkan terpisah bila diperlukan; pesan saat ini tidak hilang karena SMTP belum dikonfigurasi.

`POST /contact-messages` (`contact-messages.store`) berada di web middleware/CSRF. Kedua halaman merender `components/contact-form.blade.php` yang sama. JSON request berisi:

- email: RFC email, maksimum 254 karakter; trim dan lower-case saat disimpan;
- message: wajib, maksimum 10.000 karakter;
- source: home/contact; locale: id/en;
- submission_key: UUID unik untuk satu submission, dinormalisasi lower-case;
- website: honeypot yang harus kosong.

Field status/processed_by dari request publik diabaikan. Tidak menyimpan IP/user-agent; key limiter menggunakan HMAC IP. Default batas 5 request/menit dan 30/jam per IP. Throttle menghasilkan 429 dengan Retry-After. Honeypot dan isian tidak valid menghasilkan 422, bukan fake success.

Satu submission_key dengan payload normalisasi sama menghasilkan satu record, termasuk retry sesudah response terputus dan request bersamaan. Key yang dipakai untuk payload berbeda menghasilkan 409. Unique database dan penanganan duplicate-key menjaga invariant, tidak hanya tombol disabled. Masa idempotensi mengikuti umur record; key tidak disimpan permanen setelah data dipangkas.

Response 201 hanya setelah commit: status received, pesan terlokalisasi, dan next_submission_key baru. Tidak mengembalikan isi pesan/email/ID inbox. Plain HTML submit sukses redirect ke kontak dengan flash status. JSON database failure menghasilkan 503/Retry-After tanpa teks exception atau data SQL. Log hanya mencatat kelas exception. Komponen menangkap kegagalan jaringan, 422, 409 dan 429; input dan key tetap ada saat gagal, input/tombol dinonaktifkan selama pending, baru dikosongkan setelah penerimaan sukses. Payload diambil sebelum menonaktifkan input.

## Inbox dan retensi

- Permission terpisah: ViewAny:ContactMessage, View:ContactMessage, Update:ContactMessage. Default admin/root mendapatkannya; migration menambah grant tanpa menghapus permission custom. Role kontributor user tetap lima permission Written.
- Operator dengan permission inbox eksplisit dapat masuk manage tanpa role admin. Read-only operator tidak mendapat izin editorial atau mutasi status. Navigation badge hanya tersedia bagi pembaca inbox yang berizin.
- Service status memuat ulang akun dan record, memeriksa email verification dan policy saat mutasi. Permission revoked/deleted/unverified tidak mengandalkan tombol yang sebelumnya terlihat.
- Email/message ditampilkan sebagai teks ter-escape, bukan HTML. Tidak menyediakan public endpoint pembacaan pesan atau public CRUD status.
- `CONTACT_RETENTION_DAYS=180` adalah kebijakan default yang dapat diubah ke integer positif. `contact:prune` menghapus permanen record yang created_at-nya lebih tua dari periode itu, termasuk unread/resolved. Update status tidak memperpanjang retensi. Backup/export harus memperhatikan kebijakan retensi tersendiri.
- Job terdaftar daily dan withoutOverlapping. Hosting harus menjalankan `php artisan schedule:run` setiap menit; daily cleanup memiliki granularity sampai satu hari. Tanpa scheduler hosting, deklarasi job saja tidak menjalankan pemangkasan. Verifikasi `php artisan schedule:list` dan command prune di staging.

Migration `2026_10_17_140000...` menambah contact_messages dan permission. **Down menghapus tabel beserta isi pesan**; backup/export inbox sebelum rollback database. Permission custom dipertahankan saat rollback. Tidak ada data produksi dipangkas/dihapus pada pengerjaan ini; tests menggunakan database disposable.

## Berita home

`Dashboard::getLatestNews()` memakai PublicPosts::archive dengan type NEWS, latest published_at lalu posts.id, maksimal enam post. Written Work dan announcement tidak masuk carousel berita. Draft/pending/archived/future/null-date/trashed atau tanpa translation lengkap tetap ditolak scope tahap sebelumnya. Locale menggunakan resolver yang sama dengan arsip/detail.

Data yang dipasok ke kartu hanya id/title/excerpt/language/published_at/date/image/url. Excerpt berasal dari sanitized content tanpa tag, gambar dari public disk, dan URL dari ShowPost milik panel persUser. Tidak mengirim model/audit fields secara keseluruhan. Tidak membuat cache home tambahan sehingga publish/archive/translation berubah pada render berikutnya.

Carousel memiliki tiga posisi terlihat kiri/tengah/kanan, termasuk pada layar kecil. Proporsi kolom 1 : 1,7 : 1 mengikuti referensi pemilik: kartu tengah lebih lebar, gambar memenuhi kartu, tanggal menjadi badge, dan teks berada pada panel putih di atas bagian bawah gambar. Kartu sisi memakai gambar di atas dan teks di bawah. Media kosong mendapat placeholder tanpa gambar contoh. Tidak menampilkan tombol like/share palsu.

Untuk enam berita berurutan, tampilan awal adalah 1–**2**–3. Arrow di sisi kiri/kanan, tombol keyboard kiri/kanan saat fokus berada di carousel, dan swipe horizontal menggeser satu berita dengan wrap: 5–**6**–1 → 6–**1**–2 → 1–**2**–3. Enam dot di bawah memilih berita yang menjadi kartu tengah, dengan satu dot aktif. Tidak memakai autoplay. Link, judul, tanggal, bahasa, gambar/alt dan excerpt diperbarui dari item yang sama. Markup awal tetap memiliki tiga artikel/link nyata terlihat sebelum Alpine berjalan.

Animasi memakai transisi posisi/lebar 480 ms dengan easing cubic-bezier(0.22, 1, 0.36, 1), disertai transisi tinggi gambar, panel teks, ukuran judul dan tanggal saat kartu masuk/keluar tengah. Dua kartu buffer berada di luar viewport yang di-clip, inert dan aria-hidden saat di luar posisi terlihat. Setelah transitionend, indeks di-commit dan buffer di-reset tanpa transisi selama dua animation frame, sehingga wrap tidak melompat ke ujung daftar. Arrow/swipe/keyboard berbagi alur yang sama; dot menempuh arah terpendek dengan langkah berurutan. Kontrol dikunci selama animasi untuk mencegah balapan klik. Ada fallback timeout bila transitionend tidak diterima dan cleanup saat komponen dilepas. Preferensi reduced motion menonaktifkan animasi pada CSS dan memindahkan indeks langsung pada JavaScript.

Nol berita menampilkan empty state. Satu atau dua berita diulang pada tiga slot untuk mempertahankan komposisi; satu berita tidak memiliki kontrol navigasi, dua berita memiliki dua dot. Query tetap memuat maksimal enam berita unik, bukan menggandakan record. Swipe vertikal tetap dapat menggulir halaman. FAQ ipsum pada home/kontak diganti komponen bersama dengan jawaban yang mengikuti alur kontribusi/kontak yang benar; tidak menjanjikan waktu respons redaksi.

## Instagram: konfigurasi dan sumber

Konfigurasi lama Basic Display, fallback Unsplash/random mock, dan log raw response/exception telah dilepas. Implementasi membaca feed **professional account**. Koleksi resmi Meta menjelaskan business/creator account, mode Instagram Login dan Facebook Login serta persyaratan permission berbeda:

- [Koleksi resmi Meta — Instagram Login](https://www.postman.com/meta/instagram/folder/6raa77c/instagram-api-with-instagram-login): scope dasar instagram_business_basic; token dan ID harus milik professional account yang dihubungkan melalui mode tersebut.
- [Koleksi resmi Meta — Instagram API](https://www.postman.com/meta/instagram/documentation/6yqw8pt/instagram-api?entity=request-23987686-3a63181c-e5c6-4890-96dd-e4d425bef5e0): Facebook Login membutuhkan Page yang terhubung; permission/token mengikuti setup Meta untuk akun itu.
- [Dokumentasi Meta](https://developers.facebook.com/docs/instagram-platform/instagram-api-with-instagram-login/) juga dicoba saat implementasi, tetapi akses langsung terkena 429/login wall. Tidak mengklaim credential, API version produksi atau semua endpoint live sudah tervalidasi melalui dokumentasi yang terblokir.

Tidak menebak versi API terbaru. `INSTAGRAM_API_VERSION` sengaja default kosong; pilih versi yang didukung aplikasi pada dashboard Meta. v24.0 pada fixtures adalah contoh tes, bukan rekomendasi latest. Dua mode host fixed: instagram → graph.instagram.com, facebook → graph.facebook.com. Tidak menerima host/endpoint dari input publik. Request memakai `/{version}/{user_id}/media`, bearer header, limit canonical 50, connect timeout 3 detik, total timeout 8 detik, tanpa redirect/automatic retry.

Setup staging:

1. Pilih mode login untuk professional account dan siapkan Meta app/permission/role atau App Review yang sesuai. Consumer/personal account dan token dari mode lain bukan pengganti yang dijanjikan didukung.
2. Set INSTAGRAM_AUTH_MODE, INSTAGRAM_USER_ID, INSTAGRAM_ACCESS_TOKEN, INSTAGRAM_API_VERSION dan INSTAGRAM_USERNAME melalui environment hosting. Jangan commit token. ID harus numerik, versi berbentuk vN.N, username harus aman untuk URL profil.
3. Jalankan config:cache dan instagram:clear-cache setelah mengubah konfigurasi. Jalankan `php artisan instagram:test 7`: hanya menampilkan status/count/fetched_at, tanpa token, caption atau body error upstream. Exit 0 berarti ok/empty; stale/unavailable exit 1. Script tidak menganggap feed kosong yang valid sebagai kegagalan konfigurasi.
4. Uji dengan token sebenarnya: status ok/empty, URL media/permalink, video thumbnail, revoke/expired token, outage dan pergantian token. Token lifecycle/refresh ditangani operator sesuai Meta; tidak menambahkan OAuth connect/refresh-token otomatis atau menyatakan API live teruji tanpa kredensial.

Env contoh tidak berisi credential/version valid, sehingga instalasi tanpa integrasi menampilkan unavailable dan link profil, bukan postingan contoh. Meta API tidak dipanggil selama tests selain melalui Http::fake.

## Cache dan response Instagram

Snapshot canonical satu akun menampung **sampai 50 item dari satu halaman API**; tidak mengikuti paging.next atau URL upstream yang mungkin mengandung token. Limit publik 1–50 memilih slice snapshot tersebut. Sisa post di luar snapshot dapat dibuka di Instagram. has_more hanya berarti masih ada item di snapshot; tidak berpura-pura telah mengambil seluruh riwayat akun.

Cache fresh default 900 detik (bounded 60–3600), stale default 21.600 detik (maksimum 86.400, tidak lebih pendek dari fresh), failure cooldown default 60 (bounded 30–900). Semua limit berbagi satu refresh lock 15 detik dan negative cache. Cache production harus shared antar worker, misalnya database/Redis; array cache tests bukan bukti cross-worker lock production.

Cache key memasukkan mode, ID, versi, username, dan hash token; token/akun berbeda tidak menggunakan snapshot akun lama. `instagram:clear-cache` merotasi generation agar seluruh limit dan write in-flight lama tidak menghidupkan snapshot current kembali; legacy cache limit 1–50 juga dibersihkan. Data generation lama menjadi tak terjangkau dan kedaluwarsa sesuai TTL; tidak flush cache aplikasi lain. INSTAGRAM_CACHE_ENABLED lama tidak dipakai lagi: caching selalu aktif untuk melindungi upstream.

`GET /api/instagram/posts?limit=N` memakai validasi integer/type/range dan throttle 30 request/menit per IP; malformed input 422, rate limit 429. Metadata profile juga terkena throttle. Endpoint feed mengirim Cache-Control no-store agar HTTP cache tidak menyamarkan state stale.

| Status | HTTP | success | Data / UI |
| --- | --- | --- | --- |
| ok | 200 | true | Post asli dari snapshot fresh. |
| empty | 200 | true | API valid mengembalikan daftar kosong; empty state. |
| stale | 200 | false | Snapshot asli terakhir dengan is_stale=true, fetched_at dan banner eksplisit. |
| unavailable | 503 | false | Tidak ada data yang layak dipakai/config belum lengkap; fallback link profil. |

HTTP 401/403 atau Graph authorization codes 10/190/200 membuang snapshot saat refresh; tidak terus menampilkan cache setelah diketahui authorization ditolak. Timeout/429/5xx/payload invalid dapat memakai stale yang belum expired. Cache/request errors ditangani tanpa raw error body/token di log atau response. Tidak ada mock mode runtime; data fixtures hanya berada di tests.

Output dinormalisasi dan di-whitelist, ID didedup, caption berupa teks, permalink hanya HTTPS Instagram tanpa query, URL image hanya HTTPS CDN Instagram/Meta. Video memakai thumbnail, bukan URL mp4 sebagai img. UI memakai text/alt attributes dan anchor dengan noopener/noreferrer, serta membedakan stale/unavailable/network failure. Profile endpoint configured hanya berarti konfigurasi berbentuk lengkap, bukan bukti autentikasi live berhasil.

## Verifikasi dan penerimaan

Bukti CI final serta SHA dicatat pada PR. Validasi lokal: 271 tes / 1.444 assertion, Pint 30 file PHP, Composer strict/platform/audit dan npm audit/build lulus; nol advisory/vulnerability. Warning import-order Google Fonts yang sudah ada tetap muncul. Tes baru mencakup:

- HTTP/Livewire: kontak durable, idempotensi/replay/case UUID/conflict, validasi/honeypot/throttle, DB error tanpa fake success/log PII, izin inbox termasuk read-only/revoked/unverified, XSS text rendering dan prune.
- Home: 0/1/2 berita, limit/latest/tie-breaker, eligibility dan translation resolver sama dengan detail, field serialization terbatas, archive langsung tercermin.
- Instagram: malformed limit/config, ok/empty/401/403/429/500/timeout, negative cache semua limit, stale expiry, authorization code 190, invalidation in-flight/token rotation, refresh lock, payload/link safety, dedup dan CLI states.
- MySQL opt-in disposable pers_editorial_ci: tujuh tes editorial/data tahap sebelumnya plus dua tes baru (barrier dua submit kontak serentak dan migration/permission roundtrip). Tidak menjalankan migrate:fresh pada database development/production.
- Probe Node di luar repo mengeksekusi ekspresi Alpine dari HTML home hasil Laravel render dengan SQLite :memory:. Form failure/network preservation, duplicate-click/success reset dan status Instagram stale/unavailable/network lulus. Ini **bukan** browser visual test.

Koreksi carousel setelah feedback referensi pemilik: tujuh tes Home News / 66 assertion lulus, termasuk tiga slot/link awal, hanya satu kartu tengah featured, enam dot tanpa nomor dan fallback 0/1/2 berita. Probe terhadap event/binding hasil render memeriksa enam putaran maju, wrap mundur, pemilihan dot, konsistensi link/judul/tanggal/gambar/alt, handler keyboard, swipe horizontal, scroll vertikal dan pengulangan 1/2 berita. Build Vite lulus. Chromium masih tidak tersedia pada pemeriksaan ulang; layout desktop/mobile, console browser dan gesture nyata belum terverifikasi secara visual. Angka suite/CI sebelum koreksi di atas merupakan baseline tahap 4; bukti CI untuk commit koreksi dicatat pada PR.

Tambahan animasi: tujuh tes Home News / 67 assertion lulus, termasuk buffer yang inert/aria-hidden. Probe Node mengeksekusi state/event hasil render untuk transisi maju/mundur dan wrap, penguncian klik cepat, filtering transitionend, reset buffer, dot jarak jauh, keyboard/swipe, reduced motion, fallback timeout dan cleanup saat unmount. Ini memverifikasi alur state dan cleanup, bukan kehalusan frame, layout atau console browser. Build/Pint dan CI commit animasi dicatat pada PR; tidak menambah dependency atau generated asset ke commit.

Browser canonical/runtime skill tidak tersedia dan percobaan Playwright gagal karena Chromium executable tidak terpasang. Tidak mengklaim screenshot, layout viewport desktop/mobile, pointer/keyboard navigation atau console browser telah lulus. Smoke test browser staging, storage/symlink/file legacy tahap 3, actual scheduler dan live Meta credential tetap merupakan acceptance deployment. Tidak ada dependency baru, SMTP delivery, OAuth otomatis, deployment produksi atau Vue yang diklaim telah selesai.

Sebelum deploy: selesaikan preflight/reconciliation tahap 3, backup, jalankan migration tahap 4, periksa permission inbox dan scheduler, gunakan shared cache/proxy-IP configuration yang benar, lalu smoke test kontak → inbox → mark status, berita publish/archive → home/detail, dan feed fresh/stale/unavailable. Setelah owner review/merge dan acceptance backend, tahap 5 melanjutkan fondasi Vue/pilot dengan gate SSR yang sudah direncanakan.
