<?php
// catalog.php - Каталог фильмов с пагинацией (только импортированные фильмы)
require_once 'php/config.php';

// ==========================================
// ПОЛУЧАЕМ ПАРАМЕТРЫ ИЗ URL
// ==========================================
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$genre = isset($_GET['genre']) ? intval($_GET['genre']) : 0;
$rating = isset($_GET['rating']) ? floatval($_GET['rating']) : 0;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id_desc';

// Количество фильмов на странице
$per_page = 6;

// ==========================================
// СТРОИМ SQL ЗАПРОС С ФИЛЬТРАЦИЕЙ
// ==========================================
$where = [];
$params = [];

// Поиск по названию (только импортированные)
if (!empty($search)) {
    $where[] = "m.title LIKE ?";
    $params[] = "%" . $search . "%";
}

// Фильтр по жанру
if ($genre > 0) {
    $where[] = "m.genre_id = ?";
    $params[] = $genre;
}

// Фильтр по рейтингу
if ($rating > 0) {
    $where[] = "m.rating >= ?";
    $params[] = $rating;
}

// Сортировка
switch ($sort) {
    case 'title_asc':
        $order_by = "m.title ASC";
        break;
    case 'title_desc':
        $order_by = "m.title DESC";
        break;
    case 'year_asc':
        $order_by = "m.year ASC";
        break;
    case 'year_desc':
        $order_by = "m.year DESC";
        break;
    case 'rating_asc':
        $order_by = "m.rating ASC";
        break;
    case 'rating_desc':
        $order_by = "m.rating DESC";
        break;
    default:
        $order_by = "m.id DESC";
}

// Строим WHERE (если есть условия)
$where_sql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// ==========================================
// ПОЛУЧАЕМ ВСЕГО ФИЛЬМОВ (для пагинации)
// ==========================================
$count_sql = "SELECT COUNT(*) as total FROM movies m LEFT JOIN genres g ON m.genre_id = g.id $where_sql";
$stmt = $pdo->prepare($count_sql);
$stmt->execute($params);
$total = $stmt->fetch()['total'];

// Вычисляем общее количество страниц
$total_pages = ceil($total / $per_page);
if ($page > $total_pages && $total_pages > 0) {
    $page = $total_pages;
}
if ($page < 1) {
    $page = 1;
}

// Смещение для LIMIT
$offset = ($page - 1) * $per_page;

// ==========================================
// ПОЛУЧАЕМ ФИЛЬМЫ ДЛЯ ТЕКУЩЕЙ СТРАНИЦЫ
// ==========================================
$sql = "
    SELECT m.*, g.name as genre_name 
    FROM movies m 
    LEFT JOIN genres g ON m.genre_id = g.id 
    $where_sql 
    ORDER BY $order_by 
    LIMIT $per_page OFFSET $offset
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$movies = $stmt->fetchAll();

// ==========================================
// ПОЛУЧАЕМ ВСЕ ЖАНРЫ ДЛЯ ФИЛЬТРА
// ==========================================
$genres = $pdo->query("SELECT * FROM genres ORDER BY name")->fetchAll();

// ==========================================
// ВЫЧИСЛЯЕМ ДИАПАЗОН СТРАНИЦ ДЛЯ ПАГИНАЦИИ
// ==========================================
$start_page = max(1, $page - 2);
$end_page = min($total_pages, $page + 2);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineMate — Каталог</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        :root {
            --bg: #05060f;
            --card: #0f111a;
            --gold: #ffc107;
            --text: #ffffff;
            --muted: #a0a0b0;
            --sidebar-gray: #b8b8c5;
            --border-light: #252836;
        }

        body {
            background: var(--bg);
            color: white;
        }

        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        .side-menu {
            width: 260px;
            background: var(--sidebar-gray);
            color: #111;
            padding: 32px 24px;
            flex-shrink: 0;
        }

        .logo {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }

        .logo:hover {
            opacity: 0.8;
        }

        .nav-list {
            list-style: none;
        }

        .nav-list li {
            margin: 22px 0;
            font-size: 18px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 12px;
            margin-left: -12px;
        }

        .nav-list li:hover {
            color: #000;
            font-weight: 700;
            background: rgba(0,0,0,0.1);
        }

        .nav-list li a {
            text-decoration: none;
            color: inherit;
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
        }

        .nav-list li.active {
            color: #000;
            font-weight: 700;
            background: rgba(0,0,0,0.15);
        }

        .content-area {
            flex: 1;
            padding: 36px 48px;
            overflow-y: auto;
            max-height: 100vh;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        .project-contacts {
            font-size: 20px;
            font-weight: 500;
            color: #ddd;
        }

        .right-links {
            display: flex;
            gap: 32px;
            align-items: center;
        }

        .right-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
            padding: 8px 12px;
            border-radius: 8px;
        }

        .right-links a:hover {
            color: var(--gold);
            background: rgba(255, 193, 7, 0.1);
        }

        .right-links a.active {
            color: var(--gold);
        }

        .hero {
            max-width: 1200px;
            margin: 30px auto;
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 80px;
            align-items: center;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .hero p {
            color: var(--muted);
            margin-bottom: 20px;
        }

        .search {
            width: 100%;
            max-width: 400px;
            background: transparent;
            border: 2px solid var(--gold);
            color: white;
            padding: 12px 18px;
            border-radius: 40px;
            outline: none;
        }

        .search:focus {
            border-color: #ffd700;
            box-shadow: 0 0 8px rgba(255, 193, 7, 0.3);
        }

        .hero img {
            width: 100%;
            border-radius: 8px;
        }

        /* ===== ФИЛЬТРЫ ===== */
        .filters {
            max-width: 1200px;
            margin: 0 auto 30px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
            background: var(--card);
            padding: 20px 25px;
            border-radius: 12px;
            border: 1px solid var(--border-light);
        }

        .filters select,
        .filters input {
            padding: 10px 15px;
            background: #1a1a2e;
            border: 1px solid var(--border-light);
            border-radius: 8px;
            color: white;
            font-size: 14px;
            outline: none;
            min-width: 150px;
        }

        .filters select:focus,
        .filters input:focus {
            border-color: var(--gold);
        }

        .filters label {
            color: var(--muted);
            font-size: 14px;
        }

        .filters .btn-reset {
            padding: 10px 20px;
            background: transparent;
            border: 1px solid #dc3545;
            border-radius: 8px;
            color: #dc3545;
            cursor: pointer;
            font-weight: 600;
            transition: 0.2s;
            margin-left: auto;
        }

        .filters .btn-reset:hover {
            background: #dc3545;
            color: #fff;
        }

        .filters .btn-apply {
            padding: 10px 25px;
            background: var(--gold);
            border: none;
            border-radius: 8px;
            color: #111;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .filters .btn-apply:hover {
            background: #e0a800;
        }

        /* ===== КАТАЛОГ ===== */
        .catalog {
            max-width: 1200px;
            margin: 0 auto;
        }

        .movies-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .movie-card {
            cursor: pointer;
            transition: .25s;
            background: var(--card);
            border: 1px solid var(--border-light);
            border-radius: 12px;
            overflow: hidden;
        }

        .movie-card:hover {
            transform: translateY(-6px);
            border-color: var(--gold);
            box-shadow: 0 20px 28px -12px black;
        }

        .movie-card img {
            width: 100%;
            aspect-ratio: 2/3;
            object-fit: cover;
        }

        .movie-card .info {
            padding: 14px;
        }

        .movie-card .title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .movie-card .meta {
            color: #bdbdcf;
            font-size: 13px;
        }

        .movie-card .meta span {
            color: var(--gold);
        }

        .movie-card .genre-tag {
            display: inline-block;
            background: rgba(255, 193, 7, 0.15);
            color: var(--gold);
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 11px;
            margin-top: 6px;
        }

        .no-results {
            grid-column: 1/-1;
            text-align: center;
            padding: 60px;
            color: var(--muted);
        }

        /* ===== ПАГИНАЦИЯ ===== */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin: 40px 0 20px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            background: var(--card);
            border: 1px solid var(--border-light);
            transition: 0.2s;
            font-size: 14px;
        }

        .pagination a:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .pagination .active {
            background: var(--gold);
            color: #111;
            border-color: var(--gold);
        }

        .pagination .disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        /* ===== OMDB ===== */
        .omdb-section {
            max-width: 1200px;
            margin: 40px auto;
            padding: 24px;
            background: #0f111a;
            border-radius: 16px;
            border: 1px solid #252836;
        }

        .omdb-section h3 {
            color: var(--gold);
            margin-bottom: 15px;
        }

        .omdb-section .search-row {
            display: flex;
            gap: 15px;
        }

        .omdb-section .search-row input {
            flex: 1;
            padding: 12px;
            background: #1a1a2e;
            border: 1px solid #252836;
            border-radius: 8px;
            color: #fff;
        }

        .omdb-section .search-row input:focus {
            outline: none;
            border-color: var(--gold);
        }

        .omdb-btn {
            padding: 12px 24px;
            background: var(--gold);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            color: #111;
        }

        .omdb-btn:hover {
            background: #e0a800;
        }

        .omdb-results {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 20px;
        }

        .omdb-item {
            background: #1a1a2e;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            border: 1px solid #252836;
            transition: 0.2s;
        }

        .omdb-item:hover {
            border-color: var(--gold);
            transform: translateY(-3px);
        }

        .omdb-item img {
            width: 100%;
            aspect-ratio: 2/3;
            object-fit: cover;
            border-radius: 8px;
        }

        .omdb-item h4 {
            margin: 10px 0 5px;
            font-size: 14px;
        }

        .omdb-item p {
            color: #888;
            font-size: 13px;
        }

        .import-btn {
            margin-top: 10px;
            padding: 5px 15px;
            background: var(--gold);
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            color: #111;
        }

        .import-btn:hover {
            background: #e0a800;
        }

        .footer {
            margin-top: 80px;
            border-top: 1px solid #202330;
            padding: 25px;
            text-align: center;
            color: #777;
            font-size: 13px;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 32px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: #888;
            text-decoration: none;
            transition: 0.2s;
        }

        .footer-links a:hover {
            color: var(--gold);
        }

        @media(max-width: 1024px) {
            .movies-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .omdb-results {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 900px) {
            .side-menu { display: none; }
            .hero {
                grid-template-columns: 1fr;
                text-align: center;
                padding: 0 20px;
            }
            .hero img {
                max-width: 300px;
                margin: auto;
            }
            .search {
                width: 100%;
            }
            .top-bar {
                flex-direction: column;
                align-items: center;
            }
            .right-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 16px;
            }
            .filters {
                flex-direction: column;
                align-items: stretch;
            }
            .filters .btn-reset {
                margin-left: 0;
            }
        }

        @media(max-width: 600px) {
            .movies-grid {
                grid-template-columns: 1fr;
            }
            .omdb-results {
                grid-template-columns: 1fr;
            }
            .hero h1 {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>

<div class="app-layout">
    <aside class="side-menu">
        <div class="logo" onclick="location.href='index.php'">🎬 CineMate</div>
        <ul class="nav-list">
            <li><a href="index.php">🏠 Главная</a></li>
            <li class="active"><a href="catalog.php">🎬 Каталог</a></li>
            <li><a href="movie.php">🎞 Карточка</a></li>
            <li><a href="profile.php">👤 Профиль</a></li>
            <li><a href="community.php">💬 Сообщество</a></li>
            <li><a href="login.php">🔑 Вход</a></li>
        </ul>
    </aside>

    <main class="content-area">
        <div class="top-bar">
            <div class="project-contacts">О проекте · Контакты</div>
            <div class="right-links">
                <a href="index.php">Главная</a>
                <a href="catalog.php" class="active">Каталог</a>
                <a href="movie.php">Карточка</a>
                <a href="profile.php">Профиль</a>
                <a href="community.php">Сообщество</a>
                <a href="login.php">Вход</a>
            </div>
        </div>

        <!-- HERO -->
        <section class="hero">
            <div>
                <h1>Каталог фильмов</h1>
                <p>Найдите фильм по жанру, рейтингу или названию</p>
                <form method="GET" action="">
                    <input class="search" type="text" name="search" placeholder="Поиск фильма..." value="<?= htmlspecialchars($search) ?>">
                </form>
            </div>
            <img src="assets/images/cinemate-cover.jpg" alt="poster">
        </section>

        <!-- ФИЛЬТРЫ -->
        <div class="filters">
            <form method="GET" action="" style="display:flex; flex-wrap:wrap; gap:15px; align-items:center; width:100%;">
                <?php if (!empty($search)): ?>
                    <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                <?php endif; ?>

                <label>Жанр:</label>
                <select name="genre">
                    <option value="0">Все жанры</option>
                    <?php foreach ($genres as $g): ?>
                        <option value="<?= $g['id'] ?>" <?= $genre == $g['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($g['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Рейтинг:</label>
                <select name="rating">
                    <option value="0">Любой</option>
                    <option value="7" <?= $rating >= 7 && $rating < 8 ? 'selected' : '' ?>>7+ ★</option>
                    <option value="8" <?= $rating >= 8 && $rating < 9 ? 'selected' : '' ?>>8+ ★</option>
                    <option value="9" <?= $rating >= 9 ? 'selected' : '' ?>>9+ ★</option>
                </select>

                <label>Сортировка:</label>
                <select name="sort">
                    <option value="id_desc" <?= $sort == 'id_desc' ? 'selected' : '' ?>>Новые</option>
                    <option value="title_asc" <?= $sort == 'title_asc' ? 'selected' : '' ?>>Название (А-Я)</option>
                    <option value="title_desc" <?= $sort == 'title_desc' ? 'selected' : '' ?>>Название (Я-А)</option>
                    <option value="year_desc" <?= $sort == 'year_desc' ? 'selected' : '' ?>>Год (новые)</option>
                    <option value="year_asc" <?= $sort == 'year_asc' ? 'selected' : '' ?>>Год (старые)</option>
                    <option value="rating_desc" <?= $sort == 'rating_desc' ? 'selected' : '' ?>>Рейтинг (высокий)</option>
                    <option value="rating_asc" <?= $sort == 'rating_asc' ? 'selected' : '' ?>>Рейтинг (низкий)</option>
                </select>

                <button type="submit" class="btn-apply">Применить</button>
                <a href="catalog.php" class="btn-reset">Сбросить</a>
            </form>
        </div>

        <!-- КАТАЛОГ -->
        <section class="catalog">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
                <span style="color: var(--muted); font-size:14px;">
                    Найдено: <span style="color: var(--gold); font-weight:700;"><?= $total ?></span> фильмов
                    <?php if ($total_pages > 1): ?>
                        (стр. <?= $page ?> из <?= $total_pages ?>)
                    <?php endif; ?>
                </span>
            </div>

            <div class="movies-grid">
                <?php if (empty($movies)): ?>
                    <div class="no-results">
                        <div style="font-size:48px; margin-bottom:15px;">🎞️</div>
                        <h3>Фильмы не найдены</h3>
                        <p style="color:#888; margin-top:10px;">Попробуйте изменить параметры поиска или фильтрации</p>
                        <p style="color:#555; margin-top:5px; font-size:13px;">Или импортируйте фильмы через OMDB на главной странице</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($movies as $movie): ?>
                        <div class="movie-card" onclick="location.href='movie.php?id=<?= $movie['id'] ?>'">
                            <img src="<?= !empty($movie['poster']) ? htmlspecialchars($movie['poster']) : 'https://via.placeholder.com/400x600?text=' . urlencode($movie['title']) ?>" 
                                 alt="<?= htmlspecialchars($movie['title']) ?>">
                            <div class="info">
                                <div class="title"><?= htmlspecialchars($movie['title']) ?></div>
                                <div class="meta">
                                    <?= $movie['year'] ?? '—' ?> • 
                                    <span><?= $movie['rating'] ?? '0' ?></span> ⭐
                                </div>
                                <?php if (!empty($movie['genre_name'])): ?>
                                    <span class="genre-tag"><?= htmlspecialchars($movie['genre_name']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- ===== ПАГИНАЦИЯ ===== -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <!-- Назад -->
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= $genre ? '&genre=' . $genre : '' ?><?= $rating ? '&rating=' . $rating : '' ?><?= $sort != 'id_desc' ? '&sort=' . $sort : '' ?>">
                            ◀ Назад
                        </a>
                    <?php else: ?>
                        <span class="disabled">◀ Назад</span>
                    <?php endif; ?>

                    <?php if ($start_page > 1): ?>
                        <a href="?page=1<?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= $genre ? '&genre=' . $genre : '' ?><?= $rating ? '&rating=' . $rating : '' ?><?= $sort != 'id_desc' ? '&sort=' . $sort : '' ?>">1</a>
                        <?php if ($start_page > 2): ?>
                            <span class="disabled">…</span>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                        <a href="?page=<?= $i ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= $genre ? '&genre=' . $genre : '' ?><?= $rating ? '&rating=' . $rating : '' ?><?= $sort != 'id_desc' ? '&sort=' . $sort : '' ?>" 
                           class="<?= $i == $page ? 'active' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($end_page < $total_pages): ?>
                        <?php if ($end_page < $total_pages - 1): ?>
                            <span class="disabled">…</span>
                        <?php endif; ?>
                        <a href="?page=<?= $total_pages ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= $genre ? '&genre=' . $genre : '' ?><?= $rating ? '&rating=' . $rating : '' ?><?= $sort != 'id_desc' ? '&sort=' . $sort : '' ?>">
                            <?= $total_pages ?>
                        </a>
                    <?php endif; ?>

                    <!-- Вперёд -->
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?= $page + 1 ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= $genre ? '&genre=' . $genre : '' ?><?= $rating ? '&rating=' . $rating : '' ?><?= $sort != 'id_desc' ? '&sort=' . $sort : '' ?>">
                            Вперёд ▶
                        </a>
                    <?php else: ?>
                        <span class="disabled">Вперёд ▶</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- OMDB ИМПОРТ -->
        <div class="omdb-section">
            <h3>🔍 Импорт из OMDB</h3>
            <div class="search-row">
                <input type="text" id="omdbSearch" placeholder="Введите название фильма...">
                <button onclick="searchOMDB()" class="omdb-btn">🔍 Найти</button>
            </div>
            <div id="omdbResults" class="omdb-results"></div>
        </div>

        <footer class="footer">
            <div>© 2026 CineMate</div>
            <div class="footer-links">
                <a href="#">Контакты: support@CineMate.ru</a>
                <a href="#">Политика конфиденциальности</a>
                <a href="#">Пользовательское соглашение</a>
            </div>
        </footer>
    </main>
</div>

<script>
// ==========================================
// OMDB ФУНКЦИИ
// ==========================================
async function searchOMDB() {
    const query = document.getElementById('omdbSearch').value.trim();
    if (!query) return;
    
    const container = document.getElementById('omdbResults');
    container.innerHTML = '<p style="color: #888; grid-column: 1/-1; text-align: center;">⏳ Поиск...</p>';
    
    try {
        const response = await fetch('php/api/omdb.php?action=search&query=' + encodeURIComponent(query));
        const data = await response.json();
        
        if (data.error) {
            container.innerHTML = `<p style="color: #dc3545; grid-column: 1/-1; text-align: center;">❌ ${data.error}</p>`;
            return;
        }
        
        if (!data.Search) {
            container.innerHTML = '<p style="color: #888; grid-column: 1/-1; text-align: center;">🎞️ Фильмы не найдены</p>';
            return;
        }
        
        container.innerHTML = data.Search.map(movie => `
            <div class="omdb-item">
                <img src="${movie.Poster !== 'N/A' ? movie.Poster : 'https://via.placeholder.com/300x450'}" alt="${movie.Title}">
                <h4>${movie.Title}</h4>
                <p>${movie.Year}</p>
                <button onclick="importMovie('${movie.imdbID}')" class="import-btn">📥 Импорт</button>
            </div>
        `).join('');
    } catch (error) {
        container.innerHTML = `<p style="color: #dc3545; grid-column: 1/-1; text-align: center;">❌ Ошибка: ${error.message}</p>`;
    }
}

async function importMovie(imdbId) {
    if (!confirm('Импортировать фильм?')) return;
    
    const formData = new FormData();
    formData.append('action', 'import');
    formData.append('imdb_id', imdbId);
    
    try {
        const response = await fetch('php/api/omdb.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.success) {
            alert('✅ Фильм успешно импортирован!');
            location.reload();
        } else {
            alert('❌ Ошибка: ' + (result.error || 'Неизвестная ошибка'));
        }
    } catch (error) {
        alert('❌ Ошибка при импорте фильма');
    }
}

// Поиск по Enter в OMDB
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        const active = document.activeElement;
        if (active && active.id === 'omdbSearch') {
            searchOMDB();
        }
    }
});
</script>

</body>
</html>