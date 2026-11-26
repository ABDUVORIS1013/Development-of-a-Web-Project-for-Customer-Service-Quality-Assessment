<?php
// views/register.php — страница регистрации

require_once __DIR__ . '/../src/Database.php';

$error = '';
$success = '';

// Обработка формы при отправке
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'client';
    
    // Валидация
    if (empty($email) || empty($password)) {
        $error = 'Заполните все поля!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некорректный email!';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен содержать минимум 6 символов!';
    } else {
        try {
            $db = Database::getInstance();
            
            // Проверяем, существует ли пользователь с таким email
            $existing = $db->fetchOne("SELECT id FROM users WHERE email = ?", [$email]);
            
            if ($existing) {
                $error = 'Пользователь с таким email уже существует!';
            } else {
                // Хешируем пароль
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                
                // Вставляем нового пользователя
                $db->execute(
                    "INSERT INTO users (email, password_hash, role) VALUES (?, ?, ?)",
                    [$email, $passwordHash, $role]
                );
                
                $success = 'Регистрация успешна! Теперь вы можете <a href="?page=login">войти</a>.';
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
    <title>Регистрация</title>
    <link rel="stylesheet" href="/MyFirstProject/public/style.css">
</head>
<body>
    <header>
        <h1>Регистрация</h1>
        <nav>
            <a href="?page=index">Главная</a> |
            <a href="?page=login">Войти</a>
        </nav>
    </header>
    
    <main>
        <div class="card">
            <h2>Создать аккаунт</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            
            <form method="POST" action="?page=register">
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Пароль:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="role">Роль:</label>
                    <select id="role" name="role">
                        <option value="client">Клиент</option>
                        <option value="employee">Сотрудник</option>
                        <option value="manager">Менеджер</option>
                        <option value="admin">Администратор</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
            </form>
        </div>
    </main>
</body>
</html>