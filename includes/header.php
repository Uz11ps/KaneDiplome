<?php
// Подключаем зависимости только если они еще не подключены
if (!class_exists('User')) {
    require_once __DIR__ . '/../config/session.php';
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../classes/User.php';
}

// Создаем объект User только если он еще не создан
if (!isset($user)) {
    $user = new User();
}

// Получаем данные пользователя для навигации
$currentUser = $user->getCurrentUser();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>ООО Аплана</title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'Профессиональные IT-решения для бизнеса'; ?>">
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Навигация -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: linear-gradient(135deg, #000000 0%, #333333 100%) !important;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-laptop-code me-2"></i>ООО Аплана
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php"><i class="fas fa-home me-1"></i>Главная</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="about.php"><i class="fas fa-info-circle me-1"></i>О компании</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="services.php"><i class="fas fa-cogs me-1"></i>Услуги</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="portfolio.php"><i class="fas fa-briefcase me-1"></i>Портфолио</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-tools me-1"></i>Инструменты
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="calculator.php"><i class="fas fa-calculator me-2"></i>Калькулятор стоимости</a></li>
                            <li><a class="dropdown-item" href="request.php"><i class="fas fa-paper-plane me-2"></i>Подать заявку</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="ssl_check.php"><i class="fas fa-shield-alt me-2"></i>Проверка SSL</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="news.php"><i class="fas fa-newspaper me-1"></i>Новости</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="contacts.php"><i class="fas fa-envelope me-1"></i>Контакты</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if ($user->isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($currentUser['username']); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user-edit me-2"></i>Профиль</a></li>
                                <?php if ($user->isAdmin()): ?>
                                    <li><a class="dropdown-item" href="admin/index.php"><i class="fas fa-tachometer-alt me-2"></i>Админ панель</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Выход</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="login.php"><i class="fas fa-sign-in-alt me-1"></i>Вход</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="register.php"><i class="fas fa-user-plus me-1"></i>Регистрация</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <main class="main-content">
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="container">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="container">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?> 