<?php
require_once 'config.php';

// Стартираме сесията, ако не е стартирана
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// За да работи с JSON
header('Content-Type: application/json');

// Проверка дали кошницата е празна
if (empty($_SESSION['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Кошницата е празна']);
    exit();
}

// Вземане на POST данни
$email = $_POST['email'] ?? '';
$name = $_POST['name'] ?? '';
$lastname = $_POST['lastname'] ?? '';
$phone = $_POST['phone'] ?? '';
$delivery_method = $_POST['delivery_method'] ?? '';
$office_code = $_POST['office_code'] ?? '';
$payment_method = $_POST['payment_method'] ?? 'cash';
$notes = $_POST['notes'] ?? '';

// Валидация
if (empty($email) || empty($name) || empty($lastname) || empty($phone) || empty($delivery_method) || empty($office_code)) {
    echo json_encode(['success' => false, 'message' => 'Моля, попълнете всички задължителни полета']);
    exit();
}

// Валидация на email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Моля, въведете валиден имейл адрес']);
    exit();
}

// Валидация на телефон (само цифри и основни знаци)
if (!preg_match('/^[0-9+\-\s]+$/', $phone)) {
    echo json_encode(['success' => false, 'message' => 'Моля, въведете валиден телефонен номер']);
    exit();
}

// Вземане на продуктите от кошницата
$cart_items = [];
$total_price = 0;
$ids = array_keys($_SESSION['cart']);

if (empty($ids)) {
    echo json_encode(['success' => false, 'message' => 'Кошницата е празна']);
    exit();
}

$placeholders = str_repeat('?,', count($ids) - 1) . '?';
$types = str_repeat('i', count($ids));

$stmt = $conn->prepare("
    SELECT id, title, author, price, image 
    FROM books 
    WHERE id IN ($placeholders)
");
$stmt->bind_param($types, ...$ids);
$stmt->execute();
$result = $stmt->get_result();

while ($book = $result->fetch_assoc()) {
    $quantity = $_SESSION['cart'][$book['id']];
    $subtotal = $book['price'] * $quantity;
    $total_price += $subtotal;
    
    $cart_items[] = [
        'id' => $book['id'],
        'title' => $book['title'],
        'author' => $book['author'],
        'price' => $book['price'],
        'quantity' => $quantity,
        'subtotal' => $subtotal
    ];
}
$stmt->close();

// Определяне цена на доставка
$delivery_prices = [
    'box_now' => 3.36,
    'econt' => 5.98,
    'speedy' => 5.98
];
$delivery_price = $delivery_prices[$delivery_method] ?? 0;
$final_total = $total_price + $delivery_price;

// Генериране на уникален номер на поръчка
$order_number = 'ORD-' . date('Ymd') . '-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);

// Започваме транзакция
$conn->begin_transaction();

try {
    // 1. Запазване на поръчката
    $customer_name = $name . ' ' . $lastname;
    
    // Проверка дали потребителят е логнат
    $user_id = $_SESSION['user_id'] ?? null;
    
    // ПРОМЕНЕНО: Премахната колоната 'city' от заявката
    $order_sql = "INSERT INTO orders (
        user_id, customer_name, email, phone, 
        delivery_method, office_code, payment_method, 
        subtotal, delivery_price, total, notes, status, order_number, created_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?, NOW())";
    
    $stmt = $conn->prepare($order_sql);
    $stmt->bind_param(
        "issssssdddss",
        $user_id,
        $customer_name,
        $email,
        $phone,
        $delivery_method,
        $office_code,
        $payment_method,
        $total_price,        // subtotal
        $delivery_price,      // delivery_price
        $final_total,         // total
        $notes,               // notes
        $order_number         // order_number
    );
    $stmt->execute();
    $order_id = $conn->insert_id;
    $stmt->close();
    
    // 2. Запазване на продуктите в order_products
    $product_sql = "INSERT INTO order_products (order_id, book_id, quantity, price) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($product_sql);
    
    foreach ($cart_items as $item) {
        $stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
        $stmt->execute();
    }
    $stmt->close();
    
    // 3. ОБНОВЯВАНЕ НА ПОТРЕБИТЕЛСКИТЕ СТАТИСТИКИ (само ако потребителят е логнат)
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        
        // Изчисляваме общия брой книги в поръчката
        $total_books_in_order = 0;
        foreach ($_SESSION['cart'] as $quantity) {
            $total_books_in_order += $quantity;
        }
        
        // Първо проверяваме дали колоните съществуват
        $check_columns = $conn->query("SHOW COLUMNS FROM users LIKE 'total_orders'");
        if ($check_columns && $check_columns->num_rows > 0) {
            // Обновяване всички статистики наведнъж
            $update_sql = "UPDATE users SET 
                           total_orders = total_orders + 1,
                           total_books_purchased = total_books_purchased + ?,
                           total_spent = total_spent + ?,
                           active_orders = active_orders + 1
                           WHERE id = ?";
            
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("idi", $total_books_in_order, $final_total, $user_id);
            $update_stmt->execute();
            $update_stmt->close();
        }
    }
    
    // Потвърждаваме транзакцията
    $conn->commit();
    
    // Запазваме ID на поръчката в сесията за success страницата
    $_SESSION['last_order_id'] = $order_id;
    
    // ИЗЧИСТВАМЕ КОШНИЦАТА
    unset($_SESSION['cart']);
    unset($_SESSION['selected_city']);
    unset($_SESSION['selected_office_code']);
    unset($_SESSION['delivery_method']);
    
    echo json_encode(['success' => true]);
    
} catch (Exception $e) {
    // Ако нещо се обърка, отменяме всичко
    $conn->rollback();
    error_log("Order error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Грешка при запис на поръчката: ' . $e->getMessage()]);
}

$conn->close();
?>