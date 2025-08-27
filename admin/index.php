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

// Получаем статистику
$stats = [
    'users' => $db->selectOne("SELECT COUNT(*) as count FROM users")['count'],
    'news' => $db->selectOne("SELECT COUNT(*) as count FROM news")['count'],
    'messages' => $db->selectOne("SELECT COUNT(*) as count FROM contact_messages")['count'],
    'pages' => $db->selectOne("SELECT COUNT(*) as count FROM pages")['count']
];

$page_title = 'Административная панель';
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
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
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
        
        .stats-card {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
        }
        
        .chart-container {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
            <li><a href="index.php" class="active"><i class="fas fa-home me-2"></i>Главная</a></li>
            <li><a href="content.php"><i class="fas fa-edit me-2"></i>Управление контентом</a></li>
            <li><a href="news.php"><i class="fas fa-newspaper me-2"></i>Новости</a></li>
            <li><a href="users.php"><i class="fas fa-users me-2"></i>Пользователи</a></li>
            <li><a href="messages.php"><i class="fas fa-envelope me-2"></i>Сообщения</a></li>
            <li><a href="performance.php"><i class="fas fa-chart-line me-2"></i>Производительность</a></li>
            <li><a href="settings.php"><i class="fas fa-cog me-2"></i>Настройки</a></li>
            <li><a href="../index.php"><i class="fas fa-external-link-alt me-2"></i>На сайт</a></li>
            <li><a href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Выход</a></li>
        </ul>
    </nav>
    
    <!-- Основной контент -->
    <div class="admin-content">
        <!-- Хедер -->
        <div class="admin-header d-flex justify-content-between align-items-center">
            <h1 class="mb-0">Панель управления</h1>
            <div class="d-flex align-items-center">
                <span class="me-3">Добро пожаловать, <?php echo htmlspecialchars($currentUser['username']); ?>!</span>
                <img src="../assets/images/avatar-placeholder.png" alt="Avatar" class="rounded-circle" width="40" height="40" 
                     onerror="this.src='data:image/svg+xml,<svg xmlns=&quot;http://www.w3.org/2000/svg&quot; viewBox=&quot;0 0 100 100&quot;><circle cx=&quot;50&quot; cy=&quot;50&quot; r=&quot;40&quot; fill=&quot;%23007bff&quot;/><text x=&quot;50&quot; y=&quot;60&quot; text-anchor=&quot;middle&quot; fill=&quot;white&quot; font-size=&quot;40&quot;><?php echo strtoupper(substr($currentUser['username'], 0, 1)); ?></text></svg>'">
            </div>
        </div>
        
        <!-- Основная область -->
        <div class="p-4">
            <!-- Статистика -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stats-card text-center">
                        <i class="fas fa-users text-primary mb-3" style="font-size: 3rem;"></i>
                        <h3 class="fw-bold text-primary"><?php echo $stats['users']; ?></h3>
                        <p class="text-muted mb-0">Пользователей</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stats-card text-center">
                        <i class="fas fa-newspaper text-success mb-3" style="font-size: 3rem;"></i>
                        <h3 class="fw-bold text-success"><?php echo $stats['news']; ?></h3>
                        <p class="text-muted mb-0">Новостей</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stats-card text-center">
                        <i class="fas fa-envelope text-warning mb-3" style="font-size: 3rem;"></i>
                        <h3 class="fw-bold text-warning"><?php echo $stats['messages']; ?></h3>
                        <p class="text-muted mb-0">Сообщений</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stats-card text-center">
                        <i class="fas fa-file-alt text-info mb-3" style="font-size: 3rem;"></i>
                        <h3 class="fw-bold text-info"><?php echo $stats['pages']; ?></h3>
                        <p class="text-muted mb-0">Страниц</p>
                    </div>
                </div>
            </div>
            
            <!-- График нагрузочного тестирования -->
            <div class="row mb-4">
                <div class="col-lg-8">
                    <div class="chart-container">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-chart-line me-2 text-primary"></i>
                            Результаты нагрузочного тестирования
                        </h5>
                        <canvas id="performanceChart" width="400" height="200"></canvas>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="chart-container h-100">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-server me-2 text-success"></i>
                            Статус сервера
                        </h5>
                        <div class="server-metrics">
                            <div class="metric-item mb-3">
                                <div class="d-flex justify-content-between">
                                    <span>CPU Usage</span>
                                    <span class="fw-bold text-warning">45%</span>
                                </div>
                                <div class="progress mt-1">
                                    <div class="progress-bar bg-warning" style="width: 45%"></div>
                                </div>
                            </div>
                            
                            <div class="metric-item mb-3">
                                <div class="d-flex justify-content-between">
                                    <span>Memory</span>
                                    <span class="fw-bold text-info">68%</span>
                                </div>
                                <div class="progress mt-1">
                                    <div class="progress-bar bg-info" style="width: 68%"></div>
                                </div>
                            </div>
                            
                            <div class="metric-item mb-3">
                                <div class="d-flex justify-content-between">
                                    <span>Disk Space</span>
                                    <span class="fw-bold text-success">32%</span>
                                </div>
                                <div class="progress mt-1">
                                    <div class="progress-bar bg-success" style="width: 32%"></div>
                                </div>
                            </div>
                            
                            <div class="metric-item">
                                <div class="d-flex justify-content-between">
                                    <span>Network</span>
                                    <span class="fw-bold text-primary">78%</span>
                                </div>
                                <div class="progress mt-1">
                                    <div class="progress-bar bg-primary" style="width: 78%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Быстрые действия -->
            <div class="row">
                <div class="col-12">
                    <div class="chart-container">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-bolt me-2 text-warning"></i>
                            Быстрые действия
                        </h5>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <a href="content.php?action=create" class="btn btn-primary w-100 py-3">
                                    <i class="fas fa-plus fs-4 d-block mb-2"></i>
                                    Создать контент
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="news.php?action=create" class="btn btn-success w-100 py-3">
                                    <i class="fas fa-newspaper fs-4 d-block mb-2"></i>
                                    Добавить новость
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="messages.php" class="btn btn-warning w-100 py-3">
                                    <i class="fas fa-envelope fs-4 d-block mb-2"></i>
                                    Просмотреть сообщения
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="settings.php" class="btn btn-info w-100 py-3">
                                    <i class="fas fa-cog fs-4 d-block mb-2"></i>
                                    Настройки
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // График нагрузочного тестирования
        const ctx = document.getElementById('performanceChart').getContext('2d');
        const performanceChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00', '24:00'],
                datasets: [{
                    label: 'Время отклика (мс)',
                    data: [120, 95, 180, 250, 210, 150, 110],
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Загрузка CPU (%)',
                    data: [45, 35, 65, 80, 70, 55, 40],
                    borderColor: '#ffc107',
                    backgroundColor: 'rgba(255, 193, 7, 0.1)',
                    tension: 0.4,
                    fill: false
                }, {
                    label: 'Количество запросов/сек',
                    data: [1200, 800, 1800, 2200, 1900, 1400, 1000],
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4,
                    fill: false,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Мониторинг производительности за 24 часа'
                    },
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Время отклика (мс) / CPU (%)'
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Запросы/сек'
                        },
                        grid: {
                            drawOnChartArea: false,
                        },
                    }
                }
            }
        });
        
        // Автообновление метрик каждые 30 секунд
        setInterval(function() {
            // Симуляция изменения метрик
            const metrics = document.querySelectorAll('.metric-item .progress-bar');
            metrics.forEach(metric => {
                const newValue = Math.floor(Math.random() * 100);
                metric.style.width = newValue + '%';
                metric.parentElement.previousElementSibling.querySelector('.fw-bold').textContent = newValue + '%';
            });
        }, 30000);
    </script>
</body>
</html> 