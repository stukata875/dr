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

$city = isset($_POST['city']) ? trim($_POST['city']) : '';
$company = isset($_POST['company']) ? trim($_POST['company']) : '';

if (empty($city) || empty($company)) {
    echo json_encode(['success' => false, 'message' => 'Липсва град или компания']);
    exit();
}

// Запазване на града в сесията
$_SESSION['selected_city'] = $city;

// Заявка за офиси
$stmt = $conn->prepare("
    SELECT * FROM courier_offices 
    WHERE city LIKE ? 
    AND courier_company = ?
    ORDER BY name ASC
");

$search_city = "%$city%";
$stmt->bind_param("ss", $search_city, $company);
$stmt->execute();
$result = $stmt->get_result();

$offices = [];
while ($row = $result->fetch_assoc()) {
    $offices[] = $row;
}

$stmt->close();

if (count($offices) > 0) {
    echo json_encode([
        'success' => true,
        'offices' => $offices,
        'count' => count($offices)
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Няма намерени офиси за този град и куриер.'
    ]);
}

$conn->close();
?>