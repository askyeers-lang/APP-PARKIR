# TES UKK - Sistem Parkir (Deploy Gratis Render)

Project ini sudah disiapkan agar bisa **langsung di-deploy** ke **Render (Free)** menggunakan Docker.

## Struktur
- `public/` = document root (yang diakses publik)
- `app/` = konfigurasi & middleware
- `Dockerfile` = konfigurasi deploy Render

## 1) Upload ke GitHub
1. Buat repository baru di GitHub (Public)
2. Upload semua file/folder pada project ini (app, public, Dockerfile, dll)

## 2) Buat Database MySQL Gratis
Paling mudah: gunakan layanan MySQL gratis, misalnya:
- FreeSQLDatabase (contoh) atau layanan MySQL cloud lain yang menyediakan host/user/pass/port

Setelah DB dibuat, **import** file SQL (yang kamu upload) lewat phpMyAdmin dari provider tersebut.

## 3) Deploy ke Render
1. Login Render (pakai GitHub)
2. `New` -> `Web Service`
3. Pilih repo project ini
4. **Environment: Docker**
5. Instance type: **Free**
6. Klik **Deploy**

## 4) Set Environment Variables di Render
Di Render -> Service -> **Environment**, tambahkan:
- `DB_HOST` = host MySQL
- `DB_NAME` = nama database
- `DB_USER` = username
- `DB_PASS` = password
- `DB_PORT` = port (biasanya 3306)

Lalu **Redeploy**.

## 5) Akses
Setelah deploy selesai, buka URL Render kamu, contoh:
- `https://nama-app.onrender.com/login.php`

## Catatan
- Render Free biasanya akan "sleep" saat tidak diakses, jadi akses pertama agak lambat.
- Project ini sudah diubah agar **tidak tergantung path lokal** seperti `/tes_ukk/public/...`.

