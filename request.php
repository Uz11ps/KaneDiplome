<?php
$page_title = 'Подать заявку';
$page_description = 'Расскажите о вашем проекте и получите персональное предложение от наших экспертов';
include 'includes/header.php';

require_once 'classes/Database.php';
$db = Database::getInstance();

// Проверяем, пришли ли мы с калькулятора
$from_calculator = isset($_GET['from_calculator']);

// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $project_title = trim($_POST['project_title'] ?? '');
    $project_type = $_POST['project_type'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $budget_range = $_POST['budget_range'] ?? '';
    $deadline = $_POST['deadline'] ?? null;
    $technical_requirements = trim($_POST['technical_requirements'] ?? '');
    
    $errors = [];
    
    // Валидация
    if (empty($name)) $errors[] = 'Имя обязательно для заполнения';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Корректный email обязателен';
    if (empty($project_title)) $errors[] = 'Название проекта обязательно';
    if (empty($project_type)) $errors[] = 'Тип проекта обязателен';
    if (empty($description)) $errors[] = 'Описание проекта обязательно';
    if (empty($budget_range)) $errors[] = 'Бюджетный диапазон обязателен';
    
    if (empty($errors)) {
        // Сохранение заявки в БД
        $sql = "INSERT INTO project_requests 
                (name, email, phone, company, project_title, project_type, description, 
                 budget_range, deadline, technical_requirements, ip_address, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $deadline = !empty($deadline) ? $deadline : null;
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        
        if ($db->query($sql, [$name, $email, $phone, $company, $project_title, $project_type, 
                             $description, $budget_range, $deadline, $technical_requirements, $ip])) {
            $_SESSION['success_message'] = 'Заявка успешно отправлена! Мы свяжемся с вами в ближайшее время.';
            header('Location: request.php?success=1');
            exit;
        } else {
            $errors[] = 'Произошла ошибка при отправке заявки. Попробуйте еще раз.';
        }
    }
}
?>

<div class="main-content">
    <!-- Hero секция -->
    <section class="request-hero bg-white text-dark py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h1 class="display-4 fw-bold mb-4 text-black">Подать заявку</h1>
                    <p class="lead mb-4 text-black">
                        Расскажите о вашем проекте, и наши эксперты подготовят персональное предложение. 
                        Мы работаем с проектами любой сложности.
                    </p>
                    <div class="request-benefits">
                        <div class="benefit-item d-flex align-items-center mb-3">
                            <div class="benefit-icon me-3">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 text-black">Быстрый ответ</h6>
                                <small class="text-black">Ответим в течение 2 часов</small>
                            </div>
                        </div>
                        <div class="benefit-item d-flex align-items-center mb-3">
                            <div class="benefit-icon me-3">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 text-black">Персональный менеджер</h6>
                                <small class="text-black">Закрепим за вами опытного специалиста</small>
                            </div>
                        </div>
                        <div class="benefit-item d-flex align-items-center">
                            <div class="benefit-icon me-3">
                                <i class="fas fa-gift"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 text-black">Бесплатная консультация</h6>
                                <small class="text-black">Проанализируем ваш проект бесплатно</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center" data-aos="fade-left">
                    <div class="request-hero-icon">
                        <i class="fas fa-paper-plane display-1 text-black"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if (isset($_GET['success'])): ?>
        <!-- Страница успеха -->
        <section class="success-section py-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <div class="success-card">
                            <div class="success-icon mb-4">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h2 class="mb-4">Заявка отправлена!</h2>
                            <p class="lead mb-4">
                                Спасибо за ваш интерес к нашим услугам. Мы получили вашу заявку и 
                                свяжемся с вами в ближайшее время для обсуждения деталей проекта.
                            </p>
                            <div class="success-actions">
                                <a href="portfolio.php" class="btn btn-primary btn-lg me-3">
                                    <i class="fas fa-briefcase me-2"></i>Посмотреть портфолио
                                </a>
                                <a href="index.php" class="btn btn-outline-primary btn-lg">
                                    <i class="fas fa-home me-2"></i>На главную
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php else: ?>
        <!-- Форма заявки -->
        <section class="request-form-section py-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="request-form-wrapper">
                            <div class="form-header mb-5 text-center">
                                <h3 class="mb-3">Расскажите о вашем проекте</h3>
                                <p class="text-muted">Заполните форму ниже, и мы свяжемся с вами для обсуждения деталей</p>
                            </div>

                            <?php if (!empty($errors)): ?>
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        <?php foreach ($errors as $error): ?>
                                            <li><?php echo htmlspecialchars($error); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <form method="POST" class="request-form" id="requestForm">
                                <div class="row">
                                    <!-- Личные данные -->
                                    <div class="col-lg-6">
                                        <div class="form-section">
                                            <h5 class="section-title">
                                                <i class="fas fa-user me-2"></i>Контактная информация
                                            </h5>
                                            
                                            <div class="mb-3">
                                                <label for="name" class="form-label">Имя *</label>
                                                <input type="text" class="form-control" id="name" name="name" 
                                                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email *</label>
                                                <input type="email" class="form-control" id="email" name="email" 
                                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="phone" class="form-label">Телефон</label>
                                                <input type="tel" class="form-control" id="phone" name="phone" 
                                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="company" class="form-label">Компания</label>
                                                <input type="text" class="form-control" id="company" name="company" 
                                                       value="<?php echo htmlspecialchars($_POST['company'] ?? ''); ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Информация о проекте -->
                                    <div class="col-lg-6">
                                        <div class="form-section">
                                            <h5 class="section-title">
                                                <i class="fas fa-project-diagram me-2"></i>О проекте
                                            </h5>
                                            
                                            <div class="mb-3">
                                                <label for="project_title" class="form-label">Название проекта *</label>
                                                <input type="text" class="form-control" id="project_title" name="project_title" 
                                                       value="<?php echo htmlspecialchars($_POST['project_title'] ?? ''); ?>" required>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="project_type" class="form-label">Тип проекта *</label>
                                                <select class="form-select" id="project_type" name="project_type" required>
                                                    <option value="">Выберите тип проекта</option>
                                                    <option value="web" <?php echo ($_POST['project_type'] ?? '') === 'web' ? 'selected' : ''; ?>>Веб-разработка</option>
                                                    <option value="mobile" <?php echo ($_POST['project_type'] ?? '') === 'mobile' ? 'selected' : ''; ?>>Мобильное приложение</option>
                                                    <option value="desktop" <?php echo ($_POST['project_type'] ?? '') === 'desktop' ? 'selected' : ''; ?>>Десктоп приложение</option>
                                                    <option value="design" <?php echo ($_POST['project_type'] ?? '') === 'design' ? 'selected' : ''; ?>>Дизайн</option>
                                                    <option value="consulting" <?php echo ($_POST['project_type'] ?? '') === 'consulting' ? 'selected' : ''; ?>>Консалтинг</option>
                                                    <option value="other" <?php echo ($_POST['project_type'] ?? '') === 'other' ? 'selected' : ''; ?>>Другое</option>
                                                </select>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="budget_range" class="form-label">Бюджет *</label>
                                                <select class="form-select" id="budget_range" name="budget_range" required>
                                                    <option value="">Выберите диапазон</option>
                                                    <option value="under_100k" <?php echo ($_POST['budget_range'] ?? '') === 'under_100k' ? 'selected' : ''; ?>>До 100 000 ₽</option>
                                                    <option value="100k_500k" <?php echo ($_POST['budget_range'] ?? '') === '100k_500k' ? 'selected' : ''; ?>>100 000 - 500 000 ₽</option>
                                                    <option value="500k_1m" <?php echo ($_POST['budget_range'] ?? '') === '500k_1m' ? 'selected' : ''; ?>>500 000 - 1 000 000 ₽</option>
                                                    <option value="1m_5m" <?php echo ($_POST['budget_range'] ?? '') === '1m_5m' ? 'selected' : ''; ?>>1 000 000 - 5 000 000 ₽</option>
                                                    <option value="over_5m" <?php echo ($_POST['budget_range'] ?? '') === 'over_5m' ? 'selected' : ''; ?>>Свыше 5 000 000 ₽</option>
                                                </select>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="deadline" class="form-label">Желаемый срок завершения</label>
                                                <input type="date" class="form-control" id="deadline" name="deadline" 
                                                       value="<?php echo htmlspecialchars($_POST['deadline'] ?? ''); ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Детали проекта -->
                                <div class="form-section">
                                    <h5 class="section-title">
                                        <i class="fas fa-clipboard-list me-2"></i>Детали проекта
                                    </h5>
                                    
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Описание проекта *</label>
                                        <textarea class="form-control" id="description" name="description" rows="4" 
                                                  placeholder="Опишите ваш проект, его цели и ожидаемый результат" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label for="technical_requirements" class="form-label">Технические требования</label>
                                        <textarea class="form-control" id="technical_requirements" name="technical_requirements" rows="3" 
                                                  placeholder="Укажите технические требования, предпочтения по технологиям, интеграции и т.д."><?php echo htmlspecialchars($_POST['technical_requirements'] ?? ''); ?></textarea>
                                    </div>
                                </div>

                                <!-- Кнопки -->
                                <div class="form-actions text-center">
                                    <button type="submit" class="btn btn-primary btn-lg px-5">
                                        <i class="fas fa-paper-plane me-2"></i>Отправить заявку
                                    </button>
                                    <div class="mt-3">
                                        <small class="text-muted">
                                            Нажимая кнопку "Отправить заявку", вы соглашаетесь с обработкой персональных данных
                                        </small>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Дополнительная информация -->
    <?php if (!isset($_GET['success'])): ?>
        <section class="request-info bg-light py-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 text-center mb-4">
                        <div class="info-card">
                            <div class="info-icon mb-3">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <h5>Персональный подход</h5>
                            <p class="text-muted">Каждый проект уникален. Мы изучаем ваши потребности и предлагаем оптимальные решения.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-center mb-4">
                        <div class="info-card">
                            <div class="info-icon mb-3">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h5>Гарантия качества</h5>
                            <p class="text-muted">Предоставляем гарантию на все выполненные работы и поддержку после запуска.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-center mb-4">
                        <div class="info-card">
                            <div class="info-icon mb-3">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h5>Прозрачность процесса</h5>
                            <p class="text-muted">Регулярно информируем о ходе работ и предоставляем детальные отчеты.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Если пришли с калькулятора, заполняем данные
    <?php if ($from_calculator): ?>
        const calculatorData = localStorage.getItem('calculatorResult');
        if (calculatorData) {
            try {
                const data = JSON.parse(calculatorData);
                
                // Заполняем поля на основе данных калькулятора
                if (data.selectedOptions?.project_type) {
                    const projectTypeMapping = {
                        'landing': 'web',
                        'corporate': 'web',
                        'ecommerce': 'web',
                        'crm': 'web',
                        'mobile_app': 'mobile'
                    };
                    
                    const projectType = projectTypeMapping[data.selectedOptions.project_type.value] || 'web';
                    document.getElementById('project_type').value = projectType;
                }
                
                // Определяем бюджет на основе расчета
                const total = data.total || 0;
                let budgetRange = 'under_100k';
                if (total >= 5000000) budgetRange = 'over_5m';
                else if (total >= 1000000) budgetRange = '1m_5m';
                else if (total >= 500000) budgetRange = '500k_1m';
                else if (total >= 100000) budgetRange = '100k_500k';
                
                document.getElementById('budget_range').value = budgetRange;
                
                // Добавляем информацию в описание
                let description = `Рассчитано с помощью калькулятора:\n`;
                description += `Примерная стоимость: ${new Intl.NumberFormat('ru-RU').format(total)} ₽\n\n`;
                
                document.getElementById('description').value = description;
                
                // Очищаем localStorage
                localStorage.removeItem('calculatorResult');
            } catch (e) {
                console.error('Ошибка при загрузке данных калькулятора:', e);
            }
        }
    <?php endif; ?>

    // Валидация формы
    const form = document.getElementById('requestForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let hasErrors = false;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    hasErrors = true;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (hasErrors) {
                e.preventDefault();
                const firstError = form.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
            }
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?> 