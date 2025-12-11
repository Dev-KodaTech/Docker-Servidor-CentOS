-- Script de inicialização do banco de dados
-- Executado automaticamente na primeira inicialização do container MySQL

-- Criar database adicional se necessário
CREATE DATABASE IF NOT EXISTS `app_database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Usar o database
USE `app_database`;

-- Criar tabela de exemplo: usuários
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `senha` VARCHAR(255) NOT NULL,
  `ativo` TINYINT(1) DEFAULT 1,
  `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_email` (`email`),
  INDEX `idx_ativo` (`ativo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Criar tabela de exemplo: produtos
CREATE TABLE IF NOT EXISTS `produtos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(200) NOT NULL,
  `descricao` TEXT,
  `preco` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `estoque` INT NOT NULL DEFAULT 0,
  `ativo` TINYINT(1) DEFAULT 1,
  `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_nome` (`nome`),
  INDEX `idx_ativo` (`ativo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Criar tabela de exemplo: pedidos
CREATE TABLE IF NOT EXISTS `pedidos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` INT UNSIGNED NOT NULL,
  `total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('pendente', 'processando', 'enviado', 'entregue', 'cancelado') DEFAULT 'pendente',
  `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_usuario_id` (`usuario_id`),
  INDEX `idx_status` (`status`),
  FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Criar tabela de exemplo: itens do pedido
CREATE TABLE IF NOT EXISTS `pedidos_itens` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pedido_id` INT UNSIGNED NOT NULL,
  `produto_id` INT UNSIGNED NOT NULL,
  `quantidade` INT NOT NULL DEFAULT 1,
  `preco_unitario` DECIMAL(10,2) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_pedido_id` (`pedido_id`),
  INDEX `idx_produto_id` (`produto_id`),
  FOREIGN KEY (`pedido_id`) REFERENCES `pedidos`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`produto_id`) REFERENCES `produtos`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir dados de exemplo: usuários
INSERT INTO `usuarios` (`nome`, `email`, `senha`, `ativo`) VALUES
('Admin Sistema', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('João Silva', 'joao@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('Maria Santos', 'maria@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- Inserir dados de exemplo: produtos
INSERT INTO `produtos` (`nome`, `descricao`, `preco`, `estoque`, `ativo`) VALUES
('Notebook Dell', 'Notebook Dell Inspiron 15, Intel i5, 8GB RAM, 256GB SSD', 3500.00, 10, 1),
('Mouse Logitech', 'Mouse sem fio Logitech MX Master 3', 450.00, 25, 1),
('Teclado Mecânico', 'Teclado mecânico RGB, switches blue', 350.00, 15, 1),
('Monitor LG 24"', 'Monitor LG 24" Full HD IPS', 800.00, 8, 1),
('Webcam Logitech', 'Webcam Logitech C920 Full HD', 500.00, 12, 1);

-- Inserir dados de exemplo: pedidos
INSERT INTO `pedidos` (`usuario_id`, `total`, `status`) VALUES
(2, 3950.00, 'entregue'),
(3, 1150.00, 'processando');

-- Inserir dados de exemplo: itens dos pedidos
INSERT INTO `pedidos_itens` (`pedido_id`, `produto_id`, `quantidade`, `preco_unitario`, `subtotal`) VALUES
(1, 1, 1, 3500.00, 3500.00),
(1, 2, 1, 450.00, 450.00),
(2, 4, 1, 800.00, 800.00),
(2, 3, 1, 350.00, 350.00);

-- Criar view de exemplo: pedidos completos
CREATE OR REPLACE VIEW `vw_pedidos_completos` AS
SELECT 
    p.id AS pedido_id,
    p.total,
    p.status,
    p.criado_em,
    u.id AS usuario_id,
    u.nome AS usuario_nome,
    u.email AS usuario_email,
    COUNT(pi.id) AS total_itens
FROM pedidos p
INNER JOIN usuarios u ON p.usuario_id = u.id
LEFT JOIN pedidos_itens pi ON p.id = pi.pedido_id
GROUP BY p.id, p.total, p.status, p.criado_em, u.id, u.nome, u.email;

-- Criar procedure de exemplo: calcular total do pedido
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS `sp_calcular_total_pedido`(IN pedido_id_param INT)
BEGIN
    DECLARE total_calculado DECIMAL(10,2);
    
    SELECT SUM(subtotal) INTO total_calculado
    FROM pedidos_itens
    WHERE pedido_id = pedido_id_param;
    
    UPDATE pedidos
    SET total = IFNULL(total_calculado, 0.00)
    WHERE id = pedido_id_param;
    
    SELECT total_calculado AS total;
END //
DELIMITER ;

-- Mensagem de sucesso
SELECT 'Database inicializado com sucesso!' AS mensagem;

