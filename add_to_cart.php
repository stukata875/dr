<?php
// add_to_cart.php
session_start();
include 'config.php';

header('Content-Type: application/json');

// ИНИЦИАЛИЗАЦИЯ
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ВЗЕМИ ID - проверявай и POST и GET
$book_id = 0;
if (isset($_POST['book_id'])) {
    $book_id = (int)$_POST['book_id'];
} elseif (isset($_GET['book_id'])) {
    $book_id = (int)$_GET['book_id'];
} elseif (isset($_POST['id'])) {
    $book_id = (int)$_POST['id'];
} elseif (isset($_GET['id'])) {
    $book_id = (int)$_GET['id'];
}

// АКО НЯМА ID - ГРЕШКА
if ($book_id <= 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Невалидна книга (ID = ' . $book_id . ')',
        'received_post' => $_POST,
        'received_get' => $_GET
    ]);
    exit();
}

// ПРОВЕРКА В БАЗАТА - САМО ID
$check = $conn->prepare("SELECT id FROM books WHERE id = ?");
$check->bind_param("i", $book_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Книга с ID ' . $book_id . ' не съществува в базата',
        'sql_error' => $conn->error
    ]);
    $check->close();
    $conn->close();
    exit();
}
$check->close();

// ДОБАВИ В СЕСИЯТА - ОПРОСТЕН ВАРИАНТ
if (isset($_SESSION['cart'][$book_id])) {
    $_SESSION['cart'][$book_id] += 1;
} else {
    $_SESSION['cart'][$book_id] = 1;
}

// ПРЕСМЕТНИ БРОЯ
$cart_count = array_sum($_SESSION['cart']);

// УСПЕХ
echo json_encode([
    'success' => true,
    'message' => 'Книгата е добавена в кошницата',
    'cart_count' => $cart_count,
    'cart' => $_SESSION['cart']
]);

$conn->close();
?>