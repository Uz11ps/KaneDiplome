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
    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $excerpt = trim($_POST['excerpt'] ?? '');
        
        if (!empty($title) && !empty($content)) {
            $sql = "INSERT INTO news (title, content, excerpt, author_id, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())";
            if ($db->query($sql, [$title, $content, $excerpt, $currentUser['id']])) {
                $message = 'Новость успешно добавлена';
            } else {
                $message = 'Ошибка при добавлении новости';
            }
        }
    } elseif ($action === 'edit') {
        $id = (int)$_POST['id'];
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $excerpt = trim($_POST['excerpt'] ?? '');
        
        if (!empty($title) && !empty($content) && $id > 0) {
            $sql = "UPDATE news SET title = ?, content = ?, excerpt = ?, updated_at = NOW() WHERE id = ?";
            if ($db->query($sql, [$title, $content, $excerpt, $id])) {
                $message = 'Новость успешно обновлена';
            } else {
                $message = 'Ошибка при обновлении новости';
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        if ($id > 0) {
            $sql = "DELETE FROM news WHERE id = ?";
            if ($db->query($sql, [$id])) {
                $message = 'Новость успешно удалена';
            } else {
                $message = 'Ошибка при удалении новости';
            }
        }
    }
}

// Получаем список новостей
$news_list = $db->select("SELECT n.*, u.username as author_name FROM news n LEFT JOIN users u ON n.author_id = u.id ORDER BY n.created_at DESC");

// Получаем новость для редактирования
$edit_news = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $edit_id = (int)$_GET['id'];
    $edit_news = $db->selectOne("SELECT * FROM news WHERE id = ?", [$edit_id]);
}

$page_title = 'Управление новостями';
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
        
        .news-item {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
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
            <li><a href="news.php" class="active"><i class="fas fa-newspaper me-2"></i>Новости</a></li>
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
            <h1 class="mb-0">Управление новостями</h1>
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
            
            <!-- Форма добавления/редактирования новости -->
            <div class="content-card">
                <h3><?php echo $edit_news ? 'Редактировать новость' : 'Добавить новость'; ?></h3>
                <form method="POST" action="?action=<?php echo $edit_news ? 'edit' : 'add'; ?>">
                    <?php if ($edit_news): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_news['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Заголовок</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?php echo htmlspecialchars($edit_news['title'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="excerpt" class="form-label">Краткое описание</label>
                        <textarea class="form-control" id="excerpt" name="excerpt" rows="2"><?php echo htmlspecialchars($edit_news['excerpt'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="content" class="form-label">Содержание</label>
                        <textarea class="form-control" id="content" name="content" rows="10" required><?php echo htmlspecialchars($edit_news['content'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i><?php echo $edit_news ? 'Обновить' : 'Добавить'; ?>
                        </button>
                        <?php if ($edit_news): ?>
                            <a href="news.php" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Отмена
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Список новостей -->
            <div class="content-card">
                <h3>Список новостей</h3>
                <?php if (empty($news_list)): ?>
                    <p class="text-muted">Новостей пока нет</p>
                <?php else: ?>
                    <?php foreach ($news_list as $news): ?>
                        <div class="news-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h5 class="mb-2"><?php echo htmlspecialchars($news['title']); ?></h5>
                                    <?php if (!empty($news['excerpt'])): ?>
                                        <p class="text-muted mb-2"><?php echo htmlspecialchars($news['excerpt']); ?></p>
                                    <?php endif; ?>
                                    <small class="text-muted">
                                        Автор: <?php echo htmlspecialchars($news['author_name'] ?? 'Неизвестен'); ?> | 
                                        Создано: <?php echo date('d.m.Y H:i', strtotime($news['created_at'])); ?>
                                        <?php if ($news['updated_at'] !== $news['created_at']): ?>
                                            | Обновлено: <?php echo date('d.m.Y H:i', strtotime($news['updated_at'])); ?>
                                        <?php endif; ?>
                                    </small>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="?action=edit&id=<?php echo $news['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="?action=delete" class="d-inline" 
                                          onsubmit="return confirm('Вы уверены, что хотите удалить эту новость?')">
                                        <input type="hidden" name="id" value="<?php echo $news['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 