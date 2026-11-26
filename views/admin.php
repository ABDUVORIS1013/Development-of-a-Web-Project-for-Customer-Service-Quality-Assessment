<?php
// views/admin.php — админ-панель для управления услугами

session_start();
require_once __DIR__ . '/../src/Database.php';

$db = Database::getInstance();

// Проверяем авторизацию и роль
if (!isset($_SESSION['user_id'])) {
    header('Location: ?page=login');
    exit;
}

if ($_SESSION['user_role'] !== 'admin') {
    header('Location: ?page=index');
    exit;
}

$message = '';
$messageType = '';

// Обработка добавления новой услуги
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    
    if ($_POST['action'] === 'add') {
        $name = trim($_POST['name'] ?? '');
        $category_id = (int)($_POST['category_id'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        
        if (empty($name) || $category_id <= 0) {
            $message = 'Заполните название и выберите категорию!';
            $messageType = 'error';
        } else {
            try {
                $db->execute(
                    "INSERT INTO services (name, category_id, description, is_active) VALUES (?, ?, ?, 1)",
                    [$name, $category_id, $description]
                );
                $message = 'Услуга успешно добавлена!';
                $messageType = 'success';
            } catch (PDOException $e) {
                $message = 'Ошибка: ' . $e->getMessage();
                $messageType = 'error';
            }
        }
    }
    
    // Обработка удаления услуги
    if ($_POST['action'] === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $db->execute("DELETE FROM services WHERE id = ?", [$id]);
                $message = 'Услуга удалена!';
                $messageType = 'success';
            } catch (PDOException $e) {
                $message = 'Ошибка: ' . $e->getMessage();
                $messageType = 'error';
            }
        }
    }
}

// Получаем список категорий для формы
$categories = $db->fetchAll("SELECT id, name FROM service_categories ORDER BY name");

// Получаем список всех услуг с категориями
$services = $db->fetchAll("
    SELECT s.id, s.name, s.description, s.is_active, c.name as category_name
    FROM services s
    JOIN service_categories c ON s.category_id = c.id
    ORDER BY s.id DESC
");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <link rel="stylesheet" href="/MyFirstProject/public/style.css">
</head>
<body>
    <header>
        <h1>Админ-панель</h1>
        <nav>
            <a href="?page=index">Главная</a> |
            <a href="?page=services">Каталог услуг</a> |
            <a href="?page=all-reviews">Все отзывы</a> |
            <a href="?page=profile">Профиль</a> |
            <a href="?page=logout">Выйти</a>
        </nav>
    </header>
    
    <main>
        <?php if ($message): ?>
            <div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        
        <!-- Форма добавления услуги -->
        <div class="card">
            <h2>Добавить новую услугу</h2>
            <form method="POST" action="?page=admin">
                <input type="hidden" name="action" value="add">
                
                <div class="form-group">
                    <label for="name">Название услуги:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="category_id">Категория:</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">-- Выберите категорию --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="description">Описание:</label>
                    <textarea id="description" name="description" rows="3"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Добавить услугу</button>
            </form>
        </div>
        
        <!-- Таблица услуг -->
        <div class="card">
            <h2>Список услуг (<?= count($services) ?>)</h2>
            
            <?php if (empty($services)): ?>
                <p>Услуги пока не добавлены.</p>
            <?php else: ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #F8FAFC; border-bottom: 2px solid #E2E8F0;">
                            <th style="padding: 12px; text-align: left;">ID</th>
                            <th style="padding: 12px; text-align: left;">Название</th>
                            <th style="padding: 12px; text-align: left;">Категория</th>
                            <th style="padding: 12px; text-align: left;">Статус</th>
                            <th style="padding: 12px; text-align: center;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($services as $service): ?>
                            <tr style="border-bottom: 1px solid #E2E8F0;">
                                <td style="padding: 12px;"><?= $service['id'] ?></td>
                                <td style="padding: 12px;"><?= htmlspecialchars($service['name']) ?></td>
                                <td style="padding: 12px;"><?= htmlspecialchars($service['category_name']) ?></td>
                                <td style="padding: 12px;">
                                    <?php if ($service['is_active']): ?>
                                        <span style="color: #10B981;">● Активна</span>
                                    <?php else: ?>
                                        <span style="color: #EF4444;">● Неактивна</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 12px; text-align: center;">
                                    <form method="POST" action="?page=admin" style="display: inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $service['id'] ?>">
                                        <button type="submit" class="btn btn-danger" 
                                                onclick="return confirm('Удалить услугу?')"
                                                style="padding: 6px 12px; font-size: 14px;">
                                            Удалить
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>