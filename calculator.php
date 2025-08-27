<?php
$page_title = 'Калькулятор стоимости';
$page_description = 'Рассчитайте примерную стоимость вашего IT-проекта с помощью нашего интерактивного калькулятора';
include 'includes/header.php';

require_once 'classes/Database.php';
$db = Database::getInstance();

// Получение настроек калькулятора
$calculator_settings = $db->select("SELECT * FROM calculator_settings WHERE active = 1 ORDER BY category, sort_order");

// Группировка настроек по категориям
$settings_by_category = [];
foreach ($calculator_settings as $setting) {
    $settings_by_category[$setting['category']][] = $setting;
}
?>

<div class="main-content">
    <!-- Hero секция калькулятора -->
    <section class="calculator-hero bg-gradient-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h1 class="display-4 fw-bold mb-4">Калькулятор стоимости</h1>
                    <p class="lead mb-4">
                        Получите предварительную оценку стоимости вашего проекта за несколько минут. 
                        Выберите нужные опции и получите детальный расчет.
                    </p>
                    <div class="calculator-features">
                        <div class="feature-item d-flex align-items-center mb-2">
                            <i class="fas fa-check-circle me-3"></i>
                            <span>Мгновенный расчет</span>
                        </div>
                        <div class="feature-item d-flex align-items-center mb-2">
                            <i class="fas fa-check-circle me-3"></i>
                            <span>Детализированная смета</span>
                        </div>
                        <div class="feature-item d-flex align-items-center">
                            <i class="fas fa-check-circle me-3"></i>
                            <span>Отправка результата на email</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center" data-aos="fade-left">
                    <div class="calculator-hero-icon">
                        <i class="fas fa-calculator display-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Калькулятор -->
    <section class="calculator-section py-5">
        <div class="container">
            <div class="row">
                <!-- Форма калькулятора -->
                <div class="col-lg-8">
                    <div class="calculator-form-wrapper">
                        <h3 class="mb-4">Настройте параметры проекта</h3>
                        
                        <form id="calculatorForm" class="calculator-form">
                            <!-- Тип проекта -->
                            <?php if (isset($settings_by_category['project_type'])): ?>
                                <div class="calculator-step" data-step="1">
                                    <div class="step-header">
                                        <div class="step-number">1</div>
                                        <h4>Тип проекта</h4>
                                        <p class="text-muted">Выберите основной тип разрабатываемого решения</p>
                                    </div>
                                    
                                    <div class="options-grid">
                                        <?php foreach ($settings_by_category['project_type'] as $option): ?>
                                            <div class="option-card" data-option="project_type" data-value="<?php echo $option['option_name']; ?>" 
                                                 data-price="<?php echo $option['base_price']; ?>" data-multiplier="<?php echo $option['multiplier']; ?>">
                                                <div class="option-icon">
                                                    <i class="fas fa-<?php 
                                                        echo match($option['option_name']) {
                                                            'landing' => 'file-alt',
                                                            'corporate' => 'building',
                                                            'ecommerce' => 'shopping-cart',
                                                            'crm' => 'users-cog',
                                                            'mobile_app' => 'mobile-alt',
                                                            default => 'laptop-code'
                                                        };
                                                    ?>"></i>
                                                </div>
                                                <h5><?php echo htmlspecialchars($option['option_label']); ?></h5>
                                                <p class="option-description"><?php echo htmlspecialchars($option['description']); ?></p>
                                                <div class="option-price">от <?php echo number_format($option['base_price'], 0, '', ' '); ?> ₽</div>
                                                <input type="radio" name="project_type" value="<?php echo $option['option_name']; ?>" class="d-none">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Дизайн -->
                            <?php if (isset($settings_by_category['design'])): ?>
                                <div class="calculator-step" data-step="2">
                                    <div class="step-header">
                                        <div class="step-number">2</div>
                                        <h4>Дизайн</h4>
                                        <p class="text-muted">Выберите подход к созданию дизайна</p>
                                    </div>
                                    
                                    <div class="options-list">
                                        <?php foreach ($settings_by_category['design'] as $option): ?>
                                            <div class="option-item" data-option="design" data-value="<?php echo $option['option_name']; ?>" 
                                                 data-price="<?php echo $option['base_price']; ?>" data-multiplier="<?php echo $option['multiplier']; ?>">
                                                <div class="option-content">
                                                    <h6><?php echo htmlspecialchars($option['option_label']); ?></h6>
                                                    <p><?php echo htmlspecialchars($option['description']); ?></p>
                                                </div>
                                                <div class="option-price-small">
                                                    <?php if ($option['base_price'] > 0): ?>
                                                        +<?php echo number_format($option['base_price'], 0, '', ' '); ?> ₽
                                                    <?php else: ?>
                                                        <?php echo $option['multiplier'] != 1 ? 'x' . $option['multiplier'] : 'включено'; ?>
                                                    <?php endif; ?>
                                                </div>
                                                <input type="radio" name="design" value="<?php echo $option['option_name']; ?>" class="d-none">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Функциональность -->
                            <?php if (isset($settings_by_category['features'])): ?>
                                <div class="calculator-step" data-step="3">
                                    <div class="step-header">
                                        <div class="step-number">3</div>
                                        <h4>Дополнительная функциональность</h4>
                                        <p class="text-muted">Выберите необходимые возможности (можно несколько)</p>
                                    </div>
                                    
                                    <div class="features-grid">
                                        <?php foreach ($settings_by_category['features'] as $option): ?>
                                            <div class="feature-item" data-option="features" data-value="<?php echo $option['option_name']; ?>" 
                                                 data-price="<?php echo $option['base_price']; ?>" data-multiplier="<?php echo $option['multiplier']; ?>">
                                                <div class="feature-checkbox">
                                                    <input type="checkbox" name="features[]" value="<?php echo $option['option_name']; ?>" id="feature_<?php echo $option['option_name']; ?>">
                                                    <label for="feature_<?php echo $option['option_name']; ?>"></label>
                                                </div>
                                                <div class="feature-content">
                                                    <h6><?php echo htmlspecialchars($option['option_label']); ?></h6>
                                                    <p><?php echo htmlspecialchars($option['description']); ?></p>
                                                </div>
                                                <div class="feature-price">+<?php echo number_format($option['base_price'], 0, '', ' '); ?> ₽</div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Сложность и сроки -->
                            <div class="calculator-step" data-step="4">
                                <div class="step-header">
                                    <div class="step-number">4</div>
                                    <h4>Сложность и сроки</h4>
                                    <p class="text-muted">Определите уровень сложности и временные рамки</p>
                                </div>
                                
                                <div class="row">
                                    <?php if (isset($settings_by_category['complexity'])): ?>
                                        <div class="col-md-6">
                                            <h6 class="mb-3">Сложность реализации</h6>
                                            <div class="complexity-options">
                                                <?php foreach ($settings_by_category['complexity'] as $option): ?>
                                                    <div class="complexity-item" data-option="complexity" data-value="<?php echo $option['option_name']; ?>" 
                                                         data-price="<?php echo $option['base_price']; ?>" data-multiplier="<?php echo $option['multiplier']; ?>">
                                                        <input type="radio" name="complexity" value="<?php echo $option['option_name']; ?>" id="complexity_<?php echo $option['option_name']; ?>">
                                                        <label for="complexity_<?php echo $option['option_name']; ?>">
                                                            <span class="complexity-label"><?php echo htmlspecialchars($option['option_label']); ?></span>
                                                            <span class="complexity-multiplier">x<?php echo $option['multiplier']; ?></span>
                                                        </label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (isset($settings_by_category['timeline'])): ?>
                                        <div class="col-md-6">
                                            <h6 class="mb-3">Временные рамки</h6>
                                            <div class="timeline-options">
                                                <?php foreach ($settings_by_category['timeline'] as $option): ?>
                                                    <div class="timeline-item" data-option="timeline" data-value="<?php echo $option['option_name']; ?>" 
                                                         data-price="<?php echo $option['base_price']; ?>" data-multiplier="<?php echo $option['multiplier']; ?>">
                                                        <input type="radio" name="timeline" value="<?php echo $option['option_name']; ?>" id="timeline_<?php echo $option['option_name']; ?>">
                                                        <label for="timeline_<?php echo $option['option_name']; ?>">
                                                            <span class="timeline-label"><?php echo htmlspecialchars($option['option_label']); ?></span>
                                                            <span class="timeline-description"><?php echo htmlspecialchars($option['description']); ?></span>
                                                        </label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Результат расчета -->
                <div class="col-lg-4">
                    <div class="calculator-result sticky-top">
                        <div class="result-card">
                            <h4 class="mb-4">Стоимость проекта</h4>
                            
                            <div class="total-price">
                                <div class="price-amount" id="totalPrice">0 ₽</div>
                                <div class="price-note">предварительная оценка</div>
                            </div>
                            
                            <div class="calculation-details" id="calculationDetails">
                                <div class="detail-item">
                                    <span>Выберите тип проекта для начала расчета</span>
                                </div>
                            </div>
                            
                            <div class="price-actions">
                                <button type="button" class="btn btn-primary btn-lg w-100 mb-3" id="sendCalculation" disabled>
                                    <i class="fas fa-paper-plane me-2"></i>Отправить на email
                                </button>
                                <button type="button" class="btn btn-outline-primary w-100" id="createRequest" disabled>
                                    <i class="fas fa-plus me-2"></i>Создать заявку
                                </button>
                            </div>
                            
                            <div class="price-disclaimer">
                                <small class="text-muted">
                                    * Финальная стоимость может отличаться в зависимости от детального технического задания
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Модальное окно для отправки на email -->
<div class="modal fade" id="emailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Отправить расчет на email</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="emailForm">
                    <div class="mb-3">
                        <label for="userEmail" class="form-label">Email адрес</label>
                        <input type="email" class="form-control" id="userEmail" required>
                    </div>
                    <div class="mb-3">
                        <label for="userName" class="form-label">Имя (необязательно)</label>
                        <input type="text" class="form-control" id="userName">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-primary" id="sendEmail">Отправить</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const calculatorForm = document.getElementById('calculatorForm');
    const totalPriceEl = document.getElementById('totalPrice');
    const detailsEl = document.getElementById('calculationDetails');
    const sendBtn = document.getElementById('sendCalculation');
    const requestBtn = document.getElementById('createRequest');
    
    let currentCalculation = {
        basePrice: 0,
        features: [],
        multipliers: { design: 1, complexity: 1, timeline: 1 },
        total: 0,
        selectedOptions: {}
    };

    // Обработчики для option-card (тип проекта)
    document.querySelectorAll('.option-card').forEach(card => {
        card.addEventListener('click', function() {
            const container = this.closest('.calculator-step');
            container.querySelectorAll('.option-card').forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            
            updateCalculation();
        });
    });

    // Обработчики для option-item (дизайн)
    document.querySelectorAll('.option-item').forEach(item => {
        item.addEventListener('click', function() {
            const container = this.closest('.calculator-step');
            container.querySelectorAll('.option-item').forEach(i => i.classList.remove('selected'));
            this.classList.add('selected');
            
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            
            updateCalculation();
        });
    });

    // Обработчики для чекбоксов функций
    document.querySelectorAll('.feature-item input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const featureItem = this.closest('.feature-item');
            featureItem.classList.toggle('selected', this.checked);
            updateCalculation();
        });
    });

    // Обработчики для сложности и сроков
    document.querySelectorAll('.complexity-item input, .timeline-item input').forEach(radio => {
        radio.addEventListener('change', updateCalculation);
    });

    function updateCalculation() {
        // Сброс расчета
        currentCalculation = {
            basePrice: 0,
            features: [],
            multipliers: { design: 1, complexity: 1, timeline: 1 },
            total: 0,
            selectedOptions: {}
        };

        let details = [];

        // Тип проекта (базовая стоимость)
        const projectType = document.querySelector('input[name="project_type"]:checked');
        if (projectType) {
            const card = projectType.closest('.option-card');
            currentCalculation.basePrice = parseFloat(card.dataset.price);
            currentCalculation.selectedOptions.project_type = {
                value: projectType.value,
                label: card.querySelector('h5').textContent,
                price: currentCalculation.basePrice
            };
            details.push(`${card.querySelector('h5').textContent}: ${formatPrice(currentCalculation.basePrice)}`);
        }

        // Дизайн (множитель)
        const design = document.querySelector('input[name="design"]:checked');
        if (design) {
            const item = design.closest('.option-item');
            currentCalculation.multipliers.design = parseFloat(item.dataset.multiplier);
            const designPrice = parseFloat(item.dataset.price);
            currentCalculation.selectedOptions.design = {
                value: design.value,
                label: item.querySelector('h6').textContent,
                price: designPrice,
                multiplier: currentCalculation.multipliers.design
            };
            if (designPrice > 0) {
                details.push(`${item.querySelector('h6').textContent}: +${formatPrice(designPrice)}`);
            } else if (currentCalculation.multipliers.design !== 1) {
                details.push(`${item.querySelector('h6').textContent}: x${currentCalculation.multipliers.design}`);
            }
        }

        // Функции
        const features = document.querySelectorAll('input[name="features[]"]:checked');
        currentCalculation.selectedOptions.features = [];
        features.forEach(feature => {
            const item = feature.closest('.feature-item');
            const price = parseFloat(item.dataset.price);
            currentCalculation.features.push(price);
            currentCalculation.selectedOptions.features.push({
                value: feature.value,
                label: item.querySelector('h6').textContent,
                price: price
            });
            details.push(`${item.querySelector('h6').textContent}: +${formatPrice(price)}`);
        });

        // Сложность
        const complexity = document.querySelector('input[name="complexity"]:checked');
        if (complexity) {
            const item = complexity.closest('.complexity-item');
            currentCalculation.multipliers.complexity = parseFloat(item.dataset.multiplier);
            currentCalculation.selectedOptions.complexity = {
                value: complexity.value,
                label: item.querySelector('.complexity-label').textContent,
                multiplier: currentCalculation.multipliers.complexity
            };
            if (currentCalculation.multipliers.complexity !== 1) {
                details.push(`Сложность: x${currentCalculation.multipliers.complexity}`);
            }
        }

        // Сроки
        const timeline = document.querySelector('input[name="timeline"]:checked');
        if (timeline) {
            const item = timeline.closest('.timeline-item');
            currentCalculation.multipliers.timeline = parseFloat(item.dataset.multiplier);
            currentCalculation.selectedOptions.timeline = {
                value: timeline.value,
                label: item.querySelector('.timeline-label').textContent,
                multiplier: currentCalculation.multipliers.timeline
            };
            if (currentCalculation.multipliers.timeline !== 1) {
                details.push(`Сроки: x${currentCalculation.multipliers.timeline}`);
            }
        }

        // Расчет итоговой стоимости
        let total = currentCalculation.basePrice;
        
        // Добавляем функции
        currentCalculation.features.forEach(price => total += price);
        
        // Применяем множители
        total *= currentCalculation.multipliers.design;
        total *= currentCalculation.multipliers.complexity;
        total *= currentCalculation.multipliers.timeline;
        
        currentCalculation.total = total;

        // Обновление интерфейса
        totalPriceEl.textContent = formatPrice(total);
        
        if (details.length > 0) {
            detailsEl.innerHTML = details.map(detail => `<div class="detail-item">${detail}</div>`).join('');
            sendBtn.disabled = false;
            requestBtn.disabled = false;
        } else {
            detailsEl.innerHTML = '<div class="detail-item">Выберите тип проекта для начала расчета</div>';
            sendBtn.disabled = true;
            requestBtn.disabled = true;
        }
    }

    function formatPrice(price) {
        return new Intl.NumberFormat('ru-RU').format(Math.round(price)) + ' ₽';
    }

    // Отправка на email
    sendBtn.addEventListener('click', () => {
        if (currentCalculation.total > 0) {
            const modal = new bootstrap.Modal(document.getElementById('emailModal'));
            modal.show();
        }
    });

    document.getElementById('sendEmail').addEventListener('click', async function() {
        const email = document.getElementById('userEmail').value;
        const name = document.getElementById('userName').value;
        
        if (!email) return;
        
        const data = {
            action: 'send_calculation',
            email: email,
            name: name,
            calculation: currentCalculation
        };
        
        try {
            const response = await fetch('api/calculator.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('Расчет отправлен на ваш email!');
                bootstrap.Modal.getInstance(document.getElementById('emailModal')).hide();
            } else {
                alert('Ошибка при отправке: ' + result.message);
            }
        } catch (error) {
            alert('Произошла ошибка при отправке');
        }
    });

    // Создание заявки
    requestBtn.addEventListener('click', () => {
        if (currentCalculation.total > 0) {
            localStorage.setItem('calculatorResult', JSON.stringify(currentCalculation));
            window.location.href = 'request.php?from_calculator=1';
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?> 