<?php
// views/index.php — главная страница

// Подключаем Database для проверки
require_once __DIR__ . '/../src/Database.php';
$db = Database::getInstance();

$dbStatus = "❌ Не подключено";
try {
    $users = $db->fetchAll("SELECT * FROM users");
    $dbStatus = "✅ Подключено! Найдено пользователей: " . count($users);
} catch (PDOException $e) {
    $dbStatus = "⚠️ Ошибка: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оценка качества обслуживания</title>
    <link rel="stylesheet" href="/MyFirstProject/public/style.css">
</head>
<body>
    <header>
        <h1>Добро пожаловать в систему оценки качества!</h1>
        <nav>
            <a href="?page=services">Каталог услуг</a> |
            <a href="?page=all-reviews">Все отзывы</a> |
            <a href="?page=login">Войти</a> |
            <a href="?page=register">Регистрация</a>
        </nav>
    </header>
    
    <main>
        <div class="card">
            <h2>Статус системы</h2>
            <p><strong>База данных:</strong> <?php echo $dbStatus; ?></p>
            <p><strong>Версия PHP:</strong> <?php echo phpversion(); ?></p>
        </div>
    </main>
</body>
</html>