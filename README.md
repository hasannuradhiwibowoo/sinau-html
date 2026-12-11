# Aplikasi Toko Sederhana

Project Pemrograman Web: aplikasi kasir/toko sederhana pakai PHP dan MySQL.
Bisa mengelola data barang, pegawai, dan transaksi, lengkap dengan halaman login.

## Login Default

```
Username : bowak
Password : 1945
```

## Bisa Ngapain Aja

| Menu | Fungsi |
|------|--------|
| Dashboard | Lihat jumlah barang, pegawai, dan transaksi |
| Barang | Tambah, edit, hapus barang (nama, harga, stok) |
| Pegawai | Tambah, edit, hapus pegawai (NIP, nama, alamat, akun login) |
| Transaksi | Catat penjualan, edit, hapus |

Catatan transaksi: harga dan harga total dihitung otomatis dari data barang, jadi cukup isi ID barang dan qty.

Kalau username atau password salah, muncul pesan "Username atau password salah".

## Cara Menjalankan

1. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Taruh folder project di `C:\xampp\htdocs\`.
3. Buka `http://localhost/phpmyadmin`, buat database `toko` (atau import `database/toko.sql` kalau belum ada).
4. Buka `http://localhost/project-bu-Dinda/html/login.html`.
5. Login pakai akun default di atas.

## Isi Folder

```
project-bu-Dinda/
├── css/          tampilan (tema merah kuning oranye)
├── html/         halaman login
├── php/          halaman dan proses CRUD
├── database/
│   └── toko.sql  struktur + data database
└── README.md     petunjuk ini
```

## Database

Database bernama `toko` dengan 3 tabel:

- `barang` (id_barang, nama_barang, harga, stok)
- `pegawai` (nip, nama, alamat, username, password)
- `transaksi` (id_transaksi, id_barang, harga, qty, harga_total, nip)

Kalau database hilang atau pindah komputer, import `database/toko.sql` lewat phpMyAdmin.