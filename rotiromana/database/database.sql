CREATE DATABASE rotiromana;

USE rotiromana;

CREATE TABLE orders (

id INT AUTO_INCREMENT PRIMARY KEY,

nama_produk VARCHAR(255),

harga VARCHAR(255),

tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);