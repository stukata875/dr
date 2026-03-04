<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    exit;
}

$user_id = $_SESSION['user_id'];

$orders_sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
$orders_stmt = $conn->prepare($orders_sql);
$orders_stmt->bind_param("i", $user_id);
$orders_stmt->execute();
$orders_result = $orders_stmt->get_result();

if ($orders_result->num_rows > 0): ?>
<table class="orders-table" id="orders-table">
    <thead>
        <tr>
            <th>Номер на поръчка</th>
            <th>Дата</th>
            <th>Сума</th>
            <th>Статус</th>
            <th>Метод на плащане</th>
            <th>Доставка</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($order = $orders_result->fetch_assoc()): ?>
        <tr class="order-row" data-status="<?= $order['status'] ?>">
            <td><strong><?= htmlspecialchars($order['order_number']) ?></strong></td>
            <td><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
            <td><strong><?= number_format($order['total'], 2) ?> лв.</strong></td>
            <td>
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
                <span class="order-status <?= $status_class ?>"><?= $status_text ?></span>
            </td>
            <td><?= htmlspecialchars($order['payment_method'] == 'card' ? 'Карта' : 'Наложен платеж') ?></td>
            <td><?= htmlspecialchars($order['delivery_method'] == 'office' ? 'Офис на куриер' : 'До адрес') ?></td>
            <td>
                <a href="order_details.php?id=<?= $order['id'] ?>" class="btn-view-order">
                    <i class="fas fa-eye"></i> Детайли
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
<div class="empty-orders">
    <div class="empty-icon">
        <i class="fas fa-shopping-bag"></i>
    </div>
    <h2>Все още нямате поръчки</h2>
    <p>Разгледайте нашите книги и направете своята първа поръчка!</p>
    <a href="all_books.php" class="btn-shop">
        <i class="fas fa-book"></i> Разгледай книгите
    </a>
</div>
<?php endif; ?>
<?php $orders_stmt->close(); ?>