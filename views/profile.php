<?php
// views/profile.php — страница профиля пользователя

session_start();

// Если пользователь не вошёл, перенаправляем на вход
if (!isset($_SESSION['user_id'])) {
    header('Location: ?page=login');
    exit;
}

$userEmail = $_SESSION['user_email'];
$userRole = $_SESSION['user_role'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Профиль</title>
    <link rel="stylesheet" href="/MyFirstProject/public/style.css">
</head>
<body>
    <header>
        <h1>Личный кабинет</h1>
        <nav>
            <a href="?page=index">Главная</a> |
            <a href="?page=services">Каталог услуг</a> |
            <a href="?page=all-reviews">Все отзывы</a> |
            <?php if ($userRole === 'admin'): ?>
                <a href="?page=admin">Админ-панель</a> |
            <?php endif; ?>
            <?php if (in_array($userRole, ['manager', 'admin'])): ?>
                <a href="?page=manager-reviews">Панель менеджера</a> |
            <?php endif; ?>
            <a href="?page=logout">Выйти</a>
        </nav>
    </header>
    
    <main>
        <div class="card">
            <h2>Добро пожаловать!</h2>
            <p><strong>Email:</strong> <?= htmlspecialchars($userEmail) ?></p>
            <p><strong>Роль:</strong> <?= htmlspecialchars($userRole) ?></p>
            
            <?php if ($userRole === 'admin'): ?>
                <p style="margin-top: 16px;">
                    <a href="?page=admin" class="btn btn-primary">Перейти в админ-панель</a>
                </p>
            <?php endif; ?>
            
            <?php if (in_array($userRole, ['manager', 'admin'])): ?>
                <p style="margin-top: 16px;">
                    <a href="?page=manager-reviews" class="btn btn-primary">Перейти в панель менеджера</a>
                </p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>