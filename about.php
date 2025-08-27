<?php
$page_title = 'О компании';
$page_description = 'Информация о компании ООО Аплана - ведущий разработчик IT-решений для бизнеса';
include 'includes/header.php';
?>

<!-- Hero секция -->
<section class="bg-light text-dark py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="display-4 fw-bold mb-4 text-dark">О компании ООО Аплана</h1>
                <p class="lead text-dark">
                    Мы - команда профессионалов, которая на протяжении 15 лет создает 
                    инновационные IT-решения для бизнеса любого масштаба.
                </p>
            </div>
            <div class="col-lg-6 text-center" data-aos="fade-left">
                <i class="fas fa-building display-1 text-primary"></i>
            </div>
        </div>
    </div>
</section>

<!-- Основная информация -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <h2 class="mb-4">Наша история</h2>
                        <p class="lead">
                            ООО Аплана основана в 2008 году группой энтузиастов-программистов, 
                            которые верили в силу технологий для трансформации бизнеса.
                        </p>
                        
                        <p>
                            За 15 лет работы мы выросли от небольшой команды разработчиков 
                            до ведущей IT-компании, обслуживающей более 500 клиентов по всей России. 
                            Наша экспертиза охватывает все аспекты современных информационных технологий.
                        </p>
                        
                        <h3 class="mt-5 mb-3">Наша миссия</h3>
                        <p>
                            Мы стремимся помочь бизнесу достичь новых высот через внедрение 
                            современных IT-решений. Каждый проект для нас - это возможность 
                            создать что-то уникальное и полезное.
                        </p>
                        
                        <h3 class="mt-4 mb-3">Наши ценности</h3>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-star text-primary me-3 mt-1"></i>
                                    <div>
                                        <h5>Качество</h5>
                                        <p class="mb-0">Мы никогда не идем на компромиссы в вопросах качества</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-rocket text-success me-3 mt-1"></i>
                                    <div>
                                        <h5>Инновации</h5>
                                        <p class="mb-0">Постоянно изучаем новые технологии и подходы</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-handshake text-warning me-3 mt-1"></i>
                                    <div>
                                        <h5>Партнерство</h5>
                                        <p class="mb-0">Строим долгосрочные отношения с клиентами</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-clock text-info me-3 mt-1"></i>
                                    <div>
                                        <h5>Надежность</h5>
                                        <p class="mb-0">Всегда выполняем обязательства в срок</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Команда -->
<section class="bg-light py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-4">Наша команда</h2>
                <p class="lead">Профессионалы своего дела</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up">
                <div class="team-card card border-0 text-center">
                    <div class="card-body p-4">
                        <div class="team-avatar mb-3">
                            <i class="fas fa-user-tie text-primary me-3 mt-1"></i>
                        </div>
                        <h5 class="fw-bold">Александр Петров</h5>
                        <p class="text-muted mb-3">Генеральный директор</p>
                        <p class="small">15 лет опыта в IT-индустрии</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="team-card card border-0 text-center">
                    <div class="card-body p-4">
                        <div class="team-avatar mb-3">
                            <i class="fas fa-code text-success me-3 mt-1"></i>
                        </div>
                        <h5 class="fw-bold">Мария Иванова</h5>
                        <p class="text-muted mb-3">Технический директор</p>
                        <p class="small">12 лет опыта в разработке ПО</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="team-card card border-0 text-center">
                    <div class="card-body p-4">
                        <div class="team-avatar mb-3">
                            <i class="fas fa-chart-line text-warning me-3 mt-1"></i>
                        </div>
                        <h5 class="fw-bold">Дмитрий Сидоров</h5>
                        <p class="text-muted mb-3">Руководитель проектов</p>
                        <p class="small">8 лет опыта в управлении проектами</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Достижения -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-4">Наши достижения</h2>
                <p class="lead">Результаты нашей работы говорят сами за себя</p>
            </div>
        </div>
        
        <div class="row text-center g-4">
            <div class="col-lg-3 col-md-6" data-aos="zoom-in">
                <div class="stats-card">
                    <h3 class="stats-number" data-target="500">0</h3>
                    <p class="text-muted">Довольных клиентов</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="stats-card">
                    <h3 class="stats-number" data-target="1200">0</h3>
                    <p class="text-muted">Завершенных проектов</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="stats-card">
                    <h3 class="stats-number" data-target="15">0</h3>
                    <p class="text-muted">Лет на рынке</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="stats-card">
                    <h3 class="stats-number" data-target="50">0</h3>
                    <p class="text-muted">Наград и сертификатов</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?> 