<?php
$page_title = 'Услуги';
$page_description = 'Полный спектр IT-услуг от ООО Аплана: разработка ПО, консалтинг, системная интеграция';
include 'includes/header.php';
?>

<!-- Hero секция -->
<section class="bg-light text-dark py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="display-4 fw-bold mb-4 text-dark">Наши услуги</h1>
                <p class="lead text-dark">
                    Полный спектр IT-услуг для развития вашего бизнеса. 
                    От идеи до реализации - мы с вами на каждом этапе.
                </p>
            </div>
            <div class="col-lg-6 text-center" data-aos="fade-left">
                <i class="fas fa-cogs display-1 text-primary"></i>
            </div>
        </div>
    </div>
</section>

<!-- Основные услуги -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Разработка ПО -->
            <div class="col-lg-4" data-aos="fade-up">
                <div class="service-card h-100">
                    <div class="service-icon-wrapper text-center mb-4">
                        <i class="fas fa-code text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Разработка ПО</h3>
                    <p class="text-muted mb-4">
                        Создаем уникальное программное обеспечение под ваши бизнес-задачи. 
                        От простых сайтов до сложных корпоративных систем.
                    </p>
                    
                    <h5 class="fw-bold mb-3">Что мы делаем:</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>Веб-приложения</li>
                        <li><i class="fas fa-check text-success me-2"></i>Мобильные приложения</li>
                        <li><i class="fas fa-check text-success me-2"></i>Desktop приложения</li>
                        <li><i class="fas fa-check text-success me-2"></i>API разработка</li>
                        <li><i class="fas fa-check text-success me-2"></i>CRM/ERP системы</li>
                    </ul>
                    
                    <h5 class="fw-bold mb-3">Технологии:</h5>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="badge bg-primary">PHP</span>
                        <span class="badge bg-warning">JavaScript</span>
                        <span class="badge bg-success">Python</span>
                        <span class="badge bg-info">React</span>
                        <span class="badge bg-secondary">Node.js</span>
                    </div>
                    
                    <a href="contacts.php" class="btn btn-primary">Обсудить проект</a>
                </div>
            </div>
            
            <!-- IT-консалтинг -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card h-100">
                    <div class="service-icon-wrapper text-center mb-4">
                        <i class="fas fa-lightbulb text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h3 class="fw-bold mb-3">IT-консалтинг</h3>
                    <p class="text-muted mb-4">
                        Экспертные консультации по выбору оптимальных технологических решений. 
                        Поможем определить стратегию цифровой трансформации.
                    </p>
                    
                    <h5 class="fw-bold mb-3">Направления:</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>Анализ бизнес-процессов</li>
                        <li><i class="fas fa-check text-success me-2"></i>Выбор технологий</li>
                        <li><i class="fas fa-check text-success me-2"></i>Архитектура систем</li>
                        <li><i class="fas fa-check text-success me-2"></i>Аудит IT-инфраструктуры</li>
                        <li><i class="fas fa-check text-success me-2"></i>Оптимизация процессов</li>
                    </ul>
                    
                    <h5 class="fw-bold mb-3">Результат:</h5>
                    <div class="bg-light p-3 rounded mb-4">
                        <small class="text-muted">
                            Подробный план внедрения IT-решений с оценкой бюджета и сроков
                        </small>
                    </div>
                    
                    <a href="contacts.php" class="btn btn-success">Получить консультацию</a>
                </div>
            </div>
            
            <!-- Системная интеграция -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card h-100">
                    <div class="service-icon-wrapper text-center mb-4">
                        <i class="fas fa-network-wired text-warning" style="font-size: 4rem;"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Системная интеграция</h3>
                    <p class="text-muted mb-4">
                        Объединяем разрозненные системы в единую экосистему. 
                        Автоматизируем обмен данными между различными платформами.
                    </p>
                    
                    <h5 class="fw-bold mb-3">Услуги:</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>Интеграция ERP/CRM</li>
                        <li><i class="fas fa-check text-success me-2"></i>API интеграция</li>
                        <li><i class="fas fa-check text-success me-2"></i>Миграция данных</li>
                        <li><i class="fas fa-check text-success me-2"></i>Синхронизация систем</li>
                        <li><i class="fas fa-check text-success me-2"></i>Автоматизация процессов</li>
                    </ul>
                    
                    <h5 class="fw-bold mb-3">Преимущества:</h5>
                    <div class="bg-light p-3 rounded mb-4">
                        <small class="text-muted">
                            Повышение эффективности на 40%, снижение ошибок на 80%
                        </small>
                    </div>
                    
                    <a href="contacts.php" class="btn btn-warning">Начать интеграцию</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Дополнительные услуги -->
<section class="bg-light py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-4">Дополнительные услуги</h2>
                <p class="lead">Комплексный подход к решению IT-задач</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="zoom-in">
                <div class="card border-0 h-100 text-center">
                    <div class="card-body p-4">
                        <i class="fas fa-shield-alt text-danger mb-3" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold">Информационная безопасность</h5>
                        <p class="text-muted">Защита данных и IT-инфраструктуры</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="card border-0 h-100 text-center">
                    <div class="card-body p-4">
                        <i class="fas fa-headset text-primary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold">Техническая поддержка</h5>
                        <p class="text-muted">24/7 поддержка ваших систем</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="card border-0 h-100 text-center">
                    <div class="card-body p-4">
                        <i class="fas fa-graduation-cap text-success mb-3" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold">Обучение персонала</h5>
                        <p class="text-muted">Обучение работе с новыми системами</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="card border-0 h-100 text-center">
                    <div class="card-body p-4">
                        <i class="fas fa-chart-line text-warning mb-3" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold">Аналитика и отчетность</h5>
                        <p class="text-muted">BI-решения для принятия решений</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Процесс работы -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-4">Как мы работаем</h2>
                <p class="lead">Прозрачный процесс от первой встречи до сдачи проекта</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="fade-right">
                <div class="text-center">
                    <div class="process-step bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <span class="fw-bold fs-3">1</span>
                    </div>
                    <h5 class="fw-bold">Анализ потребностей</h5>
                    <p class="text-muted">Изучаем ваши задачи и требования</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-right" data-aos-delay="100">
                <div class="text-center">
                    <div class="process-step bg-success text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <span class="fw-bold fs-3">2</span>
                    </div>
                    <h5 class="fw-bold">Планирование</h5>
                    <p class="text-muted">Составляем план проекта и техническое задание</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-right" data-aos-delay="200">
                <div class="text-center">
                    <div class="process-step bg-warning text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <span class="fw-bold fs-3">3</span>
                    </div>
                    <h5 class="fw-bold">Разработка</h5>
                    <p class="text-muted">Создаем решение с регулярными отчетами</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6" data-aos="fade-right" data-aos-delay="300">
                <div class="text-center">
                    <div class="process-step bg-info text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <span class="fw-bold fs-3">4</span>
                    </div>
                    <h5 class="fw-bold">Внедрение</h5>
                    <p class="text-muted">Запускаем систему и обучаем персонал</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="bg-gradient-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="display-5 fw-bold mb-3">Готовы обсудить ваш проект?</h2>
                <p class="lead mb-0">
                    Получите бесплатную консультацию и предварительную оценку стоимости
                </p>
            </div>
            <div class="col-lg-4 text-center">
                <a href="contacts.php" class="btn btn-warning btn-lg px-5 py-3">
                    <i class="fas fa-paper-plane me-2"></i>Связаться с нами
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?> 