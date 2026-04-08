# BeatHive — Panduan Setup & Perbaikan

## Ringkasan Perbaikan yang Dilakukan

### Security
- ✅ Middleware `CheckRole` diperbaiki & didaftarkan dengan alias `role`
- ✅ Route admin menggunakan `role:admin` (bukan `can:admin-only` yang tidak reliable)
- ✅ Route author/upload dilindungi `role:author,admin`
- ✅ Download track sekarang cek subscription aktif + expiry + purchase
- ✅ Webhook Midtrans dikecualikan dari CSRF & ada signature verification
- ✅ `paymentSuccess` tidak lagi mengaktifkan subscription — hanya webhook yang bisa
- ✅ Error internal tidak diekspos ke user (hanya di log)

### Alur / Logic
- ✅ Webhook `paymentNotification` diimplementasi penuh dengan signature verification
- ✅ Cart dipindah ke database (tidak hilang saat session expire)
- ✅ ffmpeg processing dipindah ke Queue Job (tidak blocking request)
- ✅ Track/SFX punya status `processing` → `pending` → `approved/rejected`
- ✅ Moderation approve otomatis set `is_published = true`
- ✅ Route `payment/finish` diperbaiki dengan view yang sesuai
- ✅ Author hanya bisa publish track yang sudah approved

### UX
- ✅ Email verification setelah register
- ✅ View `verify-email` dibuat
- ✅ View `payment/finish` dibuat
- ✅ Cek akun aktif (status) di setiap request via middleware

---

## Langkah Setup di Server Baru

### 1. Install Dependencies
```bash
composer install --no-dev --optimize-autoloader
npm install && npm run build
```

### 2. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```
Edit `.env` dan isi semua nilai yang dibutuhkan.

### 3. Jalankan Migrasi
```bash
php artisan migrate --force
```

### 4. Storage Link
```bash
php artisan storage:link
```

### 5. Jalankan Queue Worker
Queue worker wajib dijalankan agar proses audio (ffmpeg) berjalan di background.

**Development:**
```bash
php artisan queue:work --tries=3 --timeout=300
```

**Production (gunakan Supervisor):**
Buat file `/etc/supervisor/conf.d/beathive-queue.conf`:
```ini
[program:beathive-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/beathive/artisan queue:work database --tries=3 --timeout=300 --sleep=3
autostart=true
autorestart=true
stopasfilenames=false
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/log/beathive-queue.log
```
Lalu jalankan:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start beathive-queue:*
```

### 6. Konfigurasi Cron (opsional, untuk job scheduled)
```bash
# Tambahkan ke crontab
* * * * * cd /var/www/beathive && php artisan schedule:run >> /dev/null 2>&1
```

### 7. Konfigurasi Midtrans
Di dashboard Midtrans, set **Notification URL** ke:
```
https://yourdomain.com/payment/notification
```
Pastikan URL ini accessible dari server Midtrans (tidak diblokir firewall).

---

## Catatan Penting untuk Production

| Setting | Nilai Production |
|---|---|
| `APP_DEBUG` | `false` |
| `APP_ENV` | `production` |
| `QUEUE_CONNECTION` | `database` |
| `SESSION_ENCRYPT` | `true` |
| `LOG_LEVEL` | `error` |

---

## Track Status Flow

```
Upload → processing (job dispatched)
       ↓ (job selesai)
     pending (menunggu moderasi admin)
       ↓
  approved → is_published = true (otomatis)
  rejected → is_published = false
```

## Order Status Flow

```
Checkout → pending (menunggu pembayaran)
         ↓ (via webhook Midtrans)
       success → aktifkan subscription / hapus cart
       failed  → tidak ada aksi
```
