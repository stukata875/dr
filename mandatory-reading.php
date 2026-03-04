<?php
include 'config.php';

$page_title = 'Задължително ученическо четене';
include 'header.php';

// Проверка дали има колона is_mandatory
$check_sql = "SHOW COLUMNS FROM books LIKE 'is_mandatory'";
$check_result = $conn->query($check_sql);
$has_mandatory = $check_result && $check_result->num_rows > 0;

// Ако няма колона is_mandatory, създайте я
if (!$has_mandatory) {
    $conn->query("ALTER TABLE books ADD COLUMN is_mandatory TINYINT(1) DEFAULT 0");
    $conn->query("CREATE INDEX idx_mandatory ON books(is_mandatory)");
}

// Брой книги на страница
$books_per_page = 50;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) $current_page = 1;
$offset = ($current_page - 1) * $books_per_page;

// Обработка на сортирането
$valid_sort_options = ['sales', 'title', 'author', 'price'];
$default_sort = 'id'; // По подразбиране сортираме по ID (най-новите)

$current_sort = isset($_GET['sort']) && in_array($_GET['sort'], $valid_sort_options) ? $_GET['sort'] : $default_sort;
$sort_direction = isset($_GET['dir']) && $_GET['dir'] == 'desc' ? 'DESC' : 'ASC';

// За някои полета е по-логично низходящо сортиране по подразбиране
if ($current_sort == 'sales' || $current_sort == 'price' || $current_sort == 'id') {
    $sort_direction = isset($_GET['dir']) && $_GET['dir'] == 'asc' ? 'ASC' : 'DESC';
}

// Вземане на общия брой книги
$total_sql = "SELECT COUNT(*) as total FROM books WHERE is_mandatory = 1";
$total_stmt = $conn->prepare($total_sql);
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$total_books = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_books / $books_per_page);
$total_stmt->close();

if ($total_pages > 0 && $current_page > $total_pages) {
    $current_page = $total_pages;
} elseif ($total_pages == 0) {
    $current_page = 1;
}
?>

<style>
/* СТИЛОВЕ ЗА ЗАДЪЛЖИТЕЛНО УЧЕНИЧЕСКО ЧЕТЕНЕ */
.page-content-mandatory {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.page-content-mandatory h1 {
    color: #333;
    padding-bottom: 15px;
    margin-bottom: 20px;
    font-size: 32px;
    font-weight: 600;
    border-bottom: 3px solid #1a237e;
    text-align: center;
}

/* Панел за сортиране */
.sort-panel {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    background: #f8f9fa;
    padding: 15px 20px;
    border-radius: 10px;
    border: 1px solid #e0e0e0;
}

.sort-options {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 15px;
}

.sort-label {
    font-weight: 600;
    color: #555;
    margin-right: 5px;
}

.sort-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.sort-btn {
    padding: 8px 16px;
    background: white;
    border: 1px solid #ddd;
    border-radius: 30px;
    text-decoration: none;
    color: #555;
    font-size: 14px;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.sort-btn:hover {
    background: #f0f0f0;
    border-color: #1a237e;
}

.sort-btn.active {
    background: #1a237e;
    color: white;
    border-color: #1a237e;
}

.sort-btn i {
    font-size: 12px;
}

/* Инфо бар */
.page-info-mandatory {
    text-align: center;
    margin: 25px 0;
    color: #666;
    font-size: 15px;
    background: #f8f9fa;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
}

/* Мрежа от книги - 5 колони */
.books-grid-mandatory {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
    margin-bottom: 40px;
    justify-items: center;
}

/* Картичка за книга */
.book-card-mandatory {
    width: 100%;
    max-width: 240px;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    padding: 15px;
    background: white;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    position: relative;
    height: 420px;
}

.book-card-mandatory:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    border-color: #1a237e;
}

/* Снимка */
.book-image-mandatory {
    text-align: center;
    margin-bottom: 15px;
    flex-shrink: 0;
    height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.book-image-mandatory img {
    max-height: 150px;
    max-width: 120px;
    object-fit: contain;
    border-radius: 6px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

/* Заглавие */
.book-title-mandatory {
    margin-bottom: 10px;
    min-height: 45px;
    display: flex;
    align-items: flex-start;
}

.book-title-link-mandatory {
    color: #333;
    text-decoration: none;
    font-size: 15px;
    font-weight: 600;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: color 0.3s ease;
    width: 100%;
}

.book-title-link-mandatory:hover {
    color: #1a237e;
    text-decoration: underline;
}

/* Автор */
.book-author-mandatory {
    color: #666;
    margin: 8px 0 12px 0;
    font-size: 13px;
    font-style: italic;
    min-height: 36px;
    display: flex;
    align-items: flex-start;
}

.author-link-mandatory {
    color: #666;
    text-decoration: none;
    font-style: italic;
    transition: color 0.3s ease;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    width: 100%;
    line-height: 1.4;
}

.author-link-mandatory:hover {
    color: #1a237e;
    text-decoration: underline;
}

/* Цена и продажби */
.price-sales-mandatory {
    margin-bottom: 15px;
    min-height: 45px;
}

.book-price-mandatory {
    color: #1a237e;
    font-weight: bold;
    font-size: 17px;
    margin-bottom: 4px;
}

.book-sales-mandatory {
    color: #666;
    font-size: 12px;
    background: #f5f5f5;
    padding: 4px 10px;
    border-radius: 12px;
    display: inline-block;
}

/* Стилове за действия с книгата */
.book-actions-mandatory {
    display: flex;
    gap: 10px;
    margin-top: auto;
    margin-bottom: 5px;
}

.book-actions-mandatory .add-to-cart-btn-mandatory {
    flex: 1;
    margin-top: 0;
    padding: 12px 0;
}

/* Бутон за добавяне в кошницата - СИН */
.add-to-cart-btn-mandatory {
    background: #1a237e;
    color: white;
    border: none;
    padding: 12px 0;
    border-radius: 6px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
    text-align: center;
    min-height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.add-to-cart-btn-mandatory:hover {
    background: #283593;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(26, 35, 126, 0.2);
}

.add-to-cart-btn-mandatory:disabled {
    background: #cccccc;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

/* Бутон за любими - СИН */
.add-to-wishlist-btn-mandatory {
    background: transparent;
    border: 2px solid #1a237e;
    color: #1a237e;
    width: 44px;
    height: 44px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.add-to-wishlist-btn-mandatory:hover {
    background: #1a237e;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(26, 35, 126, 0.2);
}

.add-to-wishlist-btn-mandatory.added {
    background: #1a237e;
    color: white;
    border-color: #1a237e;
}

.add-to-wishlist-btn-mandatory.added i {
    content: "\f004" !important;
}

/* ПАГИНАЦИЯ */
.pagination-section-mandatory {
    margin: 40px 0;
    text-align: center;
}

.pagination-mandatory {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 4px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.pagination-mandatory a {
    padding: 8px 12px;
    background: #f5f5f5;
    border-radius: 5px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s;
    border: 1px solid #ddd;
    min-width: 36px;
    text-align: center;
    font-weight: 500;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.pagination-mandatory a:hover {
    background: #1a237e;
    color: white;
    border-color: #1a237e;
}

.pagination-mandatory a.active-page {
    background: #1a237e;
    color: white;
    border-color: #1a237e;
    font-weight: bold;
}

.top-pagination-mandatory {
    margin-bottom: 30px;
}

/* Празен списък */
.empty-state-mandatory {
    text-align: center;
    padding: 50px 20px;
    background: #f8f9fa;
    border-radius: 10px;
    margin: 30px 0;
    grid-column: 1 / -1;
}

.empty-state-mandatory p {
    color: #666;
    font-size: 16px;
    margin-bottom: 20px;
}

.empty-state-mandatory a {
    color: #1a237e;
    text-decoration: none;
    font-weight: bold;
    border: 2px solid #1a237e;
    padding: 10px 20px;
    border-radius: 6px;
    display: inline-block;
    transition: all 0.3s;
}

.empty-state-mandatory a:hover {
    background: #1a237e;
    color: white;
}

/* Адаптивен дизайн */
@media (max-width: 1400px) {
    .books-grid-mandatory {
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    
    .book-card-mandatory {
        max-width: 260px;
        height: 430px;
    }
}

@media (max-width: 1200px) {
    .books-grid-mandatory {
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    
    .book-card-mandatory {
        max-width: 280px;
        height: 440px;
    }
    
    .book-title-mandatory {
        min-height: 56px;
    }
    
    .book-author-mandatory {
        min-height: 40px;
    }
}

@media (max-width: 992px) {
    .books-grid-mandatory {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .book-card-mandatory {
        max-width: 300px;
        height: 450px;
    }
    
    .book-title-mandatory {
        min-height: 60px;
    }
    
    .book-author-mandatory {
        min-height: 44px;
    }
}

@media (max-width: 768px) {
    .sort-panel {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
    
    .sort-options {
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
    }
    
    .sort-buttons {
        width: 100%;
    }
    
    .sort-btn {
        flex: 1;
        text-align: center;
        justify-content: center;
    }
    
    .page-content-mandatory {
        padding: 15px;
    }
    
    .books-grid-mandatory {
        grid-template-columns: 1fr;
        max-width: 350px;
        margin: 0 auto 30px;
    }
    
    .book-card-mandatory {
        max-width: 350px;
        height: 420px;
    }
    
    .book-image-mandatory {
        height: 140px;
    }
    
    .book-image-mandatory img {
        max-height: 140px;
    }
    
    .book-actions-mandatory {
        gap: 8px;
    }
    
    .add-to-wishlist-btn-mandatory {
        width: 40px;
        height: 40px;
        font-size: 16px;
    }
}
</style>

<div class="page-content-mandatory">
    <h1>Задължително ученическо четене</h1>
    
    <?php if ($total_books > 0): ?>
    <!-- ПАНЕЛ ЗА СОРТИРАНЕ - СИН -->
    <div class="sort-panel">
        <div class="sort-options">
            <span class="sort-label">Сортирай по:</span>
            <div class="sort-buttons">
                
                <a href="?sort=sales&dir=<?= ($current_sort == 'sales' && $sort_direction == 'DESC') ? 'asc' : 'desc' ?>&page=1" 
                   class="sort-btn <?= $current_sort == 'sales' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'sales' ? 'background: #1a237e; border-color: #1a237e;' : '' ?> 
                          <?= $current_sort != 'sales' ? 'border-color: #1a237e; color: #1a237e;' : '' ?>">
                    Продажби <?php if ($current_sort == 'sales'): ?><i class="fas fa-sort-<?= $sort_direction == 'DESC' ? 'down' : 'up' ?>"></i><?php endif; ?>
                </a>
                
                <a href="?sort=title&dir=<?= ($current_sort == 'title' && $sort_direction == 'ASC') ? 'desc' : 'asc' ?>&page=1" 
                   class="sort-btn <?= $current_sort == 'title' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'title' ? 'background: #1a237e; border-color: #1a237e;' : '' ?> 
                          <?= $current_sort != 'title' ? 'border-color: #1a237e; color: #1a237e;' : '' ?>">
                    Заглавие (А-Я) <?php if ($current_sort == 'title'): ?><i class="fas fa-sort-<?= $sort_direction == 'ASC' ? 'up' : 'down' ?>"></i><?php endif; ?>
                </a>
                
                <a href="?sort=author&dir=<?= ($current_sort == 'author' && $sort_direction == 'ASC') ? 'desc' : 'asc' ?>&page=1" 
                   class="sort-btn <?= $current_sort == 'author' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'author' ? 'background: #1a237e; border-color: #1a237e;' : '' ?> 
                          <?= $current_sort != 'author' ? 'border-color: #1a237e; color: #1a237e;' : '' ?>">
                    Автор (А-Я) <?php if ($current_sort == 'author'): ?><i class="fas fa-sort-<?= $sort_direction == 'ASC' ? 'up' : 'down' ?>"></i><?php endif; ?>
                </a>
                
                <a href="?sort=price&dir=<?= ($current_sort == 'price' && $sort_direction == 'DESC') ? 'asc' : 'desc' ?>&page=1" 
                   class="sort-btn <?= $current_sort == 'price' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'price' ? 'background: #1a237e; border-color: #1a237e;' : '' ?> 
                          <?= $current_sort != 'price' ? 'border-color: #1a237e; color: #1a237e;' : '' ?>">
                    Цена <?php if ($current_sort == 'price'): ?><i class="fas fa-sort-<?= $sort_direction == 'DESC' ? 'down' : 'up' ?>"></i><?php endif; ?>
                </a>
            </div>
        </div>
    </div>
    
    <div class="page-info-mandatory">
        Страница <?= $current_page ?> от <?= $total_pages ?> | 
        Показване на <?= min($books_per_page, $total_books - $offset) ?> книги
        <?php if ($offset + 1 <= $total_books): ?>
        (<?= ($offset + 1) ?>-<?= min($offset + $books_per_page, $total_books) ?>)
        <?php endif; ?>
        от <?= $total_books ?> общо
    </div>
    <?php endif; ?>

    <?php
    // Показване на пагинация ОТГОРЕ
    if ($total_pages > 1): ?>
    <div class="pagination-section-mandatory top-pagination-mandatory">
        <div class="pagination-mandatory">
            <?php if ($current_page > 1): ?>
                <a href="?sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $current_page - 1 ?>" class="arrow">‹</a>
            <?php endif; ?>
            
            <?php 
            $start_page = max(1, $current_page - 2);
            $end_page = min($total_pages, $current_page + 2);
            
            for ($i = $start_page; $i <= $end_page; $i++): ?>
                <a href="?sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $i ?>" 
                   class="<?= $i == $current_page ? 'active-page' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($current_page < $total_pages): ?>
                <a href="?sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $current_page + 1 ?>" class="arrow">›</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <?php
    // Вземане на книгите с динамично сортиране
    if ($total_books > 0) {
        // Изграждане на ORDER BY клауза според избраното сортиране
        if ($current_sort == 'id') {
            $order_by = "ORDER BY id DESC";
        } else {
            $order_by = "ORDER BY $current_sort $sort_direction, id DESC";
        }
        
        $sql = "SELECT id, title, author, price, image, sales, description, is_new, is_promo, is_mandatory 
                FROM books 
                WHERE is_mandatory = 1 
                $order_by 
                LIMIT ? OFFSET ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $books_per_page, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
    }
    
    if ($total_books > 0 && isset($result) && $result->num_rows > 0):
    ?>
    
    <div class="books-grid-mandatory">
        <?php 
        $counter = $offset + 1;
        while ($book = $result->fetch_assoc()): 
        ?>
        <div class="book-card-mandatory">
            <!-- Снимка -->
            <div class="book-image-mandatory">
                <img src="<?= htmlspecialchars($book['image']) ?>" 
                     alt="<?= htmlspecialchars($book['title']) ?>"
                     onerror="this.src='https://via.placeholder.com/100x140/e0e0e0/333?text=Книга'">
            </div>
            
            <!-- Заглавие -->
            <div class="book-title-mandatory">
                <h3>
                    <a href="book.php?id=<?= $book['id'] ?>" 
                       class="book-title-link-mandatory">
                        <?= htmlspecialchars(mb_strlen($book['title']) > 60 ? mb_substr($book['title'], 0, 57) . '...' : $book['title']) ?>
                    </a>
                </h3>
            </div>
            
            <!-- Автор -->
            <p class="book-author-mandatory">
                <a href="author_books.php?author=<?= urlencode($book['author']) ?>" 
                   class="author-link-mandatory">
                    <?= htmlspecialchars(mb_strlen($book['author']) > 30 ? mb_substr($book['author'], 0, 27) . '...' : $book['author']) ?>
                </a>
            </p>
            
            <!-- Цена и продажби -->
            <div class="price-sales-mandatory">
                <span class="book-price-mandatory"><?= number_format($book['price'], 2) ?> лв.</span>
                <span class="book-sales-mandatory"><?= $book['sales'] ?> продажби</span>
            </div>
            
            <!-- Бутони за действия с книгата -->
            <div class="book-actions-mandatory">
                <button class="add-to-cart-btn-mandatory" 
                        onclick="addToCartNew(<?= $book['id'] ?>, this)">
                    Добави в кошницата
                </button>
                <?php if (isset($_SESSION['user_id'])): ?>
                <?php 
                // Проверка дали книгата е вече в любими
                $check_wishlist_sql = "SELECT id FROM wishlist WHERE user_id = ? AND book_id = ?";
                $check_wishlist_stmt = $conn->prepare($check_wishlist_sql);
                $check_wishlist_stmt->bind_param("ii", $_SESSION['user_id'], $book['id']);
                $check_wishlist_stmt->execute();
                $wishlist_result = $check_wishlist_stmt->get_result();
                $is_in_wishlist = $wishlist_result->num_rows > 0;
                $check_wishlist_stmt->close();
                ?>
                <button class="add-to-wishlist-btn-mandatory <?= $is_in_wishlist ? 'added' : '' ?>" 
                        onclick="addToWishlistMandatory(<?= $book['id'] ?>, this)">
                    <i class="<?= $is_in_wishlist ? 'fas fa-heart' : 'far fa-heart' ?>"></i>
                </button>
                <?php endif; ?>
            </div>
        </div>
        <?php 
        $counter++;
        endwhile; 
        ?>
    </div>
    
    <?php
    // ПАГИНАЦИЯ ОТДОЛУ
    if ($total_pages > 1):
    ?>
    <div class="pagination-section-mandatory">
        <div class="pagination-mandatory">
            <?php if ($current_page > 1): ?>
                <a href="?sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $current_page - 1 ?>" class="arrow">‹</a>
            <?php endif; ?>
            
            <?php 
            $start_page = max(1, $current_page - 2);
            $end_page = min($total_pages, $current_page + 2);
            
            for ($i = $start_page; $i <= $end_page; $i++): ?>
                <a href="?sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $i ?>" 
                   class="<?= $i == $current_page ? 'active-page' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($current_page < $total_pages): ?>
                <a href="?sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $current_page + 1 ?>" class="arrow">›</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <?php else: ?>
    <div class="empty-state-mandatory">
        <p>Все още няма добавени книги в "Задължително ученическо четене".</p>
        <p>Моля, върнете се по-късно или разгледайте нашите <a href="new_books.php">нови книги</a>.</p>
        <a href="index.php">← Върни се към началната страница</a>
    </div>
    <?php endif; ?>
</div>
<script>
// ФУНКЦИЯ ЗА ДОБАВЯНЕ В КОШНИЦАТА - СИН цвят за задължително четене
function addToCartNew(productId, button) {
    if (!button) return;
    
    const originalText = button.innerHTML;
    const originalColor = button.style.backgroundColor;
    
    button.innerHTML = 'Добавя се...';
    button.disabled = true;
    button.style.backgroundColor = '#999';
    
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'id=' + productId
    })
    .then(response => response.json().catch(() => ({})))
    .then(data => {
        button.innerHTML = originalText;
        button.disabled = false;
        button.style.backgroundColor = originalColor;
        
        if (data.success) {
            const cartCount = document.getElementById('cart-count');
            if (cartCount) {
                let current = parseInt(cartCount.textContent) || 0;
                cartCount.textContent = current + 1;
                
                cartCount.style.transform = 'scale(1.3)';
                setTimeout(() => {
                    cartCount.style.transform = 'scale(1)';
                }, 300);
            }
            
            showSimpleMessage('✓ Книгата е добавена в кошницата!', 'success', 'mandatory');
        } else {
            showSimpleMessage('✗ ' + (data.message || 'Грешка при добавяне'), 'error');
        }
    })
    .catch(error => {
        console.error('Грешка:', error);
        button.innerHTML = originalText;
        button.disabled = false;
        button.style.backgroundColor = originalColor;
        showSimpleMessage('✗ Възникна грешка', 'error');
    });
}

// Функция за прости съобщения със специфичен цвят за "mandatory"
function showSimpleMessage(text, type, pageType = 'default') {
    let msg = document.querySelector('.simple-message');
    if (msg) msg.remove();
    
    // Определяне на цвета според типа на страницата
    let bgColor;
    if (type === 'success') {
        if (pageType === 'mandatory') {
            bgColor = '#1a237e'; // Син за задължително четене
        } else if (pageType === 'new') {
            bgColor = '#2196F3'; // По-светъл син за нови книги (ако искаш)
        } else {
            bgColor = '#4CAF50'; // Зелен по подразбиране
        }
    } else {
        bgColor = '#f44336'; // Червен за грешки
    }
    
    msg = document.createElement('div');
    msg.className = 'simple-message';
    msg.textContent = text;
    msg.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${bgColor};
        color: white;
        border-radius: 6px;
        z-index: 10000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        animation: slideIn 0.3s ease;
        font-family: Arial, sans-serif;
        max-width: 300px;
    `;
    
    document.body.appendChild(msg);
    
    setTimeout(() => {
        msg.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => msg.remove(), 300);
    }, 3000);
}

// Добавяне на CSS анимации
if (!document.querySelector('#msg-animations')) {
    const style = document.createElement('style');
    style.id = 'msg-animations';
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(style);
}

// Алтернативна опция: Отделна функция специално за задължително четене
function showMandatoryMessage(text, type) {
    let msg = document.querySelector('.mandatory-message');
    if (msg) msg.remove();
    
    msg = document.createElement('div');
    msg.className = 'mandatory-message';
    msg.textContent = text;
    msg.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${type === 'success' ? '#1a237e' : '#f44336'};
        color: white;
        border-radius: 6px;
        z-index: 10000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        animation: slideInMandatory 0.3s ease;
        font-family: Arial, sans-serif;
        max-width: 300px;
    `;
    
    document.body.appendChild(msg);
    
    setTimeout(() => {
        msg.style.animation = 'slideOutMandatory 0.3s ease';
        setTimeout(() => msg.remove(), 300);
    }, 3000);
}

// Добавяне на CSS анимации за mandatory
if (!document.querySelector('#mandatory-animations')) {
    const style = document.createElement('style');
    style.id = 'mandatory-animations';
    style.textContent = `
        @keyframes slideInMandatory {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutMandatory {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(style);
}

// ФУНКЦИЯ ЗА ДОБАВЯНЕ В ЛЮБИМИ (Задължително ученическо четене)
function addToWishlistMandatory(bookId, button) {
    if (!button) return;
    
    // Проверка дали потребителят е влязъл
    <?php if (!isset($_SESSION['user_id'])): ?>
        showSimpleMessage('Моля, влезте в профила си за да добавите в любими!', 'info', 'mandatory');
        return;
    <?php endif; ?>
    
    const isAdded = button.classList.contains('added');
    const originalIcon = button.innerHTML;
    
    if (isAdded) {
        // Премахване от любими
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        removeFromWishlistMandatory(bookId, button, originalIcon);
    } else {
        // Добавяне в любими
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;
        
        fetch('add_to_wishlist.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'book_id=' + bookId + '&action=add'
        })
        .then(response => response.json().catch(() => ({})))
        .then(data => {
            button.disabled = false;
            
            if (data.success) {
                button.classList.add('added');
                button.innerHTML = '<i class="fas fa-heart"></i>';
                showSimpleMessage('✓ Книгата е добавена в любими!', 'success', 'mandatory');
                
                // Обновяване на брояча за любими (ако има такъв)
                const wishlistCount = document.getElementById('wishlist-count');
                if (wishlistCount) {
                    let current = parseInt(wishlistCount.textContent) || 0;
                    wishlistCount.textContent = current + 1;
                }
            } else {
                button.innerHTML = originalIcon;
                showSimpleMessage('✗ ' + (data.message || 'Грешка при добавяне'), 'error', 'mandatory');
            }
        })
        .catch(error => {
            console.error('Грешка:', error);
            button.disabled = false;
            button.innerHTML = originalIcon;
            showSimpleMessage('✗ Възникна грешка', 'error', 'mandatory');
        });
    }
}

// ФУНКЦИЯ ЗА ПРЕМАХВАНЕ ОТ ЛЮБИМИ (Задължително ученическо четене)
function removeFromWishlistMandatory(bookId, button, originalIcon) {
    fetch('add_to_wishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'book_id=' + bookId + '&action=remove'
    })
    .then(response => response.json().catch(() => ({})))
    .then(data => {
        button.disabled = false;
        
        if (data.success) {
            button.classList.remove('added');
            button.innerHTML = '<i class="far fa-heart"></i>';
            showSimpleMessage('✓ Книгата е премахната от любими', 'success', 'mandatory');
            
            // Обновяване на брояча за любими
            const wishlistCount = document.getElementById('wishlist-count');
            if (wishlistCount) {
                let current = parseInt(wishlistCount.textContent) || 0;
                if (current > 0) {
                    wishlistCount.textContent = current - 1;
                }
            }
        } else {
            button.innerHTML = originalIcon;
            showSimpleMessage('✗ ' + (data.message || 'Грешка при премахване'), 'error', 'mandatory');
        }
    })
    .catch(error => {
        console.error('Грешка:', error);
        button.disabled = false;
        button.innerHTML = originalIcon;
        showSimpleMessage('✗ Възникна грешка', 'error', 'mandatory');
    });
}

// ФУНКЦИЯ ЗА ПРОВЕРКА ДАЛИ КНИГА Е В ЛЮБИМИ (за Задължително ученическо четене)
function checkWishlistStatusMandatory() {
    <?php if (isset($_SESSION['user_id'])): ?>
    const bookIds = [];
    document.querySelectorAll('.add-to-wishlist-btn-mandatory').forEach(btn => {
        const match = btn.getAttribute('onclick')?.match(/addToWishlistMandatory\((\d+)/);
        if (match) {
            bookIds.push(match[1]);
        }
    });
    
    if (bookIds.length > 0) {
        fetch('check_wishlist.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ book_ids: bookIds })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Маркираме вече добавените книги
                data.wishlist_books.forEach(bookId => {
                    const btn = document.querySelector(`[onclick*="addToWishlistMandatory(${bookId}"]`);
                    if (btn) {
                        btn.classList.add('added');
                        btn.innerHTML = '<i class="fas fa-heart"></i>';
                    }
                });
            }
        })
        .catch(error => console.error('Грешка при проверка:', error));
    }
    <?php endif; ?>
}

// Промени функцията showSimpleMessage да поддържа цвета за "mandatory"
function showSimpleMessage(text, type, pageType = 'default') {
    let msg = document.querySelector('.simple-message');
    if (msg) msg.remove();
    
    // Определяне на цвета според типа на страницата
    let bgColor;
    if (type === 'success') {
        if (pageType === 'mandatory') {
            bgColor = '#1a237e'; // Син за задължително четене
        } else {
            bgColor = '#4CAF50'; // Зелен по подразбиране
        }
    } else if (type === 'error') {
        bgColor = '#f44336'; // Червен за грешки
    } else if (type === 'info') {
        bgColor = '#2196F3'; // Светло син за информация
    } else {
        bgColor = '#4CAF50'; // По подразбиране
    }
    
    msg = document.createElement('div');
    msg.className = 'simple-message';
    msg.textContent = text;
    msg.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${bgColor};
        color: white;
        border-radius: 6px;
        z-index: 10000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        animation: slideIn 0.3s ease;
        font-family: Arial, sans-serif;
        max-width: 300px;
    `;
    
    document.body.appendChild(msg);
    
    setTimeout(() => {
        msg.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => msg.remove(), 300);
    }, 3000);
}

// Извикваме функцията при зареждане на страницата
document.addEventListener('DOMContentLoaded', function() {
    checkWishlistStatusMandatory();
});

</script>
<?php 
if (isset($stmt)) {
    $stmt->close();
}
include 'footer.php'; 
?>