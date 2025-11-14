# RESTful API для управления транзакциями

Простое RESTful API на PHP для выполнения CRUD-операций с транзакциями.

## Требования

- PHP 7.4 или выше
- MySQL 5.7 или выше
- Apache с mod_rewrite
- PDO расширение для PHP

## Установка

1. Скопируйте файлы в директорию веб-сервера (например, `htdocs` или `www`)

2. Настройте подключение к базе данных в файле `config/Database.php`:
   ```php
   private $host = 'localhost';
   private $db_name = 'api_db';
   private $username = 'root';
   private $password = '';
   ```

3. Создайте базу данных и таблицы, выполнив SQL скрипт:
   ```bash
   mysql -u root -p < database.sql
   ```
   Или импортируйте `database.sql` через phpMyAdmin

## Структура проекта

```
.
├── index.php              # Единая точка входа
├── .htaccess             # Конфигурация Apache для маршрутизации
├── config/
│   ├── Database.php      # Класс для подключения к БД
│   └── Auth.php          # Класс для проверки API-ключей
├── models/
│   └── TransactionModel.php  # Модель для работы с транзакциями
├── database.sql          # SQL скрипт для создания БД
└── README.md             # Документация
```

## API Endpoints

Все запросы требуют заголовок `X-API-Key` с валидным API-ключом.

### Базовый URL
```
http://localhost/api/transactions
```

### Endpoints

#### 1. Получить все транзакции
- **Метод:** `GET`
- **URL:** `/api/transactions`
- **Заголовки:** `X-API-Key: test_api_key_12345`
- **Ответ:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "order_id": 1001,
      "amount": "150.00",
      "payment_method": "credit_card",
      "status": "completed",
      "created_at": "2024-01-01 12:00:00"
    }
  ],
  "count": 1
}
```

#### 2. Получить транзакцию по ID
- **Метод:** `GET`
- **URL:** `/api/transactions/{id}`
- **Пример:** `/api/transactions/1`
- **Ответ:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "order_id": 1001,
    "amount": "150.00",
    "payment_method": "credit_card",
    "status": "completed",
    "created_at": "2024-01-01 12:00:00"
  }
}
```

#### 3. Создать транзакцию
- **Метод:** `POST`
- **URL:** `/api/transactions`
- **Заголовки:** 
  - `Content-Type: application/json`
  - `X-API-Key: test_api_key_12345`
- **Тело запроса:**
```json
{
  "order_id": 1005,
  "amount": 99.99,
  "payment_method": "credit_card",
  "status": "pending"
}
```
- **Ответ:**
```json
{
  "success": true,
  "message": "Transaction created successfully",
  "data": {
    "id": 5,
    "order_id": 1005,
    "amount": "99.99",
    "payment_method": "credit_card",
    "status": "pending",
    "created_at": "2024-01-01 13:00:00"
  }
}
```

#### 4. Обновить транзакцию
- **Метод:** `PUT`
- **URL:** `/api/transactions/{id}`
- **Пример:** `/api/transactions/1`
- **Заголовки:** 
  - `Content-Type: application/json`
  - `X-API-Key: test_api_key_12345`
- **Тело запроса:**
```json
{
  "status": "completed",
  "amount": 160.00
}
```
- **Ответ:**
```json
{
  "success": true,
  "message": "Transaction updated successfully",
  "data": {
    "id": 1,
    "order_id": 1001,
    "amount": "160.00",
    "payment_method": "credit_card",
    "status": "completed",
    "created_at": "2024-01-01 12:00:00"
  }
}
```

#### 5. Удалить транзакцию
- **Метод:** `DELETE`
- **URL:** `/api/transactions/{id}`
- **Пример:** `/api/transactions/1`
- **Заголовки:** `X-API-Key: test_api_key_12345`
- **Ответ:**
```json
{
  "success": true,
  "message": "Transaction deleted successfully"
}
```

## Коды ответов HTTP

- `200 OK` - Успешный запрос
- `201 Created` - Ресурс успешно создан
- `400 Bad Request` - Неверные данные запроса
- `401 Unauthorized` - Неверный или отсутствующий API-ключ
- `404 Not Found` - Ресурс не найден
- `405 Method Not Allowed` - Метод не разрешен
- `500 Internal Server Error` - Внутренняя ошибка сервера

## Тестирование с Postman

1. **Создайте новый запрос:**
   - Выберите метод (GET, POST, PUT, DELETE)
   - Введите URL: `http://localhost/api/transactions` или `http://localhost/api/transactions/1`

2. **Добавьте заголовок:**
   - Key: `X-API-Key`
   - Value: `test_api_key_12345`

3. **Для POST и PUT запросов:**
   - Перейдите на вкладку "Body"
   - Выберите "raw" и "JSON"
   - Введите JSON данные

4. **Примеры тестовых запросов:**
   - GET все транзакции: `GET http://localhost/api/transactions`
   - GET транзакцию: `GET http://localhost/api/transactions/1`
   - POST создать: `POST http://localhost/api/transactions` с телом JSON
   - PUT обновить: `PUT http://localhost/api/transactions/1` с телом JSON
   - DELETE удалить: `DELETE http://localhost/api/transactions/1`

## Безопасность

- Все SQL запросы используют Prepared Statements для защиты от SQL-инъекций
- Входящие данные валидируются и санитизируются
- API-ключи проверяются перед выполнением операций
- В продакшене рекомендуется:
  - Хранить API-ключи в виде хешей (используя `password_hash()`)
  - Использовать HTTPS
  - Реализовать rate limiting
  - Добавить логирование запросов

## Тестовые API-ключи

После выполнения `database.sql` доступны следующие ключи:
- `test_api_key_12345` (активный)
- `demo_api_key_67890` (активный)
- `inactive_key_11111` (неактивный - вернет 401)

