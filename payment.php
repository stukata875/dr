<?php
require_once 'config.php';
$page_title = 'Плащане с карта';
include 'header.php';

// Проверка дали потребителят е влязъл
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Проверка дали има активна поръчка
if (!isset($_SESSION['current_order_id'])) {
    header('Location: cart.php');
    exit();
}

$order_id = $_SESSION['current_order_id'];

// Вземане на данни за поръчката
$stmt = $conn->prepare("
    SELECT o.*, 
           oi.book_id, oi.quantity, oi.price,
           b.title, b.author
    FROM orders o 
    LEFT JOIN order_items oi ON o.id = oi.order_id
    LEFT JOIN books b ON oi.book_id = b.id
    WHERE o.id = ? AND o.user_id = ?
");
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

$order = null;
$order_items = [];

while ($row = $result->fetch_assoc()) {
    if (!$order) {
        $order = [
            'id' => $row['id'],
            'total_amount' => $row['total_amount'],
            'delivery_method' => $row['delivery_method'],
            'delivery_price' => $row['delivery_price'],
            'payment_method' => $row['payment_method'],
            'status' => $row['status'],
            'created_at' => $row['created_at']
        ];
    }
    
    if ($row['book_id']) {
        $order_items[] = [
            'book_id' => $row['book_id'],
            'title' => $row['title'],
            'author' => $row['author'],
            'quantity' => $row['quantity'],
            'price' => $row['price']
        ];
    }
}
$stmt->close();

// Ако няма поръчка или не е с плащане с карта
if (!$order || $order['payment_method'] !== 'card') {
    header('Location: checkout.php');
    exit();
}
?>

<style>
/* ===== ОСНОВНИ СТИЛОВЕ ===== */
.payment-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    min-height: 80vh;
}

.payment-header {
    text-align: center;
    margin-bottom: 40px;
}

.payment-header h1 {
    color: #333;
    font-size: 32px;
    margin-bottom: 10px;
}

.payment-header .order-number {
    color: #666;
    font-size: 16px;
}

.payment-content {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 30px;
    align-items: start;
}

/* ===== ФОРМА ЗА ПЛАЩАНЕ ===== */
.payment-form-section {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 2px 20px rgba(0,0,0,0.1);
}

.payment-form-section h2 {
    color: #333;
    font-size: 22px;
    margin-bottom: 25px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.payment-form-section h2 i {
    color: #9C27B0;
}

/* Карта визуализация */
.card-preview {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 25px;
    color: white;
    margin-bottom: 30px;
    position: relative;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    height: 200px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.card-preview::before {
    content: "💳";
    position: absolute;
    top: 20px;
    right: 20px;
    font-size: 40px;
    opacity: 0.3;
}

.card-chip {
    width: 50px;
    height: 40px;
    background: linear-gradient(135deg, #ffd700 0%, #ffb347 100%);
    border-radius: 8px;
    margin-bottom: 20px;
}

.card-number-preview {
    font-size: 22px;
    letter-spacing: 3px;
    margin-bottom: 20px;
    font-family: monospace;
}

.card-details-preview {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
}

.card-holder-preview {
    text-transform: uppercase;
}

/* Форма за карта */
.payment-form {
    max-width: 500px;
    margin: 0 auto;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #555;
    font-weight: 500;
    font-size: 14px;
}

.form-group label i {
    margin-right: 8px;
    color: #9C27B0;
}

.form-group input {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 15px;
    transition: all 0.3s;
    box-sizing: border-box;
}

.form-group input:focus {
    border-color: #9C27B0;
    outline: none;
}

.form-group input.invalid {
    border-color: #f44336;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

/* Стилове за CVV поле */
.cvv-group {
    position: relative;
}

.cvv-info {
    position: absolute;
    right: 10px;
    top: 40px;
    color: #999;
    cursor: help;
}

.cvv-info:hover {
    color: #9C27B0;
}

/* Безопасност */
.security-badge {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    margin: 20px 0;
    font-size: 14px;
    color: #666;
}

.security-badge i {
    font-size: 24px;
    color: #4CAF50;
}

/* Бутон за плащане */
.pay-btn {
    width: 100%;
    background: #9C27B0;
    color: white;
    border: none;
    padding: 16px;
    border-radius: 8px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 20px;
}

.pay-btn:hover {
    background: #7B1FA2;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(156, 39, 176, 0.3);
}

.pay-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

/* ===== ОБОБЩЕНИЕ НА ПОРЪЧКАТА ===== */
.order-summary-section {
    background: white;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 2px 20px rgba(0,0,0,0.1);
    position: sticky;
    top: 20px;
}

.order-summary-section h2 {
    color: #333;
    font-size: 20px;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.order-summary-section h2 i {
    color: #9C27B0;
}

.summary-items {
    max-height: 300px;
    overflow-y: auto;
    margin-bottom: 20px;
    padding-right: 10px;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

.summary-item:last-child {
    border-bottom: none;
}

.item-info {
    flex: 1;
}

.item-title {
    font-weight: 600;
    color: #333;
    margin-bottom: 4px;
}

.item-details {
    color: #666;
    font-size: 12px;
}

.item-price {
    font-weight: 600;
    color: #333;
    white-space: nowrap;
    margin-left: 15px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
    font-size: 15px;
}

.summary-row.total {
    border-bottom: none;
    border-top: 2px solid #9C27B0;
    margin-top: 10px;
    padding-top: 15px;
    font-size: 18px;
    font-weight: bold;
}

.summary-label {
    color: #666;
}

.summary-value {
    font-weight: 600;
    color: #333;
}

.summary-row.total .summary-value {
    color: #9C27B0;
    font-size: 22px;
}

/* ===== ИНДИКАТОР ЗА ЗАРЕЖДАНЕ ===== */
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255,255,255,0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    flex-direction: column;
    gap: 20px;
}

.loading-spinner {
    width: 50px;
    height: 50px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid #9C27B0;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

.loading-text {
    font-size: 18px;
    color: #333;
    font-weight: 500;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* ===== УСПЕШНО ПЛАЩАНЕ ===== */
.success-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255,255,255,0.95);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.success-content {
    text-align: center;
    padding: 40px;
    max-width: 400px;
}

.success-icon {
    width: 80px;
    height: 80px;
    background: #4CAF50;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: white;
    font-size: 40px;
    animation: scaleIn 0.5s ease;
}

.success-content h2 {
    color: #333;
    font-size: 28px;
    margin-bottom: 15px;
}

.success-content p {
    color: #666;
    margin-bottom: 25px;
    line-height: 1.5;
}

.success-btn {
    background: #9C27B0;
    color: white;
    border: none;
    padding: 15px 40px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    display: inline-block;
}

.success-btn:hover {
    background: #7B1FA2;
    transform: translateY(-2px);
}

@keyframes scaleIn {
    from {
        transform: scale(0);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

/* ===== АДАПТИВЕН ДИЗАЙН ===== */
@media (max-width: 768px) {
    .payment-content {
        grid-template-columns: 1fr;
    }
    
    .order-summary-section {
        position: static;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .card-preview {
        height: 180px;
    }
    
    .card-number-preview {
        font-size: 18px;
    }
}
</style>

<div class="payment-page">
    <div class="payment-header">
        <h1><i class="fas fa-lock"></i> Сигурно плащане</h1>
        <div class="order-number">Поръчка #<?= str_pad($order['id'], 8, '0', STR_PAD_LEFT) ?></div>
    </div>
    
    <div class="payment-content">
        <!-- Лява част - Форма за плащане -->
        <div class="payment-form-section">
            <h2><i class="fas fa-credit-card"></i> Данни на картата</h2>
            
            <!-- Преглед на картата -->
            <div class="card-preview" id="cardPreview">
                <div class="card-chip"></div>
                <div class="card-number-preview" id="previewNumber">•••• •••• •••• ••••</div>
                <div class="card-details-preview">
                    <div class="card-holder-preview" id="previewHolder">ИМЕ НА КАРТАТА</div>
                    <div class="card-expiry-preview" id="previewExpiry">MM/YY</div>
                </div>
            </div>
            
            <form id="paymentForm" class="payment-form" onsubmit="return processPayment(event)">
                <!-- Номер на карта -->
                <div class="form-group">
                    <label><i class="fas fa-credit-card"></i> Номер на карта</label>
                    <input type="text" 
                           id="cardNumber" 
                           maxlength="19" 
                           placeholder="1234 5678 9012 3456"
                           autocomplete="off"
                           oninput="formatCardNumber(this); updateCardPreview()">
                </div>
                
                <!-- Име на картата -->
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Име на картата</label>
                    <input type="text" 
                           id="cardHolder" 
                           placeholder="ИМЕ ФАМИЛИЯ"
                           autocomplete="off"
                           oninput="updateCardPreview()">
                </div>
                
                <!-- Ред с валидност и CVV -->
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="far fa-calendar-alt"></i> Валидност</label>
                        <input type="text" 
                               id="expiryDate" 
                               maxlength="5" 
                               placeholder="MM/YY"
                               autocomplete="off"
                               oninput="formatExpiry(this); updateCardPreview()">
                    </div>
                    
                    <div class="form-group cvv-group">
                        <label><i class="fas fa-lock"></i> CVV</label>
                        <input type="text" 
                               id="cvv" 
                               maxlength="3" 
                               placeholder="123"
                               autocomplete="off"
                               oninput="validateCVV(this)">
                        <span class="cvv-info" title="3-цифрен код на гърба на картата">?</span>
                    </div>
                </div>
                
                <!-- Бейдж за сигурност -->
                <div class="security-badge">
                    <i class="fas fa-shield-alt"></i>
                    <div>
                        <strong>Защитено плащане</strong><br>
                        Вашите данни са криптирани и защитени
                    </div>
                </div>
                
                <!-- Бутон за плащане -->
                <button type="submit" class="pay-btn" id="payBtn">
                    <i class="fas fa-lock"></i> Плати <?= number_format($order['total_amount'], 2) ?> лв.
                </button>
            </form>
        </div>
        
        <!-- Дясна част - Обобщение -->
        <div class="order-summary-section">
            <h2><i class="fas fa-shopping-bag"></i> Вашата поръчка</h2>
            
            <div class="summary-items">
                <?php foreach ($order_items as $item): ?>
                <div class="summary-item">
                    <div class="item-info">
                        <div class="item-title"><?= htmlspecialchars($item['title']) ?></div>
                        <div class="item-details">
                            <?= htmlspecialchars($item['author']) ?> × <?= $item['quantity'] ?>
                        </div>
                    </div>
                    <div class="item-price">
                        <?= number_format($item['price'] * $item['quantity'], 2) ?> лв.
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="summary-row">
                <span class="summary-label">Доставка</span>
                <span class="summary-value">
                    <?= $order['delivery_price'] > 0 ? number_format($order['delivery_price'], 2) . ' лв.' : 'Безплатна' ?>
                </span>
            </div>
            
            <div class="summary-row total">
                <span class="summary-label">Общо</span>
                <span class="summary-value"><?= number_format($order['total_amount'], 2) ?> лв.</span>
            </div>
        </div>
    </div>
    
    <!-- Индикатор за зареждане -->
    <div id="loadingOverlay" class="loading-overlay" style="display: none;">
        <div class="loading-spinner"></div>
        <div class="loading-text">Обработка на плащането...</div>
    </div>
    
    <!-- Успешно плащане -->
    <div id="successOverlay" class="success-overlay" style="display: none;">
        <div class="success-content">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            <h2>Успешно плащане!</h2>
            <p>Вашата поръчка #<?= str_pad($order['id'], 8, '0', STR_PAD_LEFT) ?> е потвърдена.<br>
            Ще получите имейл с детайли.</p>
            <a href="profile.php" class="success-btn">
                <i class="fas fa-user"></i> Към моя профил
            </a>
        </div>
    </div>
</div>

<script>
// ===== ФУНКЦИИ ЗА ФОРМАТИРАНЕ =====
function formatCardNumber(input) {
    // Премахва всички не-цифри
    let value = input.value.replace(/\D/g, '');
    
    // Ограничава до 16 цифри
    if (value.length > 16) {
        value = value.slice(0, 16);
    }
    
    // Добавя интервали на всеки 4 цифри
    let formattedValue = '';
    for (let i = 0; i < value.length; i++) {
        if (i > 0 && i % 4 === 0) {
            formattedValue += ' ';
        }
        formattedValue += value[i];
    }
    
    input.value = formattedValue;
}

function formatExpiry(input) {
    // Премахва всички не-цифри
    let value = input.value.replace(/\D/g, '');
    
    // Ограничава до 4 цифри
    if (value.length > 4) {
        value = value.slice(0, 4);
    }
    
    // Добавя наклонена черта след втората цифра
    if (value.length > 2) {
        value = value.slice(0, 2) + '/' + value.slice(2);
    }
    
    input.value = value;
}

function validateCVV(input) {
    // Само цифри
    input.value = input.value.replace(/\D/g, '');
}

// ===== ОБНОВЯВАНЕ НА ПРЕГЛЕДА =====
function updateCardPreview() {
    // Номер на карта
    const cardNumber = document.getElementById('cardNumber').value;
    const previewNumber = document.getElementById('previewNumber');
    
    if (cardNumber) {
        previewNumber.textContent = cardNumber;
    } else {
        previewNumber.textContent = '•••• •••• •••• ••••';
    }
    
    // Име на картата
    const cardHolder = document.getElementById('cardHolder').value;
    const previewHolder = document.getElementById('previewHolder');
    
    if (cardHolder) {
        previewHolder.textContent = cardHolder.toUpperCase();
    } else {
        previewHolder.textContent = 'ИМЕ НА КАРТАТА';
    }
    
    // Валидност
    const expiryDate = document.getElementById('expiryDate').value;
    const previewExpiry = document.getElementById('previewExpiry');
    
    if (expiryDate) {
        previewExpiry.textContent = expiryDate;
    } else {
        previewExpiry.textContent = 'MM/YY';
    }
}

// ===== ВАЛИДАЦИЯ =====
function validateForm() {
    const cardNumber = document.getElementById('cardNumber').value.replace(/\s/g, '');
    const cardHolder = document.getElementById('cardHolder').value.trim();
    const expiryDate = document.getElementById('expiryDate').value;
    const cvv = document.getElementById('cvv').value;
    
    let isValid = true;
    
    // Валидация на номер на карта (Luhn алгоритъм)
    if (cardNumber.length !== 16 || !luhnCheck(cardNumber)) {
        document.getElementById('cardNumber').classList.add('invalid');
        isValid = false;
    } else {
        document.getElementById('cardNumber').classList.remove('invalid');
    }
    
    // Валидация на име
    if (cardHolder.length < 3 || !cardHolder.includes(' ')) {
        document.getElementById('cardHolder').classList.add('invalid');
        isValid = false;
    } else {
        document.getElementById('cardHolder').classList.remove('invalid');
    }
    
    // Валидация на дата
    if (!validateExpiry(expiryDate)) {
        document.getElementById('expiryDate').classList.add('invalid');
        isValid = false;
    } else {
        document.getElementById('expiryDate').classList.remove('invalid');
    }
    
    // Валидация на CVV
    if (cvv.length !== 3 || !/^\d+$/.test(cvv)) {
        document.getElementById('cvv').classList.add('invalid');
        isValid = false;
    } else {
        document.getElementById('cvv').classList.remove('invalid');
    }
    
    return isValid;
}

// Luhn алгоритъм за проверка на номер на карта
function luhnCheck(cardNumber) {
    let sum = 0;
    let alternate = false;
    
    for (let i = cardNumber.length - 1; i >= 0; i--) {
        let digit = parseInt(cardNumber.charAt(i), 10);
        
        if (alternate) {
            digit *= 2;
            if (digit > 9) {
                digit -= 9;
            }
        }
        
        sum += digit;
        alternate = !alternate;
    }
    
    return sum % 10 === 0;
}

// Проверка на валидност
function validateExpiry(expiry) {
    if (!expiry || expiry.length !== 5) return false;
    
    const [month, year] = expiry.split('/');
    if (!month || !year) return false;
    
    const currentDate = new Date();
    const currentYear = currentDate.getFullYear() % 100;
    const currentMonth = currentDate.getMonth() + 1;
    
    const expMonth = parseInt(month, 10);
    const expYear = parseInt(year, 10);
    
    if (expMonth < 1 || expMonth > 12) return false;
    if (expYear < currentYear) return false;
    if (expYear === currentYear && expMonth < currentMonth) return false;
    
    return true;
}

// ===== ОБРАБОТКА НА ПЛАЩАНЕТО =====
function processPayment(event) {
    event.preventDefault();
    
    // Валидация
    if (!validateForm()) {
        alert('Моля, проверете въведените данни!');
        return false;
    }
    
    // Покажи индикатор за зареждане
    document.getElementById('loadingOverlay').style.display = 'flex';
    
    // Симулиране на плащане (в реална среда ще е връзка с банка)
    setTimeout(function() {
        // Скрий индикатора
        document.getElementById('loadingOverlay').style.display = 'none';
        
        // Маркирай поръчката като платена
        fetch('mark_order_paid.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'order_id=<?= $order_id ?>'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Покажи съобщение за успех
                document.getElementById('successOverlay').style.display = 'flex';
                
                // Изчисти кошницата
                fetch('clear_cart.php', {
                    method: 'POST'
                });
                
                // Премахни current_order_id от сесията
                fetch('clear_current_order.php');
            } else {
                alert('Грешка при обработка на поръчката!');
            }
        })
        .catch(error => {
            console.error('Грешка:', error);
            alert('Възникна грешка. Моля, опитайте отново.');
        });
    }, 2000); // Симулация на 2 секунди обработка
    
    return false;
}

// Автоматично преминаване към следващо поле
document.getElementById('cardNumber').addEventListener('input', function(e) {
    if (this.value.replace(/\s/g, '').length === 16) {
        document.getElementById('cardHolder').focus();
    }
});

document.getElementById('cardHolder').addEventListener('input', function(e) {
    if (this.value.length >= 5 && this.value.includes(' ')) {
        document.getElementById('expiryDate').focus();
    }
});

document.getElementById('expiryDate').addEventListener('input', function(e) {
    if (this.value.length === 5) {
        document.getElementById('cvv').focus();
    }
});
</script>

<?php 
$conn->close();
include 'footer.php';
?>