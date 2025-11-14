<?php
/**
 * Класс для проверки аутентификации через API-ключи
 */
class Auth {
    private $conn;
    private $table_name = "api_keys";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Проверка API-ключа из заголовка запроса
     * @return array|false Возвращает данные пользователя или false при ошибке
     */
    public function validateApiKey() {
        // Получаем API-ключ из заголовка
        $headers = getallheaders();
        $api_key = null;

        // Проверяем различные варианты заголовков
        if (isset($headers['X-API-Key'])) {
            $api_key = $headers['X-API-Key'];
        } elseif (isset($headers['x-api-key'])) {
            $api_key = $headers['x-api-key'];
        } elseif (isset($_SERVER['HTTP_X_API_KEY'])) {
            $api_key = $_SERVER['HTTP_X_API_KEY'];
        }

        if (!$api_key) {
            return false;
        }

        // Ищем ключ в базе данных
        $query = "SELECT id, user_id, is_active 
                  FROM " . $this->table_name . " 
                  WHERE api_key = :api_key 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':api_key', $api_key);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Проверяем активность ключа
            if ($row['is_active'] == 1) {
                return $row;
            }
        }

        return false;
    }

    /**
     * Проверка и возврат ошибки аутентификации
     * @return void
     */
    public function requireAuth() {
        $auth = $this->validateApiKey();
        
        if (!$auth) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Unauthorized. Invalid or missing API key.'
            ]);
            exit;
        }

        return $auth;
    }
}
?>

