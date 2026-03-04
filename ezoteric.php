<?php
include 'config.php';

$page_title = 'Езотерика и духовни учения';
include 'header.php';

// Проверка дали има колона is_ezoteric
$check_sql = "SHOW COLUMNS FROM books LIKE 'is_ezoteric'";
$check_result = $conn->query($check_sql);
$has_ezoteric = $check_result && $check_result->num_rows > 0;

// Ако няма колона is_ezoteric, създайте я
if (!$has_ezoteric) {
    $conn->query("ALTER TABLE books ADD COLUMN is_ezoteric TINYINT(1) DEFAULT 0");
    $conn->query("CREATE INDEX idx_ezoteric ON books(is_ezoteric)");
}

// Брой книги на страница
$books_per_page = 50;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) $current_page = 1;
$offset = ($current_page - 1) * $books_per_page;

// Обработка на сортирането
$valid_sort_options = ['sales', 'title', 'author', 'price'];
$default_sort = 'id';

$current_sort = isset($_GET['sort']) && in_array($_GET['sort'], $valid_sort_options) ? $_GET['sort'] : $default_sort;
$sort_direction = isset($_GET['dir']) && $_GET['dir'] == 'desc' ? 'DESC' : 'ASC';

if ($current_sort == 'sales' || $current_sort == 'price' || $current_sort == 'id') {
    $sort_direction = isset($_GET['dir']) && $_GET['dir'] == 'asc' ? 'ASC' : 'DESC';
}

// Вземане на общия брой книги
$total_sql = "SELECT COUNT(*) as total FROM books WHERE is_ezoteric = 1";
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
/* Стилове за Езотерика */
.page-content-esoteric {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.page-content-esoteric h1 {
    color: #333;
    padding-bottom: 15px;
    margin-bottom: 30px;
    font-size: 32px;
    font-weight: 600;
    border-bottom: 3px solid #7d4caf;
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
    border-color: #7d4caf;
}

.sort-btn.active {
    background: #7d4caf;
    color: white;
    border-color: #7d4caf;
}

.sort-btn i {
    font-size: 12px;
}

/* Инфо бар */
.page-info-esoteric {
    text-align: center;
    margin-bottom: 25px;
    color: #666;
    font-size: 15px;
    background: #f8f9fa;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
}

/* Мрежа от книги - 5 колони */
.books-grid-esoteric {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
    margin-bottom: 40px;
    justify-items: center;
}

/* Картичка за книга */
.book-card-esoteric {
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
    height: 420px;
}

.book-card-esoteric:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    border-color: #7d4caf;
}

/* Бадж за езотерика */
.esoteric-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #7d4caf;
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: bold;
    z-index: 2;
}

/* Снимка */
.book-image-esoteric {
    text-align: center;
    margin: 15px 0 15px 0;
    flex-shrink: 0;
    height: 140px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.book-image-esoteric img {
    max-height: 140px;
    max-width: 100px;
    object-fit: contain;
    border-radius: 6px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

/* Заглавие */
.book-title-esoteric {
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
    margin-bottom: 8px;
    min-height: 40px;
}

.book-title-link-esoteric {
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
}

.book-title-link-esoteric:hover {
    color: #7d4caf;
    text-decoration: underline;
}

/* Автор */
.book-author-esoteric {
    color: #666;
    margin: 0 0 3px 0;
    font-size: 13px;
    font-style: italic;
    height: 18px;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.author-link-esoteric {
    color: #666;
    text-decoration: none;
    font-style: italic;
    transition: color 0.3s ease;
}

.author-link-esoteric:hover {
    color: #7d4caf;
}

/* Цена и продажби */
.price-sales-esoteric {
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.book-price-esoteric {
    color: #7d4caf;
    font-weight: bold;
    font-size: 17px;
}

.book-sales-esoteric {
    color: #666;
    font-size: 12px;
    background: #f5f5f5;
    padding: 4px 10px;
    border-radius: 12px;
    display: inline-block;
}

/* Стилове за действия с книгата - Езотерика */
.book-actions-esoteric {
    display: flex;
    gap: 10px;
    margin-top: auto;
    margin-bottom: 5px;
}

.book-actions-esoteric .add-to-cart-btn-esoteric {
    flex: 1;
    margin-top: 0;
    padding: 12px 0;
}

/* Бутон за добавяне в кошницата */
.add-to-cart-btn-esoteric {
    background: #7d4caf;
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

.add-to-cart-btn-esoteric:hover {
    background: #6b3d9a;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(125, 76, 175, 0.2);
}

.add-to-cart-btn-esoteric:disabled {
    background: #cccccc;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

/* Бутон за любими за езотерика */
.add-to-wishlist-btn-esoteric {
    background: transparent;
    border: 2px solid #7d4caf;
    color: #7d4caf;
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

.add-to-wishlist-btn-esoteric:hover {
    background: #7d4caf;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(125, 76, 175, 0.2);
}

.add-to-wishlist-btn-esoteric.added {
    background: #7d4caf;
    color: white;
    border-color: #7d4caf;
}

/* ПАГИНАЦИЯ */
.pagination-section-esoteric {
    margin: 40px 0;
    text-align: center;
}

.pagination-esoteric {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 4px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.pagination-esoteric a {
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

.pagination-esoteric a:hover {
    background: #7d4caf;
    color: white;
    border-color: #7d4caf;
}

.pagination-esoteric a.active-page {
    background: #7d4caf;
    color: white;
    border-color: #7d4caf;
    font-weight: bold;
}

.pagination-esoteric .arrow {
    padding: 8px 12px;
    font-weight: bold;
}

.pagination-esoteric .arrow.disabled {
    opacity: 0.5;
    cursor: not-allowed;
    background: #f5f5f5;
    color: #999;
    border-color: #ddd;
}

.pagination-esoteric .arrow.disabled:hover {
    background: #f5f5f5;
    color: #999;
    border-color: #ddd;
}

/* Пагинация отгоре */
.top-pagination-esoteric {
    margin-bottom: 30px;
}

/* Празен списък */
.empty-state-esoteric {
    text-align: center;
    padding: 50px 20px;
    background: #f8f9fa;
    border-radius: 10px;
    margin: 30px 0;
    grid-column: 1 / -1;
}

.empty-state-esoteric p {
    color: #666;
    font-size: 16px;
    margin-bottom: 20px;
}

.empty-state-esoteric a {
    color: #7d4caf;
    text-decoration: none;
    font-weight: bold;
    border: 2px solid #7d4caf;
    padding: 10px 20px;
    border-radius: 6px;
    display: inline-block;
    transition: all 0.3s;
}

.empty-state-esoteric a:hover {
    background: #7d4caf;
    color: white;
}

/* Адаптивен дизайн */
@media (max-width: 1400px) {
    .books-grid-esoteric {
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    
    .book-card-esoteric {
        max-width: 260px;
    }
}

@media (max-width: 1200px) {
    .books-grid-esoteric {
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    
    .book-card-esoteric {
        max-width: 280px;
    }
}

@media (max-width: 992px) {
    .books-grid-esoteric {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .book-card-esoteric {
        max-width: 300px;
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
    
    .page-content-esoteric {
        padding: 15px;
    }
    
    .books-grid-esoteric {
        grid-template-columns: 1fr;
        max-width: 350px;
        margin: 0 auto 30px;
    }
    
    .book-card-esoteric {
        max-width: 350px;
        height: 380px;
    }
    
    .book-image-esoteric {
        height: 130px;
        margin: 15px 0 15px 0;
    }
    
    .book-image-esoteric img {
        max-height: 130px;
    }
    
    .book-actions-esoteric {
        gap: 8px;
    }
    
    .add-to-wishlist-btn-esoteric {
        width: 40px;
        height: 40px;
        font-size: 16px;
    }
}
</style>

<div class="page-content-esoteric">
    <h1>Езотерика и духовни учения</h1>
    
    <?php if ($total_books > 0): ?>
    <!-- ПАНЕЛ ЗА СОРТИРАНЕ - ЛИЛАВО -->
    <div class="sort-panel">
        <div class="sort-options">
            <span class="sort-label">Сортирай по:</span>
            <div class="sort-buttons">
                <a href="?sort=sales&dir=<?= ($current_sort == 'sales' && $sort_direction == 'DESC') ? 'asc' : 'desc' ?>&page=1" 
                   class="sort-btn <?= $current_sort == 'sales' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'sales' ? 'background: #7d4caf; border-color: #7d4caf;' : '' ?> 
                          <?= $current_sort != 'sales' ? 'border-color: #7d4caf; color: #7d4caf;' : '' ?>">
                    Продажби <?php if ($current_sort == 'sales'): ?><i class="fas fa-sort-<?= $sort_direction == 'DESC' ? 'down' : 'up' ?>"></i><?php endif; ?>
                </a>
                
                <a href="?sort=title&dir=<?= ($current_sort == 'title' && $sort_direction == 'ASC') ? 'desc' : 'asc' ?>&page=1" 
                   class="sort-btn <?= $current_sort == 'title' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'title' ? 'background: #7d4caf; border-color: #7d4caf;' : '' ?> 
                          <?= $current_sort != 'title' ? 'border-color: #7d4caf; color: #7d4caf;' : '' ?>">
                    Заглавие (А-Я) <?php if ($current_sort == 'title'): ?><i class="fas fa-sort-<?= $sort_direction == 'ASC' ? 'up' : 'down' ?>"></i><?php endif; ?>
                </a>
                
                <a href="?sort=author&dir=<?= ($current_sort == 'author' && $sort_direction == 'ASC') ? 'desc' : 'asc' ?>&page=1" 
                   class="sort-btn <?= $current_sort == 'author' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'author' ? 'background: #7d4caf; border-color: #7d4caf;' : '' ?> 
                          <?= $current_sort != 'author' ? 'border-color: #7d4caf; color: #7d4caf;' : '' ?>">
                    Автор (А-Я) <?php if ($current_sort == 'author'): ?><i class="fas fa-sort-<?= $sort_direction == 'ASC' ? 'up' : 'down' ?>"></i><?php endif; ?>
                </a>
                
                <a href="?sort=price&dir=<?= ($current_sort == 'price' && $sort_direction == 'DESC') ? 'asc' : 'desc' ?>&page=1" 
                   class="sort-btn <?= $current_sort == 'price' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'price' ? 'background: #7d4caf; border-color: #7d4caf;' : '' ?> 
                          <?= $current_sort != 'price' ? 'border-color: #7d4caf; color: #7d4caf;' : '' ?>">
                    Цена <?php if ($current_sort == 'price'): ?><i class="fas fa-sort-<?= $sort_direction == 'DESC' ? 'down' : 'up' ?>"></i><?php endif; ?>
                </a>
            </div>
        </div>
    </div>
    
    <div class="page-info-esoteric">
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
    <div class="pagination-section-esoteric top-pagination-esoteric">
        <div class="pagination-esoteric">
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
    if ($total_books > 0) {
        // Изграждане на ORDER BY клауза според избраното сортиране
        if ($current_sort == 'id') {
            $order_by = "ORDER BY id DESC";
        } else {
            $order_by = "ORDER BY $current_sort $sort_direction, id DESC";
        }
        
        $sql = "SELECT * FROM books WHERE is_ezoteric = 1 $order_by LIMIT ? OFFSET ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $books_per_page, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
    }
    
    if ($total_books > 0 && isset($result) && $result->num_rows > 0):
    ?>
    
    <div class="books-grid-esoteric">
        <?php 
        $counter = $offset + 1;
        while ($book = $result->fetch_assoc()): 
        ?>
        <div class="book-card-esoteric">
            <!-- Снимка -->
            <div class="book-image-esoteric">
                <img src="<?= htmlspecialchars($book['image'] ?? '') ?>" 
                     alt="<?= htmlspecialchars($book['title'] ?? 'Книга') ?>"
                     onerror="this.src='https://via.placeholder.com/100x140/e0e0e0/333?text=Езотерика'">
            </div>
            
            <!-- Заглавие -->
            <div class="book-title-esoteric">
                <h3>
                    <a href="book.php?id=<?= $book['id'] ?>" 
                       class="book-title-link-esoteric">
                        <?= htmlspecialchars(mb_strlen($book['title'] ?? '') > 60 ? mb_substr($book['title'], 0, 57) . '...' : ($book['title'] ?? 'Без заглавие')) ?>
                    </a>
                </h3>
            </div>
            
            <!-- Автор -->
            <p class="book-author-esoteric">
                <a href="author_books.php?author=<?= urlencode($book['author'] ?? '') ?>" 
                   class="author-link-esoteric">
                    <?= htmlspecialchars(mb_strlen($book['author'] ?? '') > 30 ? mb_substr($book['author'], 0, 27) . '...' : ($book['author'] ?? 'Неизвестен автор')) ?>
                </a>
            </p>
            
            <!-- Цена и продажби -->
            <div class="price-sales-esoteric">
                <span class="book-price-esoteric"><?= number_format($book['price'] ?? 0, 2) ?> лв.</span>
                <span class="book-sales-esoteric"><?= $book['sales'] ?? 0 ?> продажби</span>
            </div>
            
            <!-- Бутон за добавяне в кошницата -->
            <div class="book-actions-esoteric">
                <button class="add-to-cart-btn-esoteric" 
                        onclick="addToCartEsoteric(<?= $book['id'] ?>, this)">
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
                <button class="add-to-wishlist-btn-esoteric <?= $is_in_wishlist ? 'added' : '' ?>" 
                        onclick="addToWishlistEsoteric(<?= $book['id'] ?>, this)">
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
    <div class="pagination-section-esoteric">
        <div class="pagination-esoteric">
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
    <div class="empty-state-esoteric">
        <p>Все още няма добавени книги в "Езотерика и духовни учения".</p>
        <p>Моля, върнете се по-късно или разгледайте нашите <a href="new_books.php">нови книги</a>.</p>
        <a href="index.php">← Върни се към началната страница</a>
    </div>
    <?php endif; ?>
</div>


<script>
// ФУНКЦИЯ ЗА ДОБАВЯНЕ В КОШНИЦАТА
function addToCartEsoteric(productId, button) {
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
            
            showSimpleMessage('✓ Книгата е добавена в кошницата!', 'success', 'esoteric');
        } else {
            showSimpleMessage('✗ ' + (data.message || 'Грешка при добавяне'), 'error', 'esoteric');
        }
    })
    .catch(error => {
        console.error('Грешка:', error);
        button.innerHTML = originalText;
        button.disabled = false;
        button.style.backgroundColor = originalColor;
        showSimpleMessage('✗ Възникна грешка', 'error', 'esoteric');
    });
}

// ФУНКЦИЯ ЗА ДОБАВЯНЕ В ЛЮБИМИ (Езотерика)
function addToWishlistEsoteric(bookId, button) {
    if (!button) return;
    
    // Проверка дали потребителят е влязъл
    <?php if (!isset($_SESSION['user_id'])): ?>
        showSimpleMessage('Моля, влезте в профила си за да добавите в любими!', 'info', 'esoteric');
        return;
    <?php endif; ?>
    
    const isAdded = button.classList.contains('added');
    const originalIcon = button.innerHTML;
    
    if (isAdded) {
        // Премахване от любими
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        removeFromWishlistEsoteric(bookId, button, originalIcon);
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
                showSimpleMessage('✓ Книгата е добавена в любими!', 'success', 'esoteric');
                
                const wishlistCount = document.getElementById('wishlist-count');
                if (wishlistCount) {
                    let current = parseInt(wishlistCount.textContent) || 0;
                    wishlistCount.textContent = current + 1;
                }
            } else {
                button.innerHTML = originalIcon;
                showSimpleMessage('✗ ' + (data.message || 'Грешка при добавяне'), 'error', 'esoteric');
            }
        })
        .catch(error => {
            console.error('Грешка:', error);
            button.disabled = false;
            button.innerHTML = originalIcon;
            showSimpleMessage('✗ Възникна грешка', 'error', 'esoteric');
        });
    }
}

// ФУНКЦИЯ ЗА ПРЕМАХВАНЕ ОТ ЛЮБИМИ (Езотерика)
function removeFromWishlistEsoteric(bookId, button, originalIcon) {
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
            showSimpleMessage('✓ Книгата е премахната от любими', 'success', 'esoteric');
            
            const wishlistCount = document.getElementById('wishlist-count');
            if (wishlistCount) {
                let current = parseInt(wishlistCount.textContent) || 0;
                if (current > 0) {
                    wishlistCount.textContent = current - 1;
                }
            }
        } else {
            button.innerHTML = originalIcon;
            showSimpleMessage('✗ ' + (data.message || 'Грешка при премахване'), 'error', 'esoteric');
        }
    })
    .catch(error => {
        console.error('Грешка:', error);
        button.disabled = false;
        button.innerHTML = originalIcon;
        showSimpleMessage('✗ Възникна грешка', 'error', 'esoteric');
    });
}

// ОБЕДИНЕНА ФУНКЦИЯ ЗА ПОКАЗВАНЕ НА СЪОБЩЕНИЯ
function showSimpleMessage(text, type, pageType = 'default') {
    let msg = document.querySelector('.simple-message');
    if (msg) msg.remove();
    
    // Определяне на цвета според типа на страницата
    let bgColor;
    
    if (type === 'success') {
        if (pageType === 'esoteric') {
            bgColor = '#7d4caf'; /* Лилав за езотерика */
        } else {
            bgColor = '#4CAF50'; /* Зелен по подразбиране */
        }
    } else if (type === 'error') {
        bgColor = '#f44336'; /* Червен за грешки */
    } else if (type === 'info') {
        bgColor = '#2196F3'; /* Светло син за информация */
    } else {
        bgColor = '#4CAF50'; /* По подразбиране */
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
        font-weight: 500;
        border-left: 4px solid ${type === 'success' ? '#ffffff' : 'rgba(255,255,255,0.5)'};
    `;
    
    document.body.appendChild(msg);
    
    setTimeout(() => {
        msg.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => msg.remove(), 300);
    }, 3000);
}

// Добавяне на CSS анимации
if (!document.querySelector('#simple-msg-animations')) {
    const style = document.createElement('style');
    style.id = 'simple-msg-animations';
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

// ФУНКЦИЯ ЗА ПРОВЕРКА ДАЛИ КНИГА Е В ЛЮБИМИ (за Езотерика)
function checkWishlistStatusEsoteric() {
    <?php if (isset($_SESSION['user_id'])): ?>
    const bookIds = [];
    document.querySelectorAll('.add-to-wishlist-btn-esoteric').forEach(btn => {
        const match = btn.getAttribute('onclick')?.match(/addToWishlistEsoteric\((\d+)/);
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
            if (data.success && data.wishlist_books) {
                data.wishlist_books.forEach(bookId => {
                    const btn = document.querySelector(`[onclick*="addToWishlistEsoteric(${bookId}"]`);
                    if (btn && !btn.classList.contains('added')) {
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

// Извикваме функцията при зареждане на страницата
document.addEventListener('DOMContentLoaded', function() {
    checkWishlistStatusEsoteric();
});
</script>

<?php 
if (isset($stmt)) {
    $stmt->close();
}
include 'footer.php'; 
?>