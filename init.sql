-- --------------------------------------------------------
-- База данных: aroma_db
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `aroma_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `aroma_db`;

-- --------------------------------------------------------
-- Таблица: users
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `login` VARCHAR(50) UNIQUE NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','manager','user') DEFAULT 'user',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO `users` (`login`, `password_hash`, `role`) VALUES
('user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Пароль: admin123 (хэш сгенерирован через password_hash)
INSERT INTO `users` (`login`, `password_hash`, `role`) VALUES
('admin@aroma.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('manager@aroma.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager');

-- --------------------------------------------------------
-- Таблица: menu_categories
-- --------------------------------------------------------
CREATE TABLE `menu_categories` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `slug` VARCHAR(30) UNIQUE NOT NULL,
  `name` VARCHAR(50) NOT NULL,
  `sort_order` TINYINT DEFAULT 0
);

INSERT INTO `menu_categories` (`slug`, `name`, `sort_order`) VALUES
('coffee', 'Кофе', 1),
('milk', 'Молочные', 2),
('cold', 'Холодные', 3),
('food', 'Еда', 4);

-- --------------------------------------------------------
-- Таблица: menu_items
-- --------------------------------------------------------
CREATE TABLE `menu_items` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `category_id` INT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `price` DECIMAL(8,2) NOT NULL CHECK (price >= 0),
  `weight` SMALLINT NULL,
  `calories` SMALLINT NULL,
  `allergens` VARCHAR(255) NULL,
  `image_url` VARCHAR(255) NOT NULL,
  `is_active` BOOLEAN DEFAULT TRUE,
  FOREIGN KEY (`category_id`) REFERENCES `menu_categories`(`id`) ON DELETE CASCADE
);

INSERT INTO `menu_items` 
(`category_id`, `name`, `description`, `price`, `weight`, `calories`, `allergens`, `image_url`) VALUES
(1, 'Эспрессо', 'Классический эспрессо из бленда эфиопских и бразильских зёрен. Насыщенный, с нотами тёмного шоколада.', 150, 30, 5, 'Нет', 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?w=600&q=80'),
(1, 'Американо', 'Двойной эспрессо, разбавленный горячей водой. Мягкий, длинный напиток.', 180, 180, 8, 'Нет', 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=600&q=80'),
(1, 'Фильтр-кофе', 'Пуровер — раскрывает тончайшие нюансы зерна.', 200, 250, 4, 'Нет', 'https://images.unsplash.com/photo-1529892485617-25f63cd7b1e9?w=600&q=80'),
(2, 'Латте', 'Двойной эспрессо с паровым молоком и шёлковой микропенкой.', 260, 300, 120, 'Молоко', 'https://images.unsplash.com/photo-1534778101976-62847782c213?w=600&q=80'),
(2, 'Капучино', 'Равные части эспрессо, горячего молока и воздушной пены.', 240, 180, 90, 'Молоко', 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=600&q=80'),
(2, 'Флэт Уайт', 'Двойной ристретто и небольшое количество бархатистого молока.', 270, 160, 100, 'Молоко', 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600&q=80'),
(3, 'Cold Brew', '24 часа холодного заваривания — шёлковый вкус без горечи.', 290, 300, 15, 'Нет', 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=600&q=80'),
(3, 'Раф карамельный', 'Эспрессо, сливки и карамельный сироп, взбитые вместе.', 310, 280, 210, 'Молоко', 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?w=600&q=80'),
(3, 'Матча Латте', 'Японская матча, взбитая с паровым молоком.', 290, 280, 130, 'Молоко', 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=600&q=80'),
(4, 'Круассан с миндалём', 'Слоёный круассан с миндальным кремом и дроблёным миндалём.', 190, 110, 380, 'Глютен, молоко, яйца, орехи', 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=600&q=80'),
(4, 'Чизкейк Нью-Йорк', 'Классический американский чизкейк на тонком основании.', 350, 150, 420, 'Глютен, молоко, яйца', 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=600&q=80'),
(4, 'Брауни с орехами', 'Плотный шоколадный брауни на бельгийском шоколаде 70% с грецкими орехами.', 240, 90, 340, 'Глютен, молоко, яйца, орехи', 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=600&q=80');

-- --------------------------------------------------------
-- Таблица: bookings
-- --------------------------------------------------------
CREATE TABLE `bookings` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `guest_name` VARCHAR(100) NOT NULL,
  `guest_phone` VARCHAR(20) NOT NULL,
  `booking_date` DATE NOT NULL,
  `booking_time` TIME NOT NULL,
  `guests_count` TINYINT CHECK (guests_count BETWEEN 1 AND 20),
  `comment` TEXT,
  `status` ENUM('pending','confirmed','cancelled','completed') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE `bookings` ADD COLUMN `user_id` INT NULL;
ALTER TABLE `bookings` ADD FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL;

-- --------------------------------------------------------
-- Таблица: reviews
-- --------------------------------------------------------
CREATE TABLE `reviews` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `author_name` VARCHAR(100) NOT NULL,
  `rating` TINYINT CHECK (rating BETWEEN 1 AND 5),
  `text` TEXT NOT NULL,
  `is_published` BOOLEAN DEFAULT FALSE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO `reviews` (`author_name`, `rating`, `text`, `is_published`) VALUES
('Анна К.', 5, 'Лучший латте в городе, без преувеличения. Хожу сюда каждое утро уже два года — ни разу не было плохой чашки. Бариста помнят моё имя и заказ.', 1),
('Михаил Р.', 5, 'Атмосфера невероятная — уютно, тихо, можно работать часами. Wi-Fi быстрый, розетки везде. И каждый месяц новые авторские напитки.', 1),
('Дарья М.', 5, 'Cold brew здесь — это что-то особенное. Никогда раньше не любила кофе без молока, но их вариант просто шедевр.', 1),
('Алексей В.', 5, 'Провёл здесь деловой завтрак — всё прошло идеально. Чизкейк вообще лучший, что я пробовал в Москве.', 1);

-- --------------------------------------------------------
-- Таблица: cart
-- --------------------------------------------------------
CREATE TABLE `cart` (
  `session_id` VARCHAR(128) NOT NULL,
  `menu_item_id` INT NOT NULL,
  `quantity` INT NOT NULL CHECK (quantity > 0),
  PRIMARY KEY (`session_id`, `menu_item_id`),
  FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items`(`id`) ON DELETE CASCADE
);

-- --------------------------------------------------------
-- Таблица: orders (заказы)
-- --------------------------------------------------------
CREATE TABLE `orders` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT NULL,
  `total` DECIMAL(10,2) NOT NULL,
  `status` ENUM('new','processing','completed','cancelled') DEFAULT 'new',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
);

-- --------------------------------------------------------
-- Таблица: order_items (позиции заказа)
-- --------------------------------------------------------
CREATE TABLE `order_items` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `order_id` INT NOT NULL,
  `menu_item_id` INT NOT NULL,
  `quantity` INT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items`(`id`) ON DELETE RESTRICT
);