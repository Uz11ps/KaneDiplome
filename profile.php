<?php
require_once 'config/session.php';
require_once 'config/database.php';
require_once 'classes/User.php';
require_once 'classes/Database.php';

$user = new User();

// Проверяем авторизацию
if (!$user->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Получаем данные текущего пользователя
$currentUser = $user->getCurrentUser();
if (!$currentUser) {
    header('Location: login.php');
    exit;
}

$db = Database::getInstance();
$success = '';
$error = '';

// Обработка обновления профиля
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Валидация
    if (empty($full_name) || empty($email)) {
        $error = 'Заполните все обязательные поля';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Введите корректный email адрес';
    } elseif ($email !== $currentUser['email']) {
        // Проверяем, не занят ли новый email
        $existingUser = $db->selectOne("SELECT id FROM users WHERE email = ? AND id != ?", [$email, $currentUser['id']]);
        if ($existingUser) {
            $error = 'Пользователь с таким email уже существует';
        }
    }
    
    // Если указан новый пароль, проверяем старый
    if (!empty($new_password)) {
        if (empty($old_password)) {
            $error = 'Введите текущий пароль';
        } elseif (!password_verify($old_password, $currentUser['password'])) {
            $error = 'Неверный текущий пароль';
        } elseif (strlen($new_password) < 6) {
            $error = 'Новый пароль должен содержать минимум 6 символов';
        } elseif ($new_password !== $confirm_password) {
            $error = 'Пароли не совпадают';
        }
    }
    
    if (empty($error)) {
        $updateData = [
            'full_name' => $full_name,
            'email' => $email,
            'phone' => $phone,
            'bio' => $bio,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $params = array_values($updateData);
        $params[] = $currentUser['id'];
        
        $sql = "UPDATE users SET full_name = ?, email = ?, phone = ?, bio = ?, updated_at = ? WHERE id = ?";
        
        // Если изменяется пароль
        if (!empty($new_password)) {
            $updateData['password'] = password_hash($new_password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET full_name = ?, email = ?, phone = ?, bio = ?, updated_at = ?, password = ? WHERE id = ?";
            $params = array_values($updateData);
            $params[] = $currentUser['id'];
        }
        
        if ($db->query($sql, $params)) {
            $success = 'Профиль успешно обновлен';
            // Обновляем данные в сессии
            $currentUser = $user->getCurrentUser();
        } else {
            $error = 'Ошибка при обновлении профиля';
        }
    }
}

// Получаем статистику активности
$user_stats = $db->selectOne("
    SELECT 
        (SELECT COUNT(*) FROM contact_messages WHERE email = ?) as messages_sent,
        DATE(created_at) as member_since
    FROM users WHERE id = ?
", [$currentUser['email'], $currentUser['id']]);

// Подключаем заголовок страницы
$page_title = 'Профиль пользователя';
$page_description = 'Профиль пользователя - редактирование личных данных';
include 'includes/header.php';
?>

<!-- Hero секция -->
<section class="bg-light text-dark py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="display-4 fw-bold mb-4 text-dark">Профиль пользователя</h1>
                <p class="lead text-dark">
                    Управление личными данными и настройками аккаунта
                </p>
            </div>
            <div class="col-lg-6 text-center" data-aos="fade-left">
                <i class="fas fa-user-circle display-1 text-primary"></i>
            </div>
        </div>
    </div>
</section>

<!-- Основная информация -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Информация профиля -->
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="profile-avatar mb-3">
                            <i class="fas fa-user-circle text-primary" style="font-size: 6rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-2"><?php echo htmlspecialchars($currentUser['full_name'] ?: $currentUser['username']); ?></h4>
                        <p class="text-muted mb-3"><?php echo htmlspecialchars($currentUser['email']); ?></p>
                        
                        <?php if ($currentUser['bio']): ?>
                            <p class="small text-muted mb-3"><?php echo nl2br(htmlspecialchars($currentUser['bio'])); ?></p>
                        <?php endif; ?>
                        
                        <div class="profile-stats">
                            <div class="row text-center">
                                <div class="col-6">
                                    <h6 class="fw-bold text-primary"><?php echo $user_stats['messages_sent'] ?? 0; ?></h6>
                                    <small class="text-muted">Сообщений</small>
                                </div>
                                <div class="col-6">
                                    <h6 class="fw-bold text-success"><?php echo $currentUser['role'] === 'admin' ? 'Админ' : 'Пользователь'; ?></h6>
                                    <small class="text-muted">Роль</small>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-3">
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>
                            Регистрация: <?php echo date('d.m.Y', strtotime($currentUser['created_at'])); ?>
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Форма редактирования -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Редактировать профиль</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($error): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" id="profileForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="full_name" class="form-label fw-semibold">
                                        <i class="fas fa-user me-2 text-primary"></i>Полное имя *
                                    </label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" 
                                           value="<?php echo htmlspecialchars($currentUser['full_name'] ?? ''); ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label fw-semibold">
                                        <i class="fas fa-envelope me-2 text-primary"></i>Email *
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($currentUser['email']); ?>" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label fw-semibold">
                                        <i class="fas fa-phone me-2 text-primary"></i>Телефон
                                    </label>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           value="<?php echo htmlspecialchars($currentUser['phone'] ?? ''); ?>" 
                                           placeholder="+7 (999) 123-45-67">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="username" class="form-label fw-semibold">
                                        <i class="fas fa-at me-2 text-muted"></i>Логин
                                    </label>
                                    <input type="text" class="form-control" id="username" 
                                           value="<?php echo htmlspecialchars($currentUser['username']); ?>" disabled>
                                    <small class="text-muted">Логин нельзя изменить</small>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="bio" class="form-label fw-semibold">
                                    <i class="fas fa-info-circle me-2 text-primary"></i>О себе
                                </label>
                                <textarea class="form-control" id="bio" name="bio" rows="3" 
                                          placeholder="Расскажите немного о себе..."><?php echo htmlspecialchars($currentUser['bio'] ?? ''); ?></textarea>
                            </div>
                            
                            <hr class="my-4">
                            
                            <h6 class="fw-bold mb-3 text-warning">
                                <i class="fas fa-key me-2"></i>Изменение пароля
                            </h6>
                            <p class="text-muted small mb-3">Оставьте поля пустыми, если не хотите менять пароль</p>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="old_password" class="form-label">Текущий пароль</label>
                                    <input type="password" class="form-control" id="old_password" name="old_password">
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="new_password" class="form-label">Новый пароль</label>
                                    <input type="password" class="form-control" id="new_password" name="new_password" minlength="6">
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="confirm_password" class="form-label">Подтвердите пароль</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="6">
                                </div>
                            </div>
                            
                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="fas fa-save me-2"></i>Сохранить изменения
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Быстрые действия -->
<section class="bg-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h3 class="text-center fw-bold mb-4">Быстрые действия</h3>
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="contacts.php" class="btn btn-outline-primary w-100 py-3">
                            <i class="fas fa-envelope fs-4 d-block mb-2"></i>
                            Отправить сообщение
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="news.php" class="btn btn-outline-success w-100 py-3">
                            <i class="fas fa-newspaper fs-4 d-block mb-2"></i>
                            Читать новости
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="services.php" class="btn btn-outline-info w-100 py-3">
                            <i class="fas fa-cogs fs-4 d-block mb-2"></i>
                            Наши услуги
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Форматирование номера телефона
document.getElementById('phone').addEventListener('input', function() {
    let value = this.value.replace(/\D/g, '');
    if (value.startsWith('7')) {
        value = value.substring(1);
    }
    
    if (value.length > 0) {
        if (value.length <= 3) {
            value = `+7 (${value}`;
        } else if (value.length <= 6) {
            value = `+7 (${value.substring(0, 3)}) ${value.substring(3)}`;
        } else if (value.length <= 8) {
            value = `+7 (${value.substring(0, 3)}) ${value.substring(3, 6)}-${value.substring(6)}`;
        } else {
            value = `+7 (${value.substring(0, 3)}) ${value.substring(3, 6)}-${value.substring(6, 8)}-${value.substring(8, 10)}`;
        }
    }
    
    this.value = value;
});

// Валидация формы
document.getElementById('profileForm').addEventListener('submit', function(e) {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const oldPassword = document.getElementById('old_password').value;
    
    if (newPassword && !oldPassword) {
        e.preventDefault();
        alert('Введите текущий пароль для изменения');
        return;
    }
    
    if (newPassword !== confirmPassword) {
        e.preventDefault();
        alert('Новые пароли не совпадают');
        return;
    }
});
</script>

<?php include 'includes/footer.php'; ?> 