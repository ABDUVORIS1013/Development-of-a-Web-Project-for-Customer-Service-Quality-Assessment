<?php
// views/logout.php — выход из системы

session_start();
session_destroy(); // Удаляем все данные сессии

header('Location: ?page=index'); // Перенаправляем на главную
exit;
?>