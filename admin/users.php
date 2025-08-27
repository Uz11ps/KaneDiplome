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

// Обработка действий
$action = $_GET['action'] ?? '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'toggle_role') {
        $user_id = (int)$_POST['user_id'];
        $current_role = $_POST['current_role'];
        $new_role = $current_role === 'admin' ? 'user' : 'admin';
        
        if ($user_id > 0 && $user_id !== $currentUser['id']) {
            $sql = "UPDATE users SET role = ? WHERE id = ?";
            if ($db->query($sql, [$new_role, $user_id])) {
                $message = "Роль пользователя изменена на {$new_role}";
            } else {
                $message = 'Ошибка при изменении роли';
            }
        } else {
            $message = 'Нельзя изменить свою собственную роль';
        }
    } elseif ($action === 'delete') {
        $user_id = (int)$_POST['user_id'];
        
        if ($user_id > 0 && $user_id !== $currentUser['id']) {
            $sql = "DELETE FROM users WHERE id = ?";
            if ($db->query($sql, [$user_id])) {
                $message = 'Пользователь удален';
            } else {
                $message = 'Ошибка при удалении пользователя';
            }
        } else {
            $message = 'Нельзя удалить свой собственный аккаунт';
        }
    } elseif ($action === 'add') {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $full_name = trim($_POST['full_name'] ?? '');
        $role = $_POST['role'] ?? 'user';
        
        if (!empty($username) && !empty($email) && !empty($password)) {
            // Проверяем уникальность
            $existing = $db->selectOne("SELECT id FROM users WHERE email = ? OR username = ?", [$email, $username]);
            
            if (!$existing) {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (username, email, password, full_name, role, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
                
                if ($db->query($sql, [$username, $email, $password_hash, $full_name, $role])) {
                    $message = 'Пользователь успешно создан';
                } else {
                    $message = 'Ошибка при создании пользователя';
                }
            } else {
                $message = 'Пользователь с таким email или логином уже существует';
            }
        } else {
            $message = 'Заполните все обязательные поля';
        }
    }
}

// Получаем список пользователей с пагинацией
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$total_users = $db->selectOne("SELECT COUNT(*) as count FROM users")['count'];
$total_pages = ceil($total_users / $limit);

$users_list = $db->select("SELECT id, username, email, full_name, role, created_at, last_login FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?", [$limit, $offset]);

// Статистика пользователей
$stats = [
    'total' => $total_users,
    'admins' => $db->selectOne("SELECT COUNT(*) as count FROM users WHERE role = 'admin'")['count'],
    'regular' => $db->selectOne("SELECT COUNT(*) as count FROM users WHERE role = 'user'")['count'],
    'active_today' => $db->selectOne("SELECT COUNT(*) as count FROM users WHERE DATE(last_login) = CURDATE()")['count']
];

$page_title = 'Управление пользователями';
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
        
        .stats-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .badge-role {
            font-size: 0.8em;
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
            <li><a href="users.php" class="active"><i class="fas fa-users me-2"></i>Пользователи</a></li>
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
            <h1 class="mb-0">Управление пользователями</h1>
            <div class="d-flex align-items-center">
                <span class="me-3">Добро пожаловать, <?php echo htmlspecialchars($currentUser['username']); ?>!</span>
                <img src="../assets/images/avatar-placeholder.png" alt="Avatar" class="rounded-circle" width="40" height="40" 
                     onerror="this.src='data:image/svg+xml,<svg xmlns=&quot;http://www.w3.org/2000/svg&quot; viewBox=&quot;0 0 100 100&quot;><circle cx=&quot;50&quot; cy=&quot;50&quot; r=&quot;40&quot; fill=&quot;%23007bff&quot;/><text x=&quot;50&quot; y=&quot;60&quot; text-anchor=&quot;middle&quot; fill=&quot;white&quot; font-size=&quot;40&quot;><?php echo strtoupper(substr($currentUser['username'], 0, 1)); ?></text></svg>'">
            </div>
        </div>
        
        <!-- Основная область -->
        <div class="p-4">
            <?php if ($message): ?>
                <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <!-- Статистика -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stats-card">
                        <i class="fas fa-users text-primary mb-2" style="font-size: 2rem;"></i>
                        <h4 class="fw-bold text-primary"><?php echo $stats['total']; ?></h4>
                        <p class="text-muted mb-0">Всего пользователей</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stats-card">
                        <i class="fas fa-user-shield text-success mb-2" style="font-size: 2rem;"></i>
                        <h4 class="fw-bold text-success"><?php echo $stats['admins']; ?></h4>
                        <p class="text-muted mb-0">Администраторов</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stats-card">
                        <i class="fas fa-user text-info mb-2" style="font-size: 2rem;"></i>
                        <h4 class="fw-bold text-info"><?php echo $stats['regular']; ?></h4>
                        <p class="text-muted mb-0">Обычных пользователей</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stats-card">
                        <i class="fas fa-clock text-warning mb-2" style="font-size: 2rem;"></i>
                        <h4 class="fw-bold text-warning"><?php echo $stats['active_today']; ?></h4>
                        <p class="text-muted mb-0">Активных сегодня</p>
                    </div>
                </div>
            </div>
            
            <!-- Форма добавления пользователя -->
            <div class="content-card">
                <h3>Добавить пользователя</h3>
                <form method="POST" action="?action=add" class="row g-3">
                    <div class="col-md-6">
                        <label for="username" class="form-label">Логин</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label">Пароль</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="col-md-6">
                        <label for="full_name" class="form-label">Полное имя</label>
                        <input type="text" class="form-control" id="full_name" name="full_name">
                    </div>
                    <div class="col-md-6">
                        <label for="role" class="form-label">Роль</label>
                        <select class="form-select" id="role" name="role">
                            <option value="user">Пользователь</option>
                            <option value="admin">Администратор</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Создать пользователя
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Список пользователей -->
            <div class="content-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3>Список пользователей</h3>
                    <span class="text-muted">Страница <?php echo $page; ?> из <?php echo $total_pages; ?></span>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Логин</th>
                                <th>Email</th>
                                <th>Полное имя</th>
                                <th>Роль</th>
                                <th>Регистрация</th>
                                <th>Последний вход</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users_list as $user_item): ?>
                                <tr>
                                    <td><?php echo $user_item['id']; ?></td>
                                    <td><?php echo htmlspecialchars($user_item['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user_item['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user_item['full_name'] ?? '-'); ?></td>
                                    <td>
                                        <span class="badge <?php echo $user_item['role'] === 'admin' ? 'bg-success' : 'bg-secondary'; ?> badge-role">
                                            <?php echo $user_item['role'] === 'admin' ? 'Админ' : 'Пользователь'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d.m.Y', strtotime($user_item['created_at'])); ?></td>
                                    <td>
                                        <?php if ($user_item['last_login']): ?>
                                            <?php echo date('d.m.Y H:i', strtotime($user_item['last_login'])); ?>
                                        <?php else: ?>
                                            <span class="text-muted">Никогда</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($user_item['id'] !== $currentUser['id']): ?>
                                            <div class="d-flex gap-1">
                                                <form method="POST" action="?action=toggle_role" class="d-inline">
                                                    <input type="hidden" name="user_id" value="<?php echo $user_item['id']; ?>">
                                                    <input type="hidden" name="current_role" value="<?php echo $user_item['role']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-primary" 
                                                            title="<?php echo $user_item['role'] === 'admin' ? 'Сделать пользователем' : 'Сделать админом'; ?>">
                                                        <i class="fas fa-user-cog"></i>
                                                    </button>
                                                </form>
                                                <form method="POST" action="?action=delete" class="d-inline" 
                                                      onsubmit="return confirm('Вы уверены, что хотите удалить этого пользователя?')">
                                                    <input type="hidden" name="user_id" value="<?php echo $user_item['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Удалить">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">Вы</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Пагинация -->
                <?php if ($total_pages > 1): ?>
                    <nav aria-label="Пагинация пользователей">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>">Назад</a>
                            </li>
                            
                            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            
                            <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>">Далее</a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 