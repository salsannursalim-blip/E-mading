# Laporan Akses Role - Sistem E-Mading

## Analisis Sistem Role yang Ada

Berdasarkan analisis database dan kode aplikasi, sistem memiliki 3 role utama:

### 1. Role Admin
- **Akses Penuh**: Dapat melihat semua data dan laporan
- **File Laporan**: `reports.php`
- **Fitur Export**: 
  - Export semua user (CSV/PDF)
  - Export semua artikel (CSV/PDF)  
  - Export semua aktivitas (CSV/PDF)
- **Data yang Dapat Diakses**:
  - Statistik seluruh sistem
  - Data semua user
  - Semua artikel dari semua penulis
  - Aktivitas semua user
  - Analytics lengkap

### 2. Role Guru
- **Akses Terbatas**: Hanya data milik sendiri
- **File Laporan**: `reports_guru.php` (BARU DITAMBAHKAN)
- **Fitur Export**:
  - Export artikel sendiri (CSV)
- **Data yang Dapat Diakses**:
  - Statistik artikel sendiri
  - Likes dan komentar pada artikel sendiri
  - Distribusi artikel per kategori (milik sendiri)
  - Artikel populer milik sendiri

### 3. Role Siswa  
- **Akses Terbatas**: Hanya data milik sendiri
- **File Laporan**: `reports_siswa.php` (BARU DITAMBAHKAN)
- **Fitur Export**:
  - Export artikel sendiri (CSV)
- **Data yang Dapat Diakses**:
  - Statistik artikel sendiri
  - Likes dan komentar pada artikel sendiri
  - Komentar yang dibuat sendiri
  - Distribusi artikel per kategori (milik sendiri)
  - Riwayat artikel terbaru milik sendiri

## Perubahan yang Dilakukan

### 1. File Baru yang Ditambahkan:
- `dashboard/reports_guru.php` - Laporan khusus guru
- `dashboard/reports_siswa.php` - Laporan khusus siswa

### 2. File yang Dimodifikasi:
- `dashboard/export_data.php` - Ditambahkan kontrol akses berdasarkan role
- `dashboard/guru.php` - Ditambahkan menu "Laporan Saya"
- `dashboard/siswa.php` - Ditambahkan menu "Laporan Saya"

### 3. Fitur Keamanan:
- Validasi role sebelum akses laporan
- User hanya bisa export data milik sendiri (kecuali admin)
- Redirect otomatis jika akses tidak valid

## Perbedaan Akses Laporan

| Fitur | Admin | Guru | Siswa |
|-------|-------|------|-------|
| Lihat semua user | ✅ | ❌ | ❌ |
| Lihat semua artikel | ✅ | ❌ | ❌ |
| Lihat artikel sendiri | ✅ | ✅ | ✅ |
| Export semua data | ✅ | ❌ | ❌ |
| Export data sendiri | ✅ | ✅ | ✅ |
| Analytics sistem | ✅ | ❌ | ❌ |
| Statistik personal | ✅ | ✅ | ✅ |

## Cara Mengakses Laporan

### Admin:
1. Login sebagai admin
2. Masuk ke Dashboard Admin
3. Klik menu "Laporan"
4. Akses semua fitur laporan dan export

### Guru:
1. Login sebagai guru  
2. Masuk ke Dashboard Guru
3. Klik menu "Laporan Saya"
4. Lihat statistik dan export artikel sendiri

### Siswa:
1. Login sebagai siswa
2. Masuk ke Dashboard Siswa  
3. Klik menu "Laporan Saya"
4. Lihat statistik dan export artikel sendiri

## Kesimpulan

Sekarang semua role (admin, guru, siswa) memiliki akses ke laporan dengan tingkat akses yang sesuai:
- **Admin**: Akses penuh ke semua data
- **Guru & Siswa**: Akses terbatas hanya ke data milik sendiri

Sistem keamanan telah diterapkan untuk memastikan setiap role hanya dapat mengakses data yang sesuai dengan hak aksesnya.