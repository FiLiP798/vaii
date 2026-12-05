CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nickname` VARCHAR(30) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `is_public` TINYINT(1) NOT NULL DEFAULT 0,
    `role` VARCHAR(20) NOT NULL DEFAULT 'user',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_nickname` (`nickname`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
