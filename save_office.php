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

$office_code = isset($_POST['office_code']) ? trim($_POST['office_code']) : '';

if (empty($office_code)) {
    echo json_encode(['success' => false, 'message' => 'Липсва код на офис']);
    exit();
}

// Запазване на офиса в сесията
$_SESSION['selected_office_code'] = $office_code;

echo json_encode([
    'success' => true,
    'message' => 'Офисът е запазен'
]);
?>