<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Не сте логнати']);
    exit;
}

$user_id = $_SESSION['user_id'];

$stats_sql = "SELECT 
                COUNT(*) as total_orders,
                SUM(CASE WHEN status IN ('pending', 'processing') THEN 1 ELSE 0 END) as active_orders,
                SUM(CASE WHEN status IN ('completed', 'delivered') THEN 1 ELSE 0 END) as completed_orders,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_orders,
                SUM(total) as total_spent
              FROM orders WHERE user_id = ?";
$stats_stmt = $conn->prepare($stats_sql);
$stats_stmt->bind_param("i", $user_id);
$stats_stmt->execute();
$stats_result = $stats_stmt->get_result();
$stats = $stats_result->fetch_assoc();
$stats_stmt->close();

echo json_encode([
    'success' => true,
    'total_orders' => (int)($stats['total_orders'] ?? 0),
    'active_orders' => (int)($stats['active_orders'] ?? 0),
    'completed_orders' => (int)($stats['completed_orders'] ?? 0),
    'cancelled_orders' => (int)($stats['cancelled_orders'] ?? 0),
    'total_spent' => (float)($stats['total_spent'] ?? 0)
]);

$conn->close();
?>