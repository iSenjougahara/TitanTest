CREATE DATABASE IF NOT EXISTS TitanTest;
USE TitanTest;

DROP TABLE IF EXISTS service;
DROP TABLE IF EXISTS user;

CREATE TABLE user (
    id_user BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    update_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    ativo TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE service (
    id_service BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    description VARCHAR(45) NOT NULL,
    price DECIMAL(11,3) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    update_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    finished_at DATETIME NULL,
    comission_user DECIMAL(11,3) NOT NULL DEFAULT 0.000,
    user_id_user BIGINT(20) UNSIGNED NOT NULL,
    FOREIGN KEY (user_id_user) REFERENCES user(id_user)
);

-- Users
INSERT INTO `user` (`name`, `email`, `password`, `created_at`, `update_at`, `ativo`) VALUES
('Admin', 'admin@admin.com', '123456', NOW(), NOW(), 1),
('Maria Silva', 'maria.silva@example.com', '123456', NOW(), NOW(), 1),
('Joao Santos', 'joao.santos@example.com', '123456', NOW(), NOW(), 1);

-- Services
INSERT INTO `service`
(`description`, `price`, `created_at`, `update_at`, `finished_at`, `comission_user`, `user_id_user`) VALUES
('Troca de oleo', 150.000, NOW(), NOW(), NULL, 15.000, 1),
('Alinhamento e balanceamento', 220.500, NOW(), NOW(), NULL, 22.050, 2),
('Revisao completa', 980.900, NOW(), NOW(), NOW(), 98.090, 1),
('Instalacao de acessorios', 450.000, NOW(), NOW(), NULL, 45.000, 3),
('Diagnostico eletrico', 300.750, NOW(), NOW(), NOW(), 30.075, 2);