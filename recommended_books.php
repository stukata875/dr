<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// ФУНКЦИИ ЗА РАБОТА С ЖАНРОВЕТЕ
function getAllGenres($conn) {
    $genres = [];
    $sql = "SELECT id, name, slug, color, icon, description 
            FROM genres 
            ORDER BY sort_order, name";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $genres[] = $row;
        }
    }
    return $genres;
}

function getBookGenres($conn, $book_id) {
    $genres = [];
    $sql = "SELECT g.id, g.name, g.slug, g.color, g.icon
            FROM genres g
            JOIN book_genres bg ON g.id = bg.genre_id
            WHERE bg.book_id = ?
            ORDER BY g.sort_order, g.name";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $genres[] = $row;
        }
    }
    $stmt->close();
    return $genres;
}

// Вземане на предпочитани жанрове
$genres_sql = "SELECT preferred_genres FROM users WHERE id = ?";
$genres_stmt = $conn->prepare($genres_sql);
$genres_stmt->bind_param("i", $user_id);
$genres_stmt->execute();
$genres_result = $genres_stmt->get_result();
$user_data = $genres_result->fetch_assoc();
$genres_stmt->close();

$preferred_genres = [];
if (!empty($user_data['preferred_genres'])) {
    $preferred_genres = explode(',', $user_data['preferred_genres']);
}

// Вземане на имената на предпочитаните жанрове
$genre_names = [];
$genre_info = [];
foreach ($preferred_genres as $genre_id) {
    $genre_name_sql = "SELECT id, name, color, slug FROM genres WHERE id = ?";
    $genre_name_stmt = $conn->prepare($genre_name_sql);
    $genre_name_stmt->bind_param("i", $genre_id);
    $genre_name_stmt->execute();
    $genre_name_result = $genre_name_stmt->get_result();
    if ($genre = $genre_name_result->fetch_assoc()) {
        $genre_names[] = $genre['name'];
        $genre_info[] = $genre;
    }
    $genre_name_stmt->close();
}

// ВЗИМАНЕ НА ВСИЧКИ ЖАНРОВЕ
$all_genres = getAllGenres($conn);

// ФИЛТЪР ПО ЖАНР (от предпочитаните)
$selected_genre_slug = isset($_GET['genre']) ? $_GET['genre'] : '';
$selected_genre_id = 0;
$selected_genre_name = '';

if ($selected_genre_slug) {
    foreach ($genre_info as $genre) {
        if ($genre['slug'] == $selected_genre_slug) {
            $selected_genre_id = $genre['id'];
            $selected_genre_name = $genre['name'];
            break;
        }
    }
}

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

// Вземане на общия брой препоръчани книги (с филтър по жанр)
$total_books = 0;
if (!empty($preferred_genres)) {
    $placeholders = str_repeat('?,', count($preferred_genres) - 1) . '?';
    $types = str_repeat('i', count($preferred_genres));
    
    if ($selected_genre_id > 0) {
        // Само книги от конкретен жанр
        $count_sql = "SELECT COUNT(DISTINCT b.id) as total 
                      FROM books b
                      JOIN book_genres bg ON b.id = bg.book_id
                      WHERE bg.genre_id IN ($placeholders) AND bg.genre_id = ?";
        
        $count_stmt = $conn->prepare($count_sql);
        
        $all_params = array_merge($preferred_genres, [$selected_genre_id]);
        $all_types = $types . 'i';
        
        $count_stmt->bind_param($all_types, ...$all_params);
    } else {
        // Всички препоръчани книги
        $count_sql = "SELECT COUNT(DISTINCT b.id) as total 
                      FROM books b
                      JOIN book_genres bg ON b.id = bg.book_id
                      WHERE bg.genre_id IN ($placeholders)";
        
        $count_stmt = $conn->prepare($count_sql);
        $count_stmt->bind_param($types, ...$preferred_genres);
    }
    
    $count_stmt->execute();
    $count_result = $count_stmt->get_result();
    $total_books = $count_result->fetch_assoc()['total'];
    $count_stmt->close();
}

$total_pages = ceil($total_books / $books_per_page);
if ($total_pages > 0 && $current_page > $total_pages) {
    $current_page = $total_pages;
} elseif ($total_pages == 0) {
    $current_page = 1;
}

$page_title = 'Препоръчани книги';
include 'header.php';
?>

<style>
/* Стилове за Препоръчани книги - ЛИЛАВ ЦВЯТ */
.page-content-recommended {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
    min-height: 60vh;
}

.page-content-recommended h1 {
    color: #333;
    padding-bottom: 15px;
    margin-bottom: 20px;
    font-size: 32px;
    font-weight: 600;
    border-bottom: 3px solid #9C27B0;
    text-align: center;
}

.page-content-recommended h1 i {
    color: #9C27B0;
    margin-right: 10px;
}

/* Инфо панел за препоръки */
.info-panel-recommended {
    background: #F3E5F5;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 25px;
    border-left: 4px solid #9C27B0;
    font-size: 14px;
    text-align: center;
}

.info-panel-recommended p {
    margin: 0 0 5px 0;
    color: #7B1FA2;
}

.info-panel-recommended strong {
    font-weight: 600;
}

/* Жанрове - кликаеми тагове (филтър) */
.genre-tags-filter {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin: 15px 0;
    justify-content: center;
}

.genre-tag-filter {
    padding: 8px 14px;
    background: #E1BEE7;
    color: #4A148C;
    border-radius: 20px;
    font-size: 13px;
    text-decoration: none;
    transition: all 0.3s;
    border: 2px solid #CE93D8;
    display: inline-block;
    cursor: pointer;
    font-weight: 500;
}

.genre-tag-filter:hover {
    background: #9C27B0;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(156, 39, 176, 0.2);
    text-decoration: none;
    border-color: #9C27B0;
}

.genre-tag-filter.active {
    background: #9C27B0;
    color: white;
    border-color: #9C27B0;
    box-shadow: 0 2px 5px rgba(156, 39, 176, 0.3);
}

.genre-tag-filter.all-tag {
    background: #ffffff;
    border: 2px solid #9C27B0;
    color: #9C27B0;
    font-weight: bold;
}

.genre-tag-filter.all-tag:hover,
.genre-tag-filter.all-tag.active {
    background: #9C27B0;
    color: white;
}

/* ПАНЕЛ ЗА СОРТИРАНЕ - ЛИЛАВ */
.sort-panel-recommended {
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

.sort-options-recommended {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 15px;
}

.sort-label-recommended {
    font-weight: 600;
    color: #555;
    margin-right: 5px;
}

.sort-buttons-recommended {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.sort-btn-recommended {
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

.sort-btn-recommended:hover {
    background: #f0f0f0;
    border-color: #9C27B0;
}

.sort-btn-recommended.active {
    background: #9C27B0;
    color: white;
    border-color: #9C27B0;
}

.sort-btn-recommended i {
    font-size: 12px;
}

/* Мрежа от книги - 5 колони */
.books-grid-recommended {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
    margin-bottom: 40px;
    justify-items: center;
}

/* Картичка за книга */
.book-card-recommended {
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

.book-card-recommended:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    border-color: #9C27B0;
}

/* Стикер за жанр */
.genre-sticker {
    position: absolute;
    top: 10px;
    right: 10px;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: bold;
    z-index: 1;
    max-width: 80px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Допълнителни жанрове */
.additional-genres {
    position: absolute;
    top: 10px;
    left: 10px;
    background: rgba(0,0,0,0.7);
    color: white;
    padding: 3px 6px;
    border-radius: 3px;
    font-size: 10px;
    z-index: 1;
}

/* Снимка */
.book-image-recommended {
    text-align: center;
    margin-bottom: 15px;
    flex-shrink: 0;
    height: 160px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.book-image-recommended img {
    max-height: 160px;
    max-width: 120px;
    object-fit: contain;
    border-radius: 6px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

/* Заглавие - ОГРАНИЧЕНО ДО 2 РЕДА */
.book-title-recommended {
    margin-bottom: 10px;
    min-height: 40px;
    display: flex;
    align-items: flex-start;
}

.book-title-link-recommended {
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

.book-title-link-recommended:hover {
    color: #9C27B0;
    text-decoration: underline;
}

/* Автор */
.book-author-recommended {
    color: #666;
    margin: 8px 0 12px 0;
    font-size: 13px;
    font-style: italic;
    min-height: 36px;
    display: flex;
    align-items: flex-start;
}

.author-link-recommended {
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

.author-link-recommended:hover {
    color: #9C27B0;
    text-decoration: underline;
}

/* Цена и продажби */
.price-sales-recommended {
    margin-bottom: 15px;
    min-height: 45px;
}

.book-price-recommended {
    color: #9C27B0;
    font-weight: bold;
    font-size: 17px;
    margin-bottom: 4px;
}

.book-sales-recommended {
    color: #666;
    font-size: 12px;
    background: #f5f5f5;
    padding: 4px 10px;
    border-radius: 12px;
    display: inline-block;
}

/* Стилове за действия с книгата */
.book-actions-recommended {
    display: flex;
    gap: 10px;
    margin-top: auto;
    margin-bottom: 5px;
}

/* Бутон за кошница */
.add-to-cart-btn-recommended {
    background: #9C27B0;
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
    flex: 1;
    margin-top: 0;
}

.add-to-cart-btn-recommended:hover {
    background: #7B1FA2;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(156, 39, 176, 0.2);
}

.add-to-cart-btn-recommended:disabled {
    background: #cccccc;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

/* Бутон за любими */
.add-to-wishlist-btn-recommended {
    background: transparent;
    border: 2px solid #9C27B0;
    color: #9C27B0;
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

.add-to-wishlist-btn-recommended:hover {
    background: #9C27B0;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(156, 39, 176, 0.2);
}

.add-to-wishlist-btn-recommended.added {
    background: #9C27B0;
    color: white;
    border-color: #9C27B0;
}

.add-to-wishlist-btn-recommended.added i {
    content: "\f004" !important;
}

/* ИНФО БАР */
.page-info-recommended {
    text-align: center;
    margin: 25px 0;
    color: #666;
    font-size: 15px;
    background: #f8f9fa;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
}

/* ПАГИНАЦИЯ */
.pagination-section-recommended {
    margin: 40px 0;
    text-align: center;
}

.pagination-recommended {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 4px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.pagination-recommended a {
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

.pagination-recommended a:hover {
    background: #9C27B0;
    color: white;
    border-color: #9C27B0;
}

.pagination-recommended a.active-page {
    background: #9C27B0;
    color: white;
    border-color: #9C27B0;
    font-weight: bold;
}

.pagination-recommended .arrow {
    padding: 8px 12px;
    font-weight: bold;
}

.pagination-recommended .arrow.disabled {
    opacity: 0.5;
    cursor: not-allowed;
    background: #f5f5f5;
    color: #999;
    border-color: #ddd;
}

/* Пагинация отгоре */
.top-pagination-recommended {
    margin-bottom: 30px;
}

/* Празен списък */
.empty-state-recommended {
    text-align: center;
    padding: 50px 20px;
    background: #f8f9fa;
    border-radius: 10px;
    margin: 30px 0;
    grid-column: 1 / -1;
}

.empty-state-recommended .empty-icon {
    font-size: 60px;
    color: #9C27B0;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-state-recommended h2 {
    color: #333;
    font-size: 28px;
    margin-bottom: 15px;
}

.empty-state-recommended p {
    color: #666;
    font-size: 16px;
    margin-bottom: 20px;
    line-height: 1.6;
}

.empty-state-recommended a {
    color: #9C27B0;
    text-decoration: none;
    font-weight: bold;
    border: 2px solid #9C27B0;
    padding: 10px 20px;
    border-radius: 6px;
    display: inline-block;
    transition: all 0.3s;
}

.empty-state-recommended a:hover {
    background: #9C27B0;
    color: white;
}

/* Адаптивен дизайн */
@media (max-width: 1400px) {
    .books-grid-recommended {
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    
    .book-card-recommended {
        max-width: 260px;
        height: 440px;
    }
    
    .book-title-recommended {
        min-height: 44px;
    }
}

@media (max-width: 1200px) {
    .books-grid-recommended {
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    
    .book-card-recommended {
        max-width: 280px;
        height: 450px;
    }
    
    .book-title-recommended {
        min-height: 48px;
    }
    
    .book-author-recommended {
        min-height: 40px;
    }
}

@media (max-width: 992px) {
    .books-grid-recommended {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .book-card-recommended {
        max-width: 300px;
        height: 460px;
    }
    
    .book-title-recommended {
        min-height: 52px;
    }
    
    .book-author-recommended {
        min-height: 44px;
    }
}

@media (max-width: 768px) {
    .page-content-recommended {
        padding: 15px;
    }
    
    .sort-panel-recommended {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
    
    .sort-options-recommended {
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
    }
    
    .sort-buttons-recommended {
        width: 100%;
    }
    
    .sort-btn-recommended {
        flex: 1;
        text-align: center;
        justify-content: center;
    }
    
    .books-grid-recommended {
        grid-template-columns: 1fr;
        max-width: 350px;
        margin: 0 auto 30px;
    }
    
    .book-card-recommended {
        max-width: 350px;
        height: 440px;
    }
    
    .book-image-recommended {
        height: 150px;
    }
    
    .book-image-recommended img {
        max-height: 150px;
    }
    
    .book-title-recommended {
        min-height: 48px;
    }
    
    .book-author-recommended {
        min-height: 40px;
    }
    
    .genre-tags-filter {
        justify-content: center;
    }
    
    .book-actions-recommended {
        gap: 8px;
    }
    
    .add-to-wishlist-btn-recommended {
        width: 40px;
        height: 40px;
        font-size: 16px;
    }
}
</style>

<div class="page-content-recommended">
    <h1> Препоръчани за вас</h1>
    
    <?php if (!empty($genre_info)): ?>
    <div class="info-panel-recommended">
        <p><strong>Кликнете върху жанр за филтър:</strong></p>
        <div class="genre-tags-filter">
            <!-- Бутон "Всички" -->
            <a href="?<?= isset($_GET['sort']) ? 'sort='.$_GET['sort'].'&dir='.$_GET['dir'] : '' ?>" 
               class="genre-tag-filter all-tag <?= !$selected_genre_slug ? 'active' : '' ?>">
                Всички жанрове
            </a>
            
            <!-- Само предпочитаните жанрове като кликаеми тагове -->
            <?php foreach ($genre_info as $genre): ?>
            <a href="?genre=<?= urlencode($genre['slug']) ?><?= isset($_GET['sort']) ? '&sort='.$_GET['sort'].'&dir='.$_GET['dir'] : '' ?>" 
               class="genre-tag-filter <?= $selected_genre_slug == $genre['slug'] ? 'active' : '' ?>"
               style="border-color: <?= $genre['color'] ?>; <?= $selected_genre_slug == $genre['slug'] ? 'background: ' . $genre['color'] . '; color: white;' : '' ?>">
                <?= htmlspecialchars($genre['name']) ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($total_books > 0): ?>
    <!-- ПАНЕЛ ЗА СОРТИРАНЕ - ЛИЛАВ -->
    <div class="sort-panel-recommended">
        <div class="sort-options-recommended">
            <span class="sort-label-recommended">Сортирай по:</span>
            <div class="sort-buttons-recommended">
                <a href="?<?= $selected_genre_slug ? 'genre='.urlencode($selected_genre_slug).'&' : '' ?>sort=sales&dir=<?= ($current_sort == 'sales' && $sort_direction == 'DESC') ? 'asc' : 'desc' ?>&page=1" 
                   class="sort-btn-recommended <?= $current_sort == 'sales' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'sales' ? 'background: #9C27B0; border-color: #9C27B0;' : '' ?> 
                          <?= $current_sort != 'sales' ? 'border-color: #9C27B0; color: #9C27B0;' : '' ?>">
                    Продажби <?php if ($current_sort == 'sales'): ?><i class="fas fa-sort-<?= $sort_direction == 'DESC' ? 'down' : 'up' ?>"></i><?php endif; ?>
                </a>
                
                <a href="?<?= $selected_genre_slug ? 'genre='.urlencode($selected_genre_slug).'&' : '' ?>sort=title&dir=<?= ($current_sort == 'title' && $sort_direction == 'ASC') ? 'desc' : 'asc' ?>&page=1" 
                   class="sort-btn-recommended <?= $current_sort == 'title' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'title' ? 'background: #9C27B0; border-color: #9C27B0;' : '' ?> 
                          <?= $current_sort != 'title' ? 'border-color: #9C27B0; color: #9C27B0;' : '' ?>">
                    Заглавие (А-Я) <?php if ($current_sort == 'title'): ?><i class="fas fa-sort-<?= $sort_direction == 'ASC' ? 'up' : 'down' ?>"></i><?php endif; ?>
                </a>
                
                <a href="?<?= $selected_genre_slug ? 'genre='.urlencode($selected_genre_slug).'&' : '' ?>sort=author&dir=<?= ($current_sort == 'author' && $sort_direction == 'ASC') ? 'desc' : 'asc' ?>&page=1" 
                   class="sort-btn-recommended <?= $current_sort == 'author' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'author' ? 'background: #9C27B0; border-color: #9C27B0;' : '' ?> 
                          <?= $current_sort != 'author' ? 'border-color: #9C27B0; color: #9C27B0;' : '' ?>">
                    Автор (А-Я) <?php if ($current_sort == 'author'): ?><i class="fas fa-sort-<?= $sort_direction == 'ASC' ? 'up' : 'down' ?>"></i><?php endif; ?>
                </a>
                
                <a href="?<?= $selected_genre_slug ? 'genre='.urlencode($selected_genre_slug).'&' : '' ?>sort=price&dir=<?= ($current_sort == 'price' && $sort_direction == 'DESC') ? 'asc' : 'desc' ?>&page=1" 
                   class="sort-btn-recommended <?= $current_sort == 'price' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'price' ? 'background: #9C27B0; border-color: #9C27B0;' : '' ?> 
                          <?= $current_sort != 'price' ? 'border-color: #9C27B0; color: #9C27B0;' : '' ?>">
                    Цена <?php if ($current_sort == 'price'): ?><i class="fas fa-sort-<?= $sort_direction == 'DESC' ? 'down' : 'up' ?>"></i><?php endif; ?>
                </a>
            </div>
        </div>
    </div>
    
    <div class="page-info-recommended">
        Страница <?= $current_page ?> от <?= $total_pages ?> | 
        Показване на <?= min($books_per_page, $total_books - $offset) ?> книги
        <?php if ($offset + 1 <= $total_books): ?>
        (<?= ($offset + 1) ?>-<?= min($offset + $books_per_page, $total_books) ?>)
        <?php endif; ?>
        от <?= $total_books ?> общо
        <?php if ($selected_genre_slug): ?>
        | Жанр: <strong><?= htmlspecialchars($selected_genre_name) ?></strong>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if ($total_pages > 1): ?>
    <div class="pagination-section-recommended top-pagination-recommended">
        <div class="pagination-recommended">
            <?php if ($current_page > 1): ?>
                <a href="?<?= $selected_genre_slug ? 'genre='.urlencode($selected_genre_slug).'&' : '' ?>sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $current_page - 1 ?>" class="arrow">‹</a>
            <?php endif; ?>

            <?php
            $start_page = max(1, $current_page - 2);
            $end_page = min($total_pages, $current_page + 2);

            for ($i = $start_page; $i <= $end_page; $i++): ?>
                <a href="?<?= $selected_genre_slug ? 'genre='.urlencode($selected_genre_slug).'&' : '' ?>sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $i ?>"
                   class="<?= $i == $current_page ? 'active-page' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>

            <?php if ($current_page < $total_pages): ?>
                <a href="?<?= $selected_genre_slug ? 'genre='.urlencode($selected_genre_slug).'&' : '' ?>sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $current_page + 1 ?>" class="arrow">›</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php
    if (!empty($preferred_genres) && $total_books > 0) {
        $placeholders = str_repeat('?,', count($preferred_genres) - 1) . '?';
        $types = str_repeat('i', count($preferred_genres));
        
        // Изграждане на ORDER BY клауза според избраното сортиране
        if ($current_sort == 'id') {
            $order_by = "ORDER BY b.id DESC";
        } else {
            $order_by = "ORDER BY b.$current_sort $sort_direction, b.id DESC";
        }
        
        if ($selected_genre_id > 0) {
            // Само книги от конкретен жанр
            $sql = "SELECT DISTINCT b.id, b.title, b.author, b.price, b.image, b.sales 
                    FROM books b
                    JOIN book_genres bg ON b.id = bg.book_id
                    WHERE bg.genre_id IN ($placeholders) AND bg.genre_id = ?
                    $order_by 
                    LIMIT ? OFFSET ?";
            
            $stmt = $conn->prepare($sql);
            
            // Комбинираме параметрите
            $params = array_merge($preferred_genres, [$selected_genre_id, $books_per_page, $offset]);
            $param_types = $types . 'iii';
        } else {
            // Всички препоръчани книги
            $sql = "SELECT DISTINCT b.id, b.title, b.author, b.price, b.image, b.sales 
                    FROM books b
                    JOIN book_genres bg ON b.id = bg.book_id
                    WHERE bg.genre_id IN ($placeholders)
                    $order_by 
                    LIMIT ? OFFSET ?";
            
            $stmt = $conn->prepare($sql);
            
            // Създаваме масив с параметри
            $params = array_merge($preferred_genres, [$books_per_page, $offset]);
            $param_types = $types . 'ii';
        }
        
        $stmt->bind_param($param_types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
    }

    if (!empty($preferred_genres) && $total_books > 0 && isset($result) && $result->num_rows > 0):
    ?>

    <div class="books-grid-recommended">
        <?php 
        while ($book = $result->fetch_assoc()): 
            // Вземане на жанровете за тази книга
            $book_genres = getBookGenres($conn, $book['id']);
        ?>
        <div class="book-card-recommended">
            <?php if (!empty($book_genres)): 
                // Показване на първия жанр като стикер
                $main_genre = $book_genres[0];
            ?>
                <div class="genre-sticker" style="background: <?= $main_genre['color'] ?>;">
                    <?= htmlspecialchars($main_genre['name']) ?>
                </div>
                
                <?php if (count($book_genres) > 1): ?>
                <div class="additional-genres" title="<?= implode(', ', array_column($book_genres, 'name')) ?>">
                    +<?= count($book_genres) - 1 ?> още
                </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <div class="book-image-recommended">
                <img src="<?= htmlspecialchars($book['image'] ?? '') ?>"
                     alt="<?= htmlspecialchars($book['title'] ?? 'Книга') ?>"
                     onerror="this.src='https://via.placeholder.com/120x160/F3E5F5/9C27B0?text=Книга'">
            </div>

            <div class="book-title-recommended">
                <h3>
                    <a href="book.php?id=<?= $book['id'] ?>" class="book-title-link-recommended">
                        <?= htmlspecialchars(mb_strlen($book['title'] ?? '') > 60 ? mb_substr($book['title'], 0, 57) . '...' : ($book['title'] ?? 'Без заглавие')) ?>
                    </a>
                </h3>
            </div>

            <div class="book-author-recommended">
                <a href="author_books.php?author=<?= urlencode($book['author'] ?? '') ?>" class="author-link-recommended">
                    <?= htmlspecialchars(mb_strlen($book['author'] ?? '') > 30 ? mb_substr($book['author'], 0, 27) . '...' : ($book['author'] ?? 'Неизвестен автор')) ?>
                </a>
            </div>

            <div class="price-sales-recommended">
                <span class="book-price-recommended"><?= number_format($book['price'] ?? 0, 2) ?> лв.</span>
                <span class="book-sales-recommended"><?= $book['sales'] ?? 0 ?> продажби</span>
            </div>

            <div class="book-actions-recommended">
                <button class="add-to-cart-btn-recommended"
                        onclick="addToCartRecommended(<?= $book['id'] ?>, this)">
                    Добави в кошницата
                </button>

                <?php if (isset($_SESSION['user_id'])): ?>
                <?php
                $check_stmt = $conn->prepare("SELECT id FROM wishlist WHERE user_id = ? AND book_id = ?");
                $check_stmt->bind_param("ii", $_SESSION['user_id'], $book['id']);
                $check_stmt->execute();
                $is_in_wishlist = $check_stmt->get_result()->num_rows > 0;
                $check_stmt->close();
                ?>
                <button class="add-to-wishlist-btn-recommended <?= $is_in_wishlist ? 'added' : '' ?>"
                        onclick="addToWishlistRecommended(<?= $book['id'] ?>, this)">
                    <i class="<?= $is_in_wishlist ? 'fas fa-heart' : 'far fa-heart' ?>"></i>
                </button>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <?php if ($total_pages > 1): ?>
    <div class="pagination-section-recommended">
        <div class="pagination-recommended">
            <?php if ($current_page > 1): ?>
                <a href="?<?= $selected_genre_slug ? 'genre='.urlencode($selected_genre_slug).'&' : '' ?>sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $current_page - 1 ?>" class="arrow">‹</a>
            <?php endif; ?>

            <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                <a href="?<?= $selected_genre_slug ? 'genre='.urlencode($selected_genre_slug).'&' : '' ?>sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $i ?>"
                   class="<?= $i == $current_page ? 'active-page' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>

            <?php if ($current_page < $total_pages): ?>
                <a href="?<?= $selected_genre_slug ? 'genre='.urlencode($selected_genre_slug).'&' : '' ?>sort=<?= $current_sort ?>&dir=<?= strtolower($sort_direction) ?>&page=<?= $current_page + 1 ?>" class="arrow">›</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php elseif (empty($preferred_genres)): ?>
    <div class="empty-state-recommended">
        <div class="empty-icon">
            <i class="fas fa-bookmark"></i>
        </div>
        <h2>Нямате избрани жанрове</h2>
        <p>За да получавате препоръки, моля изберете любимите си жанрове в профила.</p>
        <a href="profile.php">← Към профила</a>
    </div>
    <?php else: ?>
    <div class="empty-state-recommended">
        <div class="empty-icon">
            <i class="fas fa-book-open"></i>
        </div>
        <h2>Няма препоръчани книги</h2>
        <p>Все още няма книги в избраните от вас жанрове.<br>Моля, върнете се по-късно.</p>
        <a href="profile.php">← Назад към профила</a>
    </div>
    <?php endif; ?>
</div>

<script>
// ФУНКЦИЯ ЗА ДОБАВЯНЕ В КОШНИЦАТА - за препоръчани
function addToCartRecommended(productId, button) {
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
            
            showSimpleMessage('✓ Книгата е добавена в кошницата!', 'success', 'recommended');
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

// Функция за прости съобщения
function showSimpleMessage(text, type, pageType = 'default') {
    let msg = document.querySelector('.simple-message');
    if (msg) msg.remove();
    
    // Определяне на цвета според типа на страницата
    let bgColor;
    
    if (type === 'success') {
        if (pageType === 'recommended') {
            bgColor = '#9C27B0'; // Лилав за препоръчани
        } else {
            bgColor = '#4CAF50'; // Зелен по подразбиране
        }
    } else if (type === 'error') {
        bgColor = '#f44336'; // Червен за грешки
    } else if (type === 'info') {
        bgColor = '#2196F3'; // Син за информация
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

// ФУНКЦИЯ ЗА ДОБАВЯНЕ В ЛЮБИМИ (Препоръчани)
function addToWishlistRecommended(bookId, button) {
    if (!button) return;
    
    // Проверка дали потребителят е влязъл
    <?php if (!isset($_SESSION['user_id'])): ?>
        showSimpleMessage('Моля, влезте в профила си за да добавите в любими!', 'info', 'recommended');
        return;
    <?php endif; ?>
    
    const isAdded = button.classList.contains('added');
    const originalIcon = button.innerHTML;
    
    if (isAdded) {
        // Премахване от любими
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;
        removeFromWishlistRecommended(bookId, button, originalIcon);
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
                showSimpleMessage('✓ Книгата е добавена в любими!', 'success', 'recommended');
                
                const wishlistCount = document.getElementById('wishlist-count');
                if (wishlistCount) {
                    let current = parseInt(wishlistCount.textContent) || 0;
                    wishlistCount.textContent = current + 1;
                }
            } else {
                button.innerHTML = originalIcon;
                showSimpleMessage('✗ ' + (data.message || 'Грешка при добавяне'), 'error', 'recommended');
            }
        })
        .catch(error => {
            console.error('Грешка:', error);
            button.disabled = false;
            button.innerHTML = originalIcon;
            showSimpleMessage('✗ Възникна грешка', 'error', 'recommended');
        });
    }
}

// ФУНКЦИЯ ЗА ПРЕМАХВАНЕ ОТ ЛЮБИМИ (Препоръчани)
function removeFromWishlistRecommended(bookId, button, originalIcon) {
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
            showSimpleMessage('✓ Книгата е премахната от любими', 'success', 'recommended');
            
            const wishlistCount = document.getElementById('wishlist-count');
            if (wishlistCount) {
                let current = parseInt(wishlistCount.textContent) || 0;
                if (current > 0) {
                    wishlistCount.textContent = current - 1;
                }
            }
        } else {
            button.innerHTML = originalIcon;
            showSimpleMessage('✗ ' + (data.message || 'Грешка при премахване'), 'error', 'recommended');
        }
    })
    .catch(error => {
        console.error('Грешка:', error);
        button.disabled = false;
        button.innerHTML = originalIcon;
        showSimpleMessage('✗ Възникна грешка', 'error', 'recommended');
    });
}

// ФУНКЦИЯ ЗА ПРОВЕРКА ДАЛИ КНИГА Е В ЛЮБИМИ (за Препоръчани)
function checkWishlistStatusRecommended() {
    <?php if (isset($_SESSION['user_id'])): ?>
    const bookIds = [];
    document.querySelectorAll('.add-to-wishlist-btn-recommended').forEach(btn => {
        const match = btn.getAttribute('onclick')?.match(/addToWishlistRecommended\((\d+)/);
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
                    const btn = document.querySelector(`[onclick*="addToWishlistRecommended(${bookId}"]`);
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
    checkWishlistStatusRecommended();
});
</script>

<?php
if (isset($stmt)) {
    $stmt->close();
}
include 'footer.php';
?>