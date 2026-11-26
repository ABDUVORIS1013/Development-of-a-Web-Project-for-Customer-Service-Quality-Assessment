<?php
// views/all-reviews.php — страница просмотра всех отзывов

session_start();
require_once __DIR__ . '/../src/Database.php';

$db = Database::getInstance();

// Проверяем авторизацию
if (!isset($_SESSION['user_id'])) {
    header('Location: ?page=login');
    exit;
}

// Получаем все отзывы с JOIN по пользователям и услугам
$reviews = $db->fetchAll("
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
    ORDER BY r.created_at DESC
");

// Подсчёт статистики
$stats = $db->fetchOne("
    SELECT 
        COUNT(*) as total,
        ROUND(AVG(rating), 1) as avg_rating
    FROM reviews
");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Все отзывы</title>
    <link rel="stylesheet" href="/MyFirstProject/public/style.css">
</head>
<body>
    <header>
        <h1>Все отзывы</h1>
        <nav>
            <a href="?page=index">Главная</a> |
            <a href="?page=services">Каталог услуг</a> |
            <a href="?page=profile">Профиль</a> |
            <a href="?page=logout">Выйти</a>
        </nav>
    </header>
    
    <main>
        <!-- Блок статистики -->
        <div class="card">
            <h2>Статистика</h2>
            <p><strong>Всего отзывов:</strong> <?= $stats['total'] ?></p>
            <p><strong>Средний рейтинг:</strong> 
                <span style="color: #F59E0B; font-size: 20px;">★</span> 
                <?= $stats['avg_rating'] ?> из 5
            </p>
        </div>

        <!-- Список отзывов -->
        <?php if (empty($reviews)): ?>
            <div class="card">
                <p>Отзывов пока нет. Будьте первым!</p>
                <a href="?page=services" class="btn btn-primary">Перейти к услугам</a>
            </div>
        <?php else: ?>
            <?php foreach ($reviews as $review): ?>
                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div>
                            <h3><?= htmlspecialchars($review['service_name']) ?></h3>
                            <p class="category">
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
                    <p class="category" style="margin-top: 12px; font-size: 13px;">
                        📅 <?= date('d.m.Y H:i', strtotime($review['created_at'])) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</body>
</html>