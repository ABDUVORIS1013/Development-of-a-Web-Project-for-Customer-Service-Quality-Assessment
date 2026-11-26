<?php
// src/Database.php — класс для работы с базой данных (Singleton)

class Database {
    // Статическая переменная для хранения единственного экземпляра класса
    private static $instance = null;
    
    // Объект PDO для подключения к БД
    private $pdo;

    // Приватный конструктор (нельзя создать объект через new Database())
    private function __construct() {
        // Подключаем файл с настройками
        require_once __DIR__ . '/../config/config.php';
        
        // Используем переменную $pdo из config.php
        $this->pdo = $pdo;
    }

    // Метод для получения единственного экземпляра класса
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // Получить объект PDO
    public function getConnection() {
        return $this->pdo;
    }

    // Выполнить SELECT запрос и вернуть все строки
    public function fetchAll($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Выполнить SELECT запрос и вернуть одну строку
    public function fetchOne($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Выполнить INSERT, UPDATE, DELETE и вернуть количество затронутых строк
    public function execute($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    // Получить последний вставленный ID (после INSERT)
    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }
}