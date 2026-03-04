<?php
// get_cart_count.php
session_start();
header('Content-Type: application/json; charset=utf-8');

$cart_count = 0;

// Проверка дали кошницата съществува и е масив
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        // Ако item е число (стар формат)
        if (is_numeric($item)) {
            $cart_count += 1; // Всяко ID = 1 брой
        }
        // Ако item е масив с количество (нов формат)
        elseif (is_array($item) && isset($item['quantity'])) {
            $cart_count += (int)$item['quantity'];
        }
        // Ако item е масив без количество
        elseif (is_array($item)) {
            $cart_count += 1;
        }
    }
}

// ⚠️ ПРОМЕНЕНО: Премахнат тестовия код!
// Ако искате да тествате, използвайте параметър в URL-то, напр.:
// get_cart_count.php?test=1
if (isset($_GET['test']) && $_GET['test'] == '1') {
    // Само за тестови цели - ще работи само ако добавите ?test=1 накрая
    $test_count = 5;
    echo json_encode([
        'cart_count' => $test_count,
        'debug' => 'ТЕСТОВ РЕЖИМ - това не е реален брой',
        'real_count' => $cart_count
    ]);
} else {
    echo json_encode(['cart_count' => $cart_count]);
}

// ДОБАВЕНО: Логване за debug (премахнете в продукция)
error_log("get_cart_count: " . $cart_count . " items for user: " . ($_SESSION['user_id'] ?? 'guest'));
?>