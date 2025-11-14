-- Создание базы данных
CREATE DATABASE IF NOT EXISTS api_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE api_db;

-- Таблица для хранения API-ключей
CREATE TABLE IF NOT EXISTS api_keys (
    id INT AUTO_INCREMENT PRIMARY KEY,
    api_key VARCHAR(255) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_api_key (api_key),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица для транзакций
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    status VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_order_id (order_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Вставка тестовых API-ключей
-- В реальном приложении ключи должны генерироваться и хешироваться
INSERT INTO api_keys (api_key, user_id, is_active) VALUES
('test_api_key_12345', 1, 1),
('demo_api_key_67890', 2, 1),
('inactive_key_11111', 3, 0)
ON DUPLICATE KEY UPDATE api_key=api_key;

-- Вставка тестовых транзакций (опционально)
INSERT INTO transactions (order_id, amount, payment_method, status) VALUES
(1001, 150.00, 'credit_card', 'completed'),
(1002, 75.50, 'paypal', 'pending'),
(1003, 200.00, 'bank_transfer', 'completed'),
(1004, 50.25, 'credit_card', 'failed')
ON DUPLICATE KEY UPDATE order_id=order_id;

