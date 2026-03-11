  -- Update products with actual image files from Admin/product folder
USE `sai dugra`;

-- Update existing products with real images
UPDATE `addproduct` SET `image` = 'kei_air_compressor_ke_8c7.jpg' WHERE `id` = 1;
UPDATE `addproduct` SET `image` = 'Great Whiteconduits-pipe.png' WHERE `id` = 2;
UPDATE `addproduct` SET `image` = 'greatwhiteswitch.jpg' WHERE `id` = 3;
UPDATE `addproduct` SET `image` = 'havells1100x1100.jpg' WHERE `id` = 4;
UPDATE `addproduct` SET `image` = 'havelsCOB-Deep-Down-Light.jpg' WHERE `id` = 5;
UPDATE `addproduct` SET `image` = 'havelshavells-standard-wire.jpg' WHERE `id` = 6;
UPDATE `addproduct` SET `image` = 'Cromptonairus-fan.png' WHERE `id` = 7;
UPDATE `addproduct` SET `image` = 'Bajaj Ceiling Fandownload (7).jpg' WHERE `id` = 8;

-- Add more products with images to match screenshot variety
INSERT INTO `addproduct` (`brand`, `name`, `price`, `image`, `description`, `best`) VALUES
('Great White', 'MCB Banner', 650.00, 'cablemcb-banner.png', 'Miniature Circuit Breaker', ''),
('havells', 'Wooden Fan', 3200.00, 'havells600x400_0029_Energy-Star-Rosewood.png', 'Premium wooden ceiling fan', 'Best'),
('Polycab', 'Modular Switch', 280.00, 'Polycabhome-cat-switch.png', 'High quality modular switch', ''),
('KEI', 'Aluminium Cable', 1850.00, 'kei-three-core-aluminium-conductorc6.jpg', 'Three core aluminium cable', ''),
('V GUARD', 'Power Cable', 950.00, 'V GUARDvguard-cable-1-bg.jpg', 'Premium power cable', ''),
('Polycab', 'Electrical Wire', 750.00, 'PolycabpoLycab wires.jpg', 'Copper electrical wire', 'Best'),
('Great White', 'Home Automation', 1450.00, 'greatwhitehome-cat-ha.png', 'Smart home automation module', ''),
('Eveready', 'LED Light', 580.00, 'EvereadyCOB-Deep-Down-Light.jpg', 'Energy efficient LED light', '');

-- Update stock for new products
INSERT INTO `addstock` (`pname`, `date`, `quantity`) VALUES
(9, CURDATE(), 75),
(10, CURDATE(), 45),
(11, CURDATE(), 150),
(12, CURDATE(), 60),
(13, CURDATE(), 80),
(14, CURDATE(), 120),
(15, CURDATE(), 90),
(16, CURDATE(), 110);
