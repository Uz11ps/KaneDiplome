<?php
$page_title = 'Контакты';
$page_description = 'Свяжитесь с ООО Аплана - контактная информация, форма обратной связи';
include 'includes/header.php';

require_once 'classes/Database.php';
$db = Database::getInstance();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Заполните все обязательные поля';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Введите корректный email адрес';
    } else {
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
        
        $sql = "INSERT INTO contact_messages (name, email, phone, subject, message, ip_address, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        
        if ($db->query($sql, [$name, $email, $phone, $subject, $message, $ip_address])) {
            $success = 'Сообщение успешно отправлено! Мы свяжемся с вами в ближайшее время.';
            // Очищаем данные формы
            $_POST = [];
        } else {
            $error = 'Произошла ошибка при отправке сообщения. Попробуйте еще раз.';
        }
    }
}
?>

<!-- Hero секция -->
<section class="bg-light text-dark py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="display-4 fw-bold mb-4 text-dark">Контакты</h1>
                <p class="lead text-dark">
                    Свяжитесь с нами любым удобным способом. Мы всегда готовы 
                    ответить на ваши вопросы и обсудить ваши проекты.
                </p>
            </div>
            <div class="col-lg-6 text-center" data-aos="fade-left">
                <i class="fas fa-envelope display-1 text-primary"></i>
            </div>
        </div>
    </div>
</section>

<!-- Контактная информация -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-4">Как с нами связаться</h2>
                <p class="lead">Выберите удобный для вас способ связи</p>
            </div>
        </div>
        
        <div class="row g-4 mb-5">
            <div class="col-lg-4" data-aos="fade-up">
                <div class="contact-card card border-0 text-center h-100">
                    <div class="card-body p-4">
                        <div class="contact-icon mb-4">
                            <i class="fas fa-phone-alt text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Телефон</h5>
                        <p class="text-muted mb-3">Звоните в рабочее время</p>
                        <a href="tel:+74951234567" class="btn btn-outline-primary">
                            +7 (495) 123-45-67
                        </a>
                        <p class="small text-muted mt-2">Пн-Пт: 9:00 - 18:00</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="contact-card card border-0 text-center h-100">
                    <div class="card-body p-4">
                        <div class="contact-icon mb-4">
                            <i class="fas fa-envelope text-success" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Email</h5>
                        <p class="text-muted mb-3">Пишите в любое время</p>
                        <a href="mailto:info@aplana.ru" class="btn btn-outline-success">
                            info@aplana.ru
                        </a>
                        <p class="small text-muted mt-2">Ответим в течение 24 часов</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="contact-card card border-0 text-center h-100">
                    <div class="card-body p-4">
                        <div class="contact-icon mb-4">
                            <i class="fas fa-map-marker-alt text-warning" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Адрес</h5>
                        <p class="text-muted mb-3">Приезжайте к нам в офис</p>
                        <address class="mb-3">
                            Москва, ул. Примерная, д. 1<br>
                            БЦ "IT-Центр", офис 501
                        </address>
                        <p class="small text-muted">Метро "Технопарк"</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Форма обратной связи -->
<section class="bg-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <h3 class="text-center mb-4">Отправить сообщение</h3>
                        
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
                        
                        <form method="POST" id="contactForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label fw-semibold">
                                        <i class="fas fa-user me-2 text-primary"></i>Имя *
                                    </label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label fw-semibold">
                                        <i class="fas fa-envelope me-2 text-primary"></i>Email *
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label fw-semibold">
                                        <i class="fas fa-phone me-2 text-primary"></i>Телефон
                                    </label>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" 
                                           placeholder="+7 (999) 123-45-67">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="subject" class="form-label fw-semibold">
                                        <i class="fas fa-tag me-2 text-primary"></i>Тема
                                    </label>
                                    <select class="form-select" id="subject" name="subject">
                                        <option value="">Выберите тему</option>
                                        <option value="Разработка ПО" <?php echo ($_POST['subject'] ?? '') === 'Разработка ПО' ? 'selected' : ''; ?>>Разработка ПО</option>
                                        <option value="IT-консалтинг" <?php echo ($_POST['subject'] ?? '') === 'IT-консалтинг' ? 'selected' : ''; ?>>IT-консалтинг</option>
                                        <option value="Системная интеграция" <?php echo ($_POST['subject'] ?? '') === 'Системная интеграция' ? 'selected' : ''; ?>>Системная интеграция</option>
                                        <option value="Техподдержка" <?php echo ($_POST['subject'] ?? '') === 'Техподдержка' ? 'selected' : ''; ?>>Техподдержка</option>
                                        <option value="Другое" <?php echo ($_POST['subject'] ?? '') === 'Другое' ? 'selected' : ''; ?>>Другое</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="message" class="form-label fw-semibold">
                                    <i class="fas fa-comment me-2 text-primary"></i>Сообщение *
                                </label>
                                <textarea class="form-control" id="message" name="message" rows="5" 
                                          placeholder="Опишите ваш проект или вопрос..." required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="fas fa-paper-plane me-2"></i>Отправить сообщение
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Карта (заглушка) -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h3 class="fw-bold mb-4">Найти нас на карте</h3>
                <div class="map-placeholder bg-light p-5 rounded">
                    <i class="fas fa-map-marked-alt text-muted mb-3" style="font-size: 4rem;"></i>
                    <h5 class="text-muted">Интерактивная карта</h5>
                    <p class="text-muted">Москва, ул. Примерная, д. 1, офис 501</p>
                    <p class="small text-muted">Здесь будет размещена интерактивная карта с нашим офисом</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Часы работы -->
<section class="bg-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mx-auto">
                <div class="card border-0">
                    <div class="card-body p-4 text-center">
                        <h4 class="fw-bold mb-4">Часы работы</h4>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="work-hours">
                                    <h6 class="fw-bold text-primary">Пн - Пт</h6>
                                    <p class="mb-0">9:00 - 18:00</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="work-hours">
                                    <h6 class="fw-bold text-muted">Сб - Вс</h6>
                                    <p class="mb-0">Выходной</p>
                                </div>
                            </div>
                        </div>
                        <hr class="my-4">
                        <p class="text-muted small mb-0">
                            <i class="fas fa-clock me-2"></i>
                            Время указано по московскому часовому поясу (UTC+3)
                        </p>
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
document.getElementById('contactForm').addEventListener('submit', function(e) {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const message = document.getElementById('message').value.trim();
    
    if (!name || !email || !message) {
        e.preventDefault();
        alert('Заполните все обязательные поля');
        return;
    }
    
    if (!isValidEmail(email)) {
        e.preventDefault();
        alert('Введите корректный email адрес');
        return;
    }
});

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}
</script>

<?php include 'includes/footer.php'; ?> 