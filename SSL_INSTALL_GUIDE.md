# 🔒 Руководство по установке SSL сертификата Let's Encrypt

## Подготовка

1. **Загрузите сайт на хостинг** с вашим доменом
2. **Откройте в браузере:** `your-domain.com/ssl_check.php`
3. **Проверьте готовность** сервера к установке SSL

## Способ 1: Через панель хостинга (Рекомендуемый)

### cPanel
1. Войдите в **cPanel**
2. Найдите раздел **"SSL/TLS"** или **"Безопасность"**
3. Выберите **"Let's Encrypt SSL"** или **"Бесплатный SSL"**
4. Введите ваш домен (например: `example.com`)
5. Установите галочки:
   - ✅ `www.example.com` 
   - ✅ `example.com`
6. Нажмите **"Установить SSL сертификат"**
7. Дождитесь завершения (5-15 минут)

### ISPmanager
1. Перейдите в **"Доменные имена"**
2. Выберите ваш домен
3. Нажмите **"SSL-сертификаты"**
4. Выберите **"Let's Encrypt"**
5. Заполните поля и нажмите **"Создать"**

### Хостинг панели (Timeweb, Beget, REG.RU)
1. Найдите раздел **"SSL-сертификаты"**
2. Выберите **"Подключить бесплатный SSL"**
3. Укажите домен и поддомены
4. Подтвердите установку

## Способ 2: Через SSH (VPS/Dedicated сервер)

### Ubuntu/Debian
```bash
# Обновление системы
sudo apt update && sudo apt upgrade -y

# Установка Certbot
sudo apt install certbot python3-certbot-apache -y

# Для Apache
sudo certbot --apache -d example.com -d www.example.com

# Для Nginx
sudo apt install python3-certbot-nginx -y
sudo certbot --nginx -d example.com -d www.example.com

# Проверка автообновления
sudo certbot renew --dry-run
```

### CentOS/RHEL
```bash
# Установка EPEL репозитория
sudo yum install epel-release -y

# Установка Certbot
sudo yum install certbot python3-certbot-apache -y

# Получение сертификата
sudo certbot --apache -d example.com -d www.example.com

# Настройка автообновления
echo "0 12 * * * /usr/bin/certbot renew --quiet" | sudo crontab -
```

## Способ 3: Cloudflare (Альтернатива)

1. Зарегистрируйтесь на **cloudflare.com**
2. Добавьте ваш домен
3. Измените DNS серверы у регистратора
4. В панели Cloudflare:
   - Перейдите в **SSL/TLS**
   - Выберите **"Full"** или **"Full (strict)"**
   - Включите **"Always Use HTTPS"**

## После установки SSL

### 1. Активация HTTPS перенаправления

Откройте файл `.htaccess` и раскомментируйте строки:

```apache
# Уберите # в начале этих строк:
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

### 2. Обновление конфигурации сайта

Обновите `config/database.php` если используются абсолютные URL:

```php
define('SITE_URL', 'https://your-domain.com');
```

### 3. Активация заголовков безопасности

В `.htaccess` раскомментируйте:

```apache
Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains; preload"
```

### 4. Проверка установки

Откройте в браузере:
- ✅ `https://your-domain.com` - должен работать
- ✅ `http://your-domain.com` - должен перенаправлять на HTTPS
- ✅ Проверить на: https://www.ssllabs.com/ssltest/

## Автообновление сертификата

Let's Encrypt сертификаты действуют **90 дней**. Автообновление настраивается автоматически.

### Проверка автообновления:
```bash
# Тестовое обновление
sudo certbot renew --dry-run

# Просмотр установленных задач cron
sudo crontab -l
```

## Возможные проблемы

### Ошибка: "Domain not pointing to this server"
- Проверьте DNS записи домена
- Убедитесь что домен указывает на IP вашего сервера

### Ошибка: "Challenge failed"
- Проверьте доступность домена через браузер
- Убедитесь что нет блокировки в .htaccess

### Ошибка: "Too many requests"
- Let's Encrypt имеет лимиты: 50 сертификатов на домен в неделю
- Подождите и повторите попытку

## Контакты для поддержки

При возникновении проблем обратитесь:
1. **К технической поддержке хостинга**
2. **К системному администратору** (для VPS)
3. **Документация Let's Encrypt:** https://letsencrypt.org/

---

**Примечание:** После установки SSL ваш сайт будет защищен шифрованием и получит зеленый замочек в браузере! 🔒✅ 