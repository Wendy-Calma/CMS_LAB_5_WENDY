-- =========================================
-- DATABASE: cms
-- =========================================

CREATE DATABASE IF NOT EXISTS `cms`;
USE `cms`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- =========================================
-- TABLE: categories
-- =========================================

CREATE TABLE `categories` (
  `cat_id` int(3) NOT NULL AUTO_INCREMENT,
  `cat_title` varchar(255) NOT NULL,
  PRIMARY KEY (`cat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categories` (`cat_id`, `cat_title`) VALUES
(11, '.NET'),
(12, 'C#'),
(14, 'C++'),
(15, 'C'),
(16, 'SQL'),
(23, 'Javascript');

-- =========================================
-- TABLE: posts
-- =========================================

CREATE TABLE `posts` (
  `post_id` int(3) NOT NULL AUTO_INCREMENT,
  `post_category_id` int(3) NOT NULL,
  `post_title` varchar(255) NOT NULL,
  `post_author` varchar(255) NOT NULL,
  `post_date` date NOT NULL,
  `post_image` text NOT NULL,
  `post_content` text NOT NULL,
  `post_tags` varchar(255) NOT NULL,
  `post_comment_count` int(11) NOT NULL DEFAULT 0,
  `post_status` varchar(255) NOT NULL DEFAULT 'draft',
  PRIMARY KEY (`post_id`),
  CONSTRAINT `fk_posts_category`
    FOREIGN KEY (`post_category_id`)
    REFERENCES `categories`(`cat_id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `posts` VALUES
(4, 11, 'Mastering Shopify Theme Development', 'Oussama Bensaid', '2017-03-23', 'sunrise-arch-900x300.jpg',
'<p>In this Section, I have tried to show some of Shopify basic things like Creating a Shopify Account, Account overview, and Product upload.</p>',
'Shopify, Javascript, OOP', 3, 'Published'),

(5, 11, 'Shopify Developer Course', 'Oussama Bensaid', '2016-03-23', 'sunrise-arch-900x300.jpg',
'<p>Say goodbye to camera limitations and bad lighting using AI enhanced video technology.</p>',
'Python', 0, 'Published'),

(6, 12, 'Perfectly Clear Video', 'Oussama Bensaid', '2017-03-23', 'winter-mountains-900x300-q60.jpg',
'<p>AI enhanced video technology improves quality frame by frame.</p>',
'Video, C#', 0, 'Published');

-- =========================================
-- TABLE: comments
-- =========================================

CREATE TABLE `comments` (
  `comment_id` int(3) NOT NULL AUTO_INCREMENT,
  `comment_post_id` int(3) NOT NULL,
  `comment_author` varchar(255) NOT NULL,
  `comment_email` varchar(255) NOT NULL,
  `comment_content` text NOT NULL,
  `comment_status` varchar(255) NOT NULL,
  `comment_date` date NOT NULL,
  PRIMARY KEY (`comment_id`),
  CONSTRAINT `fk_comments_post`
    FOREIGN KEY (`comment_post_id`)
    REFERENCES `posts`(`post_id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `comments` VALUES
(10, 4, 'Laila', 'laila@gmail.com', 'Thank you', 'Approved', '2023-03-13'),
(11, 4, 'Suleyman', 'suleyman@gmail.com', 'Thanks', 'Approved', '2023-03-13');

-- =========================================
-- TABLE: users
-- =========================================

CREATE TABLE `users` (
  `user_id` int(3) NOT NULL AUTO_INCREMENT,
  `user_name` varchar(255) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_firstname` varchar(255) NOT NULL,
  `user_lastname` varchar(255) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `user_image` text NOT NULL,
  `user_role` varchar(255) NOT NULL,
  `randSalt` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users`
(`user_id`, `user_name`, `user_password`, `user_firstname`, `user_lastname`, `user_email`, `user_image`, `user_role`)
VALUES
(1, 'root', 'toor', 'Oussama', 'Bensaid', 'root@localhost.local', '', 'Admin'),
(3, 'walidb', '123456', 'Walid', 'Bensaid', 'walid.bensaid@gmail.com', '', 'Admin');

-- =========================================
-- TABLE: products
-- =========================================

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL,
  `status` varchar(50) DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products`
(`name`, `description`, `price`, `stock_quantity`, `status`) VALUES
('Arduino Uno R3', 'Microcontroller board based on the ATmega328P.', 1250.00, 50, 'available'),
('ESP32 Development Board', 'Dual-core MCU with integrated Wi-Fi and Bluetooth.', 450.00, 100, 'available'),
('Logitech G-Pro Mouse', 'High-performance wireless gaming mouse.', 5400.00, 15, 'available'),
('Mechanical Keyboard', 'RGB Backlit mechanical keyboard with blue switches.', 2800.00, 20, 'available');

-- =========================================
-- TABLE: orders
-- =========================================

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(3) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'pending',
  PRIMARY KEY (`order_id`),
  CONSTRAINT `fk_orders_user`
    FOREIGN KEY (`user_id`)
    REFERENCES `users`(`user_id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- TABLE: order_items
-- =========================================

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`order_item_id`),
  CONSTRAINT `fk_orderitems_order`
    FOREIGN KEY (`order_id`)
    REFERENCES `orders`(`order_id`)
    ON DELETE CASCADE,
  CONSTRAINT `fk_orderitems_product`
    FOREIGN KEY (`product_id`)
    REFERENCES `products`(`product_id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
