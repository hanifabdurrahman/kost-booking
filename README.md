# 🏠 Ngekos - Marketplace Kos Premium Terpercaya

[![Laravel Version](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS Version](https://img.shields.io/badge/Tailwind_CSS-v4.0-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Filament Admin](https://img.shields.io/badge/Filament-v4.0-E11D48?style=for-the-badge&logo=laravel&logoColor=white)](https://filamentphp.com)
[![Payment Gateway](https://img.shields.io/badge/Payment-Midtrans-003B87?style=for-the-badge&logo=credit-card&logoColor=white)](https://midtrans.com)

**Ngekos** (Kost Booking) adalah platform marketplace modern berbasis web untuk pencarian dan pemesanan kos premium. Dirancang secara responsif dengan desain antarmuka (*UI*) modern menggunakan **Glassmorphism**, antarmuka ramah pengguna (*user-friendly*), serta dioptimalkan untuk perangkat seluler (*mobile-first*) menggunakan *native horizontal snap slider*.

---

## ✨ Fitur Utama

### 👤 Sisi Pengguna (Customer Front-End)
* 🔍 **Pencarian & Filter Interaktif:** Cari kos idaman berdasarkan kota, kategori (Putra, Putri, Campur), kapasitas kamar, dan harga sewa bulanan.
* 📍 **Navigasi Kota & Kategori Populer:** Temukan kos berdasarkan kota-kota terpopuler dengan layout kartu estetik.
* 💳 **Integrasi Midtrans Payment Gateway:** Pembayaran reservasi kos secara instan, otomatis, dan aman menggunakan berbagai metode pembayaran (E-Wallet, Transfer Bank, dll).
* 📱 **Mobile-First UX / Swiper List:** Transisi geser horizontal menggunakan *native snap-scroll CSS* pada section Kota Populer, Tipe Kos, dan Kos Populer untuk kenyamanan akses melalui ponsel.
* 🧾 **Cek Status Booking:** Pengguna dapat melacak status pemesanan kos mereka kapan saja hanya dengan memasukkan Kode Booking (Booking ID), email, dan nomor telepon.
* 💬 **Ulasan & Testimoni:** Bagian ulasan pelanggan yang interaktif dan modern.

### ⚙️ Sisi Admin (Filament v4 Admin Panel)
* 📊 **Dashboard Analytics:** Pantau statistik pemesanan, pendapatan, dan jumlah properti kos secara *real-time*.
* 🏢 **Manajemen Kos (Boarding Houses):** Pengelolaan detail kos, fasilitas (*bonuses*), dan galeri foto.
* 🛏️ **Manajemen Kamar (Rooms):** Pengaturan tipe kamar, ketersediaan kapasitas, harga sewa bulanan, dan foto detail kamar.
* 🗺️ **Manajemen Kota & Kategori:** Menambahkan atau memperbarui data wilayah kota dan kategori klasifikasi kos.
* 💸 **Manajemen Transaksi:** Validasi pemesanan kos, pelacakan pembayaran, dan pembaruan status transaksi.

---

## 🛠️ Tech Stack

* **Back-End Framework:** Laravel 12.x
* **Language:** PHP 8.2+
* **Front-End Styling:** Tailwind CSS v4.0 (dengan integrasi JIT CDN untuk performa render cepat)
* **Build System:** Vite
* **Database:** MySQL / PostgreSQL / SQLite
* **Payment Gateway:** Midtrans-PHP SDK
* **Admin Dashboard Panel:** Filament v4

---

## 🚀 Panduan Instalasi & Penggunaan

Ikuti langkah-langkah di bawah ini untuk menjalankan project **Ngekos** di lokal komputer Anda.

### 1. Prasyarat (Prerequisites)
Pastikan Anda sudah menginstal alat-alat berikut di perangkat Anda:
* PHP >= 8.2
* Composer
* Node.js & NPM
* Database Server (seperti Laragon, XAMPP, MySQL, atau SQLite)

### 2. Kloning Repositori
Kloning repositori ini ke dalam direktori lokal Anda:
```bash
git clone https://github.com/hanifabdurrahman/kost-booking.git
cd kost-booking
```

### 3. Instalasi Dependensi PHP
Instal seluruh package PHP yang dibutuhkan menggunakan Composer:
```bash
composer install
```

### 4. Instalasi Dependensi Front-End
Instal package JavaScript untuk aset antarmuka:
```bash
npm install
```

### 5. Konfigurasi Environment File
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` yang baru dibuat dan sesuaikan konfigurasi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_ngekos
DB_USERNAME=root
DB_PASSWORD=
```
Jangan lupa untuk memasukkan kredensial **Midtrans** Anda jika ingin menguji pembayaran:
```env
MIDTRANS_SERVER_KEY=your-midtrans-server-key
MIDTRANS_CLIENT_KEY=your-midtrans-client-key
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

### 6. Generate Application Key
Jalankan perintah berikut untuk meng-generate key enkripsi aplikasi Laravel Anda:
```bash
php artisan key:generate
```

### 7. Migrasi Database & Seeding
Jalankan migrasi tabel beserta data dummy awal (*seed*):
```bash
php artisan migrate --seed
```

### 8. Link Storage
Buat link direktori penyimpanan berkas publik (untuk upload foto kos & kamar):
```bash
php artisan storage:link
```

### 9. Jalankan Aplikasi
Jalankan dev server PHP dan Vite secara bersamaan menggunakan utilitas Composer run dev:
```bash
composer dev
```
Atau jalankan secara terpisah:
```bash
# Terminal 1 - Laravel Server
php artisan serve

# Terminal 2 - Asset compiler
npm run dev
```

Aplikasi Anda sekarang dapat diakses secara lokal melalui tautan: `http://127.0.0.1:8000`

---

## 📂 Struktur Database Utama

Proyek ini dibangun dengan relasi database terstruktur untuk performa yang optimal:

```mermaid
erDiagram
    CITY ||--o{ BOARDING_HOUSE : "has"
    CATEGORY ||--o{ BOARDING_HOUSE : "categorizes"
    BOARDING_HOUSE ||--o{ ROOM : "contains"
    BOARDING_HOUSE ||--o{ BONUS : "features"
    BOARDING_HOUSE ||--o{ TESTIMONIAL : "receives"
    ROOM ||--o{ ROOM_IMAGE : "displays"
    ROOM ||--o{ TRANSACTION : "booked_in"
```

* **City:** Menyimpan lokasi kota (Jakarta, Bandung, Yogyakarta, dll).
* **Category:** Klasifikasi kos (Putra, Putri, Campur).
* **BoardingHouse:** Properti kos utama, memiliki nama, thumbnail, deskripsi, alamat, dan terhubung ke Kota & Kategori.
* **Room:** Menyimpan data jenis kamar kos, harga sewa per bulan, kapasitas total, dan ketersediaan.
* **Bonus:** Fasilitas tambahan penunjang kos yang dikelola admin.
* **Transaction:** Menyimpan pemesanan penyewaan kos yang dilakukan oleh pelanggan beserta status pembayaran dari Midtrans.

---

## 📄 Lisensi

Aplikasi ini bersifat open-source dan berada di bawah lisensi [MIT License](LICENSE).
