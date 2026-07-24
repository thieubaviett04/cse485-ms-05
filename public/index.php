<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../controllers/CategoryController.php';

// Whitelist Controllers & Actions
$controllersMap = [
    'category' => 'CategoryController',
];

$allowedActions = ['index', 'create', 'edit', 'delete'];

$controllerKey = $_GET['controller'] ?? 'category';
$action = $_GET['action'] ?? 'index';

// Kiểm tra Whitelist Controller
if (!array_key_exists($controllerKey, $controllersMap)) {
    http_response_code(404);
    exit('404 Not Found: Controller không hợp lệ.');
}

// Kiểm tra Whitelist Action
if (!in_array($action, $allowedActions, true)) {
    http_response_code(404);
    exit('404 Not Found: Action không hợp lệ.');
}

// Khởi tạo Controller & gọi Action
$controllerClass = $controllersMap[$controllerKey];
$controller = new $controllerClass();

if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    http_response_code(404);
    exit('404 Not Found: Phương thức không tồn tại.');
}
