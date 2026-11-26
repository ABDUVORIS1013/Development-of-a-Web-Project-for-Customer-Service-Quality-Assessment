<?php
// views/services.php — каталог услуг
session_start();
require_once __DIR__ . '/../src/Database.php';

$db = Database::getInstance();

// Получаем услуги вместе с названиями категорий (только активные)
$services = $db->fetchAll("
    SELECT s.id, s.name, s.description, c.name as category_name 
    FROM services s 
    JOIN service_categories c ON s.category_id = c.id 
    WHERE s.is_active = 1
    ORDER BY s.id
");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог услуг</title>
    <link rel="stylesheet" href="/MyFirstProject/public/style.css">
</head>
<body>
    <header>
        <h1>Каталог услуг</h1>
        <nav>
            <a href="?page=index">Главная</a> |
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="?page=profile">Профиль</a> |
                <a href="?page=logout">Выйти</a>
            <?php else: ?>
                <a href="?page=login">Войти</a> |
                <a href="?page=register">Регистрация</a>
            <?php endif; ?>
        </nav>
    </header>
    
    <main>
        <?php if (empty($services)): ?>
            <div class="card">
                <p>Услуги пока не добавлены.</p>
            </div>
        <?php else: ?>
            <div class="services-grid">
                <?php foreach ($services as $service): ?>
                    <div class="card">
                        <h3><?= htmlspecialchars($service['name']) ?></h3>
                        <p class="category"><strong>Категория:</strong> <?= htmlspecialchars($service['category_name']) ?></p>
                        <p><?= htmlspecialchars($service['description']) ?></p>
                        <a href="?page=review&id=<?= $service['id'] ?>" class="btn btn-primary">Оценить услугу</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>