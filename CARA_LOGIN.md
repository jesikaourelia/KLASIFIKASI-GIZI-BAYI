# 🔐 Cara Login ke Sistem Klasifikasi Gizi Bayi

## 📍 Akses Halaman Login

### Metode 1: Dari Landing Page
1. Buka browser dan akses: `http://localhost/KLASIFIKASI_GIZI_ANAK/`
2. Klik tombol **"Login"** atau **"Masuk ke Sistem"** di navbar
3. Atau klik tombol **"Masuk ke Sistem"** di hero section

### Metode 2: Langsung ke Halaman Login
Akses langsung: `http://localhost/KLASIFIKASI_GIZI_ANAK/login.php`

## 👤 Kredensial Default

### Admin (Full Access)
- **Username:** `admin`
- **Password:** `admin123`

### Petugas Kesehatan
- **Username:** `petugas1`
- **Password:** `admin123`

- **Username:** `petugas2`
- **Password:** `admin123`

### User Umum (Cek Status Gizi)
- **Username:** `user1`
- **Password:** `admin123`

- **Username:** `user2`
- **Password:** `admin123`

*Catatan: User dengan role 'user' akan diarahkan ke dashboard khusus untuk mengecek status gizi dengan 4 indeks klasifikasi (BB/U, TB/U, BB/TB, IMT/U).*

## 📝 Langkah-Langkah Login

1. **Buka Halaman Login**
   - Pastikan XAMPP Apache sudah running
   - Akses URL login di browser

2. **Masukkan Kredensial**
   - Isi field **Username**
   - Isi field **Password**
   - Klik tombol **"Login"**

3. **Setelah Login Berhasil**
   - Anda akan diarahkan ke **Dashboard**
   - Menu yang tersedia sesuai dengan role Anda:
     - **Admin**: Semua menu (Dashboard, Data Bayi, Klasifikasi, Laporan, Dataset Latih, Evaluasi Model)
     - **Petugas**: Menu terbatas (Dashboard, Data Bayi, Klasifikasi, Laporan)

## 🔒 Fitur Keamanan

- Password di-hash menggunakan **bcrypt** (password_hash PHP)
- Session management untuk autentikasi
- Role-based access control
- Auto logout jika session expired

## ⚠️ Troubleshooting

### Error: "Username atau password salah"
**Solusi:**
- Pastikan username dan password benar (case-sensitive)
- Cek apakah Anda mengetik dengan benar
- Default password: `admin123` (huruf kecil semua)

### Error: "Halaman tidak ditemukan"
**Solusi:**
- Pastikan XAMPP Apache sudah running
- Cek URL: `http://localhost/KLASIFIKASI_GIZI_ANAK/login.php`
- Pastikan folder project ada di `C:\xampp\htdocs\KLASIFIKASI_GIZI_ANAK`

### Error: "Koneksi Database Gagal"
**Solusi:**
- Pastikan MySQL sudah running di XAMPP
- Import database: `database/db_gizi_bayi.sql`
- Atau jalankan script instalasi: `database/install.php`
- Cek konfigurasi di `config/database.php`

### Tidak Bisa Login Setelah Install
**Solusi:**
- Pastikan file `config/users.php` sudah ada
- Cek isi file `config/users.php` apakah data user sudah benar
- Jika file tidak ada, copy dari `config/users.example.php`

## 🔄 Mengubah Password

### Cara 1: Edit File users.php
1. Buka file: `config/users.php`
2. Generate password hash baru:
   - Akses: `http://localhost/KLASIFIKASI_GIZI_ANAK/helpers/password_generator.php`
   - Atau jalankan: `php -r "echo password_hash('password_baru', PASSWORD_DEFAULT);"`
3. Copy hash yang dihasilkan
4. Edit file `config/users.php`, ganti password hash user yang ingin diubah
5. Simpan file

### Cara 2: Menggunakan Password Generator
1. Akses: `http://localhost/KLASIFIKASI_GIZI_ANAK/helpers/password_generator.php`
2. Masukkan password baru
3. Copy hash yang dihasilkan
4. Edit `config/users.php` dan paste hash tersebut

## 📋 Contoh Format users.php

```php
return [
    [
        'id_user' => 1,
        'username' => 'admin',
        'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // admin123
        'nama_lengkap' => 'Administrator',
        'role' => 'admin'
    ],
    // ... user lainnya
];
```

## 🚪 Logout

Untuk logout dari sistem:
1. Klik dropdown menu di navbar (ikon user)
2. Pilih **"Logout"**
3. Atau akses langsung: `http://localhost/KLASIFIKASI_GIZI_ANAK/logout.php`

Setelah logout, Anda akan diarahkan ke halaman login.

## 📞 Bantuan

Jika masih mengalami masalah:
1. Cek file `config/users.php` apakah ada dan formatnya benar
2. Pastikan XAMPP Apache dan MySQL sudah running
3. Cek error log di browser console (F12)
4. Pastikan semua file sudah terinstall dengan benar

---

**Catatan Penting:**
- ⚠️ **Ubah password default setelah instalasi pertama untuk keamanan!**
- 🔒 Password disimpan dalam bentuk hash, tidak bisa dilihat dalam bentuk plain text
- 👥 Data user disimpan di file `config/users.php`, bukan di database

