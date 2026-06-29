<?php
// community.php - Сообщество
require_once 'php/config.php';

// ==========================================
// ПОЛУЧАЕМ ПАРАМЕТРЫ
// ==========================================
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'new';
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

// Количество рецензий на странице
$per_page = 6;

// ==========================================
// ПОЛУЧАЕМ РЕЦЕНЗИИ
// ==========================================
$order_by = '';
switch ($sort) {
    case 'popular':
        $order_by = "r.likes DESC, r.created_at DESC";
        break;
    case 'rating':
        $order_by = "r.rating DESC, r.created_at DESC";
        break;
    case 'new':
    default:
        $order_by = "r.created_at DESC";
}

$where = '';
if ($filter === 'my' && isset($_SESSION['user_id'])) {
    $where = "WHERE r.user_id = " . $_SESSION['user_id'];
}

// Общее количество рецензий
$count_sql = "SELECT COUNT(*) as total FROM reviews r $where";
$stmt = $pdo->prepare($count_sql);
$stmt->execute();
$total = $stmt->fetch()['total'];

$total_pages = ceil($total / $per_page);
if ($page > $total_pages && $total_pages > 0) $page = $total_pages;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $per_page;

// Получаем рецензии
$sql = "
    SELECT 
        r.*, 
        u.username, 
        u.full_name, 
        u.avatar,
        u.id as user_id,
        m.title as movie_title,
        m.poster as movie_poster,
        (SELECT COUNT(*) FROM review_likes WHERE review_id = r.id) as total_likes,
        (SELECT COUNT(*) FROM review_comments WHERE review_id = r.id) as total_comments
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    JOIN movies m ON r.movie_id = m.id
    $where
    ORDER BY $order_by
    LIMIT $per_page OFFSET $offset
";

$reviews = $pdo->query($sql)->fetchAll();

// ==========================================
// ТОП ПОЛЬЗОВАТЕЛЕЙ
// ==========================================
$top_users = $pdo->query("
    SELECT 
        u.id,
        u.username,
        u.full_name,
        u.avatar,
        COUNT(r.id) as review_count,
        ROUND(AVG(r.rating), 1) as avg_rating
    FROM users u
    LEFT JOIN reviews r ON u.id = r.user_id
    WHERE r.id IS NOT NULL
    GROUP BY u.id
    ORDER BY review_count DESC, avg_rating DESC
    LIMIT 5
")->fetchAll();

// ==========================================
// СТАТИСТИКА
// ==========================================
$stats = $pdo->query("
    SELECT 
        (SELECT COUNT(*) FROM users) as total_users,
        (SELECT COUNT(*) FROM reviews) as total_reviews,
        (SELECT ROUND(AVG(rating), 1) FROM reviews) as avg_rating,
        (SELECT COUNT(*) FROM movies) as total_movies
")->fetch();

// ==========================================
// ПОСЛЕДНИЕ АКТИВНЫЕ ПОЛЬЗОВАТЕЛИ
// ==========================================
$recent_users = $pdo->query("
    SELECT u.id, u.username, u.full_name, u.avatar,
    (SELECT COUNT(*) FROM reviews WHERE user_id = u.id) as review_count,
    u.created_at
    FROM users u
    ORDER BY u.created_at DESC
    LIMIT 8
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineMate — Сообщество</title>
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

        .community-header {
            text-align: center;
            padding: 30px 0;
        }

        .community-header h1 {
            font-size: 48px;
            color: var(--gold);
            margin-bottom: 10px;
        }

        .community-header p {
            color: var(--text-muted);
            font-size: 18px;
        }

        .community-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin: 30px 0 40px;
        }

        .stat-card {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid var(--border-light);
            text-align: center;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--gold);
        }

        .stat-label {
            color: var(--text-muted);
            margin-top: 5px;
            font-size: 14px;
        }

        .community-layout {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 40px;
        }

        .reviews-section .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .reviews-section .section-header h2 {
            font-size: 28px;
            color: var(--gold);
        }

        .reviews-section .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .reviews-section .filters a {
            padding: 6px 16px;
            border-radius: 20px;
            text-decoration: none;
            color: #888;
            font-size: 13px;
            transition: 0.2s;
            border: 1px solid var(--border-light);
        }

        .reviews-section .filters a:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .reviews-section .filters a.active {
            background: var(--gold);
            color: #111;
            border-color: var(--gold);
        }

        .review-card {
            background: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            transition: 0.2s;
            cursor: pointer;
        }

        .review-card:hover {
            border-color: var(--gold);
            transform: translateY(-2px);
        }

        .review-card .review-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 12px;
        }

        .review-card .review-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
            color: #111;
            flex-shrink: 0;
        }

        .review-card .review-user-info {
            flex: 1;
        }

        .review-card .review-username {
            font-weight: 600;
            font-size: 16px;
        }

        .review-card .review-date {
            color: #666;
            font-size: 12px;
        }

        .review-card .review-movie {
            color: var(--gold);
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .review-card .review-rating {
            color: var(--gold);
            font-weight: 700;
            font-size: 14px;
        }

        .review-card .review-text {
            color: #ccc;
            line-height: 1.6;
            margin: 10px 0;
        }

        .review-card .review-actions {
            display: flex;
            gap: 20px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #1a1a2e;
        }

        .review-card .review-actions button {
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

        .review-card .review-actions button:hover {
            color: var(--gold);
        }

        .review-card .review-actions .liked {
            color: #ff4757;
        }

        /* ===== ПАГИНАЦИЯ ===== */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            background: var(--card-bg);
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

        /* ===== САЙДБАР ===== */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .sidebar-block {
            background: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 20px;
        }

        .sidebar-block h3 {
            color: var(--gold);
            font-size: 18px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #1a1a2e;
        }

        .sidebar-block .user-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #1a1a2e;
        }

        .sidebar-block .user-item:last-child {
            border-bottom: none;
        }

        .sidebar-block .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #111;
            flex-shrink: 0;
            font-size: 16px;
        }

        .sidebar-block .user-name {
            font-weight: 600;
            font-size: 14px;
        }

        .sidebar-block .user-count {
            color: #888;
            font-size: 12px;
        }

        .sidebar-block .user-rank {
            margin-left: auto;
            color: var(--gold);
            font-weight: 700;
            font-size: 13px;
        }

        .sidebar-block .recent-user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #1a1a2e;
        }

        .sidebar-block .recent-user:last-child {
            border-bottom: none;
        }

        .sidebar-block .recent-user .user-avatar-sm {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: #111;
            flex-shrink: 0;
        }

        .sidebar-block .recent-user .user-name-sm {
            font-size: 13px;
        }

        .sidebar-block .recent-user .user-badge {
            margin-left: auto;
            background: rgba(255, 193, 7, 0.15);
            color: var(--gold);
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #888;
        }

        .empty-state .icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .footer {
            margin-top: 60px;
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

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @media(max-width: 1024px) {
            .community-stats {
                grid-template-columns: repeat(2, 1fr);
            }
            .community-layout {
                grid-template-columns: 1fr;
            }
            .sidebar {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px;
            }
        }

        @media(max-width: 900px) {
            .side-menu { display: none; }
            .content-area { padding: 20px; }
            .top-bar {
                flex-direction: column;
                align-items: center;
            }
            .right-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 16px;
            }
            .sidebar {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .community-stats {
                grid-template-columns: 1fr;
            }
            .community-header h1 {
                font-size: 32px;
            }
            .reviews-section .section-header {
                flex-direction: column;
                align-items: flex-start;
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
            <li><a href="movie.php">🎞 Карточка</a></li>
            <li><a href="profile.php">👤 Профиль</a></li>
            <li class="active"><a href="community.php">💬 Сообщество</a></li>
            <li><a href="login.php">🔑 Вход</a></li>
        </ul>
    </aside>

    <main class="content-area">
        <div class="top-bar">
            <div class="project-contacts">О проекте · Контакты</div>
            <div class="right-links">
                <a href="index.php">Главная</a>
                <a href="catalog.php">Каталог</a>
                <a href="movie.php">Карточка</a>
                <a href="profile.php">Профиль</a>
                <a href="community.php" class="active">Сообщество</a>
                <a href="login.php">Вход</a>
            </div>
        </div>

        <!-- HEADER -->
        <div class="community-header">
            <h1>💬 Сообщество</h1>
            <p>Обсуждайте фильмы, делитесь рецензиями и находите единомышленников</p>
        </div>

        <!-- СТАТИСТИКА -->
        <div class="community-stats">
            <div class="stat-card">
                <div class="stat-value"><?= $stats['total_users'] ?? 0 ?></div>
                <div class="stat-label">👥 Пользователей</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $stats['total_reviews'] ?? 0 ?></div>
                <div class="stat-label">📝 Рецензий</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $stats['avg_rating'] ?? 0 ?></div>
                <div class="stat-label">⭐ Средний рейтинг</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $stats['total_movies'] ?? 0 ?></div>
                <div class="stat-label">🎬 Фильмов</div>
            </div>
        </div>

        <!-- ОСНОВНОЙ КОНТЕНТ -->
        <div class="community-layout">
            <!-- Рецензии -->
            <div class="reviews-section">
                <div class="section-header">
                    <h2>📝 Последние рецензии</h2>
                    <div class="filters">
                        <a href="?sort=new<?= $filter != 'all' ? '&filter=' . $filter : '' ?>" class="<?= $sort == 'new' ? 'active' : '' ?>">🆕 Новые</a>
                        <a href="?sort=popular<?= $filter != 'all' ? '&filter=' . $filter : '' ?>" class="<?= $sort == 'popular' ? 'active' : '' ?>">🔥 Популярные</a>
                        <a href="?sort=rating<?= $filter != 'all' ? '&filter=' . $filter : '' ?>" class="<?= $sort == 'rating' ? 'active' : '' ?>">⭐ По рейтингу</a>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="?filter=my&sort=<?= $sort ?>" class="<?= $filter == 'my' ? 'active' : '' ?>">👤 Мои</a>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (empty($reviews)): ?>
                    <div class="empty-state">
                        <div class="icon">📭</div>
                        <p>Пока нет рецензий</p>
                        <a href="catalog.php" style="color: var(--gold);">Перейти в каталог</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($reviews as $review): ?>
                        <div class="review-card" onclick="location.href='movie.php?id=<?= $review['movie_id'] ?>'">
                            <div class="review-header">
                                <div class="review-avatar">
                                    <?= strtoupper(substr($review['username'] ?? 'U', 0, 1)) ?>
                                </div>
                                <div class="review-user-info">
                                    <div class="review-username"><?= htmlspecialchars($review['username'] ?? $review['full_name'] ?? 'Аноним') ?></div>
                                    <div class="review-date">📅 <?= date('d.m.Y H:i', strtotime($review['created_at'])) ?></div>
                                </div>
                                <div class="review-rating">⭐ <?= $review['rating'] ?>/10</div>
                            </div>
                            <div class="review-movie">🎬 <?= htmlspecialchars($review['movie_title']) ?></div>
                            <div class="review-text"><?= nl2br(htmlspecialchars(substr($review['review_text'] ?? '', 0, 300))) ?><?= strlen($review['review_text'] ?? '') > 300 ? '...' : '' ?></div>
                            <div class="review-actions" onclick="event.stopPropagation();">
                                <button onclick="toggleLikeCommunity(<?= $review['id'] ?>)" id="like-btn-comm-<?= $review['id'] ?>">
                                    <?php 
                                    $liked = false;
                                    if (isset($_SESSION['user_id'])) {
                                        $stmt = $pdo->prepare("SELECT id FROM review_likes WHERE review_id = ? AND user_id = ?");
                                        $stmt->execute([$review['id'], $_SESSION['user_id']]);
                                        if ($stmt->fetch()) $liked = true;
                                    }
                                    ?>
                                    <span id="like-icon-comm-<?= $review['id'] ?>"><?= $liked ? '❤️' : '🤍' ?></span>
                                    <span id="like-count-comm-<?= $review['id'] ?>"><?= $review['total_likes'] ?? 0 ?></span>
                                </button>
                                <button>
                                    💬 <span><?= $review['total_comments'] ?? 0 ?></span>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Пагинация -->
                    <?php if ($total_pages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?= $page - 1 ?>&sort=<?= $sort ?><?= $filter != 'all' ? '&filter=' . $filter : '' ?>">◀</a>
                            <?php else: ?>
                                <span class="disabled">◀</span>
                            <?php endif; ?>

                            <?php
                            $start = max(1, $page - 2);
                            $end = min($total_pages, $page + 2);
                            
                            if ($start > 1) {
                                echo '<a href="?page=1&sort=' . $sort . ($filter != 'all' ? '&filter=' . $filter : '') . '">1</a>';
                                if ($start > 2) echo '<span class="disabled">…</span>';
                            }
                            
                            for ($i = $start; $i <= $end; $i++):
                            ?>
                                <a href="?page=<?= $i ?>&sort=<?= $sort ?><?= $filter != 'all' ? '&filter=' . $filter : '' ?>" class="<?= $i == $page ? 'active' : '' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>

                            <?php if ($end < $total_pages): ?>
                                <?php if ($end < $total_pages - 1) echo '<span class="disabled">…</span>'; ?>
                                <a href="?page=<?= $total_pages ?>&sort=<?= $sort ?><?= $filter != 'all' ? '&filter=' . $filter : '' ?>"><?= $total_pages ?></a>
                            <?php endif; ?>

                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?= $page + 1 ?>&sort=<?= $sort ?><?= $filter != 'all' ? '&filter=' . $filter : '' ?>">▶</a>
                            <?php else: ?>
                                <span class="disabled">▶</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- САЙДБАР -->
            <div class="sidebar">
                <!-- Топ пользователей -->
                <div class="sidebar-block">
                    <h3>🏆 Топ пользователей</h3>
                    <?php if (empty($top_users)): ?>
                        <p style="color: #888; font-size: 14px;">Пока нет активных пользователей</p>
                    <?php else: ?>
                        <?php foreach ($top_users as $index => $user): ?>
                            <div class="user-item">
                                <div class="user-avatar">
                                    <?= strtoupper(substr($user['username'] ?? 'U', 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="user-name"><?= htmlspecialchars($user['username'] ?? $user['full_name'] ?? 'Аноним') ?></div>
                                    <div class="user-count">📝 <?= $user['review_count'] ?> рецензий</div>
                                </div>
                                <div class="user-rank">#<?= $index + 1 ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Новые пользователи -->
                <div class="sidebar-block">
                    <h3>🆕 Новые участники</h3>
                    <?php if (empty($recent_users)): ?>
                        <p style="color: #888; font-size: 14px;">Пока нет новых пользователей</p>
                    <?php else: ?>
                        <?php foreach ($recent_users as $user): ?>
                            <div class="recent-user">
                                <div class="user-avatar-sm">
                                    <?= strtoupper(substr($user['username'] ?? 'U', 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="user-name-sm"><?= htmlspecialchars($user['username'] ?? $user['full_name'] ?? 'Аноним') ?></div>
                                </div>
                                <?php if ($user['review_count'] > 0): ?>
                                    <span class="user-badge">📝 <?= $user['review_count'] ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Быстрый переход -->
                <div class="sidebar-block">
                    <h3>🚀 Быстрый переход</h3>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <a href="catalog.php" style="color: #fff; text-decoration: none; padding: 8px 12px; background: #1a1a2e; border-radius: 8px; transition: 0.2s;">
                            🎬 В каталог
                        </a>
                        <a href="movie.php" style="color: #fff; text-decoration: none; padding: 8px 12px; background: #1a1a2e; border-radius: 8px; transition: 0.2s;">
                            🎞 Случайный фильм
                        </a>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="profile.php" style="color: #fff; text-decoration: none; padding: 8px 12px; background: #1a1a2e; border-radius: 8px; transition: 0.2s;">
                                👤 Мой профиль
                            </a>
                        <?php else: ?>
                            <a href="login.php" style="color: #fff; text-decoration: none; padding: 8px 12px; background: var(--gold); border-radius: 8px; transition: 0.2s; color: #111; text-align: center;">
                                🔑 Войти
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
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
// ЛАЙКИ В СООБЩЕСТВЕ
// ==========================================
function toggleLikeCommunity(reviewId) {
    fetch('php/toggle_like.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'review_id=' + reviewId
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const icon = document.getElementById('like-icon-comm-' + reviewId);
            const count = document.getElementById('like-count-comm-' + reviewId);
            if (icon) icon.textContent = data.liked ? '❤️' : '🤍';
            if (count) count.textContent = data.total_likes;
        }
    })
    .catch(() => showNotification('❌ Ошибка', 'error'));
}

// ==========================================
// УВЕДОМЛЕНИЯ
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