-- Complete database schema for Sai Durga Electricals
USE `sai dugra`;

-- Products brands
CREATE TABLE IF NOT EXISTS `addbrand` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `brand` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `addbrand` (`id`, `brand`) VALUES 
(1, 'KEI'), (2, 'Great White'), (3, 'havells'), (4, 'Crompton'), (5, 'Bajaj');

-- Products
CREATE TABLE IF NOT EXISTS `addproduct` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `brand` VARCHAR(255) DEFAULT NULL,
  `name` VARCHAR(255) DEFAULT NULL,
  `price` DECIMAL(10,2) DEFAULT 0.00,
  `image` VARCHAR(255) DEFAULT NULL,
  `description` TEXT,
  `best` VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample products matching the screenshots
INSERT IGNORE INTO `addproduct` (`id`, `brand`, `name`, `price`, `image`, `description`, `best`) VALUES
(1, 'KEI', 'Air Compressor', 15000.00, 'compressor.jpg', 'High quality air compressor for industrial use', 'Best'),
(2, 'Great White', 'PVC Pipes', 250.00, 'pipes.jpg', 'Durable PVC pipes for electrical work', ''),
(3, 'Great White', 'Modular Switch', 180.00, 'switch.jpg', 'Premium quality modular switches', 'Best'),
(4, 'havells', 'Ceiling Fan', 2400.00, 'fan.jpg', 'Energy efficient ceiling fan', 'Best'),
(5, 'havells', 'Light', 450.00, 'light.jpg', 'LED light fixture', ''),
(6, 'havells', 'Electrical Wire', 850.00, 'wire.jpg', 'Copper electrical wire', ''),
(7, 'Crompton', 'Fan', 2280.00, 'crompton-fan.jpg', 'Premium ceiling fan', ''),
(8, 'Bajaj', 'Ceiling Fan', 2500.00, 'bajaj-fan.jpg', 'High speed ceiling fan', '');

-- Customer feedback/testimonials
CREATE TABLE IF NOT EXISTS `feedback` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `msg` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `feedback` (`username`, `email`, `msg`) VALUES
('Rajesh Kumar', 'rajesh@example.com', 'Excellent service and quality products. Highly recommended!'),
('Priya Sharma', 'priya@example.com', 'Fast delivery and helpful staff. Great experience!');

-- Stock inventory
CREATE TABLE IF NOT EXISTS `addstock` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pname` INT NOT NULL COMMENT 'product id reference',
  `date` DATE DEFAULT NULL,
  `quantity` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `addstock` (`id`, `pname`, `date`, `quantity`) VALUES
(1, 1, CURDATE(), 25), (2, 2, CURDATE(), 150), (3, 3, CURDATE(), 200),
(4, 4, CURDATE(), 88), (5, 5, CURDATE(), 120), (6, 6, CURDATE(), 300),
(7, 7, CURDATE(), 50), (8, 8, CURDATE(), 45);

-- Shopping cart
CREATE TABLE IF NOT EXISTS `cart` (
  `cid` INT AUTO_INCREMENT PRIMARY KEY,
  `id` INT NOT NULL COMMENT 'product id',
  `qty` INT DEFAULT 1,
  `userid` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Customer addresses for checkout
CREATE TABLE IF NOT EXISTS `address` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `pincode` VARCHAR(20) DEFAULT NULL,
  `address` TEXT,
  `userid` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Orders
CREATE TABLE IF NOT EXISTS `ordertb` (
  `orderid` INT AUTO_INCREMENT PRIMARY KEY,
  `orderno` VARCHAR(100) DEFAULT NULL,
  `id` INT NOT NULL COMMENT 'product id',
  `qty` INT DEFAULT 1,
  `userid` VARCHAR(255) DEFAULT NULL,
  `paymentmethod` VARCHAR(50) DEFAULT NULL,
  `status` VARCHAR(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample order
INSERT IGNORE INTO `ordertb` (`orderid`, `orderno`, `id`, `qty`, `userid`, `paymentmethod`, `status`) VALUES
(1, 'ORD1', 4, 1, 'test@example.com', 'cash_on_delivery', 'Pending');

-- Suppliers management
CREATE TABLE IF NOT EXISTS `managesuppliers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `contact` VARCHAR(50) DEFAULT NULL,
  `password` VARCHAR(255) DEFAULT NULL,
  `address` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `managesuppliers` (`name`, `email`, `contact`, `password`) VALUES
('Supplier Company', 'supplier@example.com', '9876543210', 'supplier123');

-- Supplier stock requests
CREATE TABLE IF NOT EXISTS `request` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pbrand` VARCHAR(255) DEFAULT NULL,
  `itemname` VARCHAR(255) DEFAULT NULL,
  `stock` INT DEFAULT 0,
  `date` DATE DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Employee salary records
CREATE TABLE IF NOT EXISTS `addsalary` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `employee` VARCHAR(255) DEFAULT NULL,
  `date` DATE DEFAULT NULL,
  `amount` DECIMAL(10,2) DEFAULT 0.00,
  `status` VARCHAR(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `addsalary` (`employee`, `date`, `amount`, `status`) VALUES
('Employee One', CURDATE(), 15000.00, 'Pending');

-- External bills (walk-in customers)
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

-- Sample address for test user
INSERT IGNORE INTO `address` (`name`, `email`, `phone`, `address`, `pincode`, `userid`) VALUES
('Test User', 'testuser@example.com', '9999999999', 'J M Road, Kasaba Bazar Bunder, Mangalore, Karnataka 575001 India', '575001', 'test@example.com');
