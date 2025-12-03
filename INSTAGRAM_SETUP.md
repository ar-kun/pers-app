# Instagram Integration - Setup Guide

## 📸 Fitur Instagram

Aplikasi ini telah terintegrasi dengan Instagram untuk menampilkan postingan terbaru di dashboard. Fitur ini mencakup:

-   ✅ Menampilkan 10 postingan Instagram secara default
-   ✅ Tombol "Load More" untuk menambah 10 postingan setiap klik
-   ✅ Maksimal 50 postingan dapat dimuat
-   ✅ Setelah 50 postingan, tombol akan redirect ke profil Instagram
-   ✅ Tombol "Follow" untuk mengikuti akun Instagram
-   ✅ Desain modern dan interaktif dengan animasi
-   ✅ Caching untuk performa optimal
-   ✅ Mock data untuk development/testing

## 🚀 Cara Setup Instagram API

### 1. Buat Facebook App

1. Kunjungi [Facebook Developers](https://developers.facebook.com/)
2. Klik "My Apps" → "Create App"
3. Pilih "Consumer" sebagai tipe aplikasi
4. Isi detail aplikasi Anda

### 2. Setup Instagram Basic Display API

1. Di dashboard aplikasi Facebook, pilih "Add Product"
2. Cari "Instagram Basic Display" dan klik "Set Up"
3. Di bagian "Instagram Basic Display", klik "Create New App"
4. Isi detail dan klik "Create App"

### 3. Konfigurasi Instagram App

1. Di "Basic Display" settings:

    - **Valid OAuth Redirect URIs**: Tambahkan URL redirect Anda
    - **Deauthorize Callback URL**: Tambahkan URL callback
    - **Data Deletion Request URL**: Tambahkan URL untuk data deletion

2. Di bagian "User Token Generator":

    - Klik "Add or Remove Instagram Testers"
    - Tambahkan akun Instagram Anda sebagai tester
    - Buka Instagram → Settings → Apps and Websites → Tester Invites
    - Accept invitation

3. Generate User Token:
    - Kembali ke Facebook Developers
    - Di "User Token Generator", klik "Generate Token"
    - Login dengan akun Instagram Anda
    - Copy Access Token yang dihasilkan

### 4. Konfigurasi di Laravel

Edit file `.env` dan tambahkan/update:

```env
INSTAGRAM_ACCESS_TOKEN=your_access_token_here
INSTAGRAM_USER_ID=your_instagram_user_id
INSTAGRAM_USERNAME=your_instagram_username
INSTAGRAM_PROFILE_URL=https://www.instagram.com/your_instagram_username/
INSTAGRAM_CACHE_ENABLED=true
INSTAGRAM_CACHE_DURATION=3600
```

**Cara mendapatkan Instagram User ID:**

-   Bisa dilihat di response saat generate token
-   Atau gunakan tools online seperti: https://www.instagram.com/your_username/?__a=1

### 5. Refresh Token (Long-Lived Token)

Access Token default hanya berlaku 1 jam. Untuk mendapatkan long-lived token (60 hari):

```bash
curl -i -X GET "https://graph.instagram.com/refresh_access_token?grant_type=ig_refresh_token&access_token={your-access-token}"
```

Atau gunakan endpoint:

```
GET https://graph.instagram.com/access_token?grant_type=ig_exchange_token&client_secret={your-client-secret}&access_token={short-lived-access-token}
```

## 🧪 Testing Tanpa API Token

Jika belum setup Instagram API, aplikasi akan otomatis menggunakan **mock data** untuk testing. Mock data akan menampilkan postingan dummy dengan gambar dari Unsplash.

## 🎨 Customization

### Mengubah Jumlah Postingan Default

Edit di file `dashboard.blade.php`:

```javascript
init() {
    this.fetchPosts(10); // Ubah angka 10 sesuai keinginan
}
```

### Mengubah Maksimal Postingan

Edit di file `dashboard.blade.php`:

```javascript
maxLimit: 50, // Ubah angka 50 sesuai keinginan
```

### Mengubah Increment Load More

Edit di fungsi `loadMore()`:

```javascript
const newLimit = Math.min(this.currentLimit + 10, this.maxLimit); // Ubah +10 sesuai keinginan
```

## 📱 API Endpoints

### Get Instagram Posts

```
GET /api/instagram/posts?limit=10
```

Response:

```json
{
    "success": true,
    "data": [...],
    "profile_url": "https://www.instagram.com/username/",
    "username": "username",
    "limit": 10,
    "count": 10
}
```

### Get Instagram Profile

```
GET /api/instagram/profile
```

Response:

```json
{
    "success": true,
    "profile_url": "https://www.instagram.com/username/",
    "username": "username"
}
```

## 🔧 Troubleshooting

### Error: "Invalid access token"

-   Pastikan access token valid dan belum expired
-   Generate ulang access token dari Facebook Developers
-   Gunakan long-lived token untuk production

### Error: "User not authorized"

-   Pastikan akun Instagram sudah ditambahkan sebagai tester
-   Accept invitation dari Instagram settings

### Postingan tidak muncul

-   Cek log Laravel: `storage/logs/laravel.log`
-   Pastikan access token dan user ID sudah diset di `.env`
-   Clear cache: `php artisan cache:clear`

### Cache tidak update

-   Clear cache: `php artisan cache:clear`
-   Atau ubah `INSTAGRAM_CACHE_ENABLED=false` di `.env`

## 📚 Resources

-   [Instagram Basic Display API Documentation](https://developers.facebook.com/docs/instagram-basic-display-api)
-   [Facebook App Dashboard](https://developers.facebook.com/apps)
-   [Instagram Graph API](https://developers.facebook.com/docs/instagram-api)

## 🎉 Fitur UI

-   **Responsive Design**: Tampil sempurna di mobile, tablet, dan desktop
-   **Grid Layout**: 2 kolom (mobile), 3 kolom (tablet), 4-5 kolom (desktop)
-   **Hover Effects**: Zoom image dan overlay dengan caption
-   **Loading States**: Spinner dan skeleton loading
-   **Error Handling**: Pesan error yang user-friendly
-   **Instagram Gradient Button**: Follow button dengan gradient Instagram
-   **Smooth Animations**: Fade in, scale, dan slide animations
-   **Counter Badge**: Menampilkan progress postingan (e.g., 20/50)

## 💡 Tips

1. **Production**: Gunakan long-lived token dan setup refresh token automation
2. **Performance**: Aktifkan cache untuk mengurangi API calls
3. **Rate Limiting**: Instagram API memiliki rate limit, gunakan cache dengan bijak
4. **Testing**: Gunakan mock data saat development untuk menghemat API calls

## 📝 Notes

-   Access token harus di-refresh setiap 60 hari (long-lived token)
-   Rate limit Instagram API: ~200 requests per user per hour
-   Mock data akan otomatis aktif jika access token tidak diset
-   Semua gambar dari mock data menggunakan Unsplash API
