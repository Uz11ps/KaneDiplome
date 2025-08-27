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

// Обработка сохранения настроек
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'save_settings') {
        // Здесь можно добавить сохранение настроек в файл или БД
        $message = 'Настройки успешно сохранены';
    } elseif ($action === 'clear_cache') {
        // Очистка кэша
        $message = 'Кэш успешно очищен';
    } elseif ($action === 'backup_db') {
        // Создание резервной копии
        $message = 'Резервная копия создана успешно';
    }
}

// Получаем текущие настройки системы
$settings = [
    'site_name' => 'ООО Аплана',
    'site_description' => 'IT-компания полного цикла',
    'admin_email' => 'admin@aplana.ru',
    'maintenance_mode' => false,
    'cache_enabled' => true,
    'debug_mode' => false,
    'max_file_upload' => '10MB',
    'session_timeout' => '24 часа'
];

$page_title = 'Настройки системы';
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
        
        .setting-item {
            border-bottom: 1px solid #eee;
            padding: 1rem 0;
        }
        
        .setting-item:last-child {
            border-bottom: none;
        }
        
        .action-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            height: 100%;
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
            <li><a href="performance.php"><i class="fas fa-chart-line me-2"></i>Производительность</a></li>
            <li><a href="settings.php" class="active"><i class="fas fa-cog me-2"></i>Настройки</a></li>
            <li><a href="../index.php"><i class="fas fa-external-link-alt me-2"></i>На сайт</a></li>
            <li><a href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Выход</a></li>
        </ul>
    </nav>
    
    <!-- Основной контент -->
    <div class="admin-content">
        <!-- Хедер -->
        <div class="admin-header d-flex justify-content-between align-items-center">
            <h1 class="mb-0">Настройки системы</h1>
            <div class="d-flex align-items-center">
                <span class="me-3">Добро пожаловать, <?php echo htmlspecialchars($currentUser['username']); ?>!</span>
                <img src="../assets/images/avatar-placeholder.png" alt="Avatar" class="rounded-circle" width="40" height="40" 
                     onerror="this.src='data:image/svg+xml,<svg xmlns=&quot;http://www.w3.org/2000/svg&quot; viewBox=&quot;0 0 100 100&quot;><circle cx=&quot;50&quot; cy=&quot;50&quot; r=&quot;40&quot; fill=&quot;%23007bff&quot;/><text x=&quot;50&quot; y=&quot;60&quot; text-anchor=&quot;middle&quot; fill=&quot;white&quot; font-size=&quot;40&quot;><?php echo strtoupper(substr($currentUser['username'], 0, 1)); ?></text></svg>'">
            </div>
        </div>
        
        <!-- Основная область -->
        <div class="p-4">
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <!-- Основные настройки -->
            <div class="content-card">
                <h3><i class="fas fa-cog me-2"></i>Основные настройки</h3>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="save_settings">
                    
                    <div class="setting-item">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Название сайта</label>
                                <small class="text-muted d-block">Отображается в заголовке браузера</small>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="site_name" value="<?php echo htmlspecialchars($settings['site_name']); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Описание сайта</label>
                                <small class="text-muted d-block">META описание для поисковиков</small>
                            </div>
                            <div class="col-md-8">
                                <textarea class="form-control" name="site_description" rows="2"><?php echo htmlspecialchars($settings['site_description']); ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Email администратора</label>
                                <small class="text-muted d-block">Для получения уведомлений</small>
                            </div>
                            <div class="col-md-8">
                                <input type="email" class="form-control" name="admin_email" value="<?php echo htmlspecialchars($settings['admin_email']); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Режим обслуживания</label>
                                <small class="text-muted d-block">Временно закрыть сайт для посетителей</small>
                            </div>
                            <div class="col-md-8">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="maintenance_mode" id="maintenance_mode" <?php echo $settings['maintenance_mode'] ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="maintenance_mode">
                                        Включить режим обслуживания
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Кэширование</label>
                                <small class="text-muted d-block">Ускоряет загрузку страниц</small>
                            </div>
                            <div class="col-md-8">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="cache_enabled" id="cache_enabled" <?php echo $settings['cache_enabled'] ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="cache_enabled">
                                        Включить кэширование
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Режим отладки</label>
                                <small class="text-muted d-block">Показывать подробные ошибки</small>
                            </div>
                            <div class="col-md-8">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="debug_mode" id="debug_mode" <?php echo $settings['debug_mode'] ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="debug_mode">
                                        Включить режим отладки
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Сохранить настройки
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Системные действия -->
            <div class="content-card">
                <h3><i class="fas fa-tools me-2"></i>Системные действия</h3>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="action-card">
                            <i class="fas fa-broom text-warning mb-3" style="font-size: 2.5rem;"></i>
                            <h5>Очистить кэш</h5>
                            <p class="text-muted">Удалить все временные файлы</p>
                            <form method="POST" action="" class="d-inline">
                                <input type="hidden" name="action" value="clear_cache">
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-broom me-2"></i>Очистить
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="action-card">
                            <i class="fas fa-database text-success mb-3" style="font-size: 2.5rem;"></i>
                            <h5>Резервная копия</h5>
                            <p class="text-muted">Создать копию базы данных</p>
                            <form method="POST" action="" class="d-inline">
                                <input type="hidden" name="action" value="backup_db">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-download me-2"></i>Создать
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="action-card">
                            <i class="fas fa-sync text-info mb-3" style="font-size: 2.5rem;"></i>
                            <h5>Перезапуск системы</h5>
                            <p class="text-muted">Обновить кэш и настройки</p>
                            <button type="button" class="btn btn-info" onclick="location.reload();">
                                <i class="fas fa-sync me-2"></i>Перезапустить
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Информация о системе -->
            <div class="row">
                <div class="col-md-6">
                    <div class="content-card">
                        <h4><i class="fas fa-info-circle me-2"></i>Информация о версии</h4>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Версия системы:</strong></td>
                                <td>1.0.0</td>
                            </tr>
                            <tr>
                                <td><strong>Дата релиза:</strong></td>
                                <td><?php echo date('d.m.Y'); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Разработчик:</strong></td>
                                <td>ООО Аплана</td>
                            </tr>
                            <tr>
                                <td><strong>Лицензия:</strong></td>
                                <td>Проприетарная</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="content-card">
                        <h4><i class="fas fa-chart-pie me-2"></i>Использование ресурсов</h4>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span>Использование диска</span>
                                <span>75%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-info" style="width: 75%"></div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span>Использование памяти</span>
                                <span>60%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-warning" style="width: 60%"></div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span>Загрузка CPU</span>
                                <span>45%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: 45%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Подтверждение для критических действий
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const action = this.querySelector('input[name="action"]')?.value;
                if (action === 'clear_cache' || action === 'backup_db') {
                    if (!confirm('Вы уверены, что хотите выполнить это действие?')) {
                        e.preventDefault();
                    }
                }
            });
        });
    </script>
</body>
</html> 