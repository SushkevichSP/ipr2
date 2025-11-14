<?php
/**
 * Класс для подключения к базе данных
 * 
 * ИНСТРУКЦИЯ ПО НАСТРОЙКЕ:
 * 
 * 1. Настройте параметры подключения ниже (host, db_name, username, password)
 * 
 * 2. Для локального сервера (XAMPP, OpenServer):
 *    - host: 'localhost'
 *    - username: 'root'
 *    - password: '' (пустой) или 'root' (если установлен)
 * 
 * 3. Создайте базу данных:
 *    - Через phpMyAdmin: создайте БД 'api_db'
 *    - Или выполните: mysql -u root -p < database.sql
 * 
 * 4. Проверьте подключение: откройте test_connection.php в браузере
 */
class Database {
    // Адрес сервера MySQL (обычно localhost для локального сервера)
    private $host = 'localhost';
    
    // Имя базы данных (должна быть создана заранее)
    private $db_name = 'api_db';
    
    // Имя пользователя MySQL (обычно 'root' для локального сервера)
    private $username = 'root';
    
    // Пароль пользователя MySQL (обычно пустой '' для локального сервера)
    // Для OpenServer может быть 'root'
    private $password = '';
    
    private $conn;

    /**
     * Получить подключение к базе данных
     * 
     * @return PDO|null Возвращает объект PDO при успешном подключении, null при ошибке
     * 
     * Пример использования:
     * $database = new Database();
     * $db = $database->getConnection();
     * if ($db) {
     *     // Подключение успешно
     * }
     */
    public function getConnection() {
        $this->conn = null;

        try {
            // Создаем строку подключения DSN (Data Source Name)
            // Формат: mysql:host=адрес;dbname=имя_базы;charset=кодировка
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            
            // Создаем подключение через PDO
            $this->conn = new PDO(
                $dsn,
                $this->username,
                $this->password,
                [
                    // Режим обработки ошибок: выбрасывать исключения
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    // Режим получения данных: ассоциативные массивы
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    // Отключить эмуляцию prepared statements (безопаснее)
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch(PDOException $exception) {
            // Логируем ошибку (запись в error_log сервера)
            error_log("Database connection error: " . $exception->getMessage());
            // В продакшене не выводим детали ошибки пользователю
        }

        return $this->conn;
    }
}
?>

