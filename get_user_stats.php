<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Не сте логнати']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Общ брой поръчки
$orders_count_sql = "SELECT COUNT(*) as total_orders FROM orders WHERE user_id = ?";
$orders_count_stmt = $conn->prepare($orders_count_sql);
$orders_count_stmt->bind_param("i", $user_id);
$orders_count_stmt->execute();
$orders_count_result = $orders_count_stmt->get_result();
$orders_count = $orders_count_result->fetch_assoc()['total_orders'];
$orders_count_stmt->close();

// Активни поръчки
$active_orders_sql = "SELECT COUNT(*) as active_orders FROM orders WHERE user_id = ? AND status IN ('pending', 'processing', 'shipped')";
$active_orders_stmt = $conn->prepare($active_orders_sql);
$active_orders_stmt->bind_param("i", $user_id);
$active_orders_stmt->execute();
$active_orders_result = $active_orders_stmt->get_result();
$active_orders = $active_orders_result->fetch_assoc()['active_orders'];
$active_orders_stmt->close();

// Завършени поръчки
$completed_orders_sql = "SELECT COUNT(*) as completed_orders FROM orders WHERE user_id = ? AND status IN ('completed', 'delivered')";
$completed_orders_stmt = $conn->prepare($completed_orders_sql);
$completed_orders_stmt->bind_param("i", $user_id);
$completed_orders_stmt->execute();
$completed_orders_result = $completed_orders_stmt->get_result();
$completed_orders = $completed_orders_result->fetch_assoc()['completed_orders'];
$completed_orders_stmt->close();

// Брой на закупени книги
$books_bought_sql = "SELECT SUM(op.quantity) as total_books 
                     FROM order_products op 
                     JOIN orders o ON op.order_id = o.id 
                     WHERE o.user_id = ?";
$books_bought_stmt = $conn->prepare($books_bought_sql);
$books_bought_stmt->bind_param("i", $user_id);
$books_bought_stmt->execute();
$books_bought_result = $books_bought_stmt->get_result();
$books_bought = $books_bought_result->fetch_assoc()['total_books'] ?? 0;
$books_bought_stmt->close();

// Общо похарчени пари
$total_spent_sql = "SELECT SUM(total) as total_spent FROM orders WHERE user_id = ?";
$total_spent_stmt = $conn->prepare($total_spent_sql);
$total_spent_stmt->bind_param("i", $user_id);
$total_spent_stmt->execute();
$total_spent_result = $total_spent_stmt->get_result();
$total_spent = $total_spent_result->fetch_assoc()['total_spent'] ?? 0;
$total_spent_stmt->close();

// Статистика на четенето (уникални книги)
$reading_stats_sql = "SELECT COUNT(DISTINCT book_id) as unique_books 
                      FROM order_products op 
                      JOIN orders o ON op.order_id = o.id 
                      WHERE o.user_id = ?";
$reading_stats_stmt = $conn->prepare($reading_stats_sql);
$reading_stats_stmt->bind_param("i", $user_id);
$reading_stats_stmt->execute();
$reading_stats_result = $reading_stats_stmt->get_result();
$reading_stats = $reading_stats_result->fetch_assoc()['unique_books'] ?? 0;
$reading_stats_stmt->close();

echo json_encode([
    'success' => true,
    'orders_count' => $orders_count,
    'active_orders' => $active_orders,
    'completed_orders' => $completed_orders,
    'books_bought' => $books_bought,
    'total_spent' => (float)$total_spent,
    'reading_stats' => $reading_stats
]);

$conn->close();
?>