<?php
include 'config.php';

// Проверка дали потребителят е влязъл
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Вземане на потребителски данни
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Вземане на брой любими книги за менюто
$wishlist_count = 0;
$sql = "SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $wishlist_count = $row['count'];
}
$stmt->close();

// Обработка на формите
$success = '';
$error = '';

// Промяна на парола
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Валидация
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'Моля, попълнете всички полета за парола!';
    } elseif ($new_password !== $confirm_password) {
        $error = 'Новата парола и потвърждението не съвпадат!';
    } elseif (strlen($new_password) < 6) {
        $error = 'Новата парола трябва да е поне 6 символа!';
    } else {
        // Проверка на текущата парола
        if (password_verify($current_password, $user['password'])) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            $update_sql = "UPDATE users SET password = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $hashed_password, $user_id);
            
            if ($update_stmt->execute()) {
                $success = 'Паролата е променена успешно!';
            } else {
                $error = 'Грешка при промяна на паролата!';
            }
            $update_stmt->close();
        } else {
            $error = 'Текущата парола е грешна!';
        }
    }
}

// Промяна на имейл
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_email'])) {
    $new_email = trim($_POST['new_email']);
    $password_for_email = $_POST['password_for_email'];
    
    if (empty($new_email) || empty($password_for_email)) {
        $error = 'Моля, попълнете всички полета за имейл!';
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Моля, въведете валиден имейл адрес!';
    } else {
        // Проверка дали имейлът вече съществува
        $check_sql = "SELECT id FROM users WHERE email = ? AND id != ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("si", $new_email, $user_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $error = 'Този имейл адрес вече се използва!';
        } elseif (password_verify($password_for_email, $user['password'])) {
            $update_sql = "UPDATE users SET email = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $new_email, $user_id);
            
            if ($update_stmt->execute()) {
                $success = 'Имейл адресът е променен успешно!';
                $user['email'] = $new_email;
            } else {
                $error = 'Грешка при промяна на имейла!';
            }
            $update_stmt->close();
        } else {
            $error = 'Грешна парола!';
        }
        $check_stmt->close();
    }
}

// Изтриване на акаунт
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_account'])) {
    $password_for_delete = $_POST['password_for_delete'];
    $confirm_delete = isset($_POST['confirm_delete']) ? true : false;
    
    if (!$confirm_delete) {
        $error = 'Моля, потвърдете, че искате да изтриете акаунта си!';
    } elseif (empty($password_for_delete)) {
        $error = 'Моля, въведете парола за потвърждение!';
    } elseif (password_verify($password_for_delete, $user['password'])) {
        // Първо изтриваме свързаните записи в други таблици
        $tables = ['wishlist', 'orders', 'cart'];
        
        foreach ($tables as $table) {
            $delete_sql = "DELETE FROM $table WHERE user_id = ?";
            $delete_stmt = $conn->prepare($delete_sql);
            $delete_stmt->bind_param("i", $user_id);
            $delete_stmt->execute();
            $delete_stmt->close();
        }
        
        // Накрая изтриваме потребителя
        $delete_sql = "DELETE FROM users WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $user_id);
        
        if ($delete_stmt->execute()) {
            session_destroy();
            header('Location: register.php?account_deleted=1');
            exit();
        } else {
            $error = 'Грешка при изтриване на акаунта!';
        }
        $delete_stmt->close();
    } else {
        $error = 'Грешна парола!';
    }
}

$page_title = 'Настройки';
include 'header.php';
?>

<style>
/* ========== ОСНОВНИ СТИЛОВЕ ========== */
.settings-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.settings-page h1 {
    margin-bottom: 30px;
    color: #333;
    font-size: 28px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 2px solid #f0f0f0;
    padding-bottom: 20px;
}

.settings-page h1 i {
    color: #9C27B0;
}

.settings-grid {
    display: grid;
    grid-template-columns: 250px 1fr;
    gap: 30px;
}

/* ========== СТРАНИЧНО МЕНЮ ========== */
.settings-sidebar {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    height: fit-content;
}

.user-info-card {
    text-align: center;
    margin-bottom: 20px;
}

.user-avatar {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    margin: 0 auto 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
    color: white;
}

.user-info-card h3 {
    margin: 0 0 5px;
    color: #333;
    font-size: 16px;
    word-break: break-word;
}

.user-info-card p {
    margin: 0;
    color: #666;
    font-size: 13px;
}

.settings-nav {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.settings-nav a {
    padding: 12px 15px;
    color: #333;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
}

.settings-nav a i {
    width: 20px;
    font-size: 16px;
}

.settings-nav a:hover {
    background: #f5f5f5;
}

.settings-nav a.active {
    background: #9C27B0;
    color: white;
}

.settings-nav a.active i {
    color: white;
}

.settings-nav a.logout {
    color: #f44336;
    margin-top: 10px;
    border-top: 1px solid #eee;
    padding-top: 20px;
}

/* ========== ОСНОВНО СЪДЪРЖАНИЕ ========== */
.settings-content {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.settings-section {
    background: white;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.settings-section h2 {
    margin: 0 0 20px;
    color: #333;
    font-size: 22px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0f0f0;
}

.settings-section h2 i {
    color: #9C27B0;
}

.settings-section h2 i.fa-exclamation-triangle {
    color: #f44336;
}

/* ========== ФОРМИ - ЦЕНТРИРАНИ И ПОДРАВНЕНИ ========== */
.settings-form {
    max-width: 500px;
    margin: 0 auto; /* Центриране на формата */
    width: 100%;
}

.form-group {
    margin-bottom: 20px;
    display: flex;
    flex-direction: column;
    align-items: center; /* Центриране на съдържанието */
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #555;
    font-weight: 500;
    font-size: 14px;
    text-align: left; /* Текстът в label да е ляво подравнен */
    width: 100%;
    max-width: 400px; /* Еднаква ширина с input полетата */
}

.form-group input {
    width: 100%;
    max-width: 400px; /* Еднаква ширина за всички полета */
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 15px;
    transition: all 0.3s;
    box-sizing: border-box;
    margin: 0 auto; /* Центриране на самото поле */
}

.form-group input:focus {
    border-color: #9C27B0;
    outline: none;
}

.form-group input[readonly] {
    background: #f5f5f5;
    cursor: not-allowed;
}

.form-group small {
    color: #666;
    display: block;
    margin-top: 5px;
    font-size: 12px;
    text-align: left;
    width: 100%;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
}

/* ========== БУТОНИ - ЦЕНТРИРАНИ ========== */
.btn {
    padding: 12px 25px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    outline: none !important;
    box-shadow: none !important;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    margin: 0 auto; /* Центриране на бутона */
    min-width: 200px;
}

.btn:focus,
.btn:active,
.btn:focus-visible,
.btn:focus-within {
    outline: none !important;
    box-shadow: none !important;
    border: none !important;
}

.btn::-moz-focus-inner {
    border: 0 !important;
    padding: 0 !important;
    margin: 0 !important;
}

.btn-primary {
    background: #9C27B0;
    color: white;
}

.btn-primary:hover {
    background: #7B1FA2;
    transform: translateY(-2px);
}

.btn-danger {
    background: #f44336;
    color: white;
}

.btn-danger:hover {
    background: #d32f2f;
    transform: translateY(-2px);
}

/* ========== СЪОБЩЕНИЯ ========== */
.alert {
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 15px;
}

.alert-success {
    background: #E8F5E9;
    color: #2E7D32;
    border: 1px solid #C8E6C9;
}

.alert-error {
    background: #FFEBEE;
    color: #C62828;
    border: 1px solid #FFCDD2;
}

.alert i {
    font-size: 20px;
}

/* ========== ЧЕКБОКС ЗА ПОТВЪРЖДЕНИЕ ========== */
.checkbox-group {
    display: flex;
    align-items: center;
    justify-content: center; /* Центриране */
    gap: 10px;
    margin: 15px auto;
    padding: 10px;
    background: #fff5f5;
    border-radius: 6px;
    border: 1px solid #ffcdd2;
    max-width: 400px;
}

.checkbox-group input[type="checkbox"] {
    width: 18px;
    height: 18px;
    min-width: 18px;
    cursor: pointer;
    accent-color: #f44336;
}

.checkbox-group label {
    cursor: pointer;
    color: #d32f2f;
    font-weight: 500;
    font-size: 14px;
}

/* ========== ИНФОРМАЦИОННИ СЪОБЩЕНИЯ ========== */
.info-message {
    background: #E3F2FD;
    color: #1976D2;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: center; /* Центриране */
    gap: 10px;
    font-size: 14px;
    border: 1px solid #BBDEFB;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

/* ========== АДАПТИВЕН ДИЗАЙН ========== */
@media (max-width: 768px) {
    .settings-grid {
        grid-template-columns: 1fr;
    }
    
    .btn {
        width: 100%;
        max-width: 400px;
        justify-content: center;
    }
    
    .form-group input,
    .form-group label,
    .form-group small,
    .checkbox-group {
        max-width: 100%;
    }
}
</style>

<div class="settings-page">
    <div class="container">
        <h1>Настройки на профила</h1>
        
        <!-- Съобщения -->
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <div class="settings-grid">
            <!-- Странично меню -->
            <div class="settings-sidebar">
                <div class="user-info-card">
                    <div class="user-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h3><?= htmlspecialchars($user['email']) ?></h3>
                    <p>Член от: <?= date('d.m.Y', strtotime($user['created_at'])) ?></p>
                </div>
                
                <nav class="settings-nav">
                    <a href="profile.php"><i class="fas fa-user"></i> Профил</a>
                    <a href="my_orders.php"><i class="fas fa-box"></i> Моите поръчки</a>
                    <a href="wishlist.php"><i class="fas fa-heart"></i> Любими книги <?php if ($wishlist_count > 0): ?><span style="margin-left: auto; background: #9C27B0; color: white; padding: 2px 8px; border-radius: 12px; font-size: 12px;"><?= $wishlist_count ?></span><?php endif; ?></a>
                    <a href="recommended_books.php"><i class="fas fa-star"></i> Препоръчани</a>
                    <a href="settings.php" class="active"><i class="fas fa-cog"></i> Настройки</a>
                    <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Изход</a>
                </nav>
            </div>
            
            <!-- Основно съдържание -->
            <div class="settings-content">
                
                <!-- Секция: Промяна на имейл -->
                <div class="settings-section">
                    <h2><i class="fas fa-envelope"></i> Промяна на имейл адрес</h2>
                    <form method="post" class="settings-form" onsubmit="return validateEmailForm()">
                        <div class="form-group">
                            <label>Текущ имейл адрес</label>
                            <input type="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_email">Нов имейл адрес *</label>
                            <input type="email" 
                                   id="new_email" 
                                   name="new_email" 
                                   required 
                                   placeholder="Въведете новия имейл"
                                   pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$">
                        </div>
                        
                        <div class="form-group">
                            <label for="password_for_email">Парола за потвърждение *</label>
                            <input type="password" 
                                   id="password_for_email" 
                                   name="password_for_email" 
                                   required 
                                   placeholder="Въведете паролата си">
                        </div>
                        
                        <button type="submit" name="change_email" class="btn btn-primary">
                            <i class="fas fa-save"></i> Промени имейл
                        </button>
                    </form>
                </div>
                
                <!-- Секция: Промяна на парола -->
                <div class="settings-section">
                    <h2><i class="fas fa-lock"></i> Промяна на парола</h2>
                    <form method="post" class="settings-form" onsubmit="return validatePasswordForm()">
                        <div class="form-group">
                            <label for="current_password">Текуща парола *</label>
                            <input type="password" 
                                   id="current_password" 
                                   name="current_password" 
                                   required 
                                   placeholder="Въведете текущата парола">
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password">Нова парола *</label>
                            <input type="password" 
                                   id="new_password" 
                                   name="new_password" 
                                   required 
                                   minlength="6"
                                   placeholder="Минимум 6 символа">
                            <small>Паролата трябва да е поне 6 символа</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Потвърдете новата парола *</label>
                            <input type="password" 
                                   id="confirm_password" 
                                   name="confirm_password" 
                                   required 
                                   placeholder="Повторете новата парола">
                        </div>
                        
                        <button type="submit" name="change_password" class="btn btn-primary">
                            <i class="fas fa-key"></i> Промени парола
                        </button>
                    </form>
                </div>
                
                <!-- Секция: Изтриване на акаунт -->
                <div class="settings-section">
                    <h2><i class="fas fa-exclamation-triangle"></i> Изтриване на акаунт</h2>
                    
                    <div class="info-message">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            <strong>Внимание!</strong> Изтриването на акаунта е необратимо действие. 
                            Всички ваши данни, поръчки и любими книги ще бъдат загубени завинаги.
                        </div>
                    </div>
                    
                    <form method="post" class="settings-form" onsubmit="return confirmDelete()">
                        <div class="checkbox-group">
                            <input type="checkbox" id="confirm_delete" name="confirm_delete" required>
                            <label for="confirm_delete">Разбирам, че изтриването е необратимо и искам да продължа</label>
                        </div>
                        
                        <div class="form-group">
                            <label for="password_for_delete">Въведете парола за потвърждение *</label>
                            <input type="password" 
                                   id="password_for_delete" 
                                   name="password_for_delete" 
                                   required 
                                   placeholder="Въведете паролата си">
                        </div>
                        
                        <button type="submit" name="delete_account" class="btn btn-danger">
                            <i class="fas fa-trash-alt"></i> Изтрий акаунта ми
                        </button>
                    </form>
                </div>
                
            </div>
        </div>
    </div>
</div>

<script>
// Валидация на формата за парола
function validatePasswordForm() {
    const newPass = document.getElementById('new_password').value;
    const confirmPass = document.getElementById('confirm_password').value;
    
    if (newPass !== confirmPass) {
        alert('Новата парола и потвърждението не съвпадат!');
        return false;
    }
    
    if (newPass.length < 6) {
        alert('Новата парола трябва да е поне 6 символа!');
        return false;
    }
    
    return true;
}

// Валидация на формата за имейл
function validateEmailForm() {
    const email = document.getElementById('new_email').value;
    const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    
    if (!emailPattern.test(email)) {
        alert('Моля, въведете валиден имейл адрес!');
        return false;
    }
    
    return true;
}

// Потвърждение за изтриване
function confirmDelete() {
    const checkbox = document.getElementById('confirm_delete');
    const password = document.getElementById('password_for_delete').value;
    
    if (!checkbox.checked) {
        alert('Моля, потвърдете, че искате да изтриете акаунта си!');
        return false;
    }
    
    if (!password) {
        alert('Моля, въведете парола за потвърждение!');
        return false;
    }
    
    return confirm('Сигурни ли сте, че искате да изтриете акаунта си? Това действие е НЕОБРАТИМО!');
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

<?php include 'footer.php'; ?>