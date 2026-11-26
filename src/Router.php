<?php
// src/Router.php — простой роутер для обработки запросов

class Router {
    // Метод для обработки запроса
    public static function route() {
        // Получаем параметр page из URL (например, ?page=login)
        $page = isset($_GET['page']) ? $_GET['page'] : 'index';
        
        // Формируем путь к файлу во views/
        $file = __DIR__ . '/../views/' . $page . '.php';
        
        // Если файл существует, подключаем его
        if (file_exists($file)) {
            require_once $file;
        } else {
            // Если файл не найден, показываем главную страницу
            require_once __DIR__ . '/../views/index.php';
        }
    }
}