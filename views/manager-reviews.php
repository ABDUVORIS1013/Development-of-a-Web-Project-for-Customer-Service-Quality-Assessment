<?php
// views/manager-reviews.php — страница менеджера с фильтрацией отзывов

session_start();
require_once __DIR__ . '/../src/Database.php';

$db = Database::getInstance();

// Проверяем авторизацию
if (!isset($_SESSION['user_id'])) {
    header('Location: ?page=login');
    exit;
}

// Проверяем роль (только manager и admin могут видеть эту страницу)
if (!in_array($_SESSION['user_role'], ['manager', 'admin'])) {
    header('Location: ?page=index');
    exit;
}

// Получаем параметры фильтрации из URL
$filterService = isset($_GET['service']) ? (int)$_GET['service'] : 0;
$filterDateFrom = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$filterDateTo = isset($_GET['date_to']) ? $_GET['date_to'] : '';

// Формируем SQL-запрос с фильтрами
$sql = "
    SELECT 
        r.id, 
        r.rating, 
        r.text, 
        r.created_at,
        u.email AS user_email,
        s.name AS service_name,
        c.name AS category_name
    FROM reviews r
    JOIN users u ON u.id = r.user_id
    JOIN services s ON s.id = r.service_id
    JOIN service_categories c ON c.id = s.category_id
    WHERE 1=1
";

$params = [];

// Фильтр по услуге
if ($filterService > 0) {
    $sql .= " AND s.id = ?";
    $params[] = $filterService;
}

// Фильтр по дате "от"
if (!empty($filterDateFrom)) {
    $sql .= " AND DATE(r.created_at) >= ?";
    $params[] = $filterDateFrom;
}

// Фильтр по дате "до"
if (!empty($filterDateTo)) {
    $sql .= " AND DATE(r.created_at) <= ?";
    $params[] = $filterDateTo;
}

$sql .= " ORDER BY r.created_at DESC";

$reviews = $db->fetchAll($sql, $params);

// Получаем список услуг для фильтра
$services = $db->fetchAll("SELECT id, name FROM services WHERE is_active = 1 ORDER BY name");

// Статистика по отфильтрованным отзывам
$stats = $db->fetchOne("
    SELECT 
        COUNT(*) as total,
        ROUND(AVG(rating), 1) as avg_rating,
        SUM(CASE WHEN rating >= 4 THEN 1 ELSE 0 END) as positive,
        SUM(CASE WHEN rating <= 2 THEN 1 ELSE 0 END) as negative
    FROM reviews r
    JOIN services s ON s.id = r.service_id
    WHERE 1=1
    " . ($filterService > 0 ? "AND s.id = $filterService" : "") . "
    " . (!empty($filterDateFrom) ? "AND DATE(r.created_at) >= '$filterDateFrom'" : "") . "
    " . (!empty($filterDateTo) ? "AND DATE(r.created_at) <= '$filterDateTo'" : "") . "
");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель менеджера</title>
    <link rel="stylesheet" href="/MyFirstProject/public/style.css">
</head>
<body>
    <header>
        <h1>Панель менеджера — Отзывы</h1>
        <nav>
            <a href="?page=index">Главная</a> |
            <a href="?page=services">Каталог услуг</a> |
            <a href="?page=all-reviews">Все отзывы</a> |
            <a href="?page=profile">Профиль</a> |
            <a href="?page=logout">Выйти</a>
        </nav>
    </header>
    
    <main>
        <!-- Фильтры -->
        <div class="card">
            <h2>Фильтры</h2>
            <form method="GET" action="?page=manager-reviews">
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
                    <div class="form-group">
                        <label for="service">Услуга:</label>
                        <select id="service" name="service">
                            <option value="0">Все услуги</option>
                            <?php foreach ($services as $service): ?>
                                <option value="<?= $service['id'] ?>" 
                                    <?= $filterService == $service['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($service['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="date_from">Дата от:</label>
                        <input type="date" id="date_from" name="date_from" value="<?= $filterDateFrom ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="date_to">Дата до:</label>
                        <input type="date" id="date_to" name="date_to" value="<?= $filterDateTo ?>">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Применить фильтр</button>
                <a href="?page=manager-reviews" class="btn btn-secondary" style="margin-left: 8px;">Сбросить</a>
            </form>
        </div>
        
        <!-- Статистика -->
        <div class="card">
            <h2>Статистика по отфильтрованным отзывам</h2>
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
                <div style="text-align: center; padding: 16px; background: #F8FAFC; border-radius: 8px;">
                    <div style="font-size: 32px; font-weight: bold; color: #2563EB;"><?= $stats['total'] ?></div>
                    <div style="color: #64748B; font-size: 14px;">Всего отзывов</div>
                </div>
                <div style="text-align: center; padding: 16px; background: #F8FAFC; border-radius: 8px;">
                    <div style="font-size: 32px; font-weight: bold; color: #F59E0B;">
                        <?= $stats['avg_rating'] ?> ★
                    </div>
                    <div style="color: #64748B; font-size: 14px;">Средний рейтинг</div>
                </div>
                <div style="text-align: center; padding: 16px; background: #D1FAE5; border-radius: 8px;">
                    <div style="font-size: 32px; font-weight: bold; color: #10B981;"><?= $stats['positive'] ?></div>
                    <div style="color: #64748B; font-size: 14px;">Положительных (4-5★)</div>
                </div>
                <div style="text-align: center; padding: 16px; background: #FEE2E2; border-radius: 8px;">
                    <div style="font-size: 32px; font-weight: bold; color: #EF4444;"><?= $stats['negative'] ?></div>
                    <div style="color: #64748B; font-size: 14px;">Отрицательных (1-2★)</div>
                </div>
            </div>
        </div>
        
        <!-- Список отзывов -->
        <?php if (empty($reviews)): ?>
            <div class="card">
                <p>Отзывы не найдены по выбранным фильтрам.</p>
            </div>
        <?php else: ?>
            <div class="card">
                <h2>Отзывы (<?= count($reviews) ?>)</h2>
                <?php foreach ($reviews as $review): ?>
                    <div style="border-bottom: 1px solid #E2E8F0; padding: 16px 0;">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div>
                                <h3 style="margin-bottom: 4px;"><?= htmlspecialchars($review['service_name']) ?></h3>
                                <p class="category" style="margin: 0;">
                                    <?= htmlspecialchars($review['category_name']) ?> · 
                                    Автор: <?= htmlspecialchars($review['user_email']) ?>
                                </p>
                            </div>
                            <div style="color: #F59E0B; font-size: 20px;">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?= $i <= $review['rating'] ? '★' : '☆' ?>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <p style="margin-top: 12px; color: #0F172A;"><?= htmlspecialchars($review['text']) ?></p>
                        <p class="category" style="margin-top: 8px; font-size: 13px;">
                            📅 <?= date('d.m.Y H:i', strtotime($review['created_at'])) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>