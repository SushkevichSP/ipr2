<?php
/**
 * RESTful API для управления транзакциями
 * Единая точка входа для всех запросов
 */

// Устанавливаем заголовки для JSON
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-API-Key');

// Обработка preflight запросов
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Подключаем необходимые классы
require_once 'config/Database.php';
require_once 'config/Auth.php';
require_once 'models/TransactionModel.php';

// Подключение к базе данных
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed'
    ]);
    exit;
}

// Инициализация классов
$auth = new Auth($db);
$transactionModel = new TransactionModel($db);

// Получаем метод запроса и URI
$method = $_SERVER['REQUEST_METHOD'];
$request_uri = $_SERVER['REQUEST_URI'];

// Убираем query string из URI
$uri = parse_url($request_uri, PHP_URL_PATH);

// Разбиваем URI на части
$uri_parts = explode('/', trim($uri, '/'));

// Проверяем, что запрос идет к API
if (count($uri_parts) < 2 || $uri_parts[0] !== 'api' || $uri_parts[1] !== 'transactions') {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Endpoint not found'
    ]);
    exit;
}

// Аутентификация (требуется для всех операций)
$auth->requireAuth();

// Получаем ID из URI (если есть)
$id = null;
if (isset($uri_parts[2]) && is_numeric($uri_parts[2])) {
    $id = (int)$uri_parts[2];
}

// Обработка различных HTTP методов
try {
    switch ($method) {
        case 'GET':
            if ($id) {
                // GET /api/transactions/{id} - получить одну транзакцию
                $transaction = $transactionModel->getById($id);
                
                if ($transaction) {
                    http_response_code(200);
                    echo json_encode([
                        'success' => true,
                        'data' => $transaction
                    ]);
                } else {
                    http_response_code(404);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Transaction not found'
                    ]);
                }
            } else {
                // GET /api/transactions - получить все транзакции
                $transactions = $transactionModel->getAll();
                http_response_code(200);
                echo json_encode([
                    'success' => true,
                    'data' => $transactions,
                    'count' => count($transactions)
                ]);
            }
            break;

        case 'POST':
            // POST /api/transactions - создать новую транзакцию
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid JSON data'
                ]);
                break;
            }

            $transaction = $transactionModel->create($input);
            
            if ($transaction) {
                http_response_code(201);
                echo json_encode([
                    'success' => true,
                    'message' => 'Transaction created successfully',
                    'data' => $transaction
                ]);
            } else {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to create transaction. Check required fields: order_id, amount, payment_method, status'
                ]);
            }
            break;

        case 'PUT':
            // PUT /api/transactions/{id} - обновить транзакцию
            if (!$id) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Transaction ID is required'
                ]);
                break;
            }

            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid JSON data'
                ]);
                break;
            }

            $transaction = $transactionModel->update($id, $input);
            
            if ($transaction) {
                http_response_code(200);
                echo json_encode([
                    'success' => true,
                    'message' => 'Transaction updated successfully',
                    'data' => $transaction
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Transaction not found or invalid data'
                ]);
            }
            break;

        case 'DELETE':
            // DELETE /api/transactions/{id} - удалить транзакцию
            if (!$id) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Transaction ID is required'
                ]);
                break;
            }

            $result = $transactionModel->delete($id);
            
            if ($result) {
                http_response_code(200);
                echo json_encode([
                    'success' => true,
                    'message' => 'Transaction deleted successfully'
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Transaction not found'
                ]);
            }
            break;

        default:
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Internal server error',
        'error' => $e->getMessage()
    ]);
}
?>

