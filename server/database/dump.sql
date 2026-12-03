-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Дек 04 2026 г., 00:39
-- Версия сервера: 10.11.19-MariaDB
-- Версия PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `webproject_nikolaienko`
--

-- --------------------------------------------------------

--
-- Структура таблицы `brands`
--

CREATE TABLE `brands` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `brands`
--

INSERT INTO `brands` (`id`, `name`) VALUES
(2, 'Adidas'),
(3, 'New Balance'),
(1, 'Nike'),
(4, 'Puma'),
(5, 'Reebok');

-- --------------------------------------------------------

--
-- Структура таблицы `favorites`
--

CREATE TABLE `favorites` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `sneaker_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `favorites`
--

INSERT INTO `favorites` (`user_id`, `sneaker_id`, `created_at`) VALUES
(1, 4, '2026-12-03 23:30:58'),
(2, 1, '2026-12-03 23:30:58'),
(2, 6, '2026-12-03 23:30:58'),
(2, 10, '2026-12-03 23:30:58'),
(3, 1, '2026-12-03 23:30:58'),
(3, 14, '2026-12-03 23:30:58');

-- --------------------------------------------------------

--
-- Структура таблицы `sneakers`
--

CREATE TABLE `sneakers` (
  `id` int(10) UNSIGNED NOT NULL,
  `brand_id` int(10) UNSIGNED NOT NULL,
  `author_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Дамп данных таблицы `sneakers`
--

INSERT INTO `sneakers` (`id`, `brand_id`, `author_id`, `name`, `price`, `image_url`, `created_at`) VALUES
(1, 1, 1, 'Nike Air Max 90', 4200.00, NULL, '2026-11-01 10:00:00'),
(2, 1, 1, 'Nike Dunk Low', 3900.00, NULL, '2026-11-02 10:00:00'),
(3, 1, 1, 'Nike Air Force 1', 4100.00, NULL, '2026-11-03 10:00:00'),
(4, 1, 2, 'Nike Air Jordan 1', 6000.00, NULL, '2026-11-04 10:00:00'),
(5, 1, 2, 'Nike Pegasus 40', 4500.00, NULL, '2026-11-05 10:00:00'),
(6, 2, 1, 'Adidas Samba OG', 3600.00, NULL, '2026-11-06 10:00:00'),
(7, 2, 2, 'Adidas Gazelle', 3400.00, NULL, '2026-11-07 10:00:00'),
(8, 2, 2, 'Adidas Ultraboost', 5600.00, NULL, '2026-11-08 10:00:00'),
(9, 2, 3, 'Adidas Campus 00s', 3900.00, NULL, '2026-11-09 10:00:00'),
(10, 3, 1, 'New Balance 574', 3300.00, NULL, '2026-11-10 10:00:00'),
(11, 3, 3, 'New Balance 990v6', 8900.00, NULL, '2026-11-11 10:00:00'),
(12, 3, 3, 'New Balance 530', 4100.00, NULL, '2026-11-12 10:00:00'),
(13, 4, 1, 'Puma Suede Classic', 2800.00, NULL, '2026-11-13 10:00:00'),
(14, 4, 2, 'Puma RS-X', 3700.00, NULL, '2026-11-14 10:00:00'),
(15, 4, NULL, 'Puma Palermo', 3200.00, NULL, '2026-11-15 10:00:00');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `image`, `created_at`) VALUES
(1, 'Admin', 'admin@example.com', '$2y$12$Lvy6iDHjU4L/yU3VFT3K9udbkDd7a806LV2jAfuW5AeCgJG5CLo7q', 'admin', NULL, '2026-12-03 23:30:58'),
(2, 'Nikita', 'nikita@example.com', '$2y$12$cQjVgDKq9gkdxOjuHo6zm.OmtbVP2kt1NsgofWag1q.YLEizP3FAK', 'user', NULL, '2026-12-03 23:30:58'),
(3, 'Test User', 'user@example.com', '$2y$12$vPQUFfWRrx69xeU8XU4wbebEMqKRakb6FSc4Cy5zGXreHJ.cDKG0q', 'user', NULL, '2026-12-03 23:30:58');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Индексы таблицы `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`user_id`,`sneaker_id`),
  ADD KEY `fk_favorite_sneaker` (`sneaker_id`);

--
-- Индексы таблицы `sneakers`
--
ALTER TABLE `sneakers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sneakers_name` (`name`),
  ADD KEY `idx_sneakers_brand_date` (`brand_id`,`created_at`,`id`),
  ADD KEY `idx_sneakers_author_date` (`author_id`,`created_at`,`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `sneakers`
--
ALTER TABLE `sneakers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `fk_favorite_sneaker` FOREIGN KEY (`sneaker_id`) REFERENCES `sneakers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_favorite_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `sneakers`
--
ALTER TABLE `sneakers`
  ADD CONSTRAINT `fk_sneaker_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_sneaker_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
