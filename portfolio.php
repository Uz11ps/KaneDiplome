<?php
$page_title = 'Портфолио';
$page_description = 'Наши проекты - примеры успешно реализованных IT-решений для различных сфер бизнеса';
include 'includes/header.php';

require_once 'classes/Database.php';
$db = Database::getInstance();

// Получение параметров фильтрации
$category = $_GET['category'] ?? 'all';
$search = $_GET['search'] ?? '';
$page = (int)($_GET['page'] ?? 1);
$per_page = 9;
$offset = ($page - 1) * $per_page;

// Построение запроса с фильтрами
$where_conditions = [];
$params = [];

if ($category !== 'all') {
    $where_conditions[] = "category = ?";
    $params[] = $category;
}

if (!empty($search)) {
    $where_conditions[] = "(title LIKE ? OR description LIKE ? OR client LIKE ?)";
    $search_param = "%{$search}%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Получение проектов
$projects_query = "SELECT * FROM portfolio {$where_clause} ORDER BY featured DESC, created_at DESC LIMIT {$per_page} OFFSET {$offset}";
$projects = $db->select($projects_query, $params);

// Подсчет общего количества для пагинации
$count_query = "SELECT COUNT(*) as total FROM portfolio {$where_clause}";
$total_count = $db->selectOne($count_query, $params)['total'];
$total_pages = ceil($total_count / $per_page);

// Получение категорий для фильтра
$categories = $db->select("SELECT category, COUNT(*) as count FROM portfolio GROUP BY category ORDER BY count DESC");
?>

<div class="main-content">
    <!-- Hero секция портфолио -->
    <section class="portfolio-hero bg-gradient-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8" data-aos="fade-right">
                    <h1 class="display-4 fw-bold mb-4">Наше портфолио</h1>
                    <p class="lead mb-4">
                        Познакомьтесь с нашими успешными проектами. Каждый из них - это уникальное решение, 
                        созданное с учетом специфики бизнеса клиента.
                    </p>
                    <div class="portfolio-stats row text-center">
                        <div class="col-4">
                            <h3 class="fw-bold"><?php echo $total_count; ?>+</h3>
                            <small>Проектов</small>
                        </div>
                        <div class="col-4">
                            <h3 class="fw-bold">5</h3>
                            <small>Категорий</small>
                        </div>
                        <div class="col-4">
                            <h3 class="fw-bold">100%</h3>
                            <small>Успешных</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-center" data-aos="fade-left">
                    <div class="portfolio-hero-icon">
                        <i class="fas fa-briefcase display-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Фильтры и поиск -->
    <section class="portfolio-filters py-4 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <!-- Категории -->
                    <div class="filter-categories">
                        <button class="btn filter-btn <?php echo $category === 'all' ? 'active' : ''; ?>" 
                                data-category="all">
                            Все проекты (<?php echo $total_count; ?>)
                        </button>
                        <?php foreach ($categories as $cat): ?>
                            <button class="btn filter-btn <?php echo $category === $cat['category'] ? 'active' : ''; ?>" 
                                    data-category="<?php echo $cat['category']; ?>">
                                <?php 
                                $cat_names = [
                                    'web' => 'Веб-разработка',
                                    'mobile' => 'Мобильные приложения',
                                    'desktop' => 'Десктоп приложения',
                                    'design' => 'Дизайн',
                                    'other' => 'Другое'
                                ];
                                echo $cat_names[$cat['category']] ?? $cat['category'];
                                ?>
                                (<?php echo $cat['count']; ?>)
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <!-- Поиск -->
                    <div class="portfolio-search">
                        <form method="GET" class="d-flex">
                            <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Поиск по проектам..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                            <button type="submit" class="btn btn-primary ms-2">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Проекты -->
    <section class="portfolio-projects py-5">
        <div class="container">
            <?php if (!empty($projects)): ?>
                <div class="row g-4" id="portfolioGrid">
                    <?php foreach ($projects as $project): ?>
                        <div class="col-lg-4 col-md-6 portfolio-item" data-aos="fade-up">
                            <div class="portfolio-card h-100">
                                <?php if ($project['featured']): ?>
                                    <div class="featured-badge">
                                        <i class="fas fa-star"></i> Рекомендуемый
                                    </div>
                                <?php endif; ?>
                                
                                <div class="portfolio-image">
                                    <?php if ($project['image']): ?>
                                        <img src="uploads/portfolio/<?php echo htmlspecialchars($project['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($project['title']); ?>">
                                    <?php else: ?>
                                        <div class="placeholder-image">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="portfolio-overlay">
                                        <div class="overlay-content">
                                            <h5><?php echo htmlspecialchars($project['title']); ?></h5>
                                            <p><?php echo htmlspecialchars($project['client']); ?></p>
                                            <div class="overlay-actions">
                                                <a href="portfolio-single.php?slug=<?php echo $project['slug']; ?>" 
                                                   class="btn btn-light btn-sm">
                                                    <i class="fas fa-eye me-1"></i>Подробнее
                                                </a>
                                                <?php if ($project['project_url']): ?>
                                                    <a href="<?php echo htmlspecialchars($project['project_url']); ?>" 
                                                       target="_blank" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-external-link-alt me-1"></i>Открыть
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="portfolio-content">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="category-badge category-<?php echo $project['category']; ?>">
                                            <?php echo $cat_names[$project['category']] ?? $project['category']; ?>
                                        </span>
                                        <small class="text-muted">
                                            <?php echo date('Y', strtotime($project['created_at'])); ?>
                                        </small>
                                    </div>
                                    
                                    <h5 class="portfolio-title">
                                        <a href="portfolio-single.php?slug=<?php echo $project['slug']; ?>">
                                            <?php echo htmlspecialchars($project['title']); ?>
                                        </a>
                                    </h5>
                                    
                                    <p class="portfolio-description">
                                        <?php echo htmlspecialchars(substr($project['description'], 0, 120)); ?>...
                                    </p>
                                    
                                    <div class="portfolio-client mb-3">
                                        <strong>Клиент:</strong> <?php echo htmlspecialchars($project['client']); ?>
                                    </div>
                                    
                                    <?php if ($project['technologies']): ?>
                                        <div class="portfolio-tech">
                                            <?php 
                                            $technologies = json_decode($project['technologies'], true);
                                            foreach (array_slice($technologies, 0, 3) as $tech): 
                                            ?>
                                                <span class="tech-badge"><?php echo htmlspecialchars($tech); ?></span>
                                            <?php endforeach; ?>
                                            <?php if (count($technologies) > 3): ?>
                                                <span class="tech-badge more">+<?php echo count($technologies) - 3; ?></span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Пагинация -->
                <?php if ($total_pages > 1): ?>
                    <nav class="mt-5" aria-label="Пагинация портфолио">
                        <ul class="pagination justify-content-center">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page-1; ?>&category=<?php echo $category; ?>&search=<?php echo urlencode($search); ?>">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <?php for ($i = max(1, $page-2); $i <= min($total_pages, $page+2); $i++): ?>
                                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&category=<?php echo $category; ?>&search=<?php echo urlencode($search); ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page+1; ?>&category=<?php echo $category; ?>&search=<?php echo urlencode($search); ?>">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-search display-1 text-muted mb-4"></i>
                    <h3 class="text-muted">Проекты не найдены</h3>
                    <p class="text-muted">Попробуйте изменить параметры поиска или фильтрации</p>
                    <a href="portfolio.php" class="btn btn-primary">Показать все проекты</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- CTA секция -->
    <section class="portfolio-cta bg-light py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8" data-aos="fade-right">
                    <h3 class="fw-bold mb-3">Хотите обсудить ваш проект?</h3>
                    <p class="lead mb-0">
                        Мы готовы воплотить в жизнь самые смелые идеи. 
                        Расскажите о своих планах, и мы предложим оптимальное решение.
                    </p>
                </div>
                <div class="col-lg-4 text-end" data-aos="fade-left">
                    <a href="request.php" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-paper-plane me-2"></i>Оставить заявку
                    </a>
                    <a href="calculator.php" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-calculator me-2"></i>Калькулятор
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Фильтрация по категориям
    const filterBtns = document.querySelectorAll('.filter-btn');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const category = this.dataset.category;
            const currentSearch = new URLSearchParams(window.location.search).get('search') || '';
            
            let url = `portfolio.php?category=${category}`;
            if (currentSearch) {
                url += `&search=${encodeURIComponent(currentSearch)}`;
            }
            
            window.location.href = url;
        });
    });
    
    // Анимация появления карточек
    const portfolioItems = document.querySelectorAll('.portfolio-item');
    portfolioItems.forEach((item, index) => {
        item.style.animationDelay = `${index * 0.1}s`;
    });
});
</script>

<?php include 'includes/footer.php'; ?> 