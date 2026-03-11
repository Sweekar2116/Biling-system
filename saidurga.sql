-- Minimal database dump for Sai Durga app
-- Creates a database `saidurga` and a few tables referenced by the frontend

CREATE DATABASE IF NOT EXISTS `saidurga` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `saidurga`;

-- brands table used in the product dropdown
CREATE TABLE IF NOT EXISTS `addbrand` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `brand` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `addbrand` (`brand`) VALUES
('BrandA'), ('BrandB'), ('BrandC');

-- products table used on homepage
CREATE TABLE IF NOT EXISTS `addproduct` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `brand` VARCHAR(255) DEFAULT NULL,
  `name` VARCHAR(255) DEFAULT NULL,
  `price` DECIMAL(10,2) DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `description` TEXT,
  `best` VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `addproduct` (`brand`,`name`,`price`,`image`,`description`,`best`) VALUES
('BrandA','Cable Meter 1',250.00,'sample1.jpg','Good quality cable meter','Best'),
('BrandB','Cable Meter 2',180.00,'sample2.jpg','Affordable and reliable',''),
('BrandC','Cable Meter 3',320.00,'sample3.jpg','Premium model','Best');

-- feedback table used in testimonial carousel
CREATE TABLE IF NOT EXISTS `feedback` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `msg` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `feedback` (`username`,`email`,`msg`) VALUES
('Alice','alice@example.com','Great quality and service!'),
('Bob','bob@example.com','Fast delivery and helpful staff.');

-- Add other minimal tables as placeholders if other pages expect them
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100),
  `password` VARCHAR(255),
  `email` VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`username`,`password`,`email`) VALUES
('testuser', 'testpass', 'test@example.com');

-- End of minimal dump
