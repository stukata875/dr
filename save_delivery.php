<?php
require_once 'config.php';

header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Невалидна заявка']);
    exit();
}

$method = isset($_POST['method']) ? trim($_POST['method']) : '';

if (empty($method)) {
    echo json_encode(['success' => false, 'message' => 'Липсва метод на доставка']);
    exit();
}

// Запазване на метода в сесията
$_SESSION['delivery_method'] = $method;

echo json_encode([
    'success' => true,
    'message' => 'Методът на доставка е запазен'
]);
?>