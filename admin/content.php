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

// Обработка создания/редактирования
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $content = $_POST['content'] ?? '';
    $meta_description = trim($_POST['meta_description'] ?? '');
    $status = $_POST['status'] ?? 'draft';
    
    if (empty($title) || empty($content)) {
        $error = 'Заполните все обязательные поля';
    } else {
        // Генерируем slug если не указан
        if (empty($slug)) {
            $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($title));
            $slug = trim($slug, '-');
        }
        
        if ($action === 'create') {
            $sql = "INSERT INTO pages (title, slug, content, meta_description, status, author_id, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW())";
            $params = [$title, $slug, $content, $meta_description, $status, $currentUser['id']];
        } else {
            $sql = "UPDATE pages SET title = ?, slug = ?, content = ?, meta_description = ?, status = ?, updated_at = NOW() 
                    WHERE id = ?";
            $params = [$title, $slug, $content, $meta_description, $status, $id];
        }
        
        if ($db->query($sql, $params)) {
            $success = $action === 'create' ? 'Страница успешно создана' : 'Страница успешно обновлена';
        } else {
            $error = 'Ошибка при сохранении страницы';
        }
    }
}

// Удаление страницы
if ($action === 'delete' && $id) {
    if ($db->query("DELETE FROM pages WHERE id = ?", [$id])) {
        $success = 'Страница успешно удалена';
        $action = 'list';
    } else {
        $error = 'Ошибка при удалении страницы';
    }
}

// Получаем данные для редактирования
$page_data = null;
if ($action === 'edit' && $id) {
    $page_data = $db->selectOne("SELECT * FROM pages WHERE id = ?", [$id]);
    if (!$page_data) {
        $error = 'Страница не найдена';
        $action = 'list';
    }
}

// Получаем список страниц
if ($action === 'list') {
    $pages = $db->select("
        SELECT p.*, u.username as author_name 
        FROM pages p 
        LEFT JOIN users u ON p.author_id = u.id 
        ORDER BY p.created_at DESC
    ");
}

$page_title = 'Управление контентом';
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
        
        .page-status {
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-published { background: #d4edda; color: #155724; }
        .status-draft { background: #fff3cd; color: #856404; }
        .status-archived { background: #f8d7da; color: #721c24; }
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
            <li><a href="content.php" class="active"><i class="fas fa-edit me-2"></i>Управление контентом</a></li>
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
            <h1 class="mb-0">Управление контентом</h1>
            <div class="d-flex align-items-center">
                <?php if ($action === 'list'): ?>
                    <a href="content.php?action=create" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Создать страницу
                    </a>
                <?php else: ?>
                    <a href="content.php" class="btn btn-secondary">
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
                <!-- Список страниц -->
                <div class="content-card">
                    <h3 class="fw-bold mb-4">Список страниц</h3>
                    
                    <?php if (empty($pages)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-file-alt text-muted mb-3" style="font-size: 4rem;"></i>
                            <h5 class="text-muted">Страницы пока отсутствуют</h5>
                            <p class="text-muted">Создайте первую страницу для сайта</p>
                            <a href="content.php?action=create" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Создать страницу
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Заголовок</th>
                                        <th>Slug</th>
                                        <th>Статус</th>
                                        <th>Автор</th>
                                        <th>Дата создания</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pages as $page): ?>
                                        <tr>
                                            <td class="fw-semibold"><?php echo htmlspecialchars($page['title']); ?></td>
                                            <td><code><?php echo htmlspecialchars($page['slug']); ?></code></td>
                                            <td>
                                                <span class="page-status status-<?php echo $page['status']; ?>">
                                                    <?php 
                                                    echo $page['status'] === 'published' ? 'Опубликовано' : 
                                                         ($page['status'] === 'draft' ? 'Черновик' : 'Архив');
                                                    ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($page['author_name'] ?? 'Неизвестно'); ?></td>
                                            <td><?php echo date('d.m.Y H:i', strtotime($page['created_at'])); ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="content.php?action=edit&id=<?php echo $page['id']; ?>" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="content.php?action=delete&id=<?php echo $page['id']; ?>" 
                                                       class="btn btn-sm btn-outline-danger"
                                                       onclick="return confirm('Удалить эту страницу?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
                
            <?php else: ?>
                <!-- Форма создания/редактирования -->
                <div class="content-card">
                    <h3 class="fw-bold mb-4">
                        <?php echo $action === 'create' ? 'Создание страницы' : 'Редактирование страницы'; ?>
                    </h3>
                    
                    <form method="POST" id="contentForm">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="title" class="form-label fw-semibold">Заголовок *</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo htmlspecialchars($page_data['title'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label fw-semibold">Статус</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="draft" <?php echo ($page_data['status'] ?? '') === 'draft' ? 'selected' : ''; ?>>Черновик</option>
                                    <option value="published" <?php echo ($page_data['status'] ?? '') === 'published' ? 'selected' : ''; ?>>Опубликовано</option>
                                    <option value="archived" <?php echo ($page_data['status'] ?? '') === 'archived' ? 'selected' : ''; ?>>Архив</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="slug" class="form-label fw-semibold">URL (slug)</label>
                                <input type="text" class="form-control" id="slug" name="slug" 
                                       value="<?php echo htmlspecialchars($page_data['slug'] ?? ''); ?>"
                                       placeholder="auto-generate-from-title">
                                <small class="text-muted">Оставьте пустым для автогенерации</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="meta_description" class="form-label fw-semibold">Мета описание</label>
                                <input type="text" class="form-control" id="meta_description" name="meta_description" 
                                       value="<?php echo htmlspecialchars($page_data['meta_description'] ?? ''); ?>"
                                       placeholder="Краткое описание для поисковых систем">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="content" class="form-label fw-semibold">Содержимое *</label>
                            <textarea class="form-control" id="content" name="content" rows="20" required><?php echo htmlspecialchars($page_data['content'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>
                                <?php echo $action === 'create' ? 'Создать страницу' : 'Сохранить изменения'; ?>
                            </button>
                            
                            <a href="content.php" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Отмена
                            </a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    
    <script>
        // Инициализация TinyMCE WYSIWYG редактора
        tinymce.init({
            selector: '#content',
            height: 500,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
            content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif; font-size: 14px; line-height: 1.6; }',
            language: 'ru',
            branding: false,
            menubar: true,
            statusbar: true,
            resize: true,
            automatic_uploads: true,
            file_picker_types: 'image',
            file_picker_callback: function (cb, value, meta) {
                const input = document.createElement('input');
                input.setAttribute('type', 'file');
                input.setAttribute('accept', 'image/*');

                input.addEventListener('change', (e) => {
                    const file = e.target.files[0];

                    const reader = new FileReader();
                    reader.addEventListener('load', () => {
                        const id = 'blobid' + (new Date()).getTime();
                        const blobCache = tinymce.activeEditor.editorUpload.blobCache;
                        const base64 = reader.result.split(',')[1];
                        const blobInfo = blobCache.create(id, file, base64);
                        blobCache.add(blobInfo);

                        cb(blobInfo.blobUri(), { title: file.name });
                    });
                    reader.readAsDataURL(file);
                });

                input.click();
            }
        });
        
        // Автогенерация slug из заголовка
        document.getElementById('title').addEventListener('input', function() {
            const slugField = document.getElementById('slug');
            if (!slugField.value || slugField.value === slugField.placeholder) {
                const slug = this.value
                    .toLowerCase()
                    .replace(/[а-я]/g, function(char) {
                        const map = {
                            'а': 'a', 'б': 'b', 'в': 'v', 'г': 'g', 'д': 'd', 'е': 'e', 'ё': 'yo',
                            'ж': 'zh', 'з': 'z', 'и': 'i', 'й': 'y', 'к': 'k', 'л': 'l', 'м': 'm',
                            'н': 'n', 'о': 'o', 'п': 'p', 'р': 'r', 'с': 's', 'т': 't', 'у': 'u',
                            'ф': 'f', 'х': 'h', 'ц': 'ts', 'ч': 'ch', 'ш': 'sh', 'щ': 'sch', 'ъ': '',
                            'ы': 'y', 'ь': '', 'э': 'e', 'ю': 'yu', 'я': 'ya'
                        };
                        return map[char] || char;
                    })
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
                
                slugField.placeholder = slug;
            }
        });
    </script>
</body>
</html> 