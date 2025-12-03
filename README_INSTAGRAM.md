# 📸 Instagram Integration - Quick Start

## ✅ Apa yang Sudah Dibuat

### 1. **Backend Integration**

-   ✅ `config/instagram.php` - Konfigurasi Instagram API
-   ✅ `app/Services/InstagramService.php` - Service untuk fetch posts dari Instagram API
-   ✅ `app/Http/Controllers/InstagramController.php` - Controller untuk endpoint API
-   ✅ Routes di `routes/web.php`:
    -   `GET /api/instagram/posts?limit=10` - Get Instagram posts
    -   `GET /api/instagram/profile` - Get Instagram profile info

### 2. **Frontend Integration**

-   ✅ Section Instagram di `dashboard.blade.php` dengan fitur:
    -   Display 10 postingan secara default
    -   Tombol "Load More" menambah 10 postingan per klik
    -   Maksimal 50 postingan
    -   Redirect ke Instagram profile setelah 50 postingan
    -   Tombol "Follow" dengan gradient Instagram
    -   Grid responsive (2/3/4/5 kolom)
    -   Hover effects dengan zoom dan overlay
    -   Loading states & error handling
    -   Counter badge (e.g., 20/50)

### 3. **Features**

-   ✅ **Mock Data**: Otomatis menggunakan data dummy jika API token belum diset
-   ✅ **Caching**: Cache untuk 1 jam (configurable)
-   ✅ **Error Handling**: Fallback ke mock data jika API error
-   ✅ **Responsive Design**: Mobile-first design
-   ✅ **Smooth Animations**: Fade, scale, dan slide effects
-   ✅ **Modern UI**: Instagram gradient colors dan glassmorphism

## 🚀 Cara Menggunakan

### Development (Mock Data)

Tidak perlu setup apapun! Aplikasi akan otomatis menampilkan mock data.

### Production (Real Instagram API)

1. **Setup Instagram API** (ikuti panduan lengkap di `INSTAGRAM_SETUP.md`)

2. **Update .env:**

```env
INSTAGRAM_ACCESS_TOKEN=your_token_here
INSTAGRAM_USER_ID=your_user_id_here
INSTAGRAM_USERNAME=your_username
INSTAGRAM_PROFILE_URL=https://www.instagram.com/your_username/
```

3. **Clear cache:**

```bash
php artisan cache:clear
php artisan config:clear
```

4. **Test endpoint:**

```bash
curl http://localhost:8080/api/instagram/posts?limit=10
```

## 🎨 Customization

### Ubah Jumlah Postingan Default

Edit `dashboard.blade.php` baris ~473:

```javascript
init() {
    this.fetchPosts(10); // Ubah 10 ke angka lain
}
```

### Ubah Maksimal Postingan

Edit `dashboard.blade.php` baris ~459:

```javascript
maxLimit: 50, // Ubah 50 ke angka lain (max Instagram API biasanya 100)
```

### Ubah Increment Load More

Edit `dashboard.blade.php` baris ~484:

```javascript
const newLimit = Math.min(this.currentLimit + 10, this.maxLimit); // Ubah +10
```

### Ubah Cache Duration

Edit `.env`:

```env
INSTAGRAM_CACHE_DURATION=7200  # 2 jam dalam detik
```

## 📱 UI Components

### Follow Button

-   Gradient Instagram colors (purple → pink → orange)
-   Hover effects dengan reverse gradient
-   Shine animation
-   Opens dalam tab baru

### Instagram Posts Grid

-   **Mobile**: 2 kolom
-   **Tablet**: 3 kolom
-   **Desktop**: 4 kolom
-   **Large Desktop**: 5 kolom
-   Aspect ratio 1:1 (square)
-   Hover: Zoom image + overlay dengan caption

### Load More Button

-   Counter badge menampilkan progress (e.g., 20/50)
-   Text berubah menjadi "Kunjungi Instagram Kami" di 50 posts
-   Loading spinner saat fetch data
-   Auto redirect ke Instagram profile setelah 50 posts

## 🔧 API Documentation

### Get Posts

```http
GET /api/instagram/posts?limit=10
```

**Response:**

```json
{
    "success": true,
    "data": [
        {
            "id": "123456789",
            "caption": "Post caption...",
            "media_type": "IMAGE",
            "media_url": "https://...",
            "permalink": "https://instagram.com/p/...",
            "timestamp": "2024-01-01T12:00:00+0000",
            "username": "your_username"
        }
    ],
    "profile_url": "https://instagram.com/your_username/",
    "username": "your_username",
    "limit": 10,
    "count": 10
}
```

### Get Profile

```http
GET /api/instagram/profile
```

**Response:**

```json
{
    "success": true,
    "profile_url": "https://instagram.com/your_username/",
    "username": "your_username"
}
```

## 📝 Technical Stack

-   **Backend**: Laravel 12, PHP 8.3
-   **Frontend**: Alpine.js, Tailwind CSS
-   **API**: Instagram Basic Display API
-   **Cache**: Laravel Cache (Database driver)
-   **HTTP Client**: Laravel HTTP Client (Guzzle)

## 🎯 Next Steps (Optional Enhancements)

1. **Auto Refresh Token**: Setup cron untuk refresh Instagram token otomatis
2. **Admin Panel**: Tambah UI di Filament untuk manage Instagram settings
3. **Likes & Comments**: Tampilkan engagement metrics (butuh Instagram Graph API)
4. **Multiple Accounts**: Support multiple Instagram accounts
5. **Stories**: Tampilkan Instagram Stories (butuh permission tambahan)
6. **Hashtag Filter**: Filter posts berdasarkan hashtag
7. **Analytics**: Track click & engagement pada postingan

## 📚 Files Created/Modified

```
config/
  └─ instagram.php                          [NEW] Instagram configuration

app/
  ├─ Services/
  │   └─ InstagramService.php              [NEW] Instagram API service
  └─ Http/Controllers/
      └─ InstagramController.php           [NEW] Instagram API controller

routes/
  └─ web.php                                [MODIFIED] Added Instagram routes

resources/views/filament/pers-user/pages/
  └─ dashboard.blade.php                    [MODIFIED] Added Instagram section

.env                                        [MODIFIED] Added Instagram config

INSTAGRAM_SETUP.md                          [NEW] Detailed setup guide
README_INSTAGRAM.md                         [NEW] Quick start guide (this file)
```

## 🐛 Troubleshooting

**Postingan tidak muncul?**

-   Cek browser console untuk error
-   Cek Laravel log: `storage/logs/laravel.log`
-   Verifikasi endpoint: `curl http://localhost:8080/api/instagram/posts`

**API Error?**

-   Aplikasi akan otomatis fallback ke mock data
-   Cek access token di `.env`
-   Generate ulang token di Facebook Developers

**Cache tidak update?**

-   Run: `php artisan cache:clear`
-   Atau set `INSTAGRAM_CACHE_ENABLED=false` di `.env`

## 💡 Tips

-   Development: Gunakan mock data untuk save API calls
-   Production: Setup long-lived token (60 hari)
-   Rate Limit: Instagram API ~200 req/hour, aktifkan cache!
-   SEO: Pertimbangkan server-side rendering untuk better SEO

---

**Need help?** Check the detailed guide in `INSTAGRAM_SETUP.md`
