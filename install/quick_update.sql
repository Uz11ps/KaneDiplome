-- БЫСТРОЕ ОБНОВЛЕНИЕ БД - выполните команды одну за другой
-- Игнорируйте ошибки "Duplicate column name" или "Column already exists"

-- 1. Обновляем таблицу users
ALTER TABLE users ADD COLUMN role ENUM('user', 'admin', 'moderator') DEFAULT 'user' AFTER email;
ALTER TABLE users ADD COLUMN phone VARCHAR(20) AFTER full_name;
ALTER TABLE users ADD COLUMN bio TEXT AFTER phone;
ALTER TABLE users ADD COLUMN avatar VARCHAR(255) AFTER bio;
ALTER TABLE users ADD COLUMN last_login TIMESTAMP NULL AFTER created_at;
ALTER TABLE users ADD COLUMN updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER last_login;

-- 2. Обновляем таблицу contact_messages
ALTER TABLE contact_messages ADD COLUMN is_read BOOLEAN DEFAULT FALSE AFTER message;
ALTER TABLE contact_messages ADD COLUMN is_replied BOOLEAN DEFAULT FALSE AFTER is_read;
ALTER TABLE contact_messages ADD COLUMN reply_text TEXT AFTER is_replied;
ALTER TABLE contact_messages ADD COLUMN replied_at TIMESTAMP NULL AFTER reply_text;
ALTER TABLE contact_messages ADD COLUMN ip_address VARCHAR(45) AFTER replied_at;

-- 3. Обновляем таблицу pages
ALTER TABLE pages ADD COLUMN author_id INT AFTER status;
ALTER TABLE pages ADD COLUMN updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER created_at;

-- 4. Обновляем таблицу news
ALTER TABLE news ADD COLUMN author_id INT AFTER content;
ALTER TABLE news ADD COLUMN status ENUM('draft', 'published', 'archived') DEFAULT 'published' AFTER author_id;
ALTER TABLE news ADD COLUMN featured BOOLEAN DEFAULT FALSE AFTER status;
ALTER TABLE news ADD COLUMN views INT DEFAULT 0 AFTER featured;
ALTER TABLE news ADD COLUMN updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER created_at;

-- 5. Обновляем данные
UPDATE users SET role = 'admin' WHERE id = 1 LIMIT 1;
UPDATE contact_messages SET ip_address = '127.0.0.1' WHERE ip_address IS NULL OR ip_address = '';

-- 6. Создаем новые таблицы
CREATE TABLE IF NOT EXISTS system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT IGNORE INTO system_settings (setting_key, setting_value, setting_type, description) VALUES
('site_name', 'ООО Аплана', 'string', 'Название сайта'),
('admin_email', 'admin@aplana.ru', 'string', 'Email администратора'),
('allow_registration', '1', 'boolean', 'Разрешить регистрацию');

-- 7. Добавляем индексы (игнорируйте ошибки "Duplicate key name")
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role ON users(role); 