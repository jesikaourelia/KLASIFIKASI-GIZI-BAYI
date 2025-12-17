# Sistem Klasifikasi Status Gizi Bayi dengan K-NN

Website berbasis PHP, MySQL, HTML, CSS (Bootstrap), dan JavaScript untuk klasifikasi status gizi bayi menggunakan algoritma **K-Nearest Neighbors (K-NN)** sebagai Sistem Pendukung Keputusan (Decision Support System).

## 📋 Deskripsi

Sistem ini dirancang untuk membantu tenaga kesehatan dan orang tua dalam memantau pertumbuhan dan perkembangan anak berdasarkan data antropometri (berat badan, tinggi badan, usia, jenis kelamin). Sistem menggunakan algoritma machine learning K-NN untuk mengklasifikasikan status gizi bayi menjadi 4 kategori:
- **Gizi Baik**
- **Gizi Kurang**
- **Stunting**
- **Obesitas**

## 🚀 Fitur Utama

1. **Autentikasi Pengguna**
   - Login/Logout
   - Role-based access (Admin & Petugas Kesehatan)

2. **Manajemen Data**
   - CRUD Data Bayi
   - CRUD Dataset Latih (Training Data)
   - Validasi input data

3. **Klasifikasi K-NN**
   - Input data antropometri
   - Proses klasifikasi otomatis dengan algoritma K-NN
   - Normalisasi data (Min-Max Scaling)
   - Perhitungan jarak Euclidean
   - Voting mayoritas untuk menentukan status gizi
   - Rekomendasi tindakan berdasarkan hasil klasifikasi

4. **Laporan & Visualisasi**
   - Dashboard dengan statistik
   - Grafik distribusi status gizi (Chart.js)
   - Grafik trend klasifikasi
   - Tabel laporan lengkap
   - Export laporan (Print)

5. **Evaluasi Model**
   - Confusion Matrix
   - Perhitungan akurasi, precision, recall, F1-score
   - Riwayat evaluasi model

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP 8.0+ (Native PHP, tanpa framework)
- **Database**: MySQL 8
- **Frontend**: 
  - HTML5
  - CSS3 (Bootstrap 5)
  - JavaScript (jQuery)
  - Chart.js (untuk grafik)
  - DataTables (untuk tabel interaktif)
  - SweetAlert2 (untuk notifikasi)

## 📦 Instalasi

### Persyaratan
- XAMPP 3.3.0 atau versi lebih baru
- PHP 8.0 atau lebih tinggi
- MySQL 8.0 atau lebih tinggi
- Web browser modern (Chrome, Firefox, Edge)

### Langkah Instalasi

1. **Clone atau Download Project**
   ```bash
   # Jika menggunakan Git
   git clone [repository-url]
   
   # Atau extract file ZIP ke folder htdocs XAMPP
   ```

2. **Letakkan di Folder XAMPP**
   ```
   C:\xampp\htdocs\KLASIFIKASI_GIZI_ANAK
   ```

3. **Buat Database**
   
   **Metode 1: Script Instalasi (Recommended)**
   - Akses: `http://localhost/KLASIFIKASI_GIZI_ANAK/database/install.php`
   - Ikuti langkah-langkah yang ditampilkan
   
   **Metode 2: phpMyAdmin**
   - Buka phpMyAdmin: `http://localhost/phpmyadmin`
   - Import file `database/db_gizi_bayi.sql`
   
   **Metode 3: Command Line**
   ```bash
   mysql -u root -p < database/db_gizi_bayi.sql
   ```

4. **Konfigurasi Database**
   - Buka file `config/database.php`
   - Sesuaikan konfigurasi jika diperlukan:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'db_gizi_bayi');
     ```

5. **Jalankan XAMPP**
   - Start Apache
   - Start MySQL

6. **Akses Website**
   ```
   http://localhost/KLASIFIKASI_GIZI_ANAK/
   ```
   - Halaman pertama yang muncul adalah **Landing Page** (beranda)
   - Klik tombol "Login" atau akses langsung: `http://localhost/KLASIFIKASI_GIZI_ANAK/login.php`

## 👤 Login Default

### Cara Login:
1. Akses: `http://localhost/KLASIFIKASI_GIZI_ANAK/login.php`
2. Atau klik tombol "Login" di landing page

### Kredensial Default:

**Admin (Full Access):**
- **Username**: `admin`
- **Password**: `admin123`

**Petugas Kesehatan:**
- **Username**: `petugas1` atau `petugas2`
- **Password**: `admin123`

*Catatan: Password default menggunakan hash bcrypt. Data user disimpan di file `config/users.php`, bukan di database. Untuk keamanan, ubah password setelah instalasi pertama dengan mengedit file `config/users.php`.*

**📖 Lihat file `CARA_LOGIN.md` untuk panduan lengkap cara login dan troubleshooting.**

## 📁 Struktur Folder

```
KLASIFIKASI_GIZI_ANAK/
│
├── algorithms/          # Algoritma K-NN
│   └── knn.php         # Implementasi K-NN
│
├── assets/             # File statis
│   ├── css/
│   │   └── style.css   # Custom CSS
│   └── js/
│       └── main.js     # Custom JavaScript
│
├── config/             # Konfigurasi
│   ├── database.php    # Koneksi database
│   └── session.php     # Manajemen session
│
├── database/           # File database
│   └── schema.sql      # SQL schema & sample data
│
├── includes/           # File include
│   ├── header.php      # Header template
│   └── footer.php      # Footer template
│
├── pages/              # Halaman aplikasi
│   ├── dashboard.php
│   ├── data_bayi.php
│   ├── tambah_bayi.php
│   ├── edit_bayi.php
│   ├── klasifikasi.php
│   ├── laporan.php
│   ├── dataset.php
│   ├── tambah_dataset.php
│   ├── edit_dataset.php
│   └── confusion_matrix.php
│
├── index.php           # Landing page (halaman utama)
├── login.php           # Halaman login
├── logout.php          # Logout handler
└── README.md           # Dokumentasi
```

## 🗄️ Struktur Database

### Tabel Utama

1. **tbl_data_bayi** - Data antropometri bayi
2. **tbl_dataset_latih** - Dataset training untuk K-NN
3. **tbl_klasifikasi** - Hasil klasifikasi
4. **tbl_confusion_matrix** - Hasil evaluasi model

### Catatan Penting

- **Data User**: Data pengguna (admin/petugas) disimpan di file `config/users.php`, **BUKAN** di database. Ini memudahkan manajemen user tanpa perlu akses database.
- Untuk menambah/edit user, edit langsung file `config/users.php`
- Untuk generate password hash baru, gunakan helper: `helpers/password_generator.php`

## 🔬 Algoritma K-NN

### Langkah-langkah Klasifikasi:

1. **Input Data**: Berat badan, tinggi badan, usia, jenis kelamin
2. **Normalisasi**: Min-Max Scaling untuk setiap fitur
3. **Hitung Jarak**: Euclidean distance ke semua data latih
4. **Pilih K-Neighbors**: Ambil k tetangga terdekat (default: k=5)
5. **Voting**: Tentukan status gizi berdasarkan mayoritas vote
6. **Output**: Status gizi + confidence + rekomendasi

### Formula Euclidean Distance:

```
d = √[(x₁-x₂)² + (y₁-y₂)² + (z₁-z₂)²]
```

Dimana:
- x = Berat Badan (normalized)
- y = Tinggi Badan (normalized)
- z = Usia (normalized)

## 📊 Cara Penggunaan

### 1. Login
- Akses `http://localhost/KLASIFIKASI_GIZI_ANAK/`
- Masukkan username dan password

### 2. Input Data Bayi
- Menu: **Data Bayi** → **Tambah Data Bayi**
- Isi form: Nama, Jenis Kelamin, Usia, Berat Badan, Tinggi Badan
- Klik **Simpan**

### 3. Klasifikasi Status Gizi
- Menu: **Klasifikasi**
- Pilih data bayi dari dropdown
- Set nilai K (default: 5)
- Klik **Proses Klasifikasi**
- Lihat hasil klasifikasi dan rekomendasi

### 4. Lihat Laporan
- Menu: **Laporan**
- Lihat grafik distribusi status gizi
- Lihat trend klasifikasi
- Export/Print laporan jika diperlukan

### 5. Kelola Dataset (Admin Only)
- Menu: **Dataset Latih**
- Tambah/Edit/Hapus data training
- Pastikan dataset seimbang untuk setiap kelas

### 7. Kelola User (File-based)
- Edit file `config/users.php` untuk menambah/edit user
- Format user:
  ```php
  [
      'id_user' => 1,
      'username' => 'username',
      'password' => '$2y$10$...', // Hash password
      'nama_lengkap' => 'Nama Lengkap',
      'role' => 'admin' // atau 'petugas'
  ]
  ```
- Generate password hash: akses `helpers/password_generator.php`

### 6. Evaluasi Model (Admin Only)
- Menu: **Evaluasi Model**
- Set nilai K
- Klik **Jalankan Evaluasi**
- Lihat confusion matrix dan metrik evaluasi

## 🔒 Keamanan

- Password di-hash menggunakan `password_hash()` PHP
- Session management untuk autentikasi
- SQL injection prevention dengan prepared statements
- XSS prevention dengan `htmlspecialchars()`
- Role-based access control

## 📝 Catatan Penting

1. **Dataset Latih**: Pastikan dataset latih cukup dan seimbang untuk setiap kelas status gizi agar akurasi klasifikasi optimal.

2. **Nilai K**: 
   - K terlalu kecil (k=1,2) → sensitif terhadap noise
   - K terlalu besar → bias terhadap kelas mayoritas
   - Rekomendasi: k=5 (default)

3. **Normalisasi**: Data dinormalisasi menggunakan Min-Max Scaling untuk menghindari bias dari perbedaan skala fitur.

4. **Jenis Kelamin**: Klasifikasi dilakukan terpisah untuk Laki-laki dan Perempuan karena perbedaan standar pertumbuhan.

## 🐛 Troubleshooting

### Error: "Koneksi gagal"
- Pastikan MySQL sudah running di XAMPP
- Cek konfigurasi database di `config/database.php`

### Error: "Dataset latih kosong"
- Tambah data dataset latih melalui menu **Dataset Latih** (Admin)
- Pastikan ada data untuk jenis kelamin yang dipilih

### Halaman tidak muncul
- Pastikan Apache sudah running
- Cek path URL: `http://localhost/KLASIFIKASI_GIZI_ANAK/`
- Pastikan file `.htaccess` tidak memblokir akses

## 📄 Lisensi

Proyek ini dibuat untuk keperluan akademik (Skripsi). Silakan modifikasi sesuai kebutuhan.

## 👨‍💻 Developer

Dibuat dengan ❤️ untuk Sistem Pendukung Keputusan Klasifikasi Status Gizi Bayi

---

**Versi**: 1.0.0  
**Update Terakhir**: 2024

