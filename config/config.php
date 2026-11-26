<?php
// config/config.php — настройки подключения к базе данных

// Параметры подключения (для XAMPP по умолчанию)
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'service_quality');
define('DB_USER', 'root');
define('DB_PASS', ''); // В XAMPP пароль root по умолчанию пустой
define('DB_CHARSET', 'utf8mb4');

// Подключение к базе данных через PDO
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Выдавать ошибки
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Возвращать массивы
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Настоящие подготовленные запросы
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
    // Если подключение успешно, можно раскомментировать строку ниже для проверки:
    // echo "Подключение к базе данных '" . DB_NAME . "' успешно установлено!";
    
} catch (\PDOException $e) {
    // Если ошибка подключения, выводим сообщение
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}