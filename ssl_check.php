<?php
/**
 * SSL Check Script
 * Проверка готовности сайта к установке SSL сертификата
 */

// Проверка HTTPS
$is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') 
    || $_SERVER['SERVER_PORT'] == 443;

// Информация о сервере
$server_info = [
    'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
    'php_version' => phpversion(),
    'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown',
    'server_name' => $_SERVER['SERVER_NAME'] ?? 'Unknown',
    'server_port' => $_SERVER['SERVER_PORT'] ?? 'Unknown',
    'is_https' => $is_https
];

// Проверка поддержки OpenSSL
$openssl_support = extension_loaded('openssl');

// Проверка cURL для Let's Encrypt
$curl_support = extension_loaded('curl');

// Проверка прав записи в .htaccess
$htaccess_writable = is_writable('.') || is_writable('.htaccess');

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SSL Check - Проверка готовности</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); color: #fff; min-height: 100vh; }
        .check-card { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); }
        .status-ok { color: #28a745; }
        .status-warning { color: #ffc107; }
        .status-error { color: #dc3545; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-5">
                    <h1><i class="fas fa-shield-alt"></i> SSL Check</h1>
                    <p class="lead">Проверка готовности сайта к установке Let's Encrypt</p>
                </div>

                <!-- Текущий статус HTTPS -->
                <div class="check-card rounded-3 p-4 mb-4">
                    <h3><i class="fas fa-lock"></i> Текущий статус HTTPS</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Протокол:</strong> 
                                <span class="<?= $is_https ? 'status-ok' : 'status-warning' ?>">
                                    <?= $is_https ? 'HTTPS (Безопасно)' : 'HTTP (Не защищено)' ?>
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Порт:</strong> <?= $server_info['server_port'] ?></p>
                        </div>
                    </div>
                </div>

                <!-- Информация о сервере -->
                <div class="check-card rounded-3 p-4 mb-4">
                    <h3><i class="fas fa-server"></i> Информация о сервере</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Сервер:</strong> <?= $server_info['server_software'] ?></p>
                            <p><strong>PHP версия:</strong> <?= $server_info['php_version'] ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Домен:</strong> <?= $server_info['server_name'] ?></p>
                            <p><strong>Корень:</strong> <?= basename($server_info['document_root']) ?></p>
                        </div>
                    </div>
                </div>

                <!-- Проверка требований -->
                <div class="check-card rounded-3 p-4 mb-4">
                    <h3><i class="fas fa-tasks"></i> Проверка требований</h3>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item bg-transparent text-white border-secondary">
                            <i class="fas fa-<?= $openssl_support ? 'check status-ok' : 'times status-error' ?>"></i>
                            <strong>OpenSSL поддержка:</strong> 
                            <?= $openssl_support ? 'Установлена' : 'Не найдена' ?>
                        </div>
                        <div class="list-group-item bg-transparent text-white border-secondary">
                            <i class="fas fa-<?= $curl_support ? 'check status-ok' : 'times status-error' ?>"></i>
                            <strong>cURL поддержка:</strong> 
                            <?= $curl_support ? 'Установлена' : 'Не найдена' ?>
                        </div>
                        <div class="list-group-item bg-transparent text-white border-secondary">
                            <i class="fas fa-<?= $htaccess_writable ? 'check status-ok' : 'times status-warning' ?>"></i>
                            <strong>Права записи:</strong> 
                            <?= $htaccess_writable ? 'Доступны' : 'Ограничены' ?>
                        </div>
                    </div>
                </div>

                <!-- Инструкции -->
                <div class="check-card rounded-3 p-4">
                    <h3><i class="fas fa-book"></i> Инструкции по установке</h3>
                    <div class="accordion" id="installAccordion">
                        <div class="accordion-item bg-dark">
                            <h2 class="accordion-header">
                                <button class="accordion-button bg-secondary text-white" type="button" data-bs-toggle="collapse" data-bs-target="#cpanel">
                                    <i class="fas fa-cog me-2"></i> Через cPanel/Хостинг панель
                                </button>
                            </h2>
                            <div id="cpanel" class="accordion-collapse collapse show">
                                <div class="accordion-body text-white">
                                    <ol>
                                        <li>Войдите в панель управления хостингом</li>
                                        <li>Найдите раздел "SSL/TLS" или "Безопасность"</li>
                                        <li>Выберите "Let's Encrypt" или "Бесплатный SSL"</li>
                                        <li>Укажите ваш домен и нажмите "Установить"</li>
                                        <li>Дождитесь установки (обычно 5-15 минут)</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item bg-dark">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-secondary text-white" type="button" data-bs-toggle="collapse" data-bs-target="#manual">
                                    <i class="fas fa-terminal me-2"></i> Через Certbot (VPS/Dedicated)
                                </button>
                            </h2>
                            <div id="manual" class="accordion-collapse collapse">
                                <div class="accordion-body text-white">
                                    <h5>Ubuntu/Debian:</h5>
                                    <pre class="bg-black p-3 rounded"><code>sudo apt update
sudo apt install certbot python3-certbot-apache
sudo certbot --apache -d example.com</code></pre>
                                    
                                    <h5>CentOS/RHEL:</h5>
                                    <pre class="bg-black p-3 rounded"><code>sudo yum install certbot python3-certbot-apache
sudo certbot --apache -d example.com</code></pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 