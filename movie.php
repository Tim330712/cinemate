<?php
// movie.php - Карточка фильма
require_once 'php/config.php';

// Получаем ID фильма из URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$id) {
    $stmt = $pdo->query("SELECT id FROM movies ORDER BY id DESC LIMIT 1");
    $last = $stmt->fetch();
    $id = $last['id'] ?? 0;
}

// Получаем данные фильма
$movie = null;
if ($id) {
    $stmt = $pdo->prepare("
        SELECT m.*, g.name as genre_name 
        FROM movies m 
        LEFT JOIN genres g ON m.genre_id = g.id 
        WHERE m.id = ?
    ");
    $stmt->execute([$id]);
    $movie = $stmt->fetch();
}

if (!$movie) {
    header("Location: catalog.php");
    exit;
}

// Получаем рецензии
$stmt = $pdo->prepare("
    SELECT r.*, u.username, u.full_name 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.movie_id = ? 
    ORDER BY r.created_at DESC
");
$stmt->execute([$id]);
$reviews = $stmt->fetchAll();

// Средний рейтинг
$stmt = $pdo->prepare("SELECT ROUND(AVG(rating), 1) as avg_rating, COUNT(*) as total FROM reviews WHERE movie_id = ?");
$stmt->execute([$id]);
$rating_stats = $stmt->fetch();

// Проверяем, есть ли фильм в списке пользователя
$in_watchlist = false;
$watchlist_status = '';
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT status FROM watchlist WHERE user_id = ? AND movie_id = ?");
    $stmt->execute([$_SESSION['user_id'], $id]);
    $wl = $stmt->fetch();
    if ($wl) {
        $in_watchlist = true;
        $watchlist_status = $wl['status'];
    }
}

// Проверял ли пользователь уже этот фильм
$user_reviewed = false;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT id FROM reviews WHERE user_id = ? AND movie_id = ?");
    $stmt->execute([$_SESSION['user_id'], $id]);
    if ($stmt->fetch()) {
        $user_reviewed = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineMate — <?= htmlspecialchars($movie['title']) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        :root {
            --bg-dark: #05060f;
            --card-bg: #0f111a;
            --gold: #ffc107;
            --text-white: #ffffff;
            --text-muted: #b0b0b0;
            --sidebar-gray: #b8b8c5;
            --border-light: #252836;
        }

        body {
            background: var(--bg-dark);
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
            margin-bottom: 50px;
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

        .movie-layout {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 60px;
            margin-bottom: 60px;
            max-width: 1200px;
            margin: 0 auto 60px;
        }

        .poster img {
            width: 100%;
            border-radius: 12px;
        }

        .poster-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 15px;
        }

        .poster-actions .btn {
            padding: 12px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            font-size: 14px;
        }

        .btn-watch {
            background: var(--gold);
            color: #111;
        }

        .btn-watch:hover {
            background: #e0a800;
        }

        .btn-watched {
            background: #198754;
            color: #fff;
        }

        .btn-watched:hover {
            background: #157347;
        }

        .btn-review {
            background: #0d6efd;
            color: #fff;
        }

        .btn-review:hover {
            background: #0b5ed7;
        }

        /* ===== СПИСКИ ПРОСМОТРА ===== */
        .watchlist-controls {
            position: relative;
            width: 100%;
        }

        .watchlist-controls .btn-watchlist {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            font-size: 14px;
            background: #0d6efd;
            color: #fff;
        }

        .watchlist-controls .btn-watchlist:hover {
            background: #0b5ed7;
        }

        .watchlist-menu {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #0f111a;
            border: 1px solid #252836;
            border-radius: 8px;
            margin-top: 5px;
            z-index: 100;
            overflow: hidden;
        }

        .watchlist-menu-item {
            padding: 10px 15px;
            cursor: pointer;
            transition: 0.2s;
            border-bottom: 1px solid #1a1a2e;
            color: #fff;
            font-size: 14px;
        }

        .watchlist-menu-item:hover {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }

        .watchlist-menu-item.remove {
            color: #dc3545;
            border-top: 1px solid #252836;
        }

        .watchlist-menu-item.remove:hover {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .movie-info h1 {
            font-size: 52px;
            margin-bottom: 10px;
        }

        .movie-sub {
            color: #bdbdcf;
            margin-bottom: 25px;
            font-size: 18px;
        }

        .movie-stats {
            display: flex;
            gap: 30px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .movie-stats .stat {
            background: var(--card-bg);
            padding: 10px 20px;
            border-radius: 8px;
            border: 1px solid var(--border-light);
        }

        .movie-stats .stat span {
            color: var(--gold);
            font-weight: 700;
        }

        .movie-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .info-card {
            background: #23242c;
            padding: 25px;
            border-radius: 8px;
            min-height: 200px;
        }

        .info-card h3 {
            margin-bottom: 15px;
            color: var(--gold);
        }

        .info-card p {
            color: #ccc;
            font-size: 14px;
            line-height: 1.6;
        }

        .info-card .label {
            color: #888;
            font-weight: 300;
        }

        .reviews-section {
            max-width: 1200px;
            margin: 0 auto 60px;
        }

        .reviews-section h2 {
            font-size: 32px;
            margin-bottom: 25px;
            color: var(--gold);
        }

        .review-form {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 12px;
            border: 1px solid var(--border-light);
            margin-bottom: 30px;
        }

        .review-form h3 {
            color: var(--gold);
            margin-bottom: 15px;
        }

        .review-form .form-group {
            margin-bottom: 15px;
        }

        .review-form .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #ddd;
        }

        .review-form .form-group input,
        .review-form .form-group textarea {
            width: 100%;
            padding: 10px;
            background: #1a1a2e;
            border: 1px solid var(--border-light);
            border-radius: 8px;
            color: #fff;
            font-size: 14px;
        }

        .review-form .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .review-form .form-group input:focus,
        .review-form .form-group textarea:focus {
            outline: none;
            border-color: var(--gold);
        }

        .review-form .btn-submit {
            padding: 10px 30px;
            background: var(--gold);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            color: #111;
            transition: 0.2s;
        }

        .review-form .btn-submit:hover {
            background: #e0a800;
        }

        .review-item {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid var(--border-light);
            margin-bottom: 15px;
        }

        .review-item .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .review-item .review-user {
            font-weight: 700;
            font-size: 16px;
        }

        .review-item .review-rating {
            color: var(--gold);
            font-weight: 700;
        }

        .review-item .review-text {
            color: #ccc;
            line-height: 1.6;
        }

        .review-item .review-date {
            color: #666;
            font-size: 12px;
            margin-top: 8px;
        }

        /* ===== РЕДАКТИРОВАНИЕ РЕЦЕНЗИИ ===== */
        .review-edit {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #252836;
        }

        .review-edit .form-group {
            margin-bottom: 10px;
        }

        .review-edit .form-group label {
            display: block;
            margin-bottom: 3px;
            color: #ddd;
            font-size: 13px;
        }

        .review-edit .form-group input,
        .review-edit .form-group textarea {
            width: 100%;
            padding: 8px 12px;
            background: #1a1a2e;
            border: 1px solid #252836;
            border-radius: 6px;
            color: #fff;
            font-size: 13px;
        }

        .review-edit .btn-submit {
            padding: 6px 20px;
            background: var(--gold);
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            color: #111;
            font-size: 13px;
        }

        .review-edit .btn-submit:hover {
            background: #e0a800;
        }

        .btn-action {
            background: transparent;
            border: none;
            color: #888;
            cursor: pointer;
            font-size: 16px;
            padding: 0 4px;
            transition: 0.2s;
        }

        .btn-action:hover {
            color: var(--gold);
        }

        /* ===== КНОПКИ ДЕЙСТВИЙ РЕЦЕНЗИИ ===== */
        .review-actions {
            display: flex;
            gap: 20px;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #1a1a2e;
        }

        .review-actions button {
            background: transparent;
            border: none;
            color: #888;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .review-actions button:hover {
            color: var(--gold);
        }

        .review-actions .like-btn.liked {
            color: #ff4757;
        }

        /* ===== КОММЕНТАРИИ ===== */
        .comments-section {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #252836;
        }

        .comment-item {
            padding: 8px 0;
            border-bottom: 1px solid #1a1a2e;
        }

        .comment-item:last-child {
            border-bottom: none;
        }

        .comment-item .comment-author {
            color: var(--gold);
            font-weight: 600;
            font-size: 13px;
        }

        .comment-item .comment-date {
            color: #666;
            font-size: 11px;
            margin-left: 10px;
        }

        .comment-item .comment-text {
            color: #ccc;
            font-size: 13px;
            margin-top: 3px;
        }

        .comment-form {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .comment-form input {
            flex: 1;
            padding: 8px 12px;
            background: #1a1a2e;
            border: 1px solid #252836;
            border-radius: 8px;
            color: #fff;
            font-size: 13px;
        }

        .comment-form input:focus {
            outline: none;
            border-color: var(--gold);
        }

        .comment-form button {
            padding: 8px 16px;
            background: var(--gold);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            color: #111;
            font-size: 13px;
            transition: 0.2s;
        }

        .comment-form button:hover {
            background: #e0a800;
        }

        .review-empty {
            color: #888;
            text-align: center;
            padding: 40px;
        }

        .message-success {
            background: #198754;
            color: #fff;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            display: none;
        }

        .message-error {
            background: #dc3545;
            color: #fff;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            display: none;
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

        /* ===== УВЕДОМЛЕНИЯ ===== */
        .notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 8px;
            font-weight: 600;
            z-index: 9999;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
            animation: slideIn 0.3s ease;
            max-width: 400px;
            color: #fff;
        }

        .notification-success {
            background: #198754;
        }

        .notification-error {
            background: #dc3545;
        }

        .notification-info {
            background: #0d6efd;
        }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @media(max-width:900px) {
            .side-menu { display: none; }
            .movie-layout {
                grid-template-columns: 1fr;
                padding: 0 20px;
            }
            .movie-cards { grid-template-columns: 1fr; }
            .movie-info h1 { font-size: 36px; }
            .top-bar {
                flex-direction: column;
                align-items: center;
            }
            .right-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 16px;
            }
            .movie-stats {
                gap: 10px;
            }
            .movie-stats .stat {
                padding: 6px 12px;
                font-size: 13px;
            }
            .review-actions {
                flex-wrap: wrap;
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
            <li><a href="catalog.php">🎬 Каталог</a></li>
            <li class="active"><a href="movie.php?id=<?= $id ?>">🎞 Карточка</a></li>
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
                <a href="catalog.php">Каталог</a>
                <a href="movie.php?id=<?= $id ?>" class="active">Карточка</a>
                <a href="profile.php">Профиль</a>
                <a href="community.php">Сообщество</a>
                <a href="login.php">Вход</a>
            </div>
        </div>

        <!-- ===== КАРТОЧКА ФИЛЬМА ===== -->
        <section class="movie-layout">
            <div class="poster">
                <img src="<?= !empty($movie['poster']) ? htmlspecialchars($movie['poster']) : 'https://via.placeholder.com/500x750?text=' . urlencode($movie['title']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
                
                <div class="poster-actions">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- Кнопки управления списком -->
                        <div class="watchlist-controls">
                            <button class="btn btn-watchlist" onclick="showWatchlistMenu(<?= $id ?>)" id="watchlistBtn">
                                <?php if ($in_watchlist): ?>
                                    <?php if ($watchlist_status === 'watched'): ?>
                                        ✅ Просмотрено
                                    <?php elseif ($watchlist_status === 'watching'): ?>
                                        ▶️ Смотрю
                                    <?php else: ?>
                                        📝 Буду смотреть
                                    <?php endif; ?>
                                <?php else: ?>
                                    📝 Добавить в список
                                <?php endif; ?>
                            </button>
                            
                            <!-- Меню статусов -->
                            <div class="watchlist-menu" id="watchlistMenu" style="display: none;">
                                <div class="watchlist-menu-item" onclick="updateWatchlist(<?= $id ?>, 'plan_to_watch')">
                                    📝 Буду смотреть
                                </div>
                                <div class="watchlist-menu-item" onclick="updateWatchlist(<?= $id ?>, 'watching')">
                                    ▶️ Смотрю
                                </div>
                                <div class="watchlist-menu-item" onclick="updateWatchlist(<?= $id ?>, 'watched')">
                                    ✅ Просмотрено
                                </div>
                                <?php if ($in_watchlist): ?>
                                    <div class="watchlist-menu-item remove" onclick="removeFromWatchlist(<?= $id ?>)">
                                        🗑️ Удалить из списка
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Кнопка "Просмотрено" (быстрый доступ) -->
                        <button class="btn btn-watched" onclick="quickMarkWatched(<?= $id ?>)">
                            ✅ Просмотрено
                        </button>
                    <?php else: ?>
                        <button class="btn btn-watch" onclick="location.href='login.php'">🔑 Войдите, чтобы добавить в список</button>
                    <?php endif; ?>
                </div>
            </div>

            <div class="movie-info">
                <h1><?= htmlspecialchars($movie['title']) ?></h1>
                
                <div class="movie-sub">
                    <?php if ($movie['original_title'] && $movie['original_title'] != $movie['title']): ?>
                        <?= htmlspecialchars($movie['original_title']) ?>
                    <?php endif; ?>
                </div>

                <div class="movie-stats">
                    <div class="stat">⭐ Рейтинг: <span><?= $movie['rating'] ?? 'Нет' ?></span></div>
                    <div class="stat">📅 Год: <span><?= $movie['year'] ?? 'Не указан' ?></span></div>
                    <div class="stat">🎭 Жанр: <span><?= htmlspecialchars($movie['genre_name'] ?? 'Без жанра') ?></span></div>
                    <div class="stat">📝 Рецензий: <span><?= $rating_stats['total'] ?? 0 ?></span></div>
                    <?php if ($rating_stats['avg_rating'] ?? 0): ?>
                        <div class="stat">⭐ Средняя оценка: <span><?= $rating_stats['avg_rating'] ?></span></div>
                    <?php endif; ?>
                </div>

                <div class="movie-cards">
                    <div class="info-card">
                        <h3>📖 Описание</h3>
                        <p><?= nl2br(htmlspecialchars($movie['description'] ?? 'Нет описания')) ?></p>
                    </div>
                    <div class="info-card">
                        <h3>📋 Информация</h3>
                        <p>
                            <?php if (!empty($movie['director'])): ?>
                                <span class="label">Режиссёр:</span> <?= htmlspecialchars($movie['director']) ?><br>
                            <?php endif; ?>
                            <?php if (!empty($movie['actors'])): ?>
                                <span class="label">Актёры:</span> <?= htmlspecialchars($movie['actors']) ?><br>
                            <?php endif; ?>
                            <?php if (!empty($movie['duration'])): ?>
                                <span class="label">Длительность:</span> <?= $movie['duration'] ?> мин.<br>
                            <?php endif; ?>
                            <?php if (!empty($movie['country'])): ?>
                                <span class="label">Страна:</span> <?= htmlspecialchars($movie['country']) ?><br>
                            <?php endif; ?>
                            <?php if (!empty($movie['imdb_id'])): ?>
                                <span class="label">IMDB:</span> 
                                <a href="https://www.imdb.com/title/<?= htmlspecialchars($movie['imdb_id']) ?>" target="_blank" style="color: var(--gold);">
                                    <?= htmlspecialchars($movie['imdb_id']) ?>
                                </a>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== РЕЦЕНЗИИ ===== -->
        <section class="reviews-section">
            <h2>📝 Рецензии (<?= $rating_stats['total'] ?? 0 ?>)</h2>

            <!-- Форма рецензии -->
            <?php if (isset($_SESSION['user_id']) && !$user_reviewed): ?>
                <div class="review-form" id="reviewForm">
                    <h3>✍️ Написать рецензию</h3>
                    <div id="reviewMessage"></div>
                    <div class="form-group">
                        <label>Оценка (0-10)</label>
                        <input type="number" id="ratingInput" min="0" max="10" step="0.1" placeholder="8.5">
                    </div>
                    <div class="form-group">
                        <label>Текст рецензии</label>
                        <textarea id="reviewText" placeholder="Поделитесь своим мнением о фильме..."></textarea>
                    </div>
                    <button class="btn-submit" onclick="submitReview(<?= $id ?>)">📤 Отправить</button>
                </div>
            <?php elseif (isset($_SESSION['user_id']) && $user_reviewed): ?>
                <div style="background: var(--card-bg); padding: 15px; border-radius: 8px; border: 1px solid var(--border-light); margin-bottom: 20px; color: var(--gold);">
                    ✅ Вы уже оценили этот фильм
                </div>
            <?php else: ?>
                <div style="background: var(--card-bg); padding: 15px; border-radius: 8px; border: 1px solid var(--border-light); margin-bottom: 20px; color: #888;">
                    🔑 <a href="login.php" style="color: var(--gold);">Войдите</a>, чтобы написать рецензию
                </div>
            <?php endif; ?>

            <!-- Список рецензий -->
            <?php if (empty($reviews)): ?>
                <div class="review-empty">🎞️ Пока нет рецензий. Будьте первым!</div>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="review-item" id="review-<?= $review['id'] ?>">
                        <!-- Шапка рецензии -->
                        <div class="review-header">
                            <div>
                                <span class="review-user">👤 <?= htmlspecialchars($review['username'] ?? $review['full_name'] ?? 'Аноним') ?></span>
                                <?php if ($review['user_id'] == ($_SESSION['user_id'] ?? 0)): ?>
                                    <span style="color: #ffc107; font-size: 12px; margin-left: 10px;">(Ваша рецензия)</span>
                                <?php endif; ?>
                            </div>
                            <div>
                                <span class="review-rating">⭐ <?= $review['rating'] ?>/10</span>
                                <?php if ($review['user_id'] == ($_SESSION['user_id'] ?? 0) || ($_SESSION['role'] ?? '') === 'admin'): ?>
                                    <button class="btn-action" onclick="editReview(<?= $review['id'] ?>, <?= $review['rating'] ?>, '<?= addslashes($review['review_text']) ?>')" title="Редактировать">✏️</button>
                                    <button class="btn-action" onclick="deleteReview(<?= $review['id'] ?>)" title="Удалить" style="color: #dc3545;">🗑️</button>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Текст рецензии -->
                        <div class="review-text" id="review-text-<?= $review['id'] ?>">
                            <?= nl2br(htmlspecialchars($review['review_text'] ?? 'Без текста')) ?>
                        </div>
                        
                        <!-- Редактирование рецензии (скрыто) -->
                        <div class="review-edit" id="review-edit-<?= $review['id'] ?>" style="display: none;">
                            <div class="form-group">
                                <label>Оценка</label>
                                <input type="number" id="edit-rating-<?= $review['id'] ?>" min="0" max="10" step="0.1" value="<?= $review['rating'] ?>">
                            </div>
                            <div class="form-group">
                                <label>Текст</label>
                                <textarea id="edit-text-<?= $review['id'] ?>" rows="3"><?= htmlspecialchars($review['review_text'] ?? '') ?></textarea>
                            </div>
                            <button onclick="saveReview(<?= $review['id'] ?>)" class="btn-submit" style="padding: 6px 20px; font-size: 13px;">💾 Сохранить</button>
                            <button onclick="cancelEdit(<?= $review['id'] ?>)" class="btn-action" style="margin-left: 10px;">❌ Отмена</button>
                        </div>
                        
                        <!-- Дата -->
                        <div class="review-date">📅 <?= date('d.m.Y H:i', strtotime($review['created_at'])) ?></div>
                        
                        <!-- Кнопки действий -->
                        <div class="review-actions">
                            <!-- Лайк -->
                            <button class="like-btn" onclick="toggleLike(<?= $review['id'] ?>)" id="like-btn-<?= $review['id'] ?>">
                                <?php 
                                $liked = false;
                                if (isset($_SESSION['user_id'])) {
                                    $stmt = $pdo->prepare("SELECT id FROM review_likes WHERE review_id = ? AND user_id = ?");
                                    $stmt->execute([$review['id'], $_SESSION['user_id']]);
                                    if ($stmt->fetch()) $liked = true;
                                }
                                ?>
                                <span id="like-icon-<?= $review['id'] ?>"><?= $liked ? '❤️' : '🤍' ?></span>
                                <span id="like-count-<?= $review['id'] ?>"><?= $review['likes'] ?? 0 ?></span>
                            </button>
                            
                            <!-- Комментарии -->
                            <button class="comment-toggle" onclick="toggleComments(<?= $review['id'] ?>)">
                                💬 <span id="comment-count-<?= $review['id'] ?>">0</span>
                            </button>
                        </div>
                        
                        <!-- Комментарии -->
                        <div class="comments-section" id="comments-<?= $review['id'] ?>" style="display: none;">
                            <div id="comments-list-<?= $review['id'] ?>">
                                <div style="color: #888; font-size: 13px; text-align: center; padding: 10px;">Загрузка комментариев...</div>
                            </div>
                            
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <div class="comment-form">
                                    <input type="text" id="comment-input-<?= $review['id'] ?>" placeholder="Написать комментарий...">
                                    <button onclick="addComment(<?= $review['id'] ?>)">Отправить</button>
                                </div>
                            <?php else: ?>
                                <div style="color: #888; font-size: 13px; margin-top: 10px;">
                                    🔑 <a href="login.php" style="color: #ffc107;">Войдите</a>, чтобы комментировать
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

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
// 1. ОТПРАВКА РЕЦЕНЗИИ
// ==========================================
function submitReview(movieId) {
    const rating = document.getElementById('ratingInput').value;
    const text = document.getElementById('reviewText').value;
    const message = document.getElementById('reviewMessage');
    
    if (!rating || rating < 0 || rating > 10) {
        message.innerHTML = '<div class="message-error">❌ Введите оценку от 0 до 10</div>';
        message.style.display = 'block';
        return;
    }
    
    if (!text.trim()) {
        message.innerHTML = '<div class="message-error">❌ Введите текст рецензии</div>';
        message.style.display = 'block';
        return;
    }
    
    fetch('php/add_review.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'movie_id=' + movieId + '&rating=' + rating + '&review_text=' + encodeURIComponent(text)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            message.innerHTML = '<div class="message-success">✅ ' + data.message + '</div>';
            message.style.display = 'block';
            setTimeout(() => location.reload(), 1500);
        } else {
            message.innerHTML = '<div class="message-error">❌ ' + data.message + '</div>';
            message.style.display = 'block';
        }
    })
    .catch(() => {
        message.innerHTML = '<div class="message-error">❌ Ошибка соединения</div>';
        message.style.display = 'block';
    });
}

// ==========================================
// 2. УПРАВЛЕНИЕ СПИСКАМИ ПРОСМОТРА
// ==========================================

// Показать/скрыть меню статусов
function showWatchlistMenu(movieId) {
    const menu = document.getElementById('watchlistMenu');
    if (!menu) return;
    
    if (menu.style.display === 'none' || menu.style.display === '') {
        menu.style.display = 'block';
        document.addEventListener('click', function closeMenu(e) {
            if (!e.target.closest('.watchlist-controls')) {
                menu.style.display = 'none';
                document.removeEventListener('click', closeMenu);
            }
        });
    } else {
        menu.style.display = 'none';
    }
}

// Обновить статус фильма в списке
function updateWatchlist(movieId, status) {
    const statusLabels = {
        'plan_to_watch': '📝 Буду смотреть',
        'watching': '▶️ Смотрю',
        'watched': '✅ Просмотрено'
    };
    
    fetch('php/update_watchlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'movie_id=' + movieId + '&action=add&status=' + status
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const btn = document.getElementById('watchlistBtn');
            if (btn) {
                btn.textContent = statusLabels[status] || status;
            }
            const menu = document.getElementById('watchlistMenu');
            if (menu) {
                menu.style.display = 'none';
            }
            showNotification('✅ ' + data.message);
        } else {
            showNotification('❌ ' + data.message, 'error');
        }
    })
    .catch(() => showNotification('❌ Ошибка соединения', 'error'));
}

// Быстрая отметка "Просмотрено"
function quickMarkWatched(movieId) {
    updateWatchlist(movieId, 'watched');
}

// Удалить из списка
function removeFromWatchlist(movieId) {
    if (!confirm('Удалить фильм из списка?')) return;
    
    fetch('php/update_watchlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'movie_id=' + movieId + '&action=remove'
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const btn = document.getElementById('watchlistBtn');
            if (btn) {
                btn.textContent = '📝 Добавить в список';
            }
            const menu = document.getElementById('watchlistMenu');
            if (menu) {
                menu.style.display = 'none';
            }
            const removeItem = document.querySelector('.watchlist-menu-item.remove');
            if (removeItem) removeItem.remove();
            showNotification('✅ ' + data.message);
        } else {
            showNotification('❌ ' + data.message, 'error');
        }
    })
    .catch(() => showNotification('❌ Ошибка соединения', 'error'));
}

// ==========================================
// 3. ЛАЙКИ РЕЦЕНЗИЙ
// ==========================================
function toggleLike(reviewId) {
    fetch('php/toggle_like.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'review_id=' + reviewId
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const icon = document.getElementById('like-icon-' + reviewId);
            const count = document.getElementById('like-count-' + reviewId);
            if (icon) icon.textContent = data.liked ? '❤️' : '🤍';
            if (count) count.textContent = data.total_likes;
        }
    })
    .catch(() => showNotification('❌ Ошибка', 'error'));
}

// ==========================================
// 4. КОММЕНТАРИИ К РЕЦЕНЗИЯМ
// ==========================================
function toggleComments(reviewId) {
    const container = document.getElementById('comments-' + reviewId);
    if (!container) return;
    
    if (container.style.display === 'none' || container.style.display === '') {
        container.style.display = 'block';
        loadComments(reviewId);
    } else {
        container.style.display = 'none';
    }
}

function loadComments(reviewId) {
    fetch('php/get_comments.php?review_id=' + reviewId)
        .then(res => res.json())
        .then(data => {
            const container = document.getElementById('comments-list-' + reviewId);
            if (!container) return;
            
            if (data.success && data.comments.length > 0) {
                container.innerHTML = data.comments.map(c => `
                    <div class="comment-item">
                        <span class="comment-author">${c.username}</span>
                        <span class="comment-date">${c.created_at}</span>
                        <div class="comment-text">${c.comment}</div>
                    </div>
                `).join('');
                const count = document.getElementById('comment-count-' + reviewId);
                if (count) count.textContent = data.comments.length;
            } else {
                container.innerHTML = '<div style="color: #888; font-size: 13px; text-align: center; padding: 10px;">Нет комментариев</div>';
            }
        })
        .catch(() => {
            const container = document.getElementById('comments-list-' + reviewId);
            if (container) {
                container.innerHTML = '<div style="color: #dc3545; font-size: 13px; text-align: center; padding: 10px;">Ошибка загрузки</div>';
            }
        });
}

function addComment(reviewId) {
    const input = document.getElementById('comment-input-' + reviewId);
    if (!input) return;
    
    const text = input.value.trim();
    if (!text) {
        showNotification('Введите текст комментария', 'error');
        return;
    }
    
    fetch('php/add_comment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'review_id=' + reviewId + '&comment=' + encodeURIComponent(text)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            input.value = '';
            loadComments(reviewId);
            showNotification('✅ Комментарий добавлен');
        } else {
            showNotification('❌ ' + data.message, 'error');
        }
    })
    .catch(() => showNotification('❌ Ошибка соединения', 'error'));
}

// ==========================================
// 5. РЕДАКТИРОВАНИЕ РЕЦЕНЗИИ
// ==========================================
function editReview(reviewId, rating, text) {
    const textEl = document.getElementById('review-text-' + reviewId);
    const editEl = document.getElementById('review-edit-' + reviewId);
    if (textEl) textEl.style.display = 'none';
    if (editEl) editEl.style.display = 'block';
    
    const ratingInput = document.getElementById('edit-rating-' + reviewId);
    const textInput = document.getElementById('edit-text-' + reviewId);
    if (ratingInput) ratingInput.value = rating;
    if (textInput) textInput.value = text;
}

function cancelEdit(reviewId) {
    const textEl = document.getElementById('review-text-' + reviewId);
    const editEl = document.getElementById('review-edit-' + reviewId);
    if (textEl) textEl.style.display = 'block';
    if (editEl) editEl.style.display = 'none';
}

function saveReview(reviewId) {
    const ratingInput = document.getElementById('edit-rating-' + reviewId);
    const textInput = document.getElementById('edit-text-' + reviewId);
    
    if (!ratingInput || !textInput) return;
    
    const rating = ratingInput.value;
    const text = textInput.value;
    
    if (!rating || rating < 0 || rating > 10) {
        showNotification('Введите оценку от 0 до 10', 'error');
        return;
    }
    
    if (!text.trim()) {
        showNotification('Введите текст рецензии', 'error');
        return;
    }
    
    fetch('php/edit_review.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'review_id=' + reviewId + '&rating=' + rating + '&review_text=' + encodeURIComponent(text)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showNotification('✅ Рецензия обновлена');
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification('❌ ' + data.message, 'error');
        }
    })
    .catch(() => showNotification('❌ Ошибка соединения', 'error'));
}

// ==========================================
// 6. УДАЛЕНИЕ РЕЦЕНЗИИ
// ==========================================
function deleteReview(reviewId) {
    if (!confirm('Удалить эту рецензию?')) return;
    
    fetch('php/delete_review.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'review_id=' + reviewId
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showNotification('✅ Рецензия удалена');
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification('❌ ' + data.message, 'error');
        }
    })
    .catch(() => showNotification('❌ Ошибка соединения', 'error'));
}

// ==========================================
// 7. УВЕДОМЛЕНИЯ
// ==========================================
function showNotification(message, type = 'success') {
    const colors = {
        success: '#198754',
        error: '#dc3545',
        info: '#0d6efd'
    };
    
    const notification = document.createElement('div');
    notification.className = 'notification notification-' + type;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.opacity = '0';
        notification.style.transition = 'opacity 0.3s';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>

</body>
</html>