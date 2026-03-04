<?php
include 'config.php';

$page_title = 'Всички книги';
include 'header.php';

// Брой книги на страница
$books_per_page = 50;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) $current_page = 1;
$offset = ($current_page - 1) * $books_per_page;

// Обработка на сортирането
$valid_sort_options = ['sales', 'title', 'author', 'price', 'id'];
$default_sort = 'id';

$current_sort = isset($_GET['sort']) && in_array($_GET['sort'], $valid_sort_options) ? $_GET['sort'] : $default_sort;
$sort_direction = isset($_GET['dir']) && $_GET['dir'] == 'desc' ? 'DESC' : 'ASC';

if ($current_sort == 'sales' || $current_sort == 'price' || $current_sort == 'id') {
    $sort_direction = isset($_GET['dir']) && $_GET['dir'] == 'asc' ? 'ASC' : 'DESC';
}

// Филтър по категория
$selected_category = isset($_GET['category']) ? $_GET['category'] : 'all';
$category_where = "";
$show_upcoming_only = false;

if ($selected_category != 'all') {
    if ($selected_category == 'upcoming') {
        // Специален случай за предстоящи книги
        $show_upcoming_only = true;
    } else {
        // Проверка дали колоната съществува (за да избегнем SQL грешки)
        $check_column_sql = "SHOW COLUMNS FROM books LIKE 'is_$selected_category'";
        $check_column_result = $conn->query($check_column_sql);
        if ($check_column_result && $check_column_result->num_rows > 0) {
            $category_where = "AND books.is_$selected_category = 1";
        } else {
            $selected_category = 'all'; // Ако колоната не съществува, показваме всички
        }
    }
}

// Вземане на общия брой книги според избраната категория
if ($show_upcoming_only) {
    // Само предстоящи книги
    $total_books = 0;
    $upcoming_sql = "SELECT COUNT(*) as total FROM upcoming_books";
    $upcoming_stmt = $conn->prepare($upcoming_sql);
    $upcoming_stmt->execute();
    $upcoming_result = $upcoming_stmt->get_result();
    $total_upcoming = $upcoming_result->fetch_assoc()['total'];
    $upcoming_stmt->close();
    
    $total_all_books = $total_upcoming;
} else {
    // Вземане на общия брой книги (от books таблица)
    $total_sql = "SELECT COUNT(*) as total FROM books WHERE 1=1 $category_where";
    $total_stmt = $conn->prepare($total_sql);
    $total_stmt->execute();
    $total_result = $total_stmt->get_result();
    $total_books = $total_result->fetch_assoc()['total'];
    $total_stmt->close();
    
    // Вземане на общия брой предстоящи книги (само ако не филтрираме по друга категория)
    if ($selected_category == 'all') {
        $upcoming_sql = "SELECT COUNT(*) as total FROM upcoming_books";
        $upcoming_stmt = $conn->prepare($upcoming_sql);
        $upcoming_stmt->execute();
        $upcoming_result = $upcoming_stmt->get_result();
        $total_upcoming = $upcoming_result->fetch_assoc()['total'];
        $upcoming_stmt->close();
        
        $total_all_books = $total_books + $total_upcoming;
    } else {
        $total_upcoming = 0;
        $total_all_books = $total_books;
    }
}

$total_pages = ceil($total_all_books / $books_per_page);

// Вземане на всички категории за филтъра
$categories = [
    'fiction' => 'Художествена литература',
    'foreign' => 'Чуждоезикова литература',
    'psychology_philosophy' => 'Психология и философия',
    'history_politics' => 'История и политика',
    'science' => 'Наука',
    'economics' => 'Икономика',
    'legal' => 'Юридическа литература',
    'encyclopedia' => 'Енциклопедии',
    'dictionaries' => 'Речници',
    'reference' => 'Справочници',
    'tourism' => 'Туризъм',
    'art' => 'Изкуство',
    'children' => 'Детски книги',
    'teen' => 'Тийн литература',
    'mandatory' => 'Задължително ученическо четене',
    'ezoteric' => 'Езотерика и духовни учения',
    'new' => 'Нови книги',
    'top' => 'Топ книги',
    'promo' => 'Промоционални',
    'upcoming' => 'Предстоящи книги'
];
?>

<style>
/* СТИЛОВЕ ЗА ВСИЧКИ КНИГИ - ТЮРКОАЗЕН ЦВЯТ */
.page-content-allbooks {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
    min-height: 60vh;
}

.page-content-allbooks h1 {
    color: #333;
    padding-bottom: 15px;
    margin-bottom: 20px;
    font-size: 32px;
    font-weight: 600;
    border-bottom: 3px solid #00BCD4;
    text-align: center;
}

/* Панел за филтриране и сортиране */
.filter-panel-allbooks {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 30px;
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    border: 1px solid #e0e0e0;
}

.filter-section {
    flex: 1;
    min-width: 250px;
}

.filter-section h3 {
    color: #333;
    margin-bottom: 12px;
    font-size: 16px;
    font-weight: 600;
}

.category-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.category-btn {
    padding: 8px 15px;
    background: white;
    border: 1px solid #ddd;
    border-radius: 25px;
    text-decoration: none;
    color: #555;
    font-size: 13px;
    transition: all 0.2s ease;
}

.category-btn:hover {
    background: #f0f0f0;
    border-color: #00BCD4;
}

.category-btn.active {
    background: #00BCD4;
    color: white;
    border-color: #00BCD4;
}

.sort-section {
    min-width: 300px;
}

.sort-options-allbooks {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 15px;
}

.sort-label-allbooks {
    font-weight: 600;
    color: #555;
    margin-right: 5px;
}

.sort-buttons-allbooks {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.sort-btn-allbooks {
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

.sort-btn-allbooks:hover {
    background: #f0f0f0;
    border-color: #00BCD4;
}

.sort-btn-allbooks.active {
    background: #00BCD4;
    color: white;
    border-color: #00BCD4;
}

.sort-btn-allbooks i {
    font-size: 12px;
}

/* Инфо бар */
.page-info-allbooks {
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
.books-grid-allbooks {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
    margin-bottom: 40px;
    justify-items: center;
}

/* Картичка за книга */
.book-card-allbooks {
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
    height: 430px;
}

.book-card-allbooks:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    border-color: #00BCD4;
}

/* Бадж за предстояща книга */
.upcoming-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #FF5722;
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: bold;
    z-index: 2;
}

/* Бадж за категория */
.category-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #00BCD4;
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: bold;
    z-index: 2;
    max-width: 100px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Снимка */
.book-image-allbooks {
    text-align: center;
    margin-bottom: 15px;
    flex-shrink: 0;
    height: 160px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.book-image-allbooks img {
    max-height: 160px;
    max-width: 120px;
    object-fit: contain;
    border-radius: 6px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

/* Заглавие */
.book-title-allbooks {
    margin-bottom: 10px;
    min-height: 45px;
    display: flex;
    align-items: flex-start;
}

.book-title-link-allbooks {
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

.book-title-link-allbooks:hover {
    color: #00BCD4;
    text-decoration: underline;
}

/* Автор */
.book-author-allbooks {
    color: #666;
    margin: 8px 0 12px 0;
    font-size: 13px;
    font-style: italic;
    min-height: 36px;
    display: flex;
    align-items: flex-start;
}

.author-link-allbooks {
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

.author-link-allbooks:hover {
    color: #00BCD4;
    text-decoration: underline;
}

/* Цена и продажби */
.price-sales-allbooks {
    margin-bottom: 15px;
    min-height: 45px;
}

.book-price-allbooks {
    color: #00BCD4;
    font-weight: bold;
    font-size: 17px;
    margin-bottom: 4px;
}

.book-sales-allbooks {
    color: #666;
    font-size: 12px;
    background: #f5f5f5;
    padding: 4px 10px;
    border-radius: 12px;
    display: inline-block;
}

/* Статус за предстояща книга */
.book-status-allbooks {
    color: #FF5722;
    font-size: 12px;
    font-weight: bold;
    background: #FFF3E0;
    padding: 4px 10px;
    border-radius: 12px;
    display: inline-block;
}

/* Стилове за действия с книгата */
.book-actions-allbooks {
    display: flex;
    gap: 10px;
    margin-top: auto;
    margin-bottom: 5px;
}

.book-actions-allbooks .add-to-cart-btn-allbooks {
    flex: 1;
    margin-top: 0;
    padding: 12px 0;
}

/* Бутон за добавяне в кошницата - ТЮРКОАЗЕН */
.add-to-cart-btn-allbooks {
    background: #00BCD4;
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

.add-to-cart-btn-allbooks:hover {
    background: #00A5B8;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0, 188, 212, 0.2);
}

.add-to-cart-btn-allbooks:disabled {
    background: #cccccc;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

/* Бутон за любими - ТЮРКОАЗЕН */
.add-to-wishlist-btn-allbooks {
    background: transparent;
    border: 2px solid #00BCD4;
    color: #00BCD4;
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

.add-to-wishlist-btn-allbooks:hover {
    background: #00BCD4;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 188, 212, 0.2);
}

.add-to-wishlist-btn-allbooks.added {
    background: #00BCD4;
    color: white;
    border-color: #00BCD4;
}

.add-to-wishlist-btn-allbooks.added i {
    content: "\f004" !important;
}

/* Бутон за предупреждение за предстояща книга */
.notify-btn-allbooks {
    background: #FF5722;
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

.notify-btn-allbooks:hover {
    background: #F4511E;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(255, 87, 34, 0.2);
}

/* ПАГИНАЦИЯ */
.pagination-section-allbooks {
    margin: 40px 0;
    text-align: center;
}

.pagination-allbooks {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 4px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.pagination-allbooks a {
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

.pagination-allbooks a:hover {
    background: #00BCD4;
    color: white;
    border-color: #00BCD4;
}

.pagination-allbooks a.active-page {
    background: #00BCD4;
    color: white;
    border-color: #00BCD4;
    font-weight: bold;
}

.pagination-allbooks .arrow {
    padding: 8px 12px;
    font-weight: bold;
}

.pagination-allbooks .arrow.disabled {
    opacity: 0.5;
    cursor: not-allowed;
    background: #f5f5f5;
    color: #999;
    border-color: #ddd;
}

.pagination-allbooks .arrow.disabled:hover {
    background: #f5f5f5;
    color: #999;
    border-color: #ddd;
}

/* Пагинация отгоре */
.top-pagination-allbooks {
    margin-bottom: 30px;
}

/* Празен списък */
.empty-state-allbooks {
    text-align: center;
    padding: 50px 20px;
    background: #f8f9fa;
    border-radius: 10px;
    margin: 30px 0;
    grid-column: 1 / -1;
}

.empty-state-allbooks p {
    color: #666;
    font-size: 16px;
    margin-bottom: 20px;
}

.empty-state-allbooks a {
    color: #00BCD4;
    text-decoration: none;
    font-weight: bold;
    border: 2px solid #00BCD4;
    padding: 10px 20px;
    border-radius: 6px;
    display: inline-block;
    transition: all 0.3s;
}

.empty-state-allbooks a:hover {
    background: #00BCD4;
    color: white;
}

/* Адаптивен дизайн */
@media (max-width: 1400px) {
    .books-grid-allbooks {
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    
    .book-card-allbooks {
        max-width: 260px;
        height: 440px;
    }
}

@media (max-width: 1200px) {
    .books-grid-allbooks {
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    
    .book-card-allbooks {
        max-width: 280px;
        height: 450px;
    }
    
    .book-title-allbooks {
        min-height: 56px;
    }
    
    .book-author-allbooks {
        min-height: 40px;
    }
}

@media (max-width: 992px) {
    .books-grid-allbooks {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .book-card-allbooks {
        max-width: 300px;
        height: 460px;
    }
    
    .book-title-allbooks {
        min-height: 60px;
    }
    
    .book-author-allbooks {
        min-height: 44px;
    }
    
    .filter-panel-allbooks {
        flex-direction: column;
    }
}

@media (max-width: 768px) {
    .filter-panel-allbooks {
        padding: 15px;
    }
    
    .sort-options-allbooks {
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
    }
    
    .sort-buttons-allbooks {
        width: 100%;
    }
    
    .sort-btn-allbooks {
        flex: 1;
        text-align: center;
        justify-content: center;
    }
    
    .page-content-allbooks {
        padding: 15px;
    }
    
    .books-grid-allbooks {
        grid-template-columns: 1fr;
        max-width: 350px;
        margin: 0 auto 30px;
    }
    
    .book-card-allbooks {
        max-width: 350px;
        height: 440px;
    }
    
    .book-image-allbooks {
        height: 150px;
    }
    
    .book-image-allbooks img {
        max-height: 150px;
    }
    
    .book-actions-allbooks {
        gap: 8px;
    }
    
    .add-to-wishlist-btn-allbooks {
        width: 40px;
        height: 40px;
        font-size: 16px;
    }
}
</style>

<div class="page-content-allbooks">
    <h1>Всички книги</h1>
    
    <?php if ($total_all_books > 0): ?>
    <!-- ПАНЕЛ ЗА ФИЛТРИРАНЕ И СОРТИРАНЕ -->
    <div class="filter-panel-allbooks">
        <div class="filter-section">
            <h3>Категория:</h3>
            <div class="category-filters">
                <a href="?category=all&sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>" 
                   class="category-btn <?= $selected_category == 'all' ? 'active' : '' ?>">
                    Всички
                </a>
                <?php foreach ($categories as $key => $name): ?>
                <a href="?category=<?= $key ?>&sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>" 
                   class="category-btn <?= $selected_category == $key ? 'active' : '' ?>">
                    <?= htmlspecialchars($name) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="sort-section">
            <h3>Сортирай по:</h3>
            <div class="sort-options-allbooks">
                <div class="sort-buttons-allbooks">
                    <a href="?category=<?= $selected_category ?>&sort=sales&dir=<?= ($current_sort == 'sales' && $sort_direction == 'DESC') ? 'asc' : 'desc' ?>&page=1" 
                       class="sort-btn-allbooks <?= $current_sort == 'sales' ? 'active' : '' ?>"
                       style="<?= $current_sort == 'sales' ? 'background: #00BCD4; border-color: #00BCD4;' : '' ?> 
                              <?= $current_sort != 'sales' ? 'border-color: #00BCD4; color: #00BCD4;' : '' ?>">
                        Продажби <?php if ($current_sort == 'sales'): ?><i class="fas fa-sort-<?= $sort_direction == 'DESC' ? 'down' : 'up' ?>"></i><?php endif; ?>
                    </a>
                    
                    <a href="?category=<?= $selected_category ?>&sort=title&dir=<?= ($current_sort == 'title' && $sort_direction == 'ASC') ? 'desc' : 'asc' ?>&page=1" 
                       class="sort-btn-allbooks <?= $current_sort == 'title' ? 'active' : '' ?>"
                       style="<?= $current_sort == 'title' ? 'background: #00BCD4; border-color: #00BCD4;' : '' ?> 
                              <?= $current_sort != 'title' ? 'border-color: #00BCD4; color: #00BCD4;' : '' ?>">
                        Заглавие (А-Я) <?php if ($current_sort == 'title'): ?><i class="fas fa-sort-<?= $sort_direction == 'ASC' ? 'up' : 'down' ?>"></i><?php endif; ?>
                    </a>
                    
                    <a href="?category=<?= $selected_category ?>&sort=author&dir=<?= ($current_sort == 'author' && $sort_direction == 'ASC') ? 'desc' : 'asc' ?>&page=1" 
                       class="sort-btn-allbooks <?= $current_sort == 'author' ? 'active' : '' ?>"
                       style="<?= $current_sort == 'author' ? 'background: #00BCD4; border-color: #00BCD4;' : '' ?> 
                              <?= $current_sort != 'author' ? 'border-color: #00BCD4; color: #00BCD4;' : '' ?>">
                        Автор (А-Я) <?php if ($current_sort == 'author'): ?><i class="fas fa-sort-<?= $sort_direction == 'ASC' ? 'up' : 'down' ?>"></i><?php endif; ?>
                    </a>
                    
                    <a href="?category=<?= $selected_category ?>&sort=price&dir=<?= ($current_sort == 'price' && $sort_direction == 'DESC') ? 'asc' : 'desc' ?>&page=1" 
                       class="sort-btn-allbooks <?= $current_sort == 'price' ? 'active' : '' ?>"
                       style="<?= $current_sort == 'price' ? 'background: #00BCD4; border-color: #00BCD4;' : '' ?> 
                              <?= $current_sort != 'price' ? 'border-color: #00BCD4; color: #00BCD4;' : '' ?>">
                        Цена <?php if ($current_sort == 'price'): ?><i class="fas fa-sort-<?= $sort_direction == 'DESC' ? 'down' : 'up' ?>"></i><?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="page-info-allbooks">
        Страница <?= $current_page ?> от <?= $total_pages ?> | 
        Показване на <?= min($books_per_page, $total_all_books - $offset) ?> книги
        <?php if ($offset + 1 <= $total_all_books): ?>
        (<?= ($offset + 1) ?>-<?= min($offset + $books_per_page, $total_all_books) ?>)
        <?php endif; ?>
        от <?= $total_all_books ?> общо
        (<?= $total_books ?> налични, <?= $total_upcoming ?> предстоящи)
    </div>
    <?php endif; ?>
    
    <?php
    // Показване на пагинация ОТГОРЕ
    if ($total_pages > 1): ?>
    <div class="pagination-section-allbooks top-pagination-allbooks">
        <div class="pagination-allbooks">
            <?php if ($current_page > 1): ?>
                <a href="?category=<?= $selected_category ?>&sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $current_page - 1 ?>" class="arrow">‹</a>
            <?php endif; ?>
            
            <?php 
            $start_page = max(1, $current_page - 2);
            $end_page = min($total_pages, $current_page + 2);
            
            for ($i = $start_page; $i <= $end_page; $i++): ?>
                <a href="?category=<?= $selected_category ?>&sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $i ?>" 
                   class="<?= $i == $current_page ? 'active-page' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($current_page < $total_pages): ?>
                <a href="?category=<?= $selected_category ?>&sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $current_page + 1 ?>" class="arrow">›</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <?php
    // Вземане на книгите от двете таблици
    $books_data = [];
    
    if ($show_upcoming_only) {
        // САМО ПРЕДСТОЯЩИ КНИГИ - с приложено сортиране
        if ($current_sort == 'id') {
            $order_by_upcoming = "ORDER BY id DESC";
        } else {
            // За предстоящите книги няма колона 'sales', затова използваме id като алтернатива
            if ($current_sort == 'sales') {
                $order_by_upcoming = "ORDER BY id DESC";
            } else {
                $order_by_upcoming = "ORDER BY $current_sort $sort_direction, id DESC";
            }
        }
        
        $upcoming_sql = "SELECT id, title, author, price, cover_image as image, 
                                0 as sales, description, 'upcoming' as book_type, status 
                         FROM upcoming_books 
                         $order_by_upcoming 
                         LIMIT ? OFFSET ?";
        
        $upcoming_stmt = $conn->prepare($upcoming_sql);
        $upcoming_stmt->bind_param("ii", $books_per_page, $offset);
        $upcoming_stmt->execute();
        $upcoming_result = $upcoming_stmt->get_result();
        
        while ($row = $upcoming_result->fetch_assoc()) {
            $books_data[] = $row;
        }
        $upcoming_stmt->close();
        
    } else {
        // Вземане на книгите от books таблица
        if ($total_books > 0) {
            // Изграждане на ORDER BY клауза за books
            if ($current_sort == 'id') {
                $order_by = "ORDER BY id DESC";
            } else {
                $order_by = "ORDER BY $current_sort $sort_direction, id DESC";
            }
            
            $sql = "SELECT id, title, author, price, image, sales, description, 
                           'available' as book_type, NULL as status 
                    FROM books 
                    WHERE 1=1 $category_where 
                    $order_by 
                    LIMIT ? OFFSET ?";
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $books_per_page, $offset);
            $stmt->execute();
            $result = $stmt->get_result();
            
            while ($row = $result->fetch_assoc()) {
                $books_data[] = $row;
            }
            $stmt->close();
        }
        
        // Ако няма достатъчно книги от books, добавяме от upcoming_books (само за 'all' категория)
        if ($selected_category == 'all' && count($books_data) < $books_per_page && $total_upcoming > 0) {
            $remaining = $books_per_page - count($books_data);
            $upcoming_offset = max(0, $offset - $total_books);
            
            // ИЗГРАЖДАНЕ НА ORDER BY ЗА UPCOMING BOOKS
            if ($current_sort == 'id') {
                $order_by_upcoming = "ORDER BY id DESC";
            } else {
                if ($current_sort == 'sales') {
                    $order_by_upcoming = "ORDER BY id DESC";
                } else {
                    $order_by_upcoming = "ORDER BY $current_sort $sort_direction, id DESC";
                }
            }
            
            $upcoming_sql = "SELECT id, title, author, price, cover_image as image, 
                                    0 as sales, description, 'upcoming' as book_type, status 
                             FROM upcoming_books 
                             $order_by_upcoming 
                             LIMIT ? OFFSET ?";
            
            $upcoming_stmt = $conn->prepare($upcoming_sql);
            $upcoming_stmt->bind_param("ii", $remaining, $upcoming_offset);
            $upcoming_stmt->execute();
            $upcoming_result = $upcoming_stmt->get_result();
            
            while ($row = $upcoming_result->fetch_assoc()) {
                $books_data[] = $row;
            }
            $upcoming_stmt->close();
        }
    }
    
    if (!empty($books_data)):
    ?>
    
    <div class="books-grid-allbooks">
        <?php foreach ($books_data as $book): ?>
        <div class="book-card-allbooks">
            <?php if ($book['book_type'] == 'upcoming'): ?>
            <div class="upcoming-badge">Предстояща</div>
            <?php endif; ?>
            
            <!-- Снимка -->
            <div class="book-image-allbooks">
                <img src="<?= htmlspecialchars($book['image'] ?? '') ?>" 
                     alt="<?= htmlspecialchars($book['title'] ?? 'Книга') ?>"
                     onerror="this.src='https://via.placeholder.com/120x160/e0f7fa/00BCD4?text=Книга'">
            </div>
            
            <!-- Заглавие -->
            <div class="book-title-allbooks">
                <h3>
                    <?php if ($book['book_type'] == 'upcoming'): ?>
                        <a href="upcomingbooks-details.php?id=<?= $book['id'] ?>" 
                           class="book-title-link-allbooks">
                            <?= htmlspecialchars(mb_strlen($book['title'] ?? '') > 60 ? mb_substr($book['title'], 0, 57) . '...' : ($book['title'] ?? 'Без заглавие')) ?>
                        </a>
                    <?php else: ?>
                        <a href="book.php?id=<?= $book['id'] ?>" 
                           class="book-title-link-allbooks">
                            <?= htmlspecialchars(mb_strlen($book['title'] ?? '') > 60 ? mb_substr($book['title'], 0, 57) . '...' : ($book['title'] ?? 'Без заглавие')) ?>
                        </a>
                    <?php endif; ?>
                </h3>
            </div>
            
            <!-- Автор -->
            <p class="book-author-allbooks">
                <a href="author_books.php?author=<?= urlencode($book['author'] ?? '') ?>" 
                   class="author-link-allbooks">
                    <?= htmlspecialchars(mb_strlen($book['author'] ?? '') > 30 ? mb_substr($book['author'], 0, 27) . '...' : ($book['author'] ?? 'Неизвестен автор')) ?>
                </a>
            </p>
            
            <!-- Цена и продажби/статус -->
            <div class="price-sales-allbooks">
                <span class="book-price-allbooks"><?= number_format($book['price'] ?? 0, 2) ?> лв.</span>
                <?php if ($book['book_type'] == 'upcoming'): ?>
                <span class="book-status-allbooks"><?= htmlspecialchars($book['status'] ?? 'Предстояща') ?></span>
                <?php else: ?>
                <span class="book-sales-allbooks"><?= $book['sales'] ?? 0 ?> продажби</span>
                <?php endif; ?>
            </div>
            
            <!-- Бутони за действия с книгата -->
            <div class="book-actions-allbooks">
                <?php if ($book['book_type'] == 'upcoming'): ?>
                <button class="notify-btn-allbooks" 
                        onclick="notifyMe(<?= $book['id'] ?>, this)">
                    Уведоми ме
                </button>
                <?php else: ?>
                <button class="add-to-cart-btn-allbooks" 
                        onclick="addToCartAllbooks(<?= $book['id'] ?>, this)">
                    Добави в кошницата
                </button>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['user_id']) && $book['book_type'] != 'upcoming'): ?>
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
                <button class="add-to-wishlist-btn-allbooks <?= $is_in_wishlist ? 'added' : '' ?>" 
                        onclick="addToWishlistAllbooks(<?= $book['id'] ?>, this)">
                    <i class="<?= $is_in_wishlist ? 'fas fa-heart' : 'far fa-heart' ?>"></i>
                </button>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <?php
    // ПАГИНАЦИЯ ОТДОЛУ
    if ($total_pages > 1):
    ?>
    <div class="pagination-section-allbooks">
        <div class="pagination-allbooks">
            <?php if ($current_page > 1): ?>
                <a href="?category=<?= $selected_category ?>&sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $current_page - 1 ?>" class="arrow">‹</a>
            <?php endif; ?>
            
            <?php 
            $start_page = max(1, $current_page - 2);
            $end_page = min($total_pages, $current_page + 2);
            
            for ($i = $start_page; $i <= $end_page; $i++): ?>
                <a href="?category=<?= $selected_category ?>&sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $i ?>" 
                   class="<?= $i == $current_page ? 'active-page' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($current_page < $total_pages): ?>
                <a href="?category=<?= $selected_category ?>&sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $current_page + 1 ?>" class="arrow">›</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <?php else: ?>
    <div class="empty-state-allbooks">
        <p>Все още няма добавени книги.</p>
        <p>Моля, върнете се по-късно.</p>
        <a href="index.php">← Върни се към началната страница</a>
    </div>
    <?php endif; ?>
</div>

<script>
// ФУНКЦИЯ ЗА ДОБАВЯНЕ В КОШНИЦАТА
function addToCartAllbooks(productId, button) {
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
            
            showSimpleMessage('✓ Книгата е добавена в кошницата!', 'success');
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

// ФУНКЦИЯ ЗА УВЕДОМЯВАНЕ ЗА ПРЕДСТОЯЩА КНИГА
function notifyMe(bookId, button) {
    if (!button) return;
    
    const originalText = button.innerHTML;
    
    button.innerHTML = 'Записва се...';
    button.disabled = true;
    
    // Тук можете да добавите AJAX заявка за записване за уведомяване
    setTimeout(() => {
        button.innerHTML = 'Уведоми ме';
        button.disabled = false;
        showSimpleMessage('✓ Записани сте за уведомяване!', 'success');
    }, 1000);
}

// ФУНКЦИЯ ЗА ДОБАВЯНЕ В ЛЮБИМИ
function addToWishlistAllbooks(bookId, button) {
    if (!button) return;
    
    <?php if (!isset($_SESSION['user_id'])): ?>
        showSimpleMessage('Моля, влезте в профила си за да добавите в любими!', 'info');
        return;
    <?php endif; ?>
    
    const originalIcon = button.innerHTML;
    const isAdded = button.classList.contains('added');
    
    if (isAdded) {
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;
        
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
                showSimpleMessage('✓ Книгата е премахната от любими', 'success');
                
                const wishlistCount = document.getElementById('wishlist-count');
                if (wishlistCount) {
                    let current = parseInt(wishlistCount.textContent) || 0;
                    if (current > 0) {
                        wishlistCount.textContent = current - 1;
                    }
                }
            } else {
                button.innerHTML = originalIcon;
                showSimpleMessage('✗ ' + (data.message || 'Грешка при премахване'), 'error');
            }
        })
        .catch(error => {
            console.error('Грешка:', error);
            button.disabled = false;
            button.innerHTML = originalIcon;
            showSimpleMessage('✗ Възникна грешка', 'error');
        });
    } else {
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
                showSimpleMessage('✓ Книгата е добавена в любими!', 'success');
                
                const wishlistCount = document.getElementById('wishlist-count');
                if (wishlistCount) {
                    let current = parseInt(wishlistCount.textContent) || 0;
                    wishlistCount.textContent = current + 1;
                }
            } else {
                button.innerHTML = originalIcon;
                showSimpleMessage('✗ ' + (data.message || 'Грешка при добавяне'), 'error');
            }
        })
        .catch(error => {
            console.error('Грешка:', error);
            button.disabled = false;
            button.innerHTML = originalIcon;
            showSimpleMessage('✗ Възникна грешка', 'error');
        });
    }
}

// Функция за прости съобщения
function showSimpleMessage(text, type) {
    let msg = document.querySelector('.simple-message');
    if (msg) msg.remove();
    
    let bgColor;
    switch(type) {
        case 'success': bgColor = '#00BCD4'; break;
        case 'error': bgColor = '#f44336'; break;
        case 'info': bgColor = '#2196F3'; break;
        default: bgColor = '#00BCD4';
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

// ФУНКЦИЯ ЗА ПРОВЕРКА ДАЛИ КНИГА Е В ЛЮБИМИ
function checkWishlistStatusAllbooks() {
    <?php if (isset($_SESSION['user_id'])): ?>
    const bookIds = [];
    document.querySelectorAll('.add-to-wishlist-btn-allbooks').forEach(btn => {
        const match = btn.getAttribute('onclick')?.match(/addToWishlistAllbooks\((\d+)/);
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
                    const btn = document.querySelector(`[onclick*="addToWishlistAllbooks(${bookId}"]`);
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
    checkWishlistStatusAllbooks();
});
</script>

<?php 

include 'footer.php'; 
?>