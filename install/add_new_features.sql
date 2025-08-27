-- Дополнительные таблицы для новой функциональности
-- Выполнить после основной установки

-- Таблица портфолио проектов
CREATE TABLE IF NOT EXISTS portfolio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    content LONGTEXT,
    client VARCHAR(100),
    image VARCHAR(255),
    gallery JSON, -- массив изображений галереи
    technologies JSON, -- используемые технологии
    project_url VARCHAR(255),
    category ENUM('web', 'mobile', 'desktop', 'design', 'other') DEFAULT 'web',
    status ENUM('completed', 'in_progress', 'concept') DEFAULT 'completed',
    featured BOOLEAN DEFAULT FALSE,
    start_date DATE,
    end_date DATE,
    budget DECIMAL(12,2),
    sort_order INT DEFAULT 0,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Таблица заявок на проекты
CREATE TABLE IF NOT EXISTS project_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL, -- если пользователь зарегистрирован
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    company VARCHAR(100),
    project_title VARCHAR(255) NOT NULL,
    project_type ENUM('web', 'mobile', 'desktop', 'design', 'consulting', 'other') NOT NULL,
    description LONGTEXT NOT NULL,
    budget_range ENUM('under_100k', '100k_500k', '500k_1m', '1m_5m', 'over_5m') NOT NULL,
    deadline DATE,
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    status ENUM('new', 'reviewing', 'in_progress', 'completed', 'rejected') DEFAULT 'new',
    technical_requirements TEXT,
    attachments JSON, -- файлы ТЗ и документы
    estimated_cost DECIMAL(12,2) NULL,
    assigned_manager_id INT NULL,
    notes TEXT, -- заметки менеджера
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_manager_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Таблица истории изменения статусов заявок
CREATE TABLE IF NOT EXISTS request_status_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    old_status VARCHAR(50),
    new_status VARCHAR(50) NOT NULL,
    comment TEXT,
    changed_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES project_requests(id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Таблица комментариев к заявкам
CREATE TABLE IF NOT EXISTS request_comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    user_id INT NOT NULL,
    comment TEXT NOT NULL,
    is_internal BOOLEAN DEFAULT FALSE, -- внутренний комментарий (только для админов)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES project_requests(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Таблица настроек калькулятора
CREATE TABLE IF NOT EXISTS calculator_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(100) NOT NULL,
    option_name VARCHAR(100) NOT NULL,
    option_label VARCHAR(255) NOT NULL,
    base_price DECIMAL(10,2) NOT NULL,
    multiplier DECIMAL(5,2) DEFAULT 1.00,
    description TEXT,
    sort_order INT DEFAULT 0,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Таблица истории расчетов калькулятора
CREATE TABLE IF NOT EXISTS calculator_calculations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(100),
    user_id INT NULL,
    project_type VARCHAR(100),
    selected_options JSON,
    total_cost DECIMAL(12,2),
    calculation_data JSON, -- детальная информация о расчете
    user_email VARCHAR(100) NULL,
    converted_to_request BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Вставка тестовых данных для портфолио
INSERT INTO portfolio (title, slug, description, client, category, status, featured, technologies, start_date, end_date, budget) VALUES
('Корпоративный сайт "ТехноПром"', 'technoprom-website', 'Разработка современного корпоративного сайта с админ панелью', 'ООО ТехноПром', 'web', 'completed', TRUE, '["PHP", "MySQL", "Bootstrap", "JavaScript"]', '2023-01-15', '2023-03-20', 450000.00),
('Мобильное приложение "СмартДом"', 'smartdom-mobile', 'iOS и Android приложение для управления умным домом', 'СмартТех', 'mobile', 'completed', TRUE, '["React Native", "Node.js", "MongoDB", "Socket.io"]', '2023-02-01', '2023-05-30', 800000.00),
('CRM система для продаж', 'sales-crm', 'Комплексная CRM система с аналитикой и отчетами', 'МегаСейлз', 'web', 'completed', FALSE, '["Vue.js", "Laravel", "MySQL", "Redis"]', '2023-03-10', '2023-07-15', 1200000.00),
('Дизайн интернет-магазина', 'shop-design', 'UI/UX дизайн для интернет-магазина одежды', 'Fashion Store', 'design', 'completed', FALSE, '["Figma", "Adobe Photoshop", "Sketch"]', '2023-04-01', '2023-04-20', 150000.00);

-- Вставка настроек калькулятора
INSERT INTO calculator_settings (category, option_name, option_label, base_price, multiplier, description, sort_order) VALUES
-- Тип проекта
('project_type', 'landing', 'Лендинг пейдж', 50000.00, 1.0, 'Одностраничный сайт для продвижения товара/услуги', 1),
('project_type', 'corporate', 'Корпоративный сайт', 150000.00, 1.0, 'Многостраничный сайт компании', 2),
('project_type', 'ecommerce', 'Интернет-магазин', 300000.00, 1.0, 'Сайт для продажи товаров онлайн', 3),
('project_type', 'crm', 'CRM система', 500000.00, 1.0, 'Система управления клиентами', 4),
('project_type', 'mobile_app', 'Мобильное приложение', 400000.00, 1.0, 'iOS или Android приложение', 5),

-- Дизайн
('design', 'template', 'По готовому шаблону', 0.00, 0.7, 'Использование готового дизайна', 1),
('design', 'custom', 'Уникальный дизайн', 50000.00, 1.0, 'Разработка индивидуального дизайна', 2),
('design', 'premium', 'Премиум дизайн', 100000.00, 1.3, 'Эксклюзивный дизайн с анимациями', 3),

-- Функциональность
('features', 'admin_panel', 'Админ панель', 80000.00, 1.0, 'Панель управления контентом', 1),
('features', 'user_auth', 'Авторизация пользователей', 40000.00, 1.0, 'Регистрация и вход пользователей', 2),
('features', 'payment', 'Онлайн платежи', 60000.00, 1.0, 'Интеграция с платежными системами', 3),
('features', 'api', 'API интеграция', 50000.00, 1.0, 'Подключение внешних сервисов', 4),
('features', 'multilang', 'Мультиязычность', 30000.00, 1.0, 'Поддержка нескольких языков', 5),

-- Сложность
('complexity', 'basic', 'Базовая', 0.00, 0.8, 'Простая реализация', 1),
('complexity', 'standard', 'Стандартная', 0.00, 1.0, 'Обычная сложность', 2),
('complexity', 'advanced', 'Повышенная', 50000.00, 1.5, 'Высокая сложность', 3),

-- Сроки
('timeline', 'standard', 'Стандартные сроки', 0.00, 1.0, '2-4 месяца', 1),
('timeline', 'urgent', 'Срочная разработка', 0.00, 1.5, 'Меньше 2 месяцев', 2); 