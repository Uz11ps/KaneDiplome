-- БЕЗОПАСНОЕ ОБНОВЛЕНИЕ БАЗЫ ДАННЫХ ДЛЯ ООО АПЛАНА
-- Выполняйте команды по одной, игнорируя ошибки о существующих столбцах

-- ==========================================
-- ШАГ 1: Обновление таблицы users
-- ==========================================

-- Добавляем столбец role
SET @query = 'ALTER TABLE users ADD COLUMN role ENUM(\'user\', \'admin\', \'moderator\') DEFAULT \'user\' AFTER email';
SET @check = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'role');
SELECT IF(@check = 0, @query, 'Column role already exists') AS status;

-- Если столбец role не существует, выполните:
-- ALTER TABLE users ADD COLUMN role ENUM('user', 'admin', 'moderator') DEFAULT 'user' AFTER email;

-- Добавляем столбец phone
-- ALTER TABLE users ADD COLUMN phone VARCHAR(20) AFTER full_name;

-- Добавляем столбец bio
-- ALTER TABLE users ADD COLUMN bio TEXT AFTER phone;

-- Добавляем столбец avatar
-- ALTER TABLE users ADD COLUMN avatar VARCHAR(255) AFTER bio;

-- Добавляем столбец last_login
-- ALTER TABLE users ADD COLUMN last_login TIMESTAMP NULL AFTER created_at;

-- Добавляем столбец updated_at
-- ALTER TABLE users ADD COLUMN updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER last_login;

-- Делаем первого пользователя администратором
UPDATE users SET role = 'admin' WHERE id = 1 LIMIT 1;

-- ==========================================
-- ШАГ 2: Обновление таблицы contact_messages
-- ==========================================

-- ALTER TABLE contact_messages ADD COLUMN is_read BOOLEAN DEFAULT FALSE AFTER message;
-- ALTER TABLE contact_messages ADD COLUMN is_replied BOOLEAN DEFAULT FALSE AFTER is_read;
-- ALTER TABLE contact_messages ADD COLUMN reply_text TEXT AFTER is_replied;
-- ALTER TABLE contact_messages ADD COLUMN replied_at TIMESTAMP NULL AFTER reply_text;
-- ALTER TABLE contact_messages ADD COLUMN ip_address VARCHAR(45) AFTER replied_at;

-- Обновляем IP адреса для существующих записей
UPDATE contact_messages SET ip_address = '127.0.0.1' WHERE ip_address IS NULL OR ip_address = '';

-- ==========================================
-- ШАГ 3: Обновление таблицы pages
-- ==========================================

-- ALTER TABLE pages ADD COLUMN author_id INT AFTER status;
-- ALTER TABLE pages ADD COLUMN updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER created_at;

-- ==========================================
-- ШАГ 4: Обновление таблицы news
-- ==========================================

-- ALTER TABLE news ADD COLUMN author_id INT AFTER content;
-- ALTER TABLE news ADD COLUMN status ENUM('draft', 'published', 'archived') DEFAULT 'published' AFTER author_id;
-- ALTER TABLE news ADD COLUMN featured BOOLEAN DEFAULT FALSE AFTER status;
-- ALTER TABLE news ADD COLUMN views INT DEFAULT 0 AFTER featured;
-- ALTER TABLE news ADD COLUMN updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER created_at;

-- ==========================================
-- ШАГ 5: Создание новых таблиц
-- ==========================================

-- Таблица системных настроек
CREATE TABLE IF NOT EXISTS system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Базовые настройки
INSERT IGNORE INTO system_settings (setting_key, setting_value, setting_type, description) VALUES
('site_name', 'ООО Аплана', 'string', 'Название сайта'),
('site_description', 'Ведущая IT-компания', 'string', 'Описание сайта'),
('admin_email', 'admin@aplana.ru', 'string', 'Email администратора'),
('maintenance_mode', '0', 'boolean', 'Режим обслуживания'),
('allow_registration', '1', 'boolean', 'Разрешить регистрацию'),
('max_upload_size', '10485760', 'number', 'Максимальный размер файла (байты)'),
('smtp_host', '', 'string', 'SMTP сервер'),
('smtp_port', '587', 'number', 'SMTP порт'),
('smtp_username', '', 'string', 'SMTP пользователь'),
('smtp_password', '', 'string', 'SMTP пароль');

-- Таблица логов активности
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    old_data JSON,
    new_data JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_activity_user (user_id),
    INDEX idx_activity_action (action),
    INDEX idx_activity_date (created_at)
);

-- Таблица файлов
CREATE TABLE IF NOT EXISTS uploads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT NOT NULL,
    mime_type VARCHAR(100) NOT NULL,
    uploaded_by INT,
    upload_type ENUM('image', 'document', 'video', 'other') DEFAULT 'other',
    is_public BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_uploads_user (uploaded_by),
    INDEX idx_uploads_type (upload_type)
);

-- ==========================================
-- ШАГ 6: Добавление индексов (выполняйте по одному)
-- ==========================================

-- CREATE INDEX idx_users_email ON users(email);
-- CREATE INDEX idx_users_role ON users(role);
-- CREATE INDEX idx_messages_status ON contact_messages(is_read, is_replied);
-- CREATE INDEX idx_pages_status ON pages(status);
-- CREATE INDEX idx_news_published ON news(status, created_at);

-- ==========================================
-- ИНСТРУКЦИИ ПО ВЫПОЛНЕНИЮ:
-- ==========================================

/*
1. Скопируйте и выполните команды ALTER TABLE по одной
2. Если получаете ошибку "Column already exists" - это нормально, переходите к следующей
3. Обязательно выполните команды CREATE TABLE IF NOT EXISTS
4. Добавьте индексы в конце (по одному)

ПРИМЕР ПОШАГОВОГО ВЫПОЛНЕНИЯ:

-- Шаг 1a: Добавляем role
ALTER TABLE users ADD COLUMN role ENUM('user', 'admin', 'moderator') DEFAULT 'user' AFTER email;

-- Шаг 1b: Добавляем phone
ALTER TABLE users ADD COLUMN phone VARCHAR(20) AFTER full_name;

-- И так далее...

Если столбец уже существует, MySQL выдаст ошибку, но это безопасно.
*/ 