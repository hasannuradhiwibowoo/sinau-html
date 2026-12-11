-- Database toko untuk project bu Dinda
-- Struktur ini dibuat sama dengan database yang sudah dipakai di XAMPP.
-- Kalau database belum ada, import lewat phpMyAdmin: Import > pilih file ini.

CREATE DATABASE IF NOT EXISTS toko;
USE toko;

CREATE TABLE barang (
    id_barang int(11) NOT NULL AUTO_INCREMENT,
    nama_barang varchar(40),
    harga decimal(15,2),
    stok int(11),
    PRIMARY KEY (id_barang)
);

CREATE TABLE pegawai (
    nip int(11),
    nama varchar(20),
    alamat varchar(30),
    username varchar(10),
    password varchar(10)
);

CREATE TABLE transaksi (
    id_transaksi int(11) NOT NULL AUTO_INCREMENT,
    id_barang int(11),
    harga decimal(15,2),
    qty int(11),
    harga_total decimal(15,2),
    nip int(11),
    PRIMARY KEY (id_transaksi)
);

-- Data contoh (id_barang dan id_transaksi diisi otomatis oleh database)
INSERT INTO barang (nama_barang, harga, stok) VALUES ('Buku Tulis', 5000, 20);
INSERT INTO barang (nama_barang, harga, stok) VALUES ('Pulpen', 2000, 50);

INSERT INTO pegawai VALUES (6767, 'Aryok', 'Bandung', 'aryk', '2020');

INSERT INTO transaksi (id_barang, harga, qty, harga_total, nip) VALUES (1, 5000, 2, 10000, 6767);
