<?php
// views/login.php — страница входа

require_once __DIR__ . '/../src/Database.php';

session_start(); // Запускаем сессию для хранения данных пользователя

$error = '';
$success = '';

// Если пользователь уже вошёл, перенаправляем на главную
if (isset($_SESSION['user_id'])) {
    header('Location: ?page=profile');
    exit;
}

// Обработка формы при отправке
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Валидация
    if (empty($email) || empty($password)) {
        $error = 'Заполните все поля!';
    } else {
        try {
            $db = Database::getInstance();
            
            // Ищем пользователя по email
            $user = $db->fetchOne("SELECT * FROM users WHERE email = ?", [$email]);
            
            if (!$user) {
                $error = 'Пользователь не найден!';
            } elseif (!password_verify($password, $user['password_hash'])) {
                $error = 'Неверный пароль!';
            } else {
                // Сохраняем данные пользователя в сессии
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                // Перенаправляем на профиль
                header('Location: ?page=profile');
                exit;
            }
        } catch (PDOException $e) {
            $error = 'Ошибка базы данных: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход в систему</title>
    <link rel="stylesheet" href="/MyFirstProject/public/style.css">
</head>
<body>
    <header>
        <h1>Вход в систему</h1>
        <nav>
            <a href="?page=index">Главная</a> |
            <a href="?page=register">Регистрация</a>
        </nav>
    </header>
    
    <main>
        <div class="card">
            <h2>Войти в аккаунт</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST" action="?page=login">
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Пароль:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Войти</button>
            </form>
            
            <p style="margin-top: 16px; color: #64748B;">
                Нет аккаунта? <a href="?page=register">Зарегистрируйтесь</a>
            </p>
        </div>
    </main>
</body>
</html>