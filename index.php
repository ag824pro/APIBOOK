<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-API-Key');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config/Database.php';
require_once 'config/Auth.php';
require_once 'models/BookModel.php';

function sendResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
}

function sendError($message, $statusCode = 400) {
    sendResponse([
        'success' => false,
        'error' => $message
    ], $statusCode);
}

function sendSuccess($data, $statusCode = 200) {
    sendResponse([
        'success' => true,
        'data' => $data
    ], $statusCode);
}

try {
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        sendError('Ошибка подключения к базе данных', 500);
    }

    $auth = new Auth($db);
    $bookModel = new BookModel($db);

    $method = $_SERVER['REQUEST_METHOD'];
    $requestUri = $_SERVER['REQUEST_URI'];
    
    $path = parse_url($requestUri, PHP_URL_PATH);
    
    $pathParts = array_filter(explode('/', trim($path, '/')));
    $pathParts = array_values($pathParts);
    
    $apiIndex = array_search('api', $pathParts);
    if ($apiIndex !== false && isset($pathParts[$apiIndex + 1]) && $pathParts[$apiIndex + 1] === 'books') {
        $bookId = isset($pathParts[$apiIndex + 2]) ? $pathParts[$apiIndex + 2] : null;
    } else {
        sendError('Неверный endpoint. Используйте /api/books', 404);
    }

    $authResult = $auth->validateApiKey();
    if (!$authResult) {
        sendError('Неверный или отсутствующий API-ключ. Добавьте заголовок X-API-Key', 401);
    }

    switch ($method) {
        case 'GET':
            if ($bookId && is_numeric($bookId)) {
                $id = (int)$bookId;
                $book = $bookModel->getBookById($id);
                
                if ($book) {
                    sendSuccess($book);
                } else {
                    sendError('Книга с указанным ID не найдена', 404);
                }
            } else {
                $books = $bookModel->getAllBooks();
                sendSuccess($books);
            }
            break;

        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                sendError('Неверный формат JSON в теле запроса', 400);
            }

            $validationErrors = $bookModel->validateBookData($input);
            if (!empty($validationErrors)) {
                sendError(implode(', ', $validationErrors), 400);
            }

            $newId = $bookModel->createBook($input);
            if ($newId) {
                $newBook = $bookModel->getBookById($newId);
                sendSuccess($newBook, 201);
            } else {
                sendError('Ошибка при создании книги', 500);
            }
            break;

        case 'PUT':
            if (!$bookId || !is_numeric($bookId)) {
                sendError('Не указан ID книги для обновления', 400);
            }

            $id = (int)$bookId;
            
            $existingBook = $bookModel->getBookById($id);
            if (!$existingBook) {
                sendError('Книга с указанным ID не найдена', 404);
            }

            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                sendError('Неверный формат JSON в теле запроса', 400);
            }

            $validationErrors = $bookModel->validateBookData($input);
            if (!empty($validationErrors)) {
                sendError(implode(', ', $validationErrors), 400);
            }

            if ($bookModel->updateBook($id, $input)) {
                $updatedBook = $bookModel->getBookById($id);
                sendSuccess($updatedBook);
            } else {
                sendError('Ошибка при обновлении книги', 500);
            }
            break;

        case 'DELETE':
            if (!$bookId || !is_numeric($bookId)) {
                sendError('Не указан ID книги для удаления', 400);
            }

            $id = (int)$bookId;
            
            $existingBook = $bookModel->getBookById($id);
            if (!$existingBook) {
                sendError('Книга с указанным ID не найдена', 404);
            }

            if ($bookModel->deleteBook($id)) {
                sendSuccess(['message' => 'Книга успешно удалена']);
            } else {
                sendError('Ошибка при удалении книги', 500);
            }
            break;

        default:
            sendError('Метод не поддерживается', 405);
            break;
    }

} catch (Exception $e) {
    error_log("Ошибка API: " . $e->getMessage());
    sendError('Внутренняя ошибка сервера', 500);
}
?>

