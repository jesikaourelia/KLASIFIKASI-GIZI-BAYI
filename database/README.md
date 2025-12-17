# Database MySQL - Sistem Klasifikasi Gizi Bayi

## 📋 File Database

1. **db_gizi_bayi.sql** - File SQL lengkap dengan semua tabel, view, stored procedure, dan data sample
2. **schema.sql** - File SQL sederhana (versi lama, gunakan db_gizi_bayi.sql)
3. **install.php** - Script instalasi database melalui browser

## 🚀 Cara Instalasi Database

### Metode 1: Menggunakan Script Instalasi (Recommended)

1. Pastikan XAMPP MySQL sudah running
2. Akses melalui browser:
   ```
   http://localhost/KLASIFIKASI_GIZI_ANAK/database/install.php
   ```
3. Ikuti langkah-langkah yang ditampilkan
4. Klik "Mulai Instalasi"
5. Tunggu hingga proses selesai

### Metode 2: Menggunakan phpMyAdmin

1. Buka phpMyAdmin: `http://localhost/phpmyadmin`
2. Klik tab **Import**
3. Pilih file: `database/db_gizi_bayi.sql`
4. Klik **Go** atau **Import**
5. Tunggu hingga proses selesai

### Metode 3: Menggunakan Command Line

```bash
# Masuk ke direktori database
cd C:\xampp\htdocs\KLASIFIKASI_GIZI_ANAK\database

# Import database
mysql -u root -p < db_gizi_bayi.sql
```

## 📊 Struktur Database

### Tabel Utama

1. **tbl_data_bayi** - Data antropometri bayi
   - id_bayi (PK)
   - nama_bayi
   - jenis_kelamin
   - usia_bulan
   - berat_badan
   - tinggi_badan
   - tanggal_input
   - id_user_input

2. **tbl_dataset_latih** - Dataset training untuk K-NN
   - id_dataset (PK)
   - bb (Berat Badan)
   - tb (Tinggi Badan)
   - usia
   - jenis_kelamin
   - status_gizi

3. **tbl_klasifikasi** - Hasil klasifikasi
   - id_klasifikasi (PK)
   - id_bayi (FK)
   - status_gizi
   - k_value
   - confidence
   - tanggal_klasifikasi

4. **tbl_confusion_matrix** - Evaluasi model
   - id_confusion (PK)
   - tp, tn, fp, fn
   - akurasi, precision, recall, f1_score
   - k_value
   - total_samples

### View

1. **vw_statistik_klasifikasi** - Statistik klasifikasi per status gizi
2. **vw_data_bayi_lengkap** - Data bayi dengan informasi lengkap

### Stored Procedure

1. **sp_get_dataset_by_gender** - Ambil dataset berdasarkan jenis kelamin
2. **sp_get_statistik_dashboard** - Statistik untuk dashboard

### Trigger

1. **trg_update_timestamp_klasifikasi** - Auto update timestamp

## 🔧 Konfigurasi Database

Edit file `config/database.php` untuk mengubah konfigurasi:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_gizi_bayi');
define('DB_PORT', 3306);
```

## 📝 Query Penting

### Cek Koneksi Database
```php
require_once 'config/database.php';
$conn = getConnection();
if ($conn) {
    echo "Koneksi berhasil!";
    closeConnection($conn);
}
```

### Ambil Data Bayi
```sql
SELECT * FROM tbl_data_bayi ORDER BY tanggal_input DESC;
```

### Ambil Dataset Latih
```sql
SELECT * FROM tbl_dataset_latih WHERE jenis_kelamin = 'L';
```

### Statistik Klasifikasi
```sql
SELECT * FROM vw_statistik_klasifikasi;
```

### Hasil Klasifikasi Terbaru
```sql
SELECT k.*, b.nama_bayi 
FROM tbl_klasifikasi k
JOIN tbl_data_bayi b ON k.id_bayi = b.id_bayi
ORDER BY k.tanggal_klasifikasi DESC
LIMIT 10;
```

## 🐛 Troubleshooting

### Error: "Koneksi gagal"
- Pastikan MySQL sudah running di XAMPP
- Cek konfigurasi di `config/database.php`
- Pastikan database `db_gizi_bayi` sudah dibuat

### Error: "Table doesn't exist"
- Import file `db_gizi_bayi.sql` ke phpMyAdmin
- Atau jalankan script instalasi: `database/install.php`

### Error: "Access denied"
- Cek username dan password MySQL
- Pastikan user memiliki privilege untuk create database

## 📊 Data Sample

Database sudah dilengkapi dengan:
- **100+ data sample** untuk dataset latih
- **4 data sample** untuk data bayi
- Data terdistribusi untuk semua kategori status gizi
- Data untuk Laki-laki dan Perempuan

## 🔒 Keamanan

- Semua query menggunakan **prepared statements** untuk mencegah SQL injection
- Password user disimpan di file `config/users.php` (bukan di database)
- Koneksi menggunakan **MySQLi** dengan charset UTF-8

## 📚 Dokumentasi Lebih Lanjut

Lihat file `README.md` di root folder untuk dokumentasi lengkap sistem.

