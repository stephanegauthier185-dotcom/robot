-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Окт 09 2025 г., 20:46
-- Версия сервера: 10.4.28-MariaDB
-- Версия PHP: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

START TRANSACTION;

SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */
;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */
;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */
;
/*!40101 SET NAMES utf8mb4 */
;

--
-- База данных: `vip-fx`
--

-- --------------------------------------------------------

--
-- Структура таблицы `clients`
--

CREATE TABLE `clients` (
    `id` int(11) NOT NULL,
    `code` varchar(20) DEFAULT NULL,
    `last_name` varchar(20) NOT NULL,
    `first_name` varchar(20) NOT NULL,
    `email` varchar(50) NOT NULL,
    `phone` varchar(20) NOT NULL,
    `password` varchar(250) NOT NULL,
    `country` varchar(150) DEFAULT NULL,
    `city` varchar(150) DEFAULT NULL,
    `street` varchar(250) DEFAULT NULL,
    `sex` varchar(1) DEFAULT NULL,
    `wallet` float NOT NULL DEFAULT 0,
    `credit` float DEFAULT 0,
    `magasin` float NOT NULL DEFAULT 0,
    `status` int(11) NOT NULL DEFAULT 1,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `credits`
--

CREATE TABLE `credits` (
    `id` int(11) NOT NULL,
    `code` varchar(50) NOT NULL,
    `client_id` int(11) NOT NULL,
    `amount` float NOT NULL,
    `address_code` varchar(250) NOT NULL,
    `description` text DEFAULT NULL COMMENT 'client',
    `observation` text DEFAULT NULL COMMENT 'admin',
    `status` int(11) NOT NULL,
    `ended_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    `updated_at` timestamp NULL DEFAULT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `documents`
--

CREATE TABLE `documents` (
    `id` int(11) NOT NULL,
    `type_document_id` int(11) NOT NULL,
    `client_id` int(11) DEFAULT NULL,
    `name` varchar(250) NOT NULL,
    `status` int(11) NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    `updated_at` timestamp NULL DEFAULT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `login_history`
--

CREATE TABLE `login_history` (
    `id` int(11) NOT NULL,
    `user_id` int(11) DEFAULT NULL,
    `client_id` int(11) DEFAULT NULL,
    `login_at` timestamp NULL DEFAULT NULL,
    `logout_at` timestamp NULL DEFAULT NULL,
    `status` int(11) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `transactions`
--

CREATE TABLE `transactions` (
    `id` int(11) NOT NULL,
    `code` varchar(50) NOT NULL,
    `client_id` int(11) NOT NULL,
    `account` varchar(20) NOT NULL,
    `int_balance` float NOT NULL,
    `action` varchar(1) NOT NULL,
    `amount` float NOT NULL,
    `final_balance` float NOT NULL,
    `address_code` varchar(200) DEFAULT NULL,
    `description` text DEFAULT NULL COMMENT 'At client',
    `observation` text DEFAULT NULL COMMENT 'At admin',
    `status` int(11) NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    `updated_at` timestamp NULL DEFAULT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `types_documents`
--

CREATE TABLE `types_documents` (
    `id` int(11) NOT NULL,
    `name` varchar(250) NOT NULL,
    `status` int(11) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

--
-- Дамп данных таблицы `types_documents`
--

INSERT INTO
    `types_documents` (`id`, `name`, `status`)
VALUES (
        1,
        'Identity confirmation - front',
        2
    ),
    (
        2,
        'Identity confirmation - back',
        2
    ),
    (3, 'Bank Card - front', 2),
    (4, 'Bank Card - back', 2),
    (
        5,
        'Place of residence confirmation',
        2
    ),
    (6, 'Others', 2),
    (7, 'Passport', 2),
    (8, 'Passport3', 0),
    (10, 'Passport4', 0),
    (11, 'Passport5', 0),
    (18, 'Passport6', 0);

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
    `id` int(11) NOT NULL,
    `name` varchar(100) NOT NULL,
    `email` varchar(100) NOT NULL,
    `password` varchar(250) NOT NULL,
    `status` int(11) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

--
-- Дамп данных таблицы `user`
--

CREATE TABLE `trading_positions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `client_id` INT NOT NULL,
    `currency_pair` VARCHAR(20) NOT NULL,
    `trade_type` VARCHAR(10) NOT NULL,
    `volume` DECIMAL(10, 2) NOT NULL,
    `strike_rate` DECIMAL(10, 5) NOT NULL,
    `closed_rate` DECIMAL(10, 5) NOT NULL,
    `open_datetime` DATETIME NOT NULL,
    `close_datetime` DATETIME NOT NULL,
    `pips` DECIMAL(10, 2) DEFAULT NULL,
    `swap` DECIMAL(10, 2) DEFAULT NULL,
    `commission` DECIMAL(10, 2) DEFAULT NULL,
    `profit` DECIMAL(10, 2) NOT NULL,
    `status` ENUM('profit', 'loss') NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

ALTER TABLE `trading_positions`
MODIFY `closed_rate` DECIMAL(10, 5) DEFAULT NULL,
MODIFY `close_datetime` DATETIME DEFAULT NULL,
MODIFY `profit` DECIMAL(10, 2) DEFAULT NULL,
MODIFY `status` ENUM('profit', 'loss') DEFAULT NULL;

INSERT INTO
    `user` (
        `id`,
        `name`,
        `email`,
        `password`,
        `status`
    )
VALUES (
        1,
        'User Admin',
        'admin@vipfix.com',
        '',
        2
    );

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `clients`
--
ALTER TABLE `clients`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `email` (`email`),
ADD UNIQUE KEY `phone` (`phone`);

--
-- Индексы таблицы `credits`
--
ALTER TABLE `credits` ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `documents`
--
ALTER TABLE `documents` ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `login_history`
--
ALTER TABLE `login_history` ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `transactions`
--
ALTER TABLE `transactions` ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `types_documents`
--
ALTER TABLE `types_documents`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `name` (`name`);

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `clients`
--
ALTER TABLE `clients` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `credits`
--
ALTER TABLE `credits` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `documents`
--
ALTER TABLE `documents` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `login_history`
--
ALTER TABLE `login_history`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `transactions`
--
ALTER TABLE `transactions`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `types_documents`
--
ALTER TABLE `types_documents`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 20;

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 2;

-- --------------------------------------------------------

--
-- Структура таблицы `withdrawals`
--

CREATE TABLE `withdrawals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `amount` float NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'ETH',
  `withdrawal_address` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0: pending, 1: approved, 2: rejected',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */
;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */
;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */
;