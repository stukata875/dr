<?php
include 'config.php';

// Проверка дали потребителят е влязъл
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$page_title = 'Моите поръчки';
include 'header.php';

// Вземане на всички поръчки на потребителя
$orders_sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
$orders_stmt = $conn->prepare($orders_sql);
$orders_stmt->bind_param("i", $user_id);
$orders_stmt->execute();
$orders_result = $orders_stmt->get_result();

// Статистики за поръчките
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
?>

<style>
.orders-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.orders-header {
    text-align: center;
    margin-bottom: 40px;
}

.orders-header h1 {
    color: #333;
    font-size: 36px;
    margin-bottom: 10px;
    position: relative;
    display: inline-block;
}





/* Статистики */
.orders-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    text-align: center;
    border: 1px solid #f0f0f0;
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.stat-icon {
    font-size: 32px;
    color: #9C27B0;
    margin-bottom: 10px;
}

.stat-value {
    font-size: 28px;
    font-weight: bold;
    color: #333;
    margin-bottom: 5px;
}

.stat-label {
    color: #666;
    font-size: 14px;
}

/* Филтри */
.orders-filters {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 8px 20px;
    background: white;
    border: 2px solid #e0e0e0;
    border-radius: 25px;
    color: #666;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.filter-btn:hover {
    border-color: #9C27B0;
    color: #9C27B0;
}

.filter-btn.active {
    background: #9C27B0;
    border-color: #9C27B0;
    color: white;
}

/* Таблица с поръчки */
.orders-table-container {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    overflow-x: auto;
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
}

.orders-table th {
    text-align: left;
    padding: 15px;
    background: #f8f9fa;
    color: #555;
    font-weight: 600;
    font-size: 14px;
    border-bottom: 2px solid #e0e0e0;
}

.orders-table td {
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
    color: #666;
    vertical-align: middle;
}

.orders-table tr:hover td {
    background: #f8f9fa;
}

/* Статус бадж */
.order-status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
    text-align: center;
    min-width: 100px;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeeba;
}

.status-processing {
    background: #cce5ff;
    color: #004085;
    border: 1px solid #b8daff;
}

.status-shipped {
    background: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}

.status-completed, .status-delivered {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* Бутон за детайли */
.btn-view-order {
    background: #9C27B0;
    color: white;
    padding: 8px 15px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s ease;
}

.btn-view-order:hover {
    background: #7B1FA2;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(156, 39, 176, 0.3);
    color: white;
}

/* Празно състояние */
.empty-orders {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

.empty-icon {
    font-size: 80px;
    color: #9C27B0;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-orders h2 {
    color: #333;
    margin-bottom: 15px;
    font-size: 28px;
}

.empty-orders p {
    color: #666;
    font-size: 16px;
    margin-bottom: 25px;
}

.btn-shop {
    background: #9C27B0;
    color: white;
    padding: 12px 30px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
    transition: all 0.3s ease;
}

.btn-shop:hover {
    background: #7B1FA2;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(156, 39, 176, 0.3);
    color: white;
}

/* Адаптивен дизайн */
@media (max-width: 768px) {
    .orders-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .orders-header h1 {
        font-size: 28px;
    }
    
    .orders-table {
        display: block;
        overflow-x: auto;
    }
}

@media (max-width: 480px) {
    .orders-stats {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="orders-page">
    <div class="orders-header">
        <h1><i class="fas fa-box"></i> Моите поръчки</h1>
        <p>Тук можете да видите всички ваши направени поръчки</p>
    </div>
    
    <!-- Статистики -->
    <div class="orders-stats">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <div class="stat-value" id="total-orders"><?= $stats['total_orders'] ?? 0 ?></div>
            <div class="stat-label">Общо поръчки</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-spinner"></i>
            </div>
            <div class="stat-value" id="active-orders"><?= $stats['active_orders'] ?? 0 ?></div>
            <div class="stat-label">Активни</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value" id="completed-orders"><?= $stats['completed_orders'] ?? 0 ?></div>
            <div class="stat-label">Завършени</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-value" id="total-spent"><?= number_format($stats['total_spent'] ?? 0, 2) ?> лв.</div>
            <div class="stat-label">Общо похарчено</div>
        </div>
    </div>
    
    <!-- Филтри -->
    <div class="orders-filters">
        <button class="filter-btn active" onclick="filterOrders('all')">Всички</button>
        <button class="filter-btn" onclick="filterOrders('active')">Активни</button>
        <button class="filter-btn" onclick="filterOrders('completed')">Завършени</button>
        <button class="filter-btn" onclick="filterOrders('cancelled')">Отказани</button>
    </div>
    
    <!-- Таблица с поръчки -->
    <div class="orders-table-container">
        <?php if ($orders_result->num_rows > 0): ?>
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
                    <td>
    <?php 
    // Вземане на информация за офиса
    $office_sql = "SELECT name, address, city FROM courier_offices WHERE office_code = ?";
    $office_stmt = $conn->prepare($office_sql);
    $office_stmt->bind_param("s", $order['office_code']);
    $office_stmt->execute();
    $office_result = $office_stmt->get_result();
    
    if ($office_result->num_rows > 0) {
        $office = $office_result->fetch_assoc();
        echo htmlspecialchars($office['name']) . '<br><small>' . htmlspecialchars($office['address']) . '</small>';
    } else {
        // Ако няма информация за офиса, покажи името на куриера
        $delivery_names = [
            'box_now' => 'BOX NOW',
            'econt' => 'ЕКОНТ',
            'speedy' => 'SPEEDY'
        ];
        echo $delivery_names[$order['delivery_method']] ?? $order['delivery_method'];
    }
    $office_stmt->close();
    ?>
</td>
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
    </div>
</div>

<script>
// Функция за филтриране на поръчките
function filterOrders(type) {
    const rows = document.querySelectorAll('.order-row');
    const buttons = document.querySelectorAll('.filter-btn');
    
    // Обновяване на активния бутон
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Филтриране на редовете
    rows.forEach(row => {
        const status = row.getAttribute('data-status');
        
        switch(type) {
            case 'all':
                row.style.display = '';
                break;
            case 'active':
                if (status === 'pending' || status === 'processing' || status === 'shipped') {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
                break;
            case 'completed':
                if (status === 'completed' || status === 'delivered') {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
                break;
            case 'cancelled':
                if (status === 'cancelled') {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
                break;
        }
    });
}

// Функция за опресняване на статистиките
function refreshOrderStats() {
    fetch('get_order_stats.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Обновяване на статистиките
                document.getElementById('total-orders').textContent = data.total_orders || 0;
                document.getElementById('active-orders').textContent = data.active_orders || 0;
                document.getElementById('completed-orders').textContent = data.completed_orders || 0;
                document.getElementById('total-spent').textContent = data.total_spent.toFixed(2) + ' лв.';
                
                console.log('Статистиките са обновени:', data);
            }
        })
        .catch(error => console.error('Грешка при опресняване:', error));
}

// Функция за опресняване на таблицата с поръчки
function refreshOrdersTable() {
    fetch('get_orders_table.php')
        .then(response => response.text())
        .then(html => {
            // Обновяване само ако има промяна
            const currentTable = document.querySelector('.orders-table-container').innerHTML;
            if (currentTable !== html) {
                document.querySelector('.orders-table-container').innerHTML = html;
                console.log('Таблицата с поръчки е обновена');
            }
        })
        .catch(error => console.error('Грешка при опресняване на таблицата:', error));
}


</script>

<?php
$orders_stmt->close();
include 'footer.php';
?>