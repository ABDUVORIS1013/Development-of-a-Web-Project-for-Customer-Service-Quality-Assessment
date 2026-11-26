<?php
// views/review.php — страница оставления отзыва

session_start();
require_once __DIR__ . '/../src/Database.php';

$db = Database::getInstance();

// Проверяем авторизацию
if (!isset($_SESSION['user_id'])) {
    header('Location: ?page=login');
    exit;
}

// Получаем ID услуги из URL
$serviceId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($serviceId <= 0) {
    header('Location: ?page=services');
    exit;
}

// Получаем информацию об услуге
$service = $db->fetchOne(
    "SELECT s.id, s.name, s.description, c.name as category_name 
     FROM services s 
     JOIN service_categories c ON s.category_id = c.id 
     WHERE s.id = ?",
    [$serviceId]
);

if (!$service) {
    header('Location: ?page=services');
    exit;
}

$error = '';
$success = '';

// Обработка формы при отправке
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = (int)($_POST['rating'] ?? 0);
    $text = trim($_POST['text'] ?? '');
    
    // Валидация
    if ($rating < 1 || $rating > 5) {
        $error = 'Оценка должна быть от 1 до 5!';
    } elseif (strlen($text) < 10) {
        $error = 'Текст отзыва должен содержать минимум 10 символов!';
    } else {
        try {
            // Проверяем, не оставлял ли пользователь уже отзыв на эту услугу
            $existingReview = $db->fetchOne(
                "SELECT id FROM reviews WHERE user_id = ? AND service_id = ?",
                [$_SESSION['user_id'], $serviceId]
            );
            
            if ($existingReview) {
                $error = 'Вы уже оставляли отзыв на эту услугу!';
            } else {
                // Сохраняем отзыв
                $db->execute(
                    "INSERT INTO reviews (user_id, service_id, rating, text) VALUES (?, ?, ?, ?)",
                    [$_SESSION['user_id'], $serviceId, $rating, $text]
                );
                
                $success = 'Спасибо за ваш отзыв!';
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
    <title>Оставить отзыв - <?= htmlspecialchars($service['name']) ?></title>
    <link rel="stylesheet" href="/MyFirstProject/public/style.css">
    <style>
        .rating-stars {
            display: flex;
            gap: 8px;
            margin: 16px 0;
        }
        .rating-stars input[type="radio"] {
            display: none;
        }
        .rating-stars label {
            font-size: 32px;
            color: #E2E8F0;
            cursor: pointer;
            transition: color 0.2s;
        }
        .rating-stars input[type="radio"]:checked ~ label,
        .rating-stars label:hover,
        .rating-stars label:hover ~ label {
            color: #F59E0B;
        }
        .rating-stars {
            flex-direction: row-reverse;
            justify-content: flex-end;
        }
    </style>
</head>
<body>
    <header>
        <h1>Оставить отзыв</h1>
        <nav>
            <a href="?page=index">Главная</a> |
            <a href="?page=services">Каталог услуг</a> |
            <a href="?page=profile">Профиль</a> |
            <a href="?page=logout">Выйти</a>
        </nav>
    </header>
    
    <main>
        <div class="card">
            <h2><?= htmlspecialchars($service['name']) ?></h2>
            <p class="category"><strong>Категория:</strong> <?= htmlspecialchars($service['category_name']) ?></p>
            <p><?= htmlspecialchars($service['description']) ?></p>
        </div>
        
        <div class="card">
            <h3>Ваш отзыв</h3>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
                <p><a href="?page=services" class="btn btn-primary">Вернуться к каталогу</a></p>
            <?php else: ?>
                <form method="POST" action="?page=review&id=<?= $serviceId ?>">
                    <div class="form-group">
                        <label>Ваша оценка:</label>
                        <div class="rating-stars">
                            <input type="radio" id="star5" name="rating" value="5" required>
                            <label for="star5">★</label>
                            <input type="radio" id="star4" name="rating" value="4">
                            <label for="star4">★</label>
                            <input type="radio" id="star3" name="rating" value="3">
                            <label for="star3">★</label>
                            <input type="radio" id="star2" name="rating" value="2">
                            <label for="star2">★</label>
                            <input type="radio" id="star1" name="rating" value="1">
                            <label for="star1">★</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="text">Текст отзыва (минимум 10 символов):</label>
                        <textarea id="text" name="text" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Отправить отзыв</button>
                </form>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>