<?php
$page_title = 'Всички автори';
include 'header.php';

// Обработка на сортирането
$valid_sort_options = ['name_asc', 'name_desc', 'books_desc', 'books_asc'];
$default_sort = 'name_asc';

$current_sort = isset($_GET['sort']) && in_array($_GET['sort'], $valid_sort_options) ? $_GET['sort'] : $default_sort;

// Определяне на ORDER BY клауза според избраното сортиране
switch ($current_sort) {
    case 'name_desc':
        $order_by = "ORDER BY author DESC";
        break;
    case 'books_desc':
        $order_by = "ORDER BY total_books DESC, author ASC";
        break;
    case 'books_asc':
        $order_by = "ORDER BY total_books ASC, author ASC";
        break;
    case 'name_asc':
    default:
        $order_by = "ORDER BY author ASC";
        break;
}

/* pagination */
$authors_per_page = 50;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) $current_page = 1;
$offset = ($current_page - 1) * $authors_per_page;

/* count authors - взима от двете таблици */
$total_stmt = $conn->prepare("
    SELECT COUNT(DISTINCT author) as total
    FROM (
        SELECT author FROM books
        WHERE author IS NOT NULL AND author != ''
        UNION
        SELECT author FROM upcoming_books
        WHERE author IS NOT NULL AND author != ''
    ) as all_authors
");
$total_stmt->execute();
$total_authors = $total_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_authors / $authors_per_page);

/* fetch authors - взима от двете таблици и брои общо */
$authors_stmt = $conn->prepare("
    SELECT 
        author,
        ((SELECT COUNT(*) FROM books WHERE books.author = all_authors.author) + 
         (SELECT COUNT(*) FROM upcoming_books WHERE upcoming_books.author = all_authors.author)) as total_books
    FROM (
        SELECT author FROM books
        WHERE author IS NOT NULL AND author != ''
        UNION
        SELECT author FROM upcoming_books
        WHERE author IS NOT NULL AND author != ''
    ) as all_authors
    GROUP BY author
    $order_by
    LIMIT ? OFFSET ?
");
$authors_stmt->bind_param("ii", $authors_per_page, $offset);
$authors_stmt->execute();
$authors_result = $authors_stmt->get_result();
?>

<style>
.page-content-authors {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.page-content-authors h1 {
    font-size: 32px;
    margin-bottom: 10px;
    padding-bottom: 15px;
    border-bottom: 3px solid #e60000;
    font-weight: 600;
    text-align: center;
}

/* Панел за сортиране - подобен на изкуство */
.sort-panel-authors {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    margin: 30px 0;
    background: #f8f9fa;
    padding: 15px 20px;
    border-radius: 10px;
    border: 1px solid #e0e0e0;
}

.sort-options-authors {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 15px;
}

.sort-label-authors {
    font-weight: 600;
    color: #555;
    margin-right: 5px;
    font-size: 15px;
}

.sort-buttons-authors {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.sort-btn-authors {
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

.sort-btn-authors:hover {
    background: #f0f0f0;
    border-color: #e60000;
}

.sort-btn-authors.active {
    background: #e60000;
    color: white;
    border-color: #e60000;
}

.sort-btn-authors i {
    font-size: 12px;
}

/* top bar */
.authors-top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 15px 0 25px;
    font-size: 15px;
    color: #555;
    gap: 15px;
    background: #f8f9fa;
    padding: 12px 20px;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
}

/* pagination */
.pagination-authors {
    display: flex;
    gap: 6px;
}

.pagination-authors a,
.pagination-authors span {
    padding: 8px 12px;
    border: 1px solid #ddd;
    text-decoration: none;
    color: #333;
    font-size: 14px;
    border-radius: 5px;
    min-width: 36px;
    text-align: center;
    transition: all 0.3s ease;
}

.pagination-authors a:hover,
.pagination-authors .active {
    background: #e60000;
    color: #fff;
    border-color: #e60000;
}

/* list */
.authors-list {
    columns: 4;
    column-gap: 40px;
    margin-top: 30px;
}

@media (max-width: 1200px) { .authors-list { columns: 3; } }
@media (max-width: 900px)  { .authors-list { columns: 2; } }
@media (max-width: 600px)  { .authors-list { columns: 1; } }

.authors-list ul {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

.authors-list li {
    break-inside: avoid;
    margin-bottom: 12px;
    font-size: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px 8px;
    border-radius: 6px;
    transition: background-color 0.2s ease;
}

.authors-list li:hover {
    background-color: #f8f9fa;
}

.author-name {
    flex: 1;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.book-count {
    font-size: 12px;
    color: #666;
    background: #f5f5f5;
    padding: 3px 10px;
    border-radius: 20px;
    margin-left: 12px;
    white-space: nowrap;
    font-weight: 500;
    border: 1px solid #e0e0e0;
}

.authors-list a {
    color: #111;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s ease;
}

.authors-list a:hover {
    color: #e60000;
    text-decoration: underline;
}

/* Информационен панел */
.info-panel {
    background: #f0f8ff;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
    border-left: 4px solid #e60000;
}

.info-panel strong {
    color: #e60000;
}

/* Празен списък */
.empty-state-authors {
    text-align: center;
    padding: 60px 20px;
    background: #f8f9fa;
    border-radius: 10px;
    margin: 30px 0;
}

.empty-state-authors p {
    color: #666;
    font-size: 16px;
    margin-bottom: 20px;
}

.empty-state-authors a {
    color: #e60000;
    text-decoration: none;
    font-weight: bold;
    border: 2px solid #e60000;
    padding: 10px 30px;
    border-radius: 6px;
    display: inline-block;
    transition: all 0.3s;
}

.empty-state-authors a:hover {
    background: #e60000;
    color: white;
}

/* Адаптивен дизайн */
@media (max-width: 768px) {
    .sort-panel-authors {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
    
    .sort-options-authors {
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
    }
    
    .sort-buttons-authors {
        width: 100%;
    }
    
    .sort-btn-authors {
        flex: 1;
        text-align: center;
        justify-content: center;
    }
    
    .authors-top-bar {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .pagination-authors {
        width: 100%;
        justify-content: center;
    }
    
    .page-content-authors {
        padding: 15px;
    }
}
</style>

<div class="page-content-authors">
    <h1>Всички автори</h1>
    
    <!-- ПАНЕЛ ЗА СОРТИРАНЕ - ЧЕРВЕН (като изкуство) -->
    <div class="sort-panel-authors">
        <div class="sort-options-authors">
            <span class="sort-label-authors">Сортирай по:</span>
            <div class="sort-buttons-authors">
                <a href="?sort=name_asc&page=1" 
                   class="sort-btn-authors <?= $current_sort == 'name_asc' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'name_asc' ? 'background: #e60000; border-color: #e60000;' : '' ?> 
                          <?= $current_sort != 'name_asc' ? 'border-color: #e60000; color: #e60000;' : '' ?>">
                    <i class="fas fa-sort-alpha-down"></i> Автор (А-Я)
                </a>
                
                <a href="?sort=name_desc&page=1" 
                   class="sort-btn-authors <?= $current_sort == 'name_desc' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'name_desc' ? 'background: #e60000; border-color: #e60000;' : '' ?> 
                          <?= $current_sort != 'name_desc' ? 'border-color: #e60000; color: #e60000;' : '' ?>">
                    <i class="fas fa-sort-alpha-up"></i> Автор (Я-А)
                </a>
                
                <a href="?sort=books_desc&page=1" 
                   class="sort-btn-authors <?= $current_sort == 'books_desc' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'books_desc' ? 'background: #e60000; border-color: #e60000;' : '' ?> 
                          <?= $current_sort != 'books_desc' ? 'border-color: #e60000; color: #e60000;' : '' ?>">
                    <i class="fas fa-sort-amount-down"></i> Най-много книги
                </a>
                
                <a href="?sort=books_asc&page=1" 
                   class="sort-btn-authors <?= $current_sort == 'books_asc' ? 'active' : '' ?>"
                   style="<?= $current_sort == 'books_asc' ? 'background: #e60000; border-color: #e60000;' : '' ?> 
                          <?= $current_sort != 'books_asc' ? 'border-color: #e60000; color: #e60000;' : '' ?>">
                    <i class="fas fa-sort-amount-up"></i> Най-малко книги
                </a>
            </div>
        </div>
    </div>
    
    <div class="authors-top-bar">
        <div>
            <strong><?= $total_authors ?></strong> автори общо | 
            Страница <?= $current_page ?> от <?= $total_pages ?> |
            Показване <?= ($offset + 1) ?>–<?= min($offset + $authors_per_page, $total_authors) ?>
        </div>

        <?php if ($total_pages > 1): ?>
        <div class="pagination-authors">
            <?php if ($current_page > 1): ?>
                <a href="?sort=<?= $current_sort ?>&page=<?= $current_page - 1 ?>">&lsaquo;</a>
            <?php endif; ?>

            <?php 
            // Показваме само 5 страници (2 преди, текущата, 2 след)
            $start = max(1, $current_page - 2);
            $end = min($total_pages, $current_page + 2);
            
            for ($i = $start; $i <= $end; $i++): ?>
                <?php if ($i == $current_page): ?>
                    <span class="active"><?= $i ?></span>
                <?php else: ?>
                    <a href="?sort=<?= $current_sort ?>&page=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($current_page < $total_pages): ?>
                <a href="?sort=<?= $current_sort ?>&page=<?= $current_page + 1 ?>">&rsaquo;</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <?php if ($authors_result->num_rows > 0): ?>
    <div class="authors-list">
        <ul>
            <?php while ($row = $authors_result->fetch_assoc()): ?>
                <li>
                    <div class="author-name">
                        <a href="author_books.php?author=<?= urlencode($row['author']) ?>">
                            <?= htmlspecialchars($row['author']) ?>
                        </a>
                    </div>
                    
                    <?php if ($row['total_books'] > 0): ?>
                        <div class="book-count">
                            <?= $row['total_books'] ?> <?= $row['total_books'] == 1 ? 'книга' : 'книги' ?>
                        </div>
                    <?php endif; ?>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>
    
    <?php if ($total_pages > 1): ?>
    <!-- Пагинация отдолу -->
    <div style="margin-top: 40px; text-align: center;">
        <div class="pagination-authors" style="justify-content: center;">
            <?php if ($current_page > 1): ?>
                <a href="?sort=<?= $current_sort ?>&page=<?= $current_page - 1 ?>">&lsaquo;</a>
            <?php endif; ?>

            <?php for ($i = $start; $i <= $end; $i++): ?>
                <?php if ($i == $current_page): ?>
                    <span class="active"><?= $i ?></span>
                <?php else: ?>
                    <a href="?sort=<?= $current_sort ?>&page=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($current_page < $total_pages): ?>
                <a href="?sort=<?= $current_sort ?>&page=<?= $current_page + 1 ?>">&rsaquo;</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <?php else: ?>
    <div class="empty-state-authors">
        <p>Все още няма добавени автори.</p>
        <p>Моля, върнете се по-късно.</p>
        <a href="index.php">← Към началната страница</a>
    </div>
    <?php endif; ?>
</div>

<?php
$authors_stmt->close();
$total_stmt->close();
$conn->close();
include 'footer.php';
?>