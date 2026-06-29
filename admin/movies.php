<?php
// admin/movies.php
require_once '../php/config.php';  // ← ИСПРАВЛЕНО!

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.html");
    exit;
}
// ... остальной код

// Получаем ID фильма из URL
$movie_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($movie_id) {
    $stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
    $stmt->execute([$movie_id]);
    $movie = $stmt->fetch();
} else {
    // Если ID не указан, показываем последний добавленный фильм
    $stmt = $pdo->query("SELECT * FROM movies ORDER BY id DESC LIMIT 1");
    $movie = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineMate — <?= htmlspecialchars($movie['title'] ?? 'Карточка фильма') ?></title>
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
            margin-bottom: 100px;
            max-width: 1200px;
            margin: 0 auto 100px;
        }

        .poster img {
            width: 100%;
            border-radius: 4px;
        }

        .movie-info h1 {
            font-size: 52px;
            margin-bottom: 20px;
        }

        .movie-sub {
            color: #bdbdcf;
            margin-bottom: 25px;
        }

        .movie-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .info-card {
            background: #23242c;
            padding: 25px;
            border-radius: 4px;
            min-height: 220px;
        }

        .info-card h3 {
            margin-bottom: 15px;
            color: white;
        }

        .info-card p {
            color: #ccc;
            font-size: 14px;
            line-height: 1.6;
        }

        .reviews-section {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 60px;
            margin-bottom: 120px;
            max-width: 1200px;
            margin: 0 auto 120px;
        }

        .review-left h2 {
            font-size: 54px;
            margin-bottom: 15px;
        }

        .review-left p {
            color: #bdbdcf;
            margin-bottom: 30px;
        }

        .review-btn {
            background: var(--gold);
            border: none;
            padding: 15px 35px;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            color: #111;
        }

        .review-btn:hover {
            background: #e0a800;
        }

        .review-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .review {
            background: #23242c;
            padding: 20px;
            border-radius: 6px;
        }

        .review-user {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .review-stars {
            color: gold;
        }

        .review-text {
            color: #ccc;
            font-size: 14px;
            line-height: 1.5;
        }

        .watch-layout {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 60px;
            margin-bottom: 100px;
            max-width: 1200px;
            margin: 0 auto 100px;
        }

        .watch-layout img {
            width: 100%;
            border-radius: 4px;
        }

        .video-right h2 {
            font-size: 54px;
            margin-bottom: 15px;
        }

        .video-right p {
            color: #bdbdcf;
            margin-bottom: 30px;
        }

        .player-chat {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 20px;
        }

        .player {
            background: #2b2b2b;
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 70px;
            border-radius: 4px;
        }

        .chat {
            background: #23242c;
            padding: 15px;
            border-radius: 4px;
            height: 220px;
            overflow: auto;
        }

        .chat-message {
            margin-bottom: 12px;
            font-size: 13px;
        }

        .chat-user {
            color: #ff00ff;
        }

        .room-buttons {
            margin-top: 30px;
            display: flex;
            gap: 20px;
        }

        .btn-dark {
            padding: 14px 28px;
            background: transparent;
            border: 1px solid white;
            color: white;
            cursor: pointer;
            border-radius: 6px;
        }

        .btn-dark:hover {
            background: rgba(255,255,255,0.1);
        }

        .btn-gold {
            padding: 14px 28px;
            background: var(--gold);
            border: none;
            cursor: pointer;
            font-weight: 700;
            border-radius: 6px;
            color: #111;
        }

        .btn-gold:hover {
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

        @media(max-width:900px) {
            .side-menu { display: none; }
            .movie-layout, .reviews-section, .watch-layout {
                grid-template-columns: 1fr;
                padding: 0 20px;
            }
            .movie-cards { grid-template-columns: 1fr; }
            .review-grid { grid-template-columns: 1fr; }
            .player-chat { grid-template-columns: 1fr; }
            .movie-info h1, .review-left h2, .video-right h2 {
                font-size: 36px;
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
        }
    </style>
</head>
<body>

<div class="app-layout">
    <aside class="side-menu">
        <div class="logo" onclick="location.href='index.html'">🎬 CineMate</div>
        <ul class="nav-list">
            <li><a href="index.html">🏠 Главная</a></li>
            <li><a href="catalog.php">🎬 Каталог</a></li>
            <li class="active"><a href="movie.php">🎞 Карточка</a></li>
            <li><a href="profile.html">👤 Профиль</a></li>
            <li><a href="community.html">💬 Сообщество</a></li>
            <li><a href="login.html">🔑 Вход</a></li>
        </ul>
    </aside>

    <main class="content-area">
        <div class="top-bar">
            <div class="project-contacts">О проекте · Контакты</div>
            <div class="right-links">
                <a href="index.html">Главная</a>
                <a href="catalog.php">Каталог</a>
                <a href="movie.php" class="active">Карточка</a>
                <a href="profile.html">Профиль</a>
                <a href="community.html">Сообщество</a>
                <a href="login.html">Вход</a>
            </div>
        </div>

        <?php if ($movie): ?>
        <section class="movie-layout">
            <div class="poster">
                <img src="<?= !empty($movie['poster']) ? htmlspecialchars($movie['poster']) : 'https://via.placeholder.com/500x750' ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
            </div>
            <div class="movie-info">
                <h1><?= htmlspecialchars($movie['title']) ?></h1>
                <div class="movie-sub"><?= $movie['year'] ?? '' ?> • <?= $movie['rating'] ?? '0' ?> ⭐</div>
                <div class="movie-cards">
                    <div class="info-card">
                        <h3>Описание</h3>
                        <p><?= htmlspecialchars($movie['description'] ?? 'Нет описания') ?></p>
                    </div>
                    <div class="info-card">
                        <h3>Информация</h3>
                        <p>
                            <?php if (!empty($movie['year'])): ?>Год: <?= $movie['year'] ?><br><?php endif; ?>
                            <?php if (!empty($movie['director'])): ?>Режиссёр: <?= htmlspecialchars($movie['director']) ?><br><?php endif; ?>
                            <?php if (!empty($movie['duration'])): ?>Длительность: <?= $movie['duration'] ?> мин.<br><?php endif; ?>
                            <?php if (!empty($movie['actors'])): ?>Актёры: <?= htmlspecialchars($movie['actors']) ?><br><?php endif; ?>
                            <?php if (!empty($movie['imdb_id'])): ?>IMDB: <?= htmlspecialchars($movie['imdb_id']) ?><?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <?php else: ?>
        <div style="text-align:center; padding:100px 20px;">
            <h1 style="font-size:42px;">🎬 Фильм не найден</h1>
            <p style="color:#888; margin-top:20px;">Вернитесь в <a href="catalog.php" style="color:#ffc107;">каталог</a></p>
        </div>
        <?php endif; ?>

        <section class="reviews-section">
            <div class="review-left">
                <h2>Рецензии</h2>
                <p>Мнения зрителей: кратко, по делу и с оценками.</p>
                <button class="review-btn">Оценить фильм</button>
            </div>
            <div class="review-grid">
                <div class="review">
                    <div class="review-user"><span>Анна • 8.7</span><span class="review-stars">★★★★★</span></div>
                    <div class="review-text">Сильная режиссура и отличная атмосфера 60-х.</div>
                </div>
                <div class="review">
                    <div class="review-user"><span>Илья • 7.9</span><span class="review-stars">★★★★★</span></div>
                    <div class="review-text">Понравилась атмосфера фильма.</div>
                </div>
                <div class="review">
                    <div class="review-user"><span>Мария • 8.2</span><span class="review-stars">★★★★★</span></div>
                    <div class="review-text">Неожиданные повороты и шикарный саундтрек.</div>
                </div>
                <div class="review">
                    <div class="review-user"><span>Денис • 7.4</span><span class="review-stars">★★★★★</span></div>
                    <div class="review-text">Финал восхищает.</div>
                </div>
            </div>
        </section>

        <section class="watch-layout">
            <div>
                <img src="https://picsum.photos/500/750?maze" alt="Видеоплеер">
            </div>
            <div class="video-right">
                <h2>Видеоплеер и чат</h2>
                <p>Слева плеер, справа чат и участники.</p>
                <div class="player-chat">
                    <div class="player">▶</div>
                    <div class="chat">
                        <div class="chat-message"><span class="chat-user">Max:</span> Hello everyone!</div>
                        <div class="chat-message"><span class="chat-user">Anna:</span> Great movie 🔥</div>
                        <div class="chat-message"><span class="chat-user">Ivan:</span> Let's start!</div>
                    </div>
                </div>
                <div class="room-buttons">
                    <button class="btn-dark">Присоединиться</button>
                    <button class="btn-gold">Создать комнату</button>
                </div>
            </div>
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

</body>
</html>