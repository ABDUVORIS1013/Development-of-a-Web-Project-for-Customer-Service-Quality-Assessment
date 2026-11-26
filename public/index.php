<?php
// public/index.php — точка входа в приложение

// Подключаем классы
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Router.php';

// Запускаем роутер
Router::route();