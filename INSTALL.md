# 🚀 Руководство по установке KaneDiplome

Подробные инструкции по установке и настройке корпоративного веб-сайта KaneDiplome.

## 📋 Системные требования

### Минимальные требования
- **PHP**: 8.0 или выше
- **MySQL**: 5.7 или выше (рекомендуется 8.0+)
- **Веб-сервер**: Apache 2.4+ или Nginx 1.18+
- **Память**: минимум 256MB RAM
- **Дисковое пространство**: минимум 100MB

### Рекомендуемые требования
- **PHP**: 8.1 или выше
- **MySQL**: 8.0 или выше
- **Веб-сервер**: Apache 2.4+ с mod_rewrite или Nginx 1.20+
- **Память**: 512MB RAM или больше
- **Дисковое пространство**: 500MB или больше

### PHP расширения
Убедитесь, что установлены следующие расширения PHP:
- `pdo_mysql` - для работы с MySQL
- `mbstring` - для работы с многобайтными строками
- `openssl` - для шифрования и SSL
- `curl` - для HTTP запросов
- `gd` или `imagick` - для обработки изображений
- `zip` - для работы с архивами
- `json` - для работы с JSON

## 📥 Установка

### Способ 1: Клонирование из GitHub (рекомендуется)

```bash
# Клонируйте репозиторий
git clone https://github.com/Uz11ps/KaneDiplome.git
cd KaneDiplome

# Установите права доступа
chmod 755 uploads/
chmod 755 uploads/news/
chmod 755 uploads/portfolio/
chmod 644 config/
```

### Способ 2: Загрузка архива

1. Скачайте архив с [GitHub Releases](https://github.com/Uz11ps/KaneDiplome/releases)
2. Распакуйте в директорию веб-сервера
3. Установите права доступа как указано выше

## 🗄️ Настройка базы данных

### 1. Создание базы данных

```sql
-- Подключитесь к MySQL
mysql -u root -p

-- Создайте базу данных
CREATE DATABASE kanediplome CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Создайте пользователя (опционально)
CREATE USER 'kanediplome_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON kanediplome.* TO 'kanediplome_user'@'localhost';
FLUSH PRIVILEGES;

-- Выйдите из MySQL
EXIT;
```

### 2. Импорт схемы базы данных

```bash
# Импортируйте основную схему
mysql -u root -p kanediplome < install/setup.sql

# Или если используете созданного пользователя
mysql -u kanediplome_user -p kanediplome < install/setup.sql
```

## ⚙️ Конфигурация

### 1. Настройка подключения к базе данных

```bash
# Скопируйте пример конфигурации
cp config/database.php.example config/database.php

# Отредактируйте настройки
nano config/database.php
```

Измените следующие параметры в `config/database.php`:

```php
define('DB_HOST', 'localhost');           // Хост базы данных
define('DB_NAME', 'kanediplome');         // Имя базы данных
define('DB_USER', 'kanediplome_user');    // Пользователь БД
define('DB_PASS', 'secure_password');     // Пароль БД

define('SITE_NAME', 'Ваша Компания');     // Название сайта
define('SITE_URL', 'https://yourdomain.com'); // URL сайта
define('ADMIN_EMAIL', 'admin@yourdomain.com'); // Email администратора
```

### 2. Настройка веб-сервера

#### Apache

Убедитесь, что файл `.htaccess` присутствует в корневой директории:

```apache
# Включение mod_rewrite
RewriteEngine On

# Безопасность
<Files "config/*">
    Require all denied
</Files>

<Files "classes/*">
    Require all denied
</Files>

<Files "install/*">
    Require all denied
</Files>

# Кеширование статических файлов
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType image/png "access plus 1 month"
    ExpiresByType image/jpg "access plus 1 month"
    ExpiresByType image/jpeg "access plus 1 month"
    ExpiresByType image/gif "access plus 1 month"
</IfModule>

# Сжатие GZIP
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>
```

#### Nginx

Пример конфигурации для Nginx:

```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/kanediplome;
    index index.php index.html;

    # Безопасность
    location ~ ^/(config|classes|install)/ {
        deny all;
        return 404;
    }

    # PHP обработка
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Статические файлы
    location ~* \.(css|js|png|jpg|jpeg|gif|ico|svg)$ {
        expires 1M;
        add_header Cache-Control "public, immutable";
    }

    # Перенаправление 404 на главную (опционально)
    error_page 404 /index.php;
}
```

## 👤 Создание администратора

### Способ 1: Через веб-интерфейс

1. Зарегистрируйтесь на сайте через `/register.php`
2. Используйте файл `make_admin.php` для назначения прав администратора:

```php
// Откройте make_admin.php в браузере
// Введите email зарегистрированного пользователя
// Нажмите "Сделать администратором"
```

### Способ 2: Через базу данных

```sql
-- Подключитесь к базе данных
mysql -u root -p kanediplome

-- Найдите пользователя
SELECT id, username, email, role FROM users WHERE email = 'your-email@example.com';

-- Назначьте права администратора
UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
```

### Способ 3: Создание через SQL

```sql
-- Создайте администратора напрямую в БД
INSERT INTO users (username, email, password, full_name, role, created_at) 
VALUES (
    'admin',
    'admin@yourdomain.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password
    'Администратор',
    'admin',
    NOW()
);
```

## 🔒 Настройка безопасности

### 1. SSL сертификат

```bash
# Для Let's Encrypt (рекомендуется)
sudo apt install certbot python3-certbot-apache

# Получите сертификат
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com

# Автообновление
sudo crontab -e
# Добавьте строку:
0 12 * * * /usr/bin/certbot renew --quiet
```

### 2. Настройки безопасности PHP

Добавьте в `php.ini`:

```ini
# Безопасность
expose_php = Off
allow_url_fopen = Off
allow_url_include = Off
display_errors = Off
log_errors = On
error_log = /var/log/php_errors.log

# Загрузка файлов
file_uploads = On
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
memory_limit = 256M

# Сессии
session.cookie_httponly = 1
session.cookie_secure = 1
session.use_only_cookies = 1
session.cookie_samesite = "Strict"
```

### 3. Права доступа к файлам

```bash
# Установите правильные права
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;

# Специальные права для директорий загрузки
chmod 755 uploads/
chmod 755 uploads/news/
chmod 755 uploads/portfolio/

# Защитите конфигурационные файлы
chmod 600 config/database.php
```

## ✅ Проверка установки

### 1. Проверка веб-интерфейса

Откройте в браузере:
- `http://yourdomain.com` - главная страница
- `http://yourdomain.com/login.php` - страница входа
- `http://yourdomain.com/admin/` - админ панель (после авторизации)

### 2. Проверка SSL

Используйте встроенный инструмент:
- `http://yourdomain.com/ssl_check.php` - диагностика SSL

### 3. Проверка функциональности

- ✅ Регистрация пользователей
- ✅ Авторизация
- ✅ Админ панель
- ✅ Загрузка изображений
- ✅ Отправка форм
- ✅ Калькулятор стоимости
- ✅ Портфолио проектов

## 🐛 Устранение проблем

### Проблема: Ошибка подключения к базе данных

**Решение:**
1. Проверьте настройки в `config/database.php`
2. Убедитесь, что MySQL запущен
3. Проверьте права пользователя БД

### Проблема: Ошибки сессий

**Решение:**
1. Проверьте права на директорию сессий
2. Убедитесь, что `session.save_path` доступен для записи
3. Проверьте настройки в `config/session.php`

### Проблема: Не загружаются изображения

**Решение:**
1. Проверьте права на директории `uploads/`
2. Убедитесь, что `file_uploads = On` в PHP
3. Проверьте `upload_max_filesize` и `post_max_size`

### Проблема: 404 ошибки

**Решение:**
1. Убедитесь, что mod_rewrite включен (Apache)
2. Проверьте файл `.htaccess`
3. Для Nginx проверьте конфигурацию

## 📞 Поддержка

Если у вас возникли проблемы:

1. **Проверьте документацию** - README.md и INSTALL.md
2. **Поищите в Issues** - [GitHub Issues](https://github.com/Uz11ps/KaneDiplome/issues)
3. **Создайте новый Issue** - с подробным описанием проблемы
4. **Свяжитесь с автором** - через GitHub

## 🎉 Готово!

Поздравляем! Ваш сайт KaneDiplome готов к использованию.

**Следующие шаги:**
1. Настройте контент через админ панель
2. Добавьте новости и проекты в портфолио
3. Настройте SSL сертификат
4. Настройте резервное копирование
5. Мониторьте производительность

---

**Удачного использования! 🚀**