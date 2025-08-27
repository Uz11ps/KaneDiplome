<?php
// Буферизация вывода для корректных редиректов
ob_start();

require_once '../config/session.php';
require_once '../config/database.php';
require_once '../classes/User.php';
require_once '../classes/Database.php';

$user = new User();

// Проверяем авторизацию и права администратора
if (!$user->isLoggedIn() || !$user->isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$db = Database::getInstance();
$currentUser = $user->getCurrentUser();

// Получаем системную информацию
function getSystemInfo() {
    $info = [];
    
    // PHP информация
    $info['php_version'] = phpversion();
    $info['memory_limit'] = ini_get('memory_limit');
    $info['max_execution_time'] = ini_get('max_execution_time');
    $info['upload_max_filesize'] = ini_get('upload_max_filesize');
    
    // Использование памяти
    $info['memory_usage'] = round(memory_get_usage(true) / 1024 / 1024, 2) . ' MB';
    $info['memory_peak'] = round(memory_get_peak_usage(true) / 1024 / 1024, 2) . ' MB';
    
    // Информация о сервере
    $info['server_software'] = $_SERVER['SERVER_SOFTWARE'] ?? 'Неизвестно';
    $info['document_root'] = $_SERVER['DOCUMENT_ROOT'] ?? 'Неизвестно';
    
    // Загруженные расширения
    $info['loaded_extensions'] = get_loaded_extensions();
    
    return $info;
}

// Получаем статистику базы данных
function getDatabaseStats($db) {
    $stats = [];
    
    try {
        // Размер базы данных
        $tables = ['users', 'news', 'contact_messages', 'pages', 'project_requests'];
        $total_rows = 0;
        
        foreach ($tables as $table) {
            try {
                $result = $db->selectOne("SELECT COUNT(*) as count FROM $table");
                $stats['tables'][$table] = $result['count'];
                $total_rows += $result['count'];
            } catch (Exception $e) {
                $stats['tables'][$table] = 0;
            }
        }
        
        $stats['total_rows'] = $total_rows;
        
        // Статистика по времени
        $stats['recent_users'] = $db->selectOne("SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")['count'];
        $stats['recent_news'] = $db->selectOne("SELECT COUNT(*) as count FROM news WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")['count'];
        $stats['recent_messages'] = $db->selectOne("SELECT COUNT(*) as count FROM contact_messages WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")['count'];
        
    } catch (Exception $e) {
        $stats['error'] = $e->getMessage();
    }
    
    return $stats;
}

$system_info = getSystemInfo();
$db_stats = getDatabaseStats($db);

$page_title = 'Производительность системы';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - ООО Аплана</title>
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    
    <style>
        .admin-sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #000000 0%, #333333 100%);
            color: white;
            position: fixed;
            width: 250px;
            z-index: 1000;
        }
        
        .admin-content {
            margin-left: 250px;
            min-height: 100vh;
            background: #f8f9fa;
        }
        
        .admin-header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 2rem;
        }
        
        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-nav li {
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-nav a {
            display: block;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .sidebar-nav a:hover {
            background: rgba(255,255,255,0.1);
            color: #ffd700;
            padding-left: 30px;
        }
        
        .sidebar-nav .active {
            background: rgba(255,255,255,0.2);
            border-left: 4px solid #ffd700;
        }
        
        .content-card {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .metric-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            height: 100%;
        }
        
        .status-good { color: #28a745; }
        .status-warning { color: #ffc107; }
        .status-danger { color: #dc3545; }
        
        .progress-circle {
            width: 100px;
            height: 100px;
            margin: 0 auto 1rem;
        }
    </style>
</head>
<body>
    <!-- Сайдбар -->
    <nav class="admin-sidebar">
        <div class="p-3 text-center border-bottom border-light">
            <h4 class="fw-bold mb-0">
                <i class="fas fa-tachometer-alt me-2"></i>Админ Панель
            </h4>
        </div>
        
        <ul class="sidebar-nav">
            <li><a href="index.php"><i class="fas fa-home me-2"></i>Главная</a></li>
            <li><a href="content.php"><i class="fas fa-edit me-2"></i>Управление контентом</a></li>
            <li><a href="news.php"><i class="fas fa-newspaper me-2"></i>Новости</a></li>
            <li><a href="users.php"><i class="fas fa-users me-2"></i>Пользователи</a></li>
            <li><a href="messages.php"><i class="fas fa-envelope me-2"></i>Сообщения</a></li>
            <li><a href="performance.php" class="active"><i class="fas fa-chart-line me-2"></i>Производительность</a></li>
            <li><a href="settings.php"><i class="fas fa-cog me-2"></i>Настройки</a></li>
            <li><a href="../index.php"><i class="fas fa-external-link-alt me-2"></i>На сайт</a></li>
            <li><a href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Выход</a></li>
        </ul>
    </nav>
    
    <!-- Основной контент -->
    <div class="admin-content">
        <!-- Хедер -->
        <div class="admin-header d-flex justify-content-between align-items-center">
            <h1 class="mb-0">Производительность системы</h1>
            <div class="d-flex align-items-center">
                <span class="me-3">Добро пожаловать, <?php echo htmlspecialchars($currentUser['username']); ?>!</span>
                <img src="../assets/images/avatar-placeholder.png" alt="Avatar" class="rounded-circle" width="40" height="40" 
                     onerror="this.src='data:image/svg+xml,<svg xmlns=&quot;http://www.w3.org/2000/svg&quot; viewBox=&quot;0 0 100 100&quot;><circle cx=&quot;50&quot; cy=&quot;50&quot; r=&quot;40&quot; fill=&quot;%23007bff&quot;/><text x=&quot;50&quot; y=&quot;60&quot; text-anchor=&quot;middle&quot; fill=&quot;white&quot; font-size=&quot;40&quot;><?php echo strtoupper(substr($currentUser['username'], 0, 1)); ?></text></svg>'">
            </div>
        </div>
        
        <!-- Основная область -->
        <div class="p-4">
            <!-- Системные метрики -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="metric-card">
                        <i class="fas fa-server text-primary mb-2" style="font-size: 2rem;"></i>
                        <h5>Статус сервера</h5>
                        <span class="badge bg-success">Онлайн</span>
                        <p class="text-muted mt-2 mb-0">Время работы: <?php echo date('H:i:s'); ?></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="metric-card">
                        <i class="fas fa-memory text-info mb-2" style="font-size: 2rem;"></i>
                        <h5>Память PHP</h5>
                        <h6 class="text-info"><?php echo $system_info['memory_usage']; ?></h6>
                        <p class="text-muted mb-0">Пик: <?php echo $system_info['memory_peak']; ?></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="metric-card">
                        <i class="fas fa-database text-success mb-2" style="font-size: 2rem;"></i>
                        <h5>База данных</h5>
                        <h6 class="text-success"><?php echo $db_stats['total_rows'] ?? 0; ?> записей</h6>
                        <p class="text-muted mb-0">Всего таблиц: <?php echo count($db_stats['tables'] ?? []); ?></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="metric-card">
                        <i class="fas fa-code text-warning mb-2" style="font-size: 2rem;"></i>
                        <h5>PHP версия</h5>
                        <h6 class="text-warning"><?php echo $system_info['php_version']; ?></h6>
                        <p class="text-muted mb-0">Лимит памяти: <?php echo $system_info['memory_limit']; ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Информация о системе -->
            <div class="row mb-4">
                <div class="col-lg-6">
                    <div class="content-card">
                        <h3><i class="fas fa-info-circle me-2"></i>Информация о сервере</h3>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Серверное ПО:</strong></td>
                                <td><?php echo htmlspecialchars($system_info['server_software']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>PHP версия:</strong></td>
                                <td><?php echo $system_info['php_version']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Лимит памяти:</strong></td>
                                <td><?php echo $system_info['memory_limit']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Время выполнения:</strong></td>
                                <td><?php echo $system_info['max_execution_time']; ?> сек</td>
                            </tr>
                            <tr>
                                <td><strong>Макс. размер файла:</strong></td>
                                <td><?php echo $system_info['upload_max_filesize']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Корневой каталог:</strong></td>
                                <td class="text-break"><?php echo htmlspecialchars($system_info['document_root']); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="content-card">
                        <h3><i class="fas fa-database me-2"></i>Статистика базы данных</h3>
                        <?php if (isset($db_stats['error'])): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Ошибка подключения к БД: <?php echo htmlspecialchars($db_stats['error']); ?>
                            </div>
                        <?php else: ?>
                            <table class="table table-borderless">
                                <?php foreach ($db_stats['tables'] as $table => $count): ?>
                                    <tr>
                                        <td><strong><?php echo ucfirst($table); ?>:</strong></td>
                                        <td><?php echo number_format($count); ?> записей</td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                            
                            <hr>
                            <h5>Активность за неделю:</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-users text-primary me-2"></i>Новых пользователей: <?php echo $db_stats['recent_users']; ?></li>
                                <li><i class="fas fa-newspaper text-success me-2"></i>Новых новостей: <?php echo $db_stats['recent_news']; ?></li>
                                <li><i class="fas fa-envelope text-info me-2"></i>Новых сообщений: <?php echo $db_stats['recent_messages']; ?></li>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Загруженные расширения PHP -->
            <div class="content-card">
                <h3><i class="fas fa-puzzle-piece me-2"></i>Загруженные расширения PHP</h3>
                <div class="row">
                    <?php 
                    $important_extensions = ['mysqli', 'pdo', 'curl', 'gd', 'mbstring', 'json', 'openssl', 'session'];
                    $loaded = $system_info['loaded_extensions'];
                    ?>
                    <div class="col-md-6">
                        <h5>Важные расширения:</h5>
                        <ul class="list-unstyled">
                            <?php foreach ($important_extensions as $ext): ?>
                                <li>
                                    <?php if (in_array($ext, $loaded)): ?>
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                    <?php else: ?>
                                        <i class="fas fa-times-circle text-danger me-2"></i>
                                    <?php endif; ?>
                                    <?php echo $ext; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5>Всего загружено: <?php echo count($loaded); ?></h5>
                        <div style="max-height: 200px; overflow-y: auto;">
                            <small>
                                <?php echo implode(', ', $loaded); ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Рекомендации по производительности -->
            <div class="content-card">
                <h3><i class="fas fa-lightbulb me-2"></i>Рекомендации по производительности</h3>
                <div class="row">
                    <div class="col-md-4">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-database me-2"></i>База данных</h6>
                            <small>Регулярно оптимизируйте таблицы и создавайте индексы для часто используемых запросов.</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="alert alert-warning">
                            <h6><i class="fas fa-file-archive me-2"></i>Кэширование</h6>
                            <small>Используйте кэширование для ускорения загрузки страниц и снижения нагрузки на сервер.</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="alert alert-success">
                            <h6><i class="fas fa-shield-alt me-2"></i>Безопасность</h6>
                            <small>Регулярно обновляйте PHP и все используемые библиотеки для обеспечения безопасности.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Автообновление времени
        setInterval(function() {
            const now = new Date();
            const timeString = now.toTimeString().split(' ')[0];
            document.querySelector('[data-time]')?.textContent = `Время работы: ${timeString}`;
        }, 1000);
    </script>
</body>
</html> 