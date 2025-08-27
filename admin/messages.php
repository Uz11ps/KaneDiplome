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

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$success = '';
$error = '';

// Отметить как прочитанное
if ($action === 'read' && $id) {
    $db->query("UPDATE contact_messages SET is_read = 1 WHERE id = ?", [$id]);
    $success = 'Сообщение отмечено как прочитанное';
    $action = 'list';
}

// Удалить сообщение
if ($action === 'delete' && $id) {
    if ($db->query("DELETE FROM contact_messages WHERE id = ?", [$id])) {
        $success = 'Сообщение удалено';
    } else {
        $error = 'Ошибка при удалении сообщения';
    }
    $action = 'list';
}

// Ответить на сообщение
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'reply') {
    $reply_text = trim($_POST['reply_text'] ?? '');
    
    if (!empty($reply_text)) {
        // Получаем данные оригинального сообщения
        $original = $db->selectOne("SELECT * FROM contact_messages WHERE id = ?", [$id]);
        
        if ($original) {
            // В реальном проекте здесь был бы код отправки email
            // Пока просто обновляем статус
            $db->query("UPDATE contact_messages SET is_replied = 1, replied_at = NOW(), reply_text = ? WHERE id = ?", 
                      [$reply_text, $id]);
            $success = 'Ответ сохранен';
        }
    } else {
        $error = 'Введите текст ответа';
    }
}

// Получаем сообщения
if ($action === 'list') {
    $page = $_GET['page'] ?? 1;
    $limit = 20;
    $offset = ($page - 1) * $limit;
    
    $total = $db->selectOne("SELECT COUNT(*) as count FROM contact_messages")['count'];
    $total_pages = ceil($total / $limit);
    
    $messages = $db->select("
        SELECT * FROM contact_messages 
        ORDER BY created_at DESC 
        LIMIT ? OFFSET ?
    ", [$limit, $offset]);
}

// Просмотр сообщения
if ($action === 'view' && $id) {
    $message = $db->selectOne("SELECT * FROM contact_messages WHERE id = ?", [$id]);
    if (!$message) {
        $error = 'Сообщение не найдено';
        $action = 'list';
    } else {
        // Отмечаем как прочитанное
        if (!$message['is_read']) {
            $db->query("UPDATE contact_messages SET is_read = 1 WHERE id = ?", [$id]);
        }
    }
}

$page_title = 'Сообщения';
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
        
        .content-card {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .message-item {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        
        .message-item:hover {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .message-unread {
            border-left: 4px solid #007bff;
            background-color: #f8f9ff;
        }
        
        .message-status {
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-unread { background: #cce5ff; color: #004085; }
        .status-read { background: #d4edda; color: #155724; }
        .status-replied { background: #fff3cd; color: #856404; }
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
            <li><a href="messages.php" class="active"><i class="fas fa-envelope me-2"></i>Сообщения</a></li>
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
            <h1 class="mb-0">Сообщения</h1>
            <div class="d-flex align-items-center">
                <?php if ($action === 'view'): ?>
                    <a href="messages.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>К списку
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Основная область -->
        <div class="p-4">
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($action === 'list'): ?>
                <!-- Список сообщений -->
                <div class="content-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold mb-0">Список сообщений</h3>
                        <span class="badge bg-primary">Всего: <?php echo $total; ?></span>
                    </div>
                    
                    <?php if (empty($messages)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-envelope-open text-muted mb-3" style="font-size: 4rem;"></i>
                            <h5 class="text-muted">Сообщения отсутствуют</h5>
                            <p class="text-muted">Новые сообщения появятся здесь</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($messages as $msg): ?>
                            <div class="message-item <?php echo !$msg['is_read'] ? 'message-unread' : ''; ?>">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h6 class="fw-bold mb-1">
                                            <?php echo htmlspecialchars($msg['name']); ?>
                                            <small class="text-muted">
                                                (<?php echo htmlspecialchars($msg['email']); ?>)
                                            </small>
                                        </h6>
                                        <p class="mb-1"><?php echo htmlspecialchars($msg['subject'] ?: 'Без темы'); ?></p>
                                        <p class="text-muted small mb-0">
                                            <?php echo htmlspecialchars(substr($msg['message'], 0, 100)) . '...'; ?>
                                        </p>
                                    </div>
                                    
                                    <div class="col-md-2 text-center">
                                        <span class="message-status status-<?php echo $msg['is_replied'] ? 'replied' : ($msg['is_read'] ? 'read' : 'unread'); ?>">
                                            <?php 
                                            echo $msg['is_replied'] ? 'Отвечено' : ($msg['is_read'] ? 'Прочитано' : 'Новое');
                                            ?>
                                        </span>
                                        <div class="small text-muted mt-1">
                                            <?php echo date('d.m.Y H:i', strtotime($msg['created_at'])); ?>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-2 text-end">
                                        <div class="btn-group">
                                            <a href="messages.php?action=view&id=<?php echo $msg['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="messages.php?action=delete&id=<?php echo $msg['id']; ?>" 
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Удалить это сообщение?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <!-- Пагинация -->
                        <?php if ($total_pages > 1): ?>
                            <nav aria-label="Пагинация сообщений" class="mt-4">
                                <ul class="pagination justify-content-center">
                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                        </li>
                                    <?php endfor; ?>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                
            <?php elseif ($action === 'view'): ?>
                <!-- Просмотр сообщения -->
                <div class="content-card">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h3 class="fw-bold mb-2"><?php echo htmlspecialchars($message['subject'] ?: 'Без темы'); ?></h3>
                            <div class="text-muted">
                                <strong>От:</strong> <?php echo htmlspecialchars($message['name']); ?> 
                                (<?php echo htmlspecialchars($message['email']); ?>)
                                <br>
                                <strong>Телефон:</strong> <?php echo htmlspecialchars($message['phone'] ?: 'Не указан'); ?>
                                <br>
                                <strong>Дата:</strong> <?php echo date('d.m.Y H:i', strtotime($message['created_at'])); ?>
                                <br>
                                <strong>IP:</strong> <?php echo htmlspecialchars($message['ip_address']); ?>
                            </div>
                        </div>
                        
                        <span class="message-status status-<?php echo $message['is_replied'] ? 'replied' : ($message['is_read'] ? 'read' : 'unread'); ?>">
                            <?php 
                            echo $message['is_replied'] ? 'Отвечено' : ($message['is_read'] ? 'Прочитано' : 'Новое');
                            ?>
                        </span>
                    </div>
                    
                    <div class="bg-light p-4 rounded mb-4">
                        <h5>Сообщение:</h5>
                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
                    </div>
                    
                    <?php if ($message['is_replied'] && $message['reply_text']): ?>
                        <div class="bg-success bg-opacity-10 p-4 rounded mb-4">
                            <h5 class="text-success">Ваш ответ:</h5>
                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($message['reply_text'])); ?></p>
                            <small class="text-muted">
                                Отправлено: <?php echo date('d.m.Y H:i', strtotime($message['replied_at'])); ?>
                            </small>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Форма ответа -->
                    <div class="border-top pt-4">
                        <h5>Ответить на сообщение:</h5>
                        <form method="POST" action="messages.php?action=reply&id=<?php echo $message['id']; ?>">
                            <div class="mb-3">
                                <textarea class="form-control" name="reply_text" rows="5" 
                                          placeholder="Введите ваш ответ..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-reply me-2"></i>Отправить ответ
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 