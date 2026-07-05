CREATE DATABASE romana;


USE romana;



CREATE TABLE admin(

id_admin INT AUTO_INCREMENT PRIMARY KEY,

nama VARCHAR(100),

email VARCHAR(100),

username VARCHAR(50) UNIQUE,

password VARCHAR(255),

role ENUM(
'Admin Utama',
'Admin Second'
)

);


INSERT INTO admin
(
nama,
email,
username,
password,
role
)

VALUES

(
'Admin Utama',
'admin@romana.com',
'admin_utama',
'Romana',
'Admin Utama'
),

(
'Admin Second',
'second@romana.com',
'admin_second',
'Romatop',
'Admin Second'
);



CREATE TABLE paket(

id_paket INT AUTO_INCREMENT PRIMARY KEY,

nama_paket VARCHAR(100),

isi_roti INT,

harga INT,

status ENUM(
'Aktif',
'Nonaktif'
)

);


INSERT INTO paket
(
nama_paket,
isi_roti,
harga,
status
)

VALUES


(
'Kotak Kecil',
5,
20000,
'Aktif'
),

(
'Kotak Besar',
10,
35000,
'Aktif'
);




CREATE TABLE varian(

id_varian INT AUTO_INCREMENT PRIMARY KEY,

nama_varian VARCHAR(100),

deskripsi TEXT,

gambar VARCHAR(255),

stok INT,

terjual INT DEFAULT 0,

status ENUM(
'Aktif',
'Habis'
)

);

INSERT INTO varian
(
nama_varian,
stok,
status
)

VALUES

('Seres',100,'Aktif'),
('Greentea',100,'Aktif'),
('Keju',100,'Aktif'),
('Seres Keju',100,'Aktif'),
('Abon Sapi',100,'Aktif'),
('Cappucino',100,'Aktif'),
('Tiramisu',100,'Aktif'),
('Krim Strawberry',100,'Aktif'),
('Coklat Crunchy',100,'Aktif'),
('Milo',100,'Aktif'),
('Strawberry',100,'Aktif'),
('Oreo',100,'Aktif'),
('Blueberry',100,'Aktif'),
('Red Velvet',100,'Aktif'),
('Taro',100,'Aktif'),
('Selai Nenas',100,'Aktif');



CREATE TABLE promo(

id_promo INT AUTO_INCREMENT PRIMARY KEY,

kode_promo VARCHAR(50),

diskon INT,

aktif ENUM(
'Ya',
'Tidak'
)

);

INSERT INTO promo
(
kode_promo,
diskon,
aktif
)

VALUES

(
'ROMANA10',
10,
'Ya'
);


CREATE TABLE pelanggan(

id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,

nama VARCHAR(100),

telepon VARCHAR(20),

alamat TEXT,

tanggal_daftar TIMESTAMP
DEFAULT CURRENT_TIMESTAMP

);



CREATE TABLE pesanan(

id_pesanan INT AUTO_INCREMENT PRIMARY KEY,

nama_pelanggan VARCHAR(100),

no_hp VARCHAR(20),

alamat TEXT,

total INT,

diskon INT DEFAULT 0,

total_bayar INT,

metode_pembayaran ENUM(
'COD',
'QRIS'
),

status ENUM(
'Pending',
'Diproses',
'Selesai',
'Dibatalkan'
),

tanggal TIMESTAMP
DEFAULT CURRENT_TIMESTAMP

);


CREATE TABLE detail_pesanan(

id_detail INT AUTO_INCREMENT PRIMARY KEY,

id_pesanan INT,

id_varian INT,

nama_varian VARCHAR(100),

jumlah INT,

FOREIGN KEY(id_pesanan)
REFERENCES pesanan(id_pesanan),

FOREIGN KEY(id_varian)
REFERENCES varian(id_varian)

);




INSERT INTO pesanan
(
nama_pelanggan,
no_hp,
alamat,
total,
diskon,
total_bayar,
metode_pembayaran,
status
)

VALUES

(
'Budi',
'082174851520',
'Tebing Tinggi',
125000,
0,
125000,
'COD',
'Selesai'
),

(
'Siti',
'082174851520',
'Tebing Tinggi',
95000,
0,
95000,
'QRIS',
'Diproses'
);
