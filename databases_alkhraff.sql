use alkhraff;

CREATE TABLE `produk` (
  id INT(11) NOT NULL AUTO_INCREMENT,
  `nama_produk` VARCHAR(255) NOT NULL,
  `deskripsi` TEXT DEFAULT NULL,
  `harga` INT(11) NOT NULL,
  `stok` INT(11) NOT NULL,
  `gambar_url` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

select * from produk;

ALTER TABLE produk ADD COLUMN gambar_url VARCHAR(255) DEFAULT NULL AFTER stok;

ALTER TABLE produk ADD COLUMN category VARCHAR(50) DEFAULT 'tops' AFTER gambar_url;