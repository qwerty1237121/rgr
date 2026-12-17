-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 17 2026 г., 07:13
-- Версия сервера: 8.0.19
-- Версия PHP: 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `variant_06`
--

-- --------------------------------------------------------

--
-- Структура таблицы `books`
--

CREATE TABLE `books` (
  `id` int UNSIGNED NOT NULL,
  `title` varchar(120) NOT NULL,
  `content` text NOT NULL,
  `created_at` datetime NOT NULL,
  `genre` enum('Роман','Рассказ','Поэзия') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `books`
--

INSERT INTO `books` (`id`, `title`, `content`, `created_at`, `genre`) VALUES
(1, 'Тихий Дон', 'Роман-эпопея о судьбах донского казачества в годы Первой мировой и Гражданской войн, о любви и трагедии.', '2024-01-05 10:00:00', 'Роман'),
(2, 'Мастер и Маргарита', 'Мистический роман о визите дьявола в Москву 1930-х, о любви Мастера и Маргариты и о Понтии Пилате.', '2024-01-10 11:30:00', 'Роман'),
(3, 'Преступление и наказание', 'Психологический роман о бывшем студенте Раскольникове, совершившем убийство и ищущем искупление.', '2024-01-15 09:15:00', 'Роман'),
(4, 'Война и мир', 'Роман-эпопея о русском обществе в эпоху Наполеоновских войн, о семье, чести и смысле истории.', '2024-01-15 09:15:00', 'Роман'),
(5, 'Судьба человека', 'Рассказ о шофёре Андрее Соколове, прошедшем войну и плен, но сохранившем человеческое достоинство.', '2024-02-01 08:45:00', 'Рассказ'),
(6, 'Тёмные аллеи', 'Рассказ о случайной встрече двух людей, когда-то любивших друг друга, спустя тридцать лет.', '2024-02-05 16:20:00', 'Рассказ'),
(7, 'Чистый понедельник', 'Рассказ о любви молодого человека к девушке, которая неожиданно уходит в монастырь.', '2024-02-10 12:00:00', 'Рассказ'),
(8, 'Грамматика любви', 'Рассказ о помещике Хвощинском, всю жизнь хранившем память о своей единственной любви.', '2024-02-15 18:30:00', 'Рассказ'),
(9, 'Лёгкое дыхание', 'Рассказ о гимназистке Оле Мещерской, её трагической судьбе и «лёгком дыхании» жизни.', '2024-02-20 10:10:00', 'Рассказ'),
(10, 'Зимнее утро', 'Стихотворение о морозном утре, любви и радости бытия, написанное в Михайловском.', '2024-03-01 07:00:00', 'Поэзия'),
(11, 'Парус', 'Стихотворение об одиноком парусе, символизирующем мятежную душу и поиск смысла.', '2024-03-05 09:00:00', 'Поэзия'),
(12, 'Незнакомка', 'Стихотворение о таинственной незнакомке, встреченной в ресторане, и о двоемирии поэта.', '2024-03-10 21:00:00', 'Поэзия');

-- --------------------------------------------------------

--
-- Структура таблицы `contacts`
--

CREATE TABLE `contacts` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Иван Петров', 'ivan@example.com', 'Подскажите, есть ли у вас редкие издания?', '2026-12-17 08:31:07'),
(2, 'Мария Сидорова', 'maria@example.com', 'Спасибо за подборку по поэзии!', '2026-12-17 08:31:07');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Администратор', 'admin@example.com', '$2y$12$Q9Yt5xK5gqW3YhF0k8wqSeL0kZ0yq3xM3yR2mQ5rJ1yq3xM3yR2m', 'admin', '2026-12-17 08:31:18'),
(2, 'Пользователь', 'user@example.com', '$2y$12$Q9Yt5xK5gqW3YhF0k8wqSeL0kZ0yq3xM3yR2mQ5rJ1yq3xM3yR2m', 'user', '2026-12-17 08:31:18');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT для таблицы `books`
--
ALTER TABLE `books`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
