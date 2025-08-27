<?php
$page_title = 'Главная';
$page_description = 'ООО Аплана - ведущая IT-компания, специализирующаяся на разработке инновационных решений для бизнеса';
include 'includes/header.php';

require_once 'classes/Database.php';
$db = Database::getInstance();

// Получаем последние новости для блока
$latest_news = $db->select("SELECT * FROM news ORDER BY created_at DESC LIMIT 3");

// Получаем рекомендуемые проекты портфолио
$featured_projects = $db->select("SELECT * FROM portfolio WHERE featured = 1 ORDER BY created_at DESC LIMIT 3");
?>

<!-- Hero секция -->
<section class="hero-modern bg-black text-white position-relative overflow-hidden">
    <div class="hero-particles"></div>
    <div class="container position-relative">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="hero-badge mb-4">
                    <span class="badge bg-white text-black fw-bold px-3 py-2">
                        <i class="fas fa-star me-2"></i>№1 IT-компания
                    </span>
                </div>
                <h1 class="hero-title mb-4">
                    Превращаем <span class="text-gradient-modern">идеи</span> 
                    в <span class="text-gradient-modern">цифровые решения</span>
                </h1>
                <p class="hero-subtitle mb-5">
                    Мы создаем мощные IT-продукты, которые масштабируют ваш бизнес. 
                    От концепции до запуска - полный цикл разработки с гарантией результата.
                </p>
                <div class="hero-actions">
                    <a href="request.php" class="btn btn-hero-primary btn-lg me-3">
                        <i class="fas fa-rocket me-2"></i>Начать проект
                    </a>
                    <a href="portfolio.php" class="btn btn-hero-outline btn-lg">
                        <i class="fas fa-play me-2"></i>Смотреть работы
                    </a>
                </div>
                
                <div class="hero-stats mt-5">
                    <div class="row">
                        <div class="col-4">
                            <div class="stat-item">
                                <div class="stat-number">500+</div>
                                <div class="stat-label">Клиентов</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-item">
                                <div class="stat-number">1200+</div>
                                <div class="stat-label">Проектов</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-item">
                                <div class="stat-number">15</div>
                                <div class="stat-label">Лет опыта</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6" data-aos="fade-left">
                <div class="hero-visual">
                    <div class="tech-stack">
                        <div class="tech-item" data-tech="React">
                            <i class="fab fa-react"></i>
                        </div>
                        <div class="tech-item" data-tech="PHP">
                            <i class="fab fa-php"></i>
                        </div>
                        <div class="tech-item" data-tech="JavaScript">
                            <i class="fab fa-js"></i>
                        </div>
                        <div class="tech-item" data-tech="Node.js">
                            <i class="fab fa-node-js"></i>
                        </div>
                        <div class="tech-item" data-tech="Python">
                            <i class="fab fa-python"></i>
                        </div>
                        <div class="tech-item" data-tech="Laravel">
                            <i class="fab fa-laravel"></i>
                        </div>
                    </div>
                    <div class="hero-device">
                        <div class="device-mockup">
                            <div class="screen">
                                <div class="code-animation">
                                    <div class="code-line"></div>
                                    <div class="code-line"></div>
                                    <div class="code-line"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Услуги -->
<section class="services-modern py-5 bg-white">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <div class="section-badge mb-3">
                    <span class="badge bg-black text-white px-3 py-2">Наши услуги</span>
                </div>
                <h2 class="section-title mb-4">Комплексные IT-решения</h2>
                <p class="section-subtitle">
                    Полный спектр услуг для цифровой трансформации вашего бизнеса
                </p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card-modern">
                    <div class="service-icon-modern">
                        <i class="fas fa-code"></i>
                    </div>
                    <h5>Веб-разработка</h5>
                    <p>Создаем современные веб-приложения и сайты с высокой производительностью</p>
                    <ul class="service-features">
                        <li>• React/Vue.js приложения</li>
                        <li>• E-commerce платформы</li>
                        <li>• CRM/ERP системы</li>
                        <li>• API разработка</li>
                    </ul>
                    <a href="services.php" class="service-link">
                        Подробнее <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card-modern">
                    <div class="service-icon-modern">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h5>Мобильная разработка</h5>
                    <p>Нативные и кроссплатформенные мобильные приложения для iOS и Android</p>
                    <ul class="service-features">
                        <li>• React Native</li>
                        <li>• Flutter приложения</li>
                        <li>• Нативная разработка</li>
                        <li>• UI/UX дизайн</li>
                    </ul>
                    <a href="services.php" class="service-link">
                        Подробнее <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="service-card-modern">
                    <div class="service-icon-modern">
                        <i class="fas fa-cloud"></i>
                    </div>
                    <h5>Облачные решения</h5>
                    <p>Миграция в облако, DevOps автоматизация и масштабируемая инфраструктура</p>
                    <ul class="service-features">
                        <li>• AWS/Azure/Google Cloud</li>
                        <li>• Docker контейнеризация</li>
                        <li>• CI/CD пайплайны</li>
                        <li>• Мониторинг и логирование</li>
                    </ul>
                    <a href="services.php" class="service-link">
                        Подробнее <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Портфолио -->
<?php if (!empty($featured_projects)): ?>
<section class="portfolio-preview py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <div class="section-badge mb-3">
                    <span class="badge bg-black text-white px-3 py-2">Портфолио</span>
                </div>
                <h2 class="section-title mb-4">Рекомендуемые проекты</h2>
                <p class="section-subtitle">
                    Познакомьтесь с нашими лучшими работами
                </p>
            </div>
        </div>
        
        <div class="row g-4">
            <?php foreach ($featured_projects as $project): ?>
                <div class="col-lg-4" data-aos="fade-up">
                    <div class="portfolio-card-modern">
                        <div class="portfolio-image-modern">
                            <?php if ($project['image']): ?>
                                <img src="uploads/portfolio/<?php echo htmlspecialchars($project['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($project['title']); ?>">
                            <?php else: ?>
                                <div class="placeholder-modern">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                            <div class="portfolio-overlay-modern">
                                <a href="portfolio.php" class="portfolio-btn">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                        <div class="portfolio-content-modern">
                            <div class="portfolio-category"><?php echo ucfirst($project['category']); ?></div>
                            <h6><?php echo htmlspecialchars($project['title']); ?></h6>
                            <p><?php echo htmlspecialchars(substr($project['description'], 0, 80)); ?>...</p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="portfolio.php" class="btn btn-black btn-lg">
                <i class="fas fa-briefcase me-2"></i>Все проекты
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Преимущества -->
<section class="advantages-modern py-5 bg-black text-white">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="section-title-white mb-4">Почему выбирают нас</h2>
                <p class="section-subtitle-white">
                    Профессиональный подход к каждому проекту
                </p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h6>Быстрый старт</h6>
                    <p>Начинаем работу в течение 24 часов после согласования ТЗ</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h6>Гарантии</h6>
                    <p>Предоставляем гарантию 12 месяцев на все выполненные работы</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h6>Команда экспертов</h6>
                    <p>Более 50 специалистов с опытом работы от 5 лет</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h6>Прозрачность</h6>
                    <p>Еженедельные отчеты о ходе работ и использовании бюджета</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Процесс работы -->
<section class="process-modern py-5 bg-white">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <div class="section-badge mb-3">
                    <span class="badge bg-black text-white px-3 py-2">Как мы работаем</span>
                </div>
                <h2 class="section-title mb-4">Процесс разработки</h2>
                <p class="section-subtitle">
                    Структурированный подход к реализации проектов
                </p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="process-step">
                    <div class="step-number">01</div>
                    <h6>Анализ</h6>
                    <p>Изучаем ваши задачи и формируем техническое задание</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="process-step">
                    <div class="step-number">02</div>
                    <h6>Дизайн</h6>
                    <p>Создаем UI/UX дизайн и архитектуру системы</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="process-step">
                    <div class="step-number">03</div>
                    <h6>Разработка</h6>
                    <p>Программируем решение с использованием лучших практик</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="process-step">
                    <div class="step-number">04</div>
                    <h6>Запуск</h6>
                    <p>Тестируем, деплоим и передаем готовое решение</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA секция -->
<section class="cta-modern py-5 bg-black text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8" data-aos="fade-right">
                <h3 class="cta-title mb-3">Готовы начать проект?</h3>
                <p class="cta-subtitle mb-0">
                    Получите бесплатную консультацию и персональное предложение в течение 24 часов
                </p>
            </div>
            <div class="col-lg-4 text-lg-end" data-aos="fade-left">
                <a href="request.php" class="btn btn-cta btn-lg">
                    <i class="fas fa-paper-plane me-2"></i>Начать проект
                </a>
                <div class="cta-note mt-2">
                    <small>Бесплатная консультация</small>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Анимация технологий
    const techItems = document.querySelectorAll('.tech-item');
    techItems.forEach((item, index) => {
        item.style.animationDelay = `${index * 0.2}s`;
        
        item.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'tech-tooltip';
            tooltip.textContent = this.dataset.tech;
            this.appendChild(tooltip);
        });
        
        item.addEventListener('mouseleave', function() {
            const tooltip = this.querySelector('.tech-tooltip');
            if (tooltip) tooltip.remove();
        });
    });
    
    // Анимация кода
    const codeLines = document.querySelectorAll('.code-line');
    codeLines.forEach((line, index) => {
        line.style.animationDelay = `${index * 0.5}s`;
    });
    
    // Анимация статистики
    const statNumbers = document.querySelectorAll('.stat-number');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = entry.target;
                const finalNumber = target.textContent.replace(/\D/g, '');
                let current = 0;
                
                const increment = finalNumber / 100;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= finalNumber) {
                        current = finalNumber;
                        clearInterval(timer);
                    }
                    
                    if (target.textContent.includes('+')) {
                        target.textContent = Math.floor(current) + '+';
                    } else {
                        target.textContent = Math.floor(current);
                    }
                }, 20);
                
                observer.unobserve(target);
            }
        });
    });
    
    statNumbers.forEach(stat => observer.observe(stat));
});
</script>

<?php include 'includes/footer.php'; ?> 