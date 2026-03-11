-- Full database schema for Sai Durga application (inferred from codebase)
-- Run this file in phpMyAdmin or via mysql CLI to recreate the DB used by the project.

DROP DATABASE IF EXISTS `saidurga`;
CREATE DATABASE `saidurga` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `saidurga`;

-- brands
CREATE TABLE IF NOT EXISTS `addbrand` (
	`id` INT AUTO_INCREMENT PRIMARY KEY,
	`brand` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `addbrand` (`brand`) VALUES ('BrandA'),('BrandB'),('BrandC');

-- products
CREATE TABLE IF NOT EXISTS `addproduct` (
	`id` INT AUTO_INCREMENT PRIMARY KEY,
	`brand` VARCHAR(255) DEFAULT NULL,
	`name` VARCHAR(255) DEFAULT NULL,
	`price` DECIMAL(10,2) DEFAULT 0.00,
	`image` VARCHAR(255) DEFAULT NULL,
	`description` TEXT,
	`best` VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `addproduct` (`brand`,`name`,`price`,`image`,`description`,`best`) VALUES
('BrandA','Cable Meter 1',250.00,'sample1.jpg','Good quality cable meter','Best'),
('BrandB','Cable Meter 2',180.00,'sample2.jpg','Affordable and reliable',''),
('BrandC','Cable Meter 3',320.00,'sample3.jpg','Premium model','Best');

-- feedback (testimonials/contact messages)
CREATE TABLE IF NOT EXISTS `feedback` (
	`id` INT AUTO_INCREMENT PRIMARY KEY,
	`username` VARCHAR(255) DEFAULT NULL,
	`email` VARCHAR(255) DEFAULT NULL,
	`msg` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `feedback` (`username`,`email`,`msg`) VALUES
('Alice','alice@example.com','Great quality and service!'),
('Bob','bob@example.com','Fast delivery and friendly staff.');

-- registered users (front-end customers)
CREATE TABLE IF NOT EXISTS `register` (
	`id` INT AUTO_INCREMENT PRIMARY KEY,
	`username` VARCHAR(255) DEFAULT NULL,
	`email` VARCHAR(255) DEFAULT NULL,
	`password` VARCHAR(255) DEFAULT NULL,
	`address` TEXT,
	`phone` VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `register` (`username`,`email`,`password`,`address`,`phone`) VALUES
('testuser','test@example.com','testpass','Sample address','9999999999');

-- admin users for backend
CREATE TABLE IF NOT EXISTS `admin` (
	`id` INT AUTO_INCREMENT PRIMARY KEY,
	`name` VARCHAR(255) DEFAULT NULL,
	`email` VARCHAR(255) DEFAULT NULL,
	`password` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `admin` (`name`,`email`,`password`) VALUES
('Administrator','admin@example.com','adminpass');

-- employees (backend users)
CREATE TABLE IF NOT EXISTS `addemployee` (
	`id` INT AUTO_INCREMENT PRIMARY KEY,
	`employeename` VARCHAR(255) DEFAULT NULL,
	`email` VARCHAR(255) DEFAULT NULL,
	`password` VARCHAR(255) DEFAULT NULL,
	`contact` VARCHAR(50) DEFAULT NULL,
	`address` TEXT,
	`proof` VARCHAR(255) DEFAULT NULL,
	`proofno` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `addemployee` (`employeename`,`email`,`password`,`contact`,`address`) VALUES
('Emp One','emp1@example.com','emppass','8888888888','Office address');

-- employees salary
CREATE TABLE IF NOT EXISTS `addsalary` (
	`id` INT AUTO_INCREMENT PRIMARY KEY,
	`employee` VARCHAR(255) DEFAULT NULL,
	`date` DATE DEFAULT NULL,
	`amount` DECIMAL(10,2) DEFAULT 0.00,
	`status` VARCHAR(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `addsalary` (`employee`,`date`,`amount`,`status`) VALUES
('Emp One',CURDATE(),1000.00,'Received');

-- suppliers management
CREATE TABLE IF NOT EXISTS `managesuppliers` (
	`id` INT AUTO_INCREMENT PRIMARY KEY,
	`name` VARCHAR(255) DEFAULT NULL,
	`email` VARCHAR(255) DEFAULT NULL,
	`contact` VARCHAR(50) DEFAULT NULL,
	`password` VARCHAR(255) DEFAULT NULL,
	`address` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `managesuppliers` (`name`,`email`,`contact`,`password`) VALUES
('Supplier A','supplier@example.com','7777777777','supplypass');

-- supplier requests
CREATE TABLE IF NOT EXISTS `request` (
	`id` INT AUTO_INCREMENT PRIMARY KEY,
	`pbrand` VARCHAR(255) DEFAULT NULL,
	`itemname` VARCHAR(255) DEFAULT NULL,
	`stock` INT DEFAULT 0,
	`date` DATE DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- stock tracking (inventory)
CREATE TABLE IF NOT EXISTS `addstock` (
	`id` INT AUTO_INCREMENT PRIMARY KEY,
	`pname` INT NOT NULL COMMENT 'references addproduct.id',
	`date` DATE DEFAULT NULL,
	`quantity` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `addstock` (`pname`,`date`,`quantity`) VALUES
(1,CURDATE(),50),(2,CURDATE(),30),(3,CURDATE(),20);

-- shopping cart
CREATE TABLE IF NOT EXISTS `cart` (
	`cid` INT AUTO_INCREMENT PRIMARY KEY,
	`id` INT NOT NULL COMMENT 'product id',
	`qty` INT DEFAULT 1,
	`userid` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- addresses used in checkout
CREATE TABLE IF NOT EXISTS `address` (
	`id` INT AUTO_INCREMENT PRIMARY KEY,
	`name` VARCHAR(255) DEFAULT NULL,
	`email` VARCHAR(255) DEFAULT NULL,
	`phone` VARCHAR(50) DEFAULT NULL,
	`pincode` VARCHAR(20) DEFAULT NULL,
	`address` TEXT,
	`userid` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- orders placed from frontend
CREATE TABLE IF NOT EXISTS `ordertb` (
	`orderid` INT AUTO_INCREMENT PRIMARY KEY,
	`orderno` VARCHAR(100) DEFAULT NULL,
	`id` INT NOT NULL COMMENT 'product id',
	`qty` INT DEFAULT 1,
	`userid` VARCHAR(255) DEFAULT NULL,
	`paymentmethod` VARCHAR(50) DEFAULT NULL,
	`status` VARCHAR(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- external bills / cashier entries
CREATE TABLE IF NOT EXISTS `external_bill` (
	`id` INT AUTO_INCREMENT PRIMARY KEY,
	`bno` VARCHAR(100) DEFAULT NULL,
	`username` VARCHAR(255) DEFAULT NULL,
	`phone` VARCHAR(50) DEFAULT NULL,
	`date` DATETIME DEFAULT CURRENT_TIMESTAMP,
	`product` VARCHAR(255) DEFAULT NULL,
	`qty` INT DEFAULT 1,
	`price` DECIMAL(10,2) DEFAULT 0.00,
	`total` DECIMAL(10,2) DEFAULT 0.00,
	`status` VARCHAR(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- order/invoice example data
INSERT INTO `external_bill` (`bno`,`username`,`phone`,`product`,`qty`,`price`,`total`,`status`) VALUES
('B1001','Walk-in Customer','0000000000','Cable Meter 1',1,250.00,250.00,'Completed');

-- generic lookup / other small tables used in parts of the site
-- (create placeholders if code references them)

-- ensure foreign-key like relations will work if you add constraints later

-- End of schema

<?php
$host = "localhost";
$user = "root";
$password = "";      // or your MySQL password
$dbname = "saidurga";

<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/saidurga"
    ServerName saidurga.local
</VirtualHost>

