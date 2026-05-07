-- Create database if it doesn't exist (only if you want DB named `tracking`)
CREATE DATABASE IF NOT EXISTS `tracking` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `tracking`;

-- Table: pesanan
CREATE TABLE IF NOT EXISTS `pesanan` (
  `id_pesanan` INT NOT NULL AUTO_INCREMENT,
  `jenis_sablon` VARCHAR(255) DEFAULT NULL,
  `jumlah` INT DEFAULT 0,
  `status_pesanan` VARCHAR(100) DEFAULT 'pending',
  PRIMARY KEY (`id_pesanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: produksi (linked to pesanan)
-- If your application has a `user` table referenced by produksi, create a minimal `user` table
CREATE TABLE IF NOT EXISTS `user` (
  `id_user` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) DEFAULT NULL,
  `password` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `produksi` (
  `id_produksi` INT NOT NULL AUTO_INCREMENT,
  `id_pesanan` INT NOT NULL,
  `id_operator` INT DEFAULT NULL,
  `status_produksi` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`id_produksi`),
  KEY `idx_id_pesanan` (`id_pesanan`),
  KEY `idx_id_operator` (`id_operator`),
  CONSTRAINT `fk_produksi_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_produksi_operator` FOREIGN KEY (`id_operator`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data (creates a record with id_pesanan = 2)
INSERT INTO `pesanan` (`id_pesanan`,`jenis_sablon`,`jumlah`,`status_pesanan`) VALUES
(2,'Plastisol',10,'diproses')
ON DUPLICATE KEY UPDATE `jenis_sablon`=VALUES(`jenis_sablon`);

-- If your `produksi` table has additional foreign keys (e.g. to `user`),
-- the following insert may fail. Disable foreign key checks temporarily
-- for importing sample data, then re-enable them.
SET FOREIGN_KEY_CHECKS=0;
-- Insert a sample user/operator so the produksi FK to `user.id_user` is satisfied
INSERT INTO `user` (`id_user`,`username`,`password`) VALUES (1,'operator','password')
ON DUPLICATE KEY UPDATE `username`=VALUES(`username`);

INSERT INTO `produksi` (`id_pesanan`,`id_operator`,`status_produksi`) VALUES
(2,1,'mulai')
ON DUPLICATE KEY UPDATE `status_produksi`=VALUES(`status_produksi`);
SET FOREIGN_KEY_CHECKS=1;
