-- Use existing sai dugra database
USE `sai dugra`;

-- Create register table for users if not exists
CREATE TABLE IF NOT EXISTS `register` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `password` VARCHAR(255) DEFAULT NULL,
  `address` TEXT,
  `phone` VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Clear and insert fresh user data
TRUNCATE TABLE `register`;
INSERT INTO `register` (`username`,`email`,`password`,`address`,`phone`) VALUES
('testuser','test@example.com','testpass','Sample address','9999999999'),
('john','john@example.com','password123','123 Main St','8888888888'),
('sarah','sarah@example.com','password456','456 Oak Ave','7777777777');

-- Create admin table if not exists
CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `password` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Clear and insert fresh admin data
TRUNCATE TABLE `admin`;
INSERT INTO `admin` (`name`,`email`,`password`) VALUES
('Administrator','admin@example.com','admin123'),
('SuperAdmin','superadmin@example.com','superadmin123');

-- Create addemployee table if not exists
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

-- Insert employee data
INSERT INTO `addemployee` (`employeename`,`email`,`password`,`contact`,`address`) VALUES
('Employee One','emp1@example.com','emppass','8888888888','Office address'),
('Employee Two','emp2@example.com','emp2pass','7777777777','Office location 2');

-- End
