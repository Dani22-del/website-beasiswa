# Website Beasiswa
Sistem Pendukung Keputusan (SPK) Penerimaan Beasiswa dengan Metode **SAW (Simple Additive Weighting)**.
Dibangun menggunakan **Laravel 10**, **PHP 8**, dan **MySQL**.

---

## 📦 Cara Install
1. **Install Git**
2. **Install Composer**
3. Clone repository ini menggunakan perintah:
   ```bash
   git clone https://github.com/Dani22-del/website-beasiswa.git
   ```
4. Setelah di-clone, jalankan perintah:
   ```bash
   composer install
   ```
5. Buat database baru bernama:
   ```
   website-beasiswa
   ```
6. Copy file `.env.example` menjadi `.env` lalu sesuaikan pengaturan database.
7. Buka CMD atau Git Bash, jalankan perintah:
   ```bash
   php artisan key:generate
   ```
8. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```

---

## ▶ Cara Menjalankan (Run)
Buka CMD atau Git Bash, jalankan:
```bash
php artisan serve
```

---

## 💻 Demo Sistem - Surat Dinas
**Username** : `admin`  
**Password** : `admin`
