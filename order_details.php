<?php
include 'config.php';

// Проверка дали потребителят е влязъл
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id <= 0) {
    header('Location: my_orders.php');
    exit();
}

// Вземане на информация за поръчката
$order_sql = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
$order_stmt = $conn->prepare($order_sql);
$order_stmt->bind_param("ii", $order_id, $user_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows === 0) {
    header('Location: my_orders.php');
    exit();
}

$order = $order_result->fetch_assoc();
$order_stmt->close();

// Вземане на продуктите от поръчката
$products_sql = "SELECT op.*, b.title, b.author, b.image 
                 FROM order_products op
                 JOIN books b ON op.book_id = b.id
                 WHERE op.order_id = ?";
$products_stmt = $conn->prepare($products_sql);
$products_stmt->bind_param("i", $order_id);
$products_stmt->execute();
$products_result = $products_stmt->get_result();

$order_products = [];
while ($product = $products_result->fetch_assoc()) {
    $order_products[] = $product;
}
$products_stmt->close();

// Вземане на информация за офиса
$office_info = null;
if (!empty($order['office_code'])) {
    $office_sql = "SELECT * FROM courier_offices WHERE office_code = ?";
    $office_stmt = $conn->prepare($office_sql);
    $office_stmt->bind_param("s", $order['office_code']);
    $office_stmt->execute();
    $office_result = $office_stmt->get_result();
    $office_info = $office_result->fetch_assoc();
    $office_stmt->close();
}

$page_title = 'Детайли на поръчка #' . $order['order_number'];
include 'header.php';
?>

<style>
.order-details-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

/* Навигация */
.order-navigation {
    margin-bottom: 30px;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: white;
    text-decoration: none;
    font-size: 14px;
    padding: 8px 16px;
    background: #9C27B0;
    border-radius: 6px;
    transition: all 0.3s;
}

.back-link:hover {
     background: #9C27B0;
    color: white;
}

.back-link i {
    font-size: 12px;
}

/* Заглавие */
.order-header {
    margin-bottom: 30px;
    padding: 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    color: white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.order-header h1 {
    margin: 0 0 10px 0;
    font-size: 32px;
    font-weight: 600;
}

.order-header p {
    margin: 5px 0;
    font-size: 16px;
    opacity: 0.9;
}

.order-header i {
    margin-right: 8px;
}

/* Статус бадж */
.status-badge-large {
    display: inline-block;
    padding: 8px 20px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 600;
    margin-top: 10px;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-processing {
    background: #cce5ff;
    color: #004085;
}

.status-shipped {
    background: #d1ecf1;
    color: #0c5460;
}

.status-completed, .status-delivered {
    background: #d4edda;
    color: #155724;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}

/* Детайли в две колони */
.order-details-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 30px;
    margin-bottom: 30px;
}

.details-card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    border: 1px solid #f0f0f0;
}

.details-card h2 {
    margin: 0 0 20px 0;
    font-size: 20px;
    color: #333;
    display: flex;
    align-items: center;
    gap: 10px;
    padding-bottom: 10px;
    border-bottom: 2px solid #9C27B0;
}

.details-card h2 i {
    color: #9C27B0;
}

.info-row {
    display: flex;
    margin-bottom: 12px;
    font-size: 15px;
}

.info-label {
    width: 120px;
    color: #666;
    font-weight: 500;
}

.info-value {
    flex: 1;
    color: #333;
    font-weight: 500;
}

/* Продукти */
.products-section {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    border: 1px solid #f0f0f0;
    margin-bottom: 30px;
}

.products-section h2 {
    margin: 0 0 20px 0;
    font-size: 20px;
    color: #333;
    display: flex;
    align-items: center;
    gap: 10px;
    padding-bottom: 10px;
    border-bottom: 2px solid #9C27B0;
}

.products-section h2 i {
    color: #9C27B0;
}

.products-table {
    width: 100%;
    border-collapse: collapse;
}

.products-table th {
    text-align: left;
    padding: 12px;
    background: #f8f9fa;
    color: #555;
    font-weight: 600;
    font-size: 14px;
    border-bottom: 2px solid #e0e0e0;
}

.products-table td {
    padding: 15px 12px;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: middle;
}

.product-image {
    width: 60px;
    height: 80px;
    object-fit: cover;
    border-radius: 6px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.product-title {
    font-weight: 600;
    color: #333;
    margin-bottom: 5px;
}

.product-author {
    font-size: 13px;
    color: #666;
}

/* Обобщение */
.order-total-section {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    border: 1px solid #f0f0f0;
}

.total-table {
    width: 100%;
    max-width: 400px;
    margin-left: auto;
}

.total-row {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
    font-size: 16px;
}

.total-row:last-child {
    border-bottom: none;
}

.total-row.final {
    font-size: 20px;
    font-weight: bold;
    color: #9C27B0;
    padding-top: 15px;
    margin-top: 10px;
    border-top: 2px solid #9C27B0;
}

/* Бутони за действия */
.order-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    margin-top: 30px;
}

.btn {
    padding: 12px 25px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: #9C27B0;
    color: white;
}

.btn-primary:hover {
    background: #7B1FA2;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(156, 39, 176, 0.3);
}

.btn-secondary {
    background: #f5f5f5;
    color: #333;
}

.btn-secondary:hover {
    background: #e0e0e0;
    transform: translateY(-2px);
}

/* Забележки */
.order-notes {
    margin-top: 20px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #9C27B0;
}

.order-notes h3 {
    margin: 0 0 10px 0;
    font-size: 16px;
    color: #333;
    display: flex;
    align-items: center;
    gap: 8px;
}

.order-notes p {
    margin: 0;
    color: #666;
    line-height: 1.6;
}

/* Адаптивност */
@media (max-width: 768px) {
    .order-details-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .order-header h1 {
        font-size: 24px;
    }
    
    .info-row {
        flex-direction: column;
        gap: 5px;
    }
    
    .info-label {
        width: 100%;
    }
    
    .products-table {
        display: block;
        overflow-x: auto;
    }
    
    .order-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .details-card {
        padding: 15px;
    }
    
    .order-header {
        padding: 15px;
    }
}
</style>

<div class="order-details-page">

    <!-- Заглавие -->
    <!-- Заглавие и статус в един контейнер като другите -->
<div class="details-card" style="margin-bottom: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
        <div>
            <h2 style="margin: 0 0 10px 0; font-size: 24px; color: #333;">
                <i class="fas fa-box" style="color: #9C27B0; margin-right: 10px;"></i>
                Поръчка #<?= htmlspecialchars($order['order_number']) ?>
            </h2>
            <p style="margin: 0; color: #666; font-size: 15px;">
                <i class="fas fa-calendar" style="color: #9C27B0; margin-right: 8px;"></i>
                Дата: <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?>
            </p>
        </div>
        
        <?php
        $status_class = '';
        $status_text = '';
        
        switch($order['status']) {
            case 'pending':
                $status_class = 'status-pending';
                $status_text = 'В обработка';
                break;
            case 'processing':
                $status_class = 'status-processing';
                $status_text = 'Обработва се';
                break;
            case 'shipped':
                $status_class = 'status-shipped';
                $status_text = 'Изпратена';
                break;
            case 'completed':
            case 'delivered':
                $status_class = 'status-completed';
                $status_text = 'Завършена';
                break;
            case 'cancelled':
                $status_class = 'status-cancelled';
                $status_text = 'Отказана';
                break;
            default:
                $status_class = 'status-pending';
                $status_text = $order['status'];
        }
        ?>
        <span class="order-status <?= $status_class ?>" style="font-size: 14px; padding: 8px 20px;">
            <?= $status_text ?>
        </span>
    </div>
</div>
    
    <!-- Детайли в две колони -->
    <div class="order-details-grid">
        <!-- Информация за клиента -->
        <div class="details-card">
            <h2><i class="fas fa-user"></i> Информация за клиента</h2>
            <div class="info-row">
                <span class="info-label">Име:</span>
                <span class="info-value"><?= htmlspecialchars($order['customer_name']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Имейл:</span>
                <span class="info-value"><?= htmlspecialchars($order['email']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Телефон:</span>
                <span class="info-value"><?= htmlspecialchars($order['phone']) ?></span>
            </div>
        </div>
        
        <!-- Информация за доставка -->
        <div class="details-card">
            <h2><i class="fas fa-truck"></i> Информация за доставка</h2>
            <div class="info-row">
                <span class="info-label">Метод:</span>
                <span class="info-value">
                    <?php 
                    $delivery_names = [
                        'box_now' => 'BOX NOW',
                        'econt' => 'ЕКОНТ',
                        'speedy' => 'SPEEDY'
                    ];
                    echo $delivery_names[$order['delivery_method']] ?? $order['delivery_method'];
                    ?>
                </span>
            </div>
            <?php if ($office_info): ?>
            <div class="info-row">
                <span class="info-label">Офис:</span>
                <span class="info-value"><?= htmlspecialchars($office_info['name']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Код:</span>
                <span class="info-value"><?= htmlspecialchars($office_info['office_code']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Адрес:</span>
                <span class="info-value"><?= htmlspecialchars($office_info['address']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Тип:</span>
                <span class="info-value"><?= $office_info['type'] == 'automat' ? 'Автомат' : 'Офис' ?></span>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Информация за плащане -->
        <div class="details-card">
            <h2><i class="fas fa-credit-card"></i> Информация за плащане</h2>
            <div class="info-row">
                <span class="info-label">Метод:</span>
                <span class="info-value"><?= $order['payment_method'] == 'card' ? 'Кредитна/дебитна карта' : 'Наложен платеж' ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Статус:</span>
                <span class="info-value"><?= $order['payment_status'] ?? 'Очаква плащане' ?></span>
            </div>
        </div>
        
        <!-- Обобщение -->
        <div class="details-card">
            <h2><i class="fas fa-chart-bar"></i> Обобщение</h2>
            <div class="info-row">
                <span class="info-label">Междинна сума:</span>
                <span class="info-value"><?= number_format($order['subtotal'], 2) ?> лв.</span>
            </div>
            <div class="info-row">
                <span class="info-label">Доставка:</span>
                <span class="info-value"><?= number_format($order['delivery_price'], 2) ?> лв.</span>
            </div>
            <div class="info-row" style="font-weight: bold; font-size: 18px; color: #9C27B0;">
                <span class="info-label">Общо:</span>
                <span class="info-value"><?= number_format($order['total'], 2) ?> лв.</span>
            </div>
        </div>
    </div>
    
    <!-- Продукти -->
    <div class="products-section">
        <h2><i class="fas fa-book"></i> Продукти в поръчката</h2>
        
        <table class="products-table">
            <thead>
                <tr>
                    <th>Продукт</th>
                    <th>Автор</th>
                    <th>Количество</th>
                    <th>Ед. цена</th>
                    <th>Общо</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order_products as $product): ?>
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <img src="<?= htmlspecialchars($product['image'] ?? 'images/no-image.jpg') ?>" 
                                 alt="<?= htmlspecialchars($product['title']) ?>" 
                                 class="product-image">
                            <span class="product-title"><?= htmlspecialchars($product['title']) ?></span>
                        </div>
                    </td>
                    <td class="product-author"><?= htmlspecialchars($product['author']) ?></td>
                    <td><?= $product['quantity'] ?></td>
                    <td><?= number_format($product['price'], 2) ?> лв.</td>
                    <td><strong><?= number_format($product['price'] * $product['quantity'], 2) ?> лв.</strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Забележки -->
    <?php if (!empty($order['notes'])): ?>
    <div class="order-notes">
        <h3><i class="fas fa-sticky-note"></i> Забележки към поръчката:</h3>
        <p><?= nl2br(htmlspecialchars($order['notes'])) ?></p>
    </div>
    <?php endif; ?>
    
    <!-- Действия -->
    <div class="order-actions">
        
        
  <div style="margin-bottom: 20px;">
    <a href="my_orders.php" class="btn btn-secondary" style="display: inline-flex;">
        <i class="fas fa-arrow-left"></i> Назад към всички поръчки
    </a>
</div>
    

        <a href="all_books.php" class="btn btn-primary">
            <i class="fas fa-shopping-bag"></i> Продължи пазаруването
        </a>
    </div>
</div>

<script>
// Функция за отказване на поръчка
function cancelOrder(orderId) {
    if (confirm('Сигурни ли сте, че искате да откажете тази поръчка?')) {
        fetch('cancel_order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'order_id=' + orderId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Поръчката е отказана успешно!');
                window.location.reload();
            } else {
                alert(data.message || 'Грешка при отказване на поръчката');
            }
        })
        .catch(error => {
            console.error('Грешка:', error);
            alert('Възникна грешка. Моля, опитайте отново.');
        });
    }
}

// Добавяне на Font Awesome ако не е наличен
if (!document.querySelector('#font-awesome')) {
    const link = document.createElement('link');
    link.id = 'font-awesome';
    link.rel = 'stylesheet';
    link.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css';
    document.head.appendChild(link);
}
</script>

<?php
include 'footer.php';
?>