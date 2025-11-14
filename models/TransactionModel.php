<?php
/**
 * Модель для работы с транзакциями
 */
class TransactionModel {
    private $conn;
    private $table_name = "transactions";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Получить все транзакции
     * @return array
     */
    public function getAll() {
        $query = "SELECT id, order_id, amount, payment_method, status, created_at 
                  FROM " . $this->table_name . " 
                  ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Получить транзакцию по ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $query = "SELECT id, order_id, amount, payment_method, status, created_at 
                  FROM " . $this->table_name . " 
                  WHERE id = :id 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        return false;
    }

    /**
     * Создать новую транзакцию
     * @param array $data
     * @return array|false
     */
    public function create($data) {
        // Валидация обязательных полей
        if (!isset($data['order_id']) || !isset($data['amount']) || 
            !isset($data['payment_method']) || !isset($data['status'])) {
            return false;
        }

        // Валидация типов данных
        if (!is_numeric($data['order_id']) || !is_numeric($data['amount'])) {
            return false;
        }

        // Санитизация данных
        $order_id = filter_var($data['order_id'], FILTER_VALIDATE_INT);
        $amount = filter_var($data['amount'], FILTER_VALIDATE_FLOAT);
        $payment_method = filter_var($data['payment_method'], FILTER_SANITIZE_STRING);
        $status = filter_var($data['status'], FILTER_SANITIZE_STRING);

        if ($order_id === false || $amount === false || 
            empty($payment_method) || empty($status)) {
            return false;
        }

        $query = "INSERT INTO " . $this->table_name . " 
                  (order_id, amount, payment_method, status) 
                  VALUES (:order_id, :amount, :payment_method, :status)";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':payment_method', $payment_method);
        $stmt->bindParam(':status', $status);

        if ($stmt->execute()) {
            $id = $this->conn->lastInsertId();
            return $this->getById($id);
        }

        return false;
    }

    /**
     * Обновить транзакцию
     * @param int $id
     * @param array $data
     * @return array|false
     */
    public function update($id, $data) {
        // Проверяем существование транзакции
        $existing = $this->getById($id);
        if (!$existing) {
            return false;
        }

        // Подготавливаем поля для обновления
        $fields = [];
        $params = [':id' => $id];

        if (isset($data['order_id'])) {
            $order_id = filter_var($data['order_id'], FILTER_VALIDATE_INT);
            if ($order_id !== false) {
                $fields[] = "order_id = :order_id";
                $params[':order_id'] = $order_id;
            }
        }

        if (isset($data['amount'])) {
            $amount = filter_var($data['amount'], FILTER_VALIDATE_FLOAT);
            if ($amount !== false) {
                $fields[] = "amount = :amount";
                $params[':amount'] = $amount;
            }
        }

        if (isset($data['payment_method'])) {
            $payment_method = filter_var($data['payment_method'], FILTER_SANITIZE_STRING);
            if (!empty($payment_method)) {
                $fields[] = "payment_method = :payment_method";
                $params[':payment_method'] = $payment_method;
            }
        }

        if (isset($data['status'])) {
            $status = filter_var($data['status'], FILTER_SANITIZE_STRING);
            if (!empty($status)) {
                $fields[] = "status = :status";
                $params[':status'] = $status;
            }
        }

        if (empty($fields)) {
            return false;
        }

        $query = "UPDATE " . $this->table_name . " 
                  SET " . implode(", ", $fields) . " 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        
        foreach ($params as $key => $value) {
            if ($key === ':id' || $key === ':order_id') {
                $stmt->bindValue($key, $value, PDO::PARAM_INT);
            } elseif ($key === ':amount') {
                $stmt->bindValue($key, $value);
            } else {
                $stmt->bindValue($key, $value, PDO::PARAM_STR);
            }
        }

        if ($stmt->execute()) {
            return $this->getById($id);
        }

        return false;
    }

    /**
     * Удалить транзакцию
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        // Проверяем существование транзакции
        $existing = $this->getById($id);
        if (!$existing) {
            return false;
        }

        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
?>

