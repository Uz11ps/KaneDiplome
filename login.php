<?php
// Буферизация вывода для корректного редиректа
ob_start();

// Отладка (отключена)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

require_once 'config/session.php';
require_once 'config/database.php';
require_once 'classes/User.php';

$user = new User();

// Если пользователь уже авторизован, перенаправляем
if ($user->isLoggedIn()) {
    header('Location: profile.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Заполните все поля';
    } else {
        $result = $user->login($email, $password);
        
        if ($result['success']) {
            $success = $result['message'];
            $_SESSION['success_message'] = 'Добро пожаловать!';
            
            // Отладочная информация
            if (headers_sent()) {
                echo "ОШИБКА: Заголовки уже отправлены! Редирект невозможен.<br>";
                echo "<a href='profile.php'>Перейти в профиль вручную</a>";
                exit;
            }
            
            header('Location: profile.php');
            exit;
        } else {
            $error = $result['message'];
        }
    }
}

$page_title = 'Вход в систему';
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    
    <style>
        .auth-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #000000 0%, #333333 100%);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .auth-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><circle cx="250" cy="250" r="2" fill="white" opacity="0.3"/><circle cx="750" cy="750" r="1" fill="white" opacity="0.2"/></svg>');
        }
        
        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 2;
        }
        
        .auth-logo {
            font-size: 3rem;
            background: linear-gradient(135deg, #000000 0%, #333333 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .floating-particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Плавающие частицы -->
        <div class="floating-particle" style="width: 20px; height: 20px; top: 10%; left: 10%; animation-delay: 0s;"></div>
        <div class="floating-particle" style="width: 15px; height: 15px; top: 20%; right: 20%; animation-delay: 1s;"></div>
        <div class="floating-particle" style="width: 25px; height: 25px; bottom: 20%; left: 15%; animation-delay: 2s;"></div>
        <div class="floating-particle" style="width: 18px; height: 18px; bottom: 30%; right: 10%; animation-delay: 3s;"></div>
        
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">
                    <div class="auth-card p-5" data-aos="zoom-in">
                        <!-- Логотип -->
                        <div class="text-center mb-4">
                            <i class="fas fa-laptop-code auth-logo"></i>
                            <h2 class="fw-bold mt-3 mb-1">Добро пожаловать!</h2>
                            <p class="text-muted">Войдите в свой аккаунт</p>
                        </div>
                        
                        <!-- Форма входа -->
                        <form method="POST" id="loginForm">
                            <?php if ($error): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($success): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    <i class="fas fa-envelope me-2 text-primary"></i>Email адрес
                                </label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">
                                    <i class="fas fa-lock me-2 text-primary"></i>Пароль
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control form-control-lg" id="password" name="password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">
                                        Запомнить меня
                                    </label>
                                </div>
                                <a href="#" class="text-decoration-none">Забыли пароль?</a>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                                <i class="fas fa-sign-in-alt me-2"></i>Войти
                            </button>
                        </form>
                        
                        <!-- Разделитель -->
                        <div class="text-center my-4">
                            <span class="text-muted">или</span>
                        </div>
                        
                        <!-- Социальные сети -->
                        <div class="d-grid gap-2 mb-4">
                            <button class="btn btn-outline-primary">
                                <i class="fab fa-google me-2"></i>Войти через Google
                            </button>
                            <button class="btn btn-outline-info">
                                <i class="fab fa-vk me-2"></i>Войти через VK
                            </button>
                        </div>
                        
                        <!-- Ссылка на регистрацию -->
                        <div class="text-center">
                            <p class="mb-0">Нет аккаунта? 
                                <a href="register.php" class="text-decoration-none fw-semibold">Зарегистрироваться</a>
                            </p>
                        </div>
                        
                        <!-- Ссылка на главную -->
                        <div class="text-center mt-3">
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="fas fa-home me-2"></i>На главную
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    
    <script>
        // Инициализация AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
        
        // Показать/скрыть пароль
        document.getElementById('togglePassword').addEventListener('click', function() {
            const password = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
        
        // Валидация формы
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            
            if (!email || !password) {
                e.preventDefault();
                showAlert('Заполните все поля', 'danger');
                return;
            }
            
            if (!isValidEmail(email)) {
                e.preventDefault();
                showAlert('Введите корректный email адрес', 'danger');
                return;
            }
        });
        
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        function showAlert(message, type) {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.innerHTML = `
                <i class="fas fa-exclamation-circle me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            const form = document.getElementById('loginForm');
            form.insertBefore(alertDiv, form.firstChild);
        }
        
        // Анимация частиц
        function createParticles() {
            const container = document.querySelector('.auth-container');
            
            setInterval(() => {
                const particle = document.createElement('div');
                particle.className = 'floating-particle';
                particle.style.width = Math.random() * 20 + 10 + 'px';
                particle.style.height = particle.style.width;
                particle.style.left = Math.random() * 100 + '%';
                particle.style.top = Math.random() * 100 + '%';
                particle.style.animationDuration = Math.random() * 3 + 3 + 's';
                particle.style.animationDelay = Math.random() * 2 + 's';
                
                container.appendChild(particle);
                
                setTimeout(() => {
                    particle.remove();
                }, 6000);
            }, 1000);
        }
        
        createParticles();
    </script>
</body>
</html> 