<?php
$page_title = 'Новости';
$page_description = 'Последние новости и события компании ООО Аплана';
include 'includes/header.php';

require_once 'classes/Database.php';
$db = Database::getInstance();

// Пагинация
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 6;
$offset = ($page - 1) * $limit;

// Получаем общее количество новостей
$total_news = $db->selectOne("SELECT COUNT(*) as count FROM news WHERE status = 'published'");
$total_count = $total_news['count'];
$total_pages = ceil($total_count / $limit);

// Получаем новости для текущей страницы
$news_list = $db->select("SELECT * FROM news WHERE status = 'published' ORDER BY created_at DESC LIMIT ? OFFSET ?", [$limit, $offset]);
?>

<!-- Hero секция -->
<section class="bg-light text-dark py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="display-4 fw-bold mb-4 text-dark">Новости компании</h1>
                <p class="lead text-dark">
                    Следите за последними событиями, достижениями и анонсами ООО Аплана. 
                    Будьте в курсе наших проектов и технологических новинок.
                </p>
            </div>
            <div class="col-lg-6 text-center" data-aos="fade-left">
                <i class="fas fa-newspaper display-1 text-primary"></i>
            </div>
        </div>
    </div>
</section>

<!-- Новости -->
<section class="py-5">
    <div class="container">
        <?php if (!empty($news_list)): ?>
            <div class="row g-4">
                <?php foreach ($news_list as $index => $news): ?>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo ($index % 3) * 100; ?>">
                        <div class="news-card card h-100 border-0 shadow-sm">
                            <?php if ($news['image']): ?>
                                <img src="uploads/news/<?php echo htmlspecialchars($news['image']); ?>" 
                                     class="card-img-top" style="height: 250px; object-fit: cover;" 
                                     alt="<?php echo htmlspecialchars($news['title']); ?>">
                            <?php else: ?>
                                <div class="card-img-top bg-gradient-primary d-flex align-items-center justify-content-center" style="height: 250px;">
                                    <i class="fas fa-newspaper text-white" style="font-size: 4rem;"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="mb-3">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        <?php echo date('d.m.Y', strtotime($news['created_at'])); ?>
                                    </small>
                                    <small class="text-muted ms-3">
                                        <i class="fas fa-eye me-1"></i>
                                        <?php echo number_format($news['views']); ?> просмотров
                                    </small>
                                </div>
                                
                                <h5 class="card-title fw-bold mb-3">
                                    <?php echo htmlspecialchars($news['title']); ?>
                                </h5>
                                
                                <p class="card-text text-muted flex-grow-1">
                                    <?php echo htmlspecialchars(substr($news['excerpt'] ?: strip_tags($news['content']), 0, 150)) . '...'; ?>
                                </p>
                                
                                <div class="mt-auto">
                                    <a href="news-single.php?slug=<?php echo htmlspecialchars($news['slug']); ?>" 
                                       class="btn btn-outline-primary">
                                        Читать полностью <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Пагинация -->
            <?php if ($total_pages > 1): ?>
                <nav aria-label="Пагинация новостей" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>">
                                    <i class="fas fa-chevron-left"></i> Предыдущая
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>">
                                    Следующая <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
            
        <?php else: ?>
            <!-- Пустое состояние -->
            <div class="row">
                <div class="col-lg-6 mx-auto text-center">
                    <div class="empty-state py-5">
                        <i class="fas fa-newspaper text-muted mb-4" style="font-size: 5rem;"></i>
                        <h3 class="fw-bold mb-3">Новости пока отсутствуют</h3>
                        <p class="text-muted mb-4">
                            Мы работаем над наполнением раздела новостей. 
                            Следите за обновлениями на нашем сайте.
                        </p>
                        <a href="index.php" class="btn btn-primary">
                            <i class="fas fa-home me-2"></i>На главную
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Подписка на новости -->
<section class="bg-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mx-auto text-center">
                <h3 class="fw-bold mb-3">Подпишитесь на новости</h3>
                <p class="text-muted mb-4">
                    Получайте уведомления о новых статьях и событиях компании
                </p>
                
                <form class="row g-3 justify-content-center" id="subscribeForm">
                    <div class="col-md-8">
                        <input type="email" class="form-control form-control-lg" 
                               placeholder="Ваш email адрес" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-bell me-2"></i>Подписаться
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="bg-gradient-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="display-5 fw-bold mb-3">Хотите быть в курсе наших проектов?</h2>
                <p class="lead mb-0">
                    Следите за нашими новостями в социальных сетях и на сайте
                </p>
            </div>
            <div class="col-lg-4 text-center">
                <div class="social-links-large">
                    <a href="#" class="btn btn-outline-light btn-lg me-2 mb-2">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="btn btn-outline-light btn-lg me-2 mb-2">
                        <i class="fab fa-vk"></i>
                    </a>
                    <a href="#" class="btn btn-outline-light btn-lg me-2 mb-2">
                        <i class="fab fa-telegram"></i>
                    </a>
                    <a href="#" class="btn btn-outline-light btn-lg mb-2">
                        <i class="fab fa-linkedin"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('subscribeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const email = this.querySelector('input[type="email"]').value;
    
    // Здесь можно добавить AJAX запрос для подписки
    alert('Спасибо за подписку! Мы будем держать вас в курсе наших новостей.');
    this.reset();
});
</script>

<?php include 'includes/footer.php'; ?> 