# Lapor Sarana Sekolah (latihan UKK RPL Paket 3)

## Cara menjalankan (XAMPP)
1. Salin folder `pengaduan-sarana` ke `C:\xampp\htdocs` (Linux: `/opt/lampp/htdocs`).
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, pilih Import, lalu impor `database.sql`.
4. Buka http://localhost/pengaduan-sarana/login.php

Jika MySQL memakai password, ubah di `config.php`.

## Akun contoh
| Peran | Login | Password |
|---|---|---|
| Admin | admin | admin123 |
| Siswa | 1001 atau 1002 | siswa123 |

## Fungsi tiap file
| File | Fungsi |
|---|---|
| config.php | Koneksi, sesi, fungsi bantu |
| login.php, logout.php | Masuk dan keluar |
| index.php | Form pengaduan, status, umpan balik, histori siswa |
| admin.php | Daftar, filter (tanggal, bulan, siswa, kategori, status), tanggapan |
| kategori.php | Tambah dan hapus kategori |

## Relasi tabel
siswa 1..n input_aspirasi, kategori 1..n input_aspirasi, input_aspirasi 1..1 aspirasi
# Aplikasi-Pengaduan-Sarana-UKK-RPL-3
