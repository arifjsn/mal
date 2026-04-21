# MAL - Manajemen Aktivasi Laptop

MAL adalah aplikasi berbasis PHP Native dengan arsitektur MVC (Model-View-Controller) yang dirancang untuk mengelola data aktivasi laptop, lisensi Windows/Office, serta informasi teknis lainnya bagi klien secara efisien.

## 📸 Preview

| Halaman Login | Halaman Dashboard |
|---|---|
| ![Halaman Login](https://i.ibb.co.com/S4zjybtf/1-login.png) | ![Halaman Dashboard](https://i.ibb.co.com/93t6yCJp/2-dashboard.png) |

| Manajemen Laptop & Share | Detail Laptop (Public/QR) |
|---|---|
| ![Manajemen Laptop](https://i.ibb.co.com/YBp4zP9p/3-laptop.png) | ![Detail Laptop](https://i.ibb.co.com/gLYXYVCX/4-halaman-detail-laptop-public.png) |

## 🚀 Fitur Utama

- **Dashboard Informatif:** Statistik ringkas mengenai total laptop, klien, dan teknisi.
- **Manajemen Laptop:** Pencatatan lengkap data laptop (Serial Number, Merk, Model, Spesifikasi).
- **Pelacakan Lisensi:** Monitoring penggunaan lisensi Windows (Home, Pro, dll) dan Office.
- **Keamanan Data:** Penyimpanan informasi akun sensitif (Email, Password, PIN) secara terorganisir.
- **Sistem Share Link:** 
  - Generate link publik untuk setiap laptop.
  - Fitur **QR Code** otomatis untuk akses cepat.
  - Opsi download QR Code untuk dibagikan ke WhatsApp/Media sosial.
- **Multi-Role:** Mendukung akun **Admin** (akses penuh) dan **User** (akses terbatas/view only).
- **Environment Aware:** Deteksi otomatis konfigurasi antara server lokal (Ubuntu/Laragon) dan produksi (cPanel).

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP 8.1+ (Native MVC)
- **Database:** MySQL / MariaDB (PDO Wrapper)
- **Frontend:**
  - Bootstrap 5 & AdminLTE 4
  - DataTables (Server-side processing)
  - Font Awesome 6
  - SweetAlert2
  - QRCode.js

## 📦 Instalasi

### 1. Persyaratan Sistem
- PHP 8.1 atau lebih tinggi.
- MySQL / MariaDB.
- Apache dengan modul `mod_rewrite` aktif.

### 2. Kloning Repository
```bash
git clone https://github.com/arifjsn/mal.git
cd mal
```

### 3. Konfigurasi Database
1. Impor file `database/schema.sql` atau `jasanetc_mal.sql` ke database MySQL Anda.
2. Salin file konfigurasi:
   ```bash
   cp config/database.example.php config/database.php
   ```
3. Edit `config/database.php` dan sesuaikan dengan *credentials* database Anda.

### 4. Konfigurasi Server (Apache)
Pastikan folder proyek memiliki izin untuk membaca `.htaccess`. Tambahkan baris ini pada konfigurasi VirtualHost atau `apache2.conf`:
```apache
<Directory /var/www/html/mal>
    AllowOverride All
</Directory>
```
Lalu aktifkan modul rewrite:
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

## 🔐 Keamanan
File `config/database.php` telah dimasukkan ke dalam `.gitignore` untuk mencegah kebocoran password database ke publik. Selalu gunakan `database.example.php` sebagai referensi saat melakukan deployment baru.

## 📝 Lisensi
Copyright © 2026 **MAL**. All rights reserved.
