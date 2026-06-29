<?php
// profile.php - Личный кабинет пользователя
require_once 'php/config.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ==========================================
// ПОЛУЧАЕМ ДАННЫЕ ПОЛЬЗОВАТЕЛЯ
// ==========================================
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}



// ==========================================
// СПИСКИ ПОЛЬЗОВАТЕЛЯ
// ==========================================
$stmt = $pdo->prepare("
    SELECT m.*, w.status, w.added_at 
    FROM watchlist w 
    JOIN movies m ON w.movie_id = m.id 
    WHERE w.user_id = ? 
    ORDER BY w.added_at DESC
");
$stmt->execute([$user_id]);
$watchlist = $stmt->fetchAll();

// Разделяем списки по статусам
$plan_to_watch = array_filter($watchlist, function($item) {
    return $item['status'] === 'plan_to_watch';
});
$watching = array_filter($watchlist, function($item) {
    return $item['status'] === 'watching';
});
$watched = array_filter($watchlist, function($item) {
    return $item['status'] === 'watched';
});

// ==========================================
// РЕЦЕНЗИИ ПОЛЬЗОВАТЕЛЯ
// ==========================================
$stmt = $pdo->prepare("
    SELECT r.*, m.title as movie_title, m.poster as movie_poster 
    FROM reviews r 
    JOIN movies m ON r.movie_id = m.id 
    WHERE r.user_id = ? 
    ORDER BY r.created_at DESC
");
$stmt->execute([$user_id]);
$reviews = $stmt->fetchAll();

// ==========================================
// ОБНОВЛЕНИЕ ПРОФИЛЯ
// ==========================================
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Проверка email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '❌ Неверный формат email';
        $message_type = 'error';
    } else {
        // Проверка, не занят ли email другим пользователем
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $user_id]);
        if ($stmt->fetch()) {
            $message = '❌ Этот email уже используется другим пользователем';
            $message_type = 'error';
        } else {
            // Обновляем данные
            if (!empty($new_password)) {
                if ($new_password !== $confirm_password) {
                    $message = '❌ Пароли не совпадают';
                    $message_type = 'error';
                } elseif (strlen($new_password) < 6) {
                    $message = '❌ Пароль должен быть не менее 6 символов';
                    $message_type = 'error';
                } else {
                    $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, password_hash = ? WHERE id = ?");
                    $stmt->execute([$full_name, $email, $password_hash, $user_id]);
                    $message = '✅ Профиль успешно обновлён!';
                    $message_type = 'success';
                    // Обновляем данные в сессии
                    $_SESSION['full_name'] = $full_name;
                    // Обновляем данные пользователя
                    $user['full_name'] = $full_name;
                    $user['email'] = $email;
                }
            } else {
                $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
                $stmt->execute([$full_name, $email, $user_id]);
                $message = '✅ Профиль успешно обновлён!';
                $message_type = 'success';
                $_SESSION['full_name'] = $full_name;
                $user['full_name'] = $full_name;
                $user['email'] = $email;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineMate — Личный кабинет</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #0a0a1a; color: #fff; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        
        /* ===== HEADER ===== */
        .header { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; border-bottom: 1px solid #252836; flex-wrap: wrap; gap: 15px; }
        .logo { font-size: 28px; font-weight: 800; color: #ffc107; cursor: pointer; }
        .logo:hover { opacity: 0.8; }
        .user-info { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
        .btn { padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-block; transition: 0.2s; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-danger:hover { background: #c82333; }
        .btn-gold { background: #ffc107; color: #111; }
        .btn-gold:hover { background: #e0a800; }
        .btn-outline { background: transparent; border: 1px solid #555; color: #fff; }
        .btn-outline:hover { background: #555; }
        .btn-sm { padding: 6px 14px; font-size: 13px; }
        
        /* ===== НАВИГАЦИЯ ===== */
        .nav-links { display: flex; gap: 20px; flex-wrap: wrap; }
        .nav-links a { color: #fff; text-decoration: none; transition: 0.2s; padding: 5px 10px; border-radius: 6px; }
        .nav-links a:hover { color: #ffc107; background: rgba(255, 193, 7, 0.1); }
        .nav-links a.active { color: #ffc107; background: rgba(255, 193, 7, 0.15); }
        
        /* ===== ПРОФИЛЬ ===== */
        .profile-header { display: flex; gap: 40px; margin: 30px 0; padding: 30px; background: #0f111a; border-radius: 12px; border: 1px solid #252836; flex-wrap: wrap; align-items: center; }
        .profile-avatar { width: 100px; height: 100px; border-radius: 50%; background: #ffc107; display: flex; align-items: center; justify-content: center; font-size: 48px; color: #111; flex-shrink: 0; }
        .profile-info h2 { font-size: 28px; margin-bottom: 5px; }
        .profile-info p { color: #888; margin: 3px 0; }
        .profile-info .badge { display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-top: 5px; }
        .badge-admin { background: #ffc107; color: #111; }
        .badge-user { background: #0d6efd; color: #fff; }
        
        /* ===== СТАТИСТИКА ===== */
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin: 30px 0; }
        .stat-card { background: #0f111a; padding: 20px; border-radius: 12px; border: 1px solid #252836; text-align: center; }
        .stat-value { font-size: 32px; font-weight: 700; color: #ffc107; }
        .stat-label { color: #888; margin-top: 5px; font-size: 14px; }
        
        /* ===== СПИСКИ ===== */
        .section-title { font-size: 24px; color: #ffc107; margin: 30px 0 20px; display: flex; align-items: center; gap: 15px; flex-wrap: wrap; }
        .section-title .count { font-size: 14px; color: #888; font-weight: 400; }
        .tabs { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        .tab { padding: 8px 20px; border: 1px solid #252836; border-radius: 8px; cursor: pointer; background: transparent; color: #fff; transition: 0.2s; }
        .tab:hover { border-color: #ffc107; }
        .tab.active { background: #ffc107; color: #111; border-color: #ffc107; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        
        .grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .card { background: #0f111a; border-radius: 12px; border: 1px solid #252836; overflow: hidden; transition: 0.2s; cursor: pointer; }
        .card:hover { transform: translateY(-4px); border-color: #ffc107; }
        .card img { width: 100%; aspect-ratio: 2/3; object-fit: cover; }
        .card-body { padding: 12px; }
        .card-body h4 { font-size: 14px; margin-bottom: 3px; }
        .card-body p { color: #888; font-size: 12px; }
        .card-status { display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; margin-top: 5px; }
        .status-plan { background: #0d6efd; color: #fff; }
        .status-watching { background: #ffc107; color: #111; }
        .status-watched { background: #198754; color: #fff; }
        
        /* ===== РЕЦЕНЗИИ ===== */
        .review-item { background: #0f111a; padding: 15px 20px; border-radius: 12px; border: 1px solid #252836; margin-bottom: 15px; }
        .review-item .review-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 8px; }
        .review-item .review-movie { color: #ffc107; font-weight: 600; }
        .review-item .review-rating { color: #ffc107; font-weight: 700; }
        .review-item .review-text { color: #ccc; line-height: 1.5; }
        .review-item .review-date { color: #555; font-size: 12px; margin-top: 8px; }
        
        /* ===== ФОРМА РЕДАКТИРОВАНИЯ ===== */
        .edit-form { background: #0f111a; padding: 25px; border-radius: 12px; border: 1px solid #252836; margin: 30px 0; display: none; }
        .edit-form.visible { display: block; }
        .edit-form .form-group { margin-bottom: 15px; }
        .edit-form .form-group label { display: block; margin-bottom: 5px; color: #ddd; font-weight: 500; }
        .edit-form .form-group input { width: 100%; padding: 10px; background: #1a1a2e; border: 1px solid #252836; border-radius: 8px; color: #fff; font-size: 14px; }
        .edit-form .form-group input:focus { outline: none; border-color: #ffc107; }
        .edit-form .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .edit-form .btn-submit { padding: 12px 30px; background: #ffc107; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; color: #111; transition: 0.2s; }
        .edit-form .btn-submit:hover { background: #e0a800; }
        .edit-form .btn-cancel { padding: 12px 30px; background: transparent; border: 1px solid #555; border-radius: 8px; font-weight: 600; cursor: pointer; color: #fff; transition: 0.2s; margin-left: 10px; }
        .edit-form .btn-cancel:hover { background: #555; }
        
        .message { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .message-success { background: #198754; color: #fff; }
        .message-error { background: #dc3545; color: #fff; }
        
        .empty { text-align: center; padding: 40px; color: #888; }
        .empty .icon { font-size: 48px; margin-bottom: 15px; }
        .empty a { color: #ffc107; text-decoration: none; }
        .empty a:hover { text-decoration: underline; }
        
        .btn-edit-profile { background: #ffc107; color: #111; padding: 10px 25px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.2s; margin-top: 10px; }
        .btn-edit-profile:hover { background: #e0a800; }
        
        @media(max-width: 1024px) {
            .grid { grid-template-columns: repeat(2, 1fr); }
            .stats { grid-template-columns: repeat(2, 1fr); }
        }
        @media(max-width: 768px) {
            .profile-header { flex-direction: column; text-align: center; }
            .grid { grid-template-columns: 1fr; }
            .stats { grid-template-columns: 1fr; }
            .edit-form .form-row { grid-template-columns: 1fr; }
            .container { padding: 10px; }
        }
    </style>
</head>
<body>

<div class="container">
    <!-- ===== HEADER ===== -->
    <div class="header">
        <div class="logo" onclick="location.href='index.php'">🎬 CineMate</div>
        <div class="user-info">
            <span>👤 <?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="php/logout.php" class="btn btn-danger">🚪 Выйти</a>
        </div>
    </div>

    <!-- ===== НАВИГАЦИЯ ===== -->
    <div class="nav-links" style="margin: 15px 0 10px; padding-bottom: 15px; border-bottom: 1px solid #252836;">
        <a href="index.php">🏠 Главная</a>
        <a href="catalog.php">🎬 Каталог</a>
        <a href="movie.php">🎞 Карточка</a>
        <a href="profile.php" class="active">👤 Профиль</a>
        <a href="community.php">💬 Сообщество</a>
        <?php if ($user['role'] === 'admin'): ?>
            <a href="admin/index.php">⚙️ Админ-панель</a>
        <?php endif; ?>
    </div>

    <!-- ===== ПРОФИЛЬ ===== -->
    <div class="profile-header">
        <div class="profile-avatar">👤</div>
        <div class="profile-info">
            <h2><?= htmlspecialchars($user['full_name'] ?? $user['username']) ?></h2>
            <p>📧 <?= htmlspecialchars($user['email']) ?></p>
            <p>👑 <span class="badge <?= $user['role'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                <?= $user['role'] === 'admin' ? 'Администратор' : 'Пользователь' ?>
            </span></p>
            <p style="color: #555; font-size: 13px; margin-top: 10px;">
                🗓️ Зарегистрирован: <?= date('d.m.Y', strtotime($user['created_at'])) ?>
            </p>
            <button class="btn-edit-profile" onclick="toggleEditForm()">✏️ Редактировать профиль</button>
        </div>
    </div>

    <!-- ===== СООБЩЕНИЯ ===== -->
    <?php if ($message): ?>
        <div class="message <?= $message_type === 'success' ? 'message-success' : 'message-error' ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <!-- ===== ФОРМА РЕДАКТИРОВАНИЯ ===== -->
    <div class="edit-form" id="editForm">
        <h3 style="color: #ffc107; margin-bottom: 20px;">✏️ Редактировать профиль</h3>
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Имя</label>
                    <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" placeholder="Введите имя">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Новый пароль</label>
                    <input type="password" name="new_password" placeholder="Оставьте пустым, чтобы не менять">
                </div>
                <div class="form-group">
                    <label>Подтверждение пароля</label>
                    <input type="password" name="confirm_password" placeholder="Повторите новый пароль">
                </div>
            </div>
            <button type="submit" name="update_profile" class="btn-submit">💾 Сохранить</button>
            <button type="button" class="btn-cancel" onclick="toggleEditForm()">❌ Отмена</button>
        </form>
    </div>

    <!-- ===== СТАТИСТИКА ===== -->
    <div class="stats">
        <div class="stat-card">
            <div class="stat-value"><?= $stats['watchlist_count'] ?? 0 ?></div>
            <div class="stat-label">📂 Всего в списках</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= $stats['watched_count'] ?? 0 ?></div>
            <div class="stat-label">✅ Просмотрено</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= $stats['reviews_count'] ?? 0 ?></div>
            <div class="stat-label">📝 Рецензий</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= $stats['avg_rating'] ?? '—' ?></div>
            <div class="stat-label">⭐ Средний рейтинг</div>
        </div>
    </div>

    <!-- ===== МОИ СПИСКИ ===== -->
    <div class="section-title">
        📂 Мои списки
        <span class="count">(всего: <?= count($watchlist) ?>)</span>
    </div>

    <div class="tabs">
        <button class="tab active" onclick="showTab('plan_to_watch')">📝 Буду смотреть (<?= count($plan_to_watch) ?>)</button>
        <button class="tab" onclick="showTab('watching')">▶️ Смотрю (<?= count($watching) ?>)</button>
        <button class="tab" onclick="showTab('watched')">✅ Просмотрено (<?= count($watched) ?>)</button>
    </div>

    <!-- Буду смотреть -->
    <div id="plan_to_watch" class="tab-content active">
        <div class="grid">
            <?php if (empty($plan_to_watch)): ?>
                <div class="empty" style="grid-column: 1/-1;">
                    <div class="icon">📭</div>
                    <p>Нет фильмов в списке "Буду смотреть"</p>
                    <a href="catalog.php">Перейти в каталог</a>
                </div>
            <?php else: ?>
                <?php foreach ($plan_to_watch as $item): ?>
                    <div class="card" onclick="location.href='movie.php?id=<?= $item['id'] ?>'">
                        <img src="<?= !empty($item['poster']) ? htmlspecialchars($item['poster']) : 'https://via.placeholder.com/300x450?text=' . urlencode($item['title']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                        <div class="card-body">
                            <h4><?= htmlspecialchars($item['title']) ?></h4>
                            <p><?= $item['year'] ?? '—' ?></p>
                            <span class="card-status status-plan">📝 Буду смотреть</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Смотрю -->
    <div id="watching" class="tab-content">
        <div class="grid">
            <?php if (empty($watching)): ?>
                <div class="empty" style="grid-column: 1/-1;">
                    <div class="icon">📭</div>
                    <p>Нет фильмов в списке "Смотрю"</p>
                    <a href="catalog.php">Перейти в каталог</a>
                </div>
            <?php else: ?>
                <?php foreach ($watching as $item): ?>
                    <div class="card" onclick="location.href='movie.php?id=<?= $item['id'] ?>'">
                        <img src="<?= !empty($item['poster']) ? htmlspecialchars($item['poster']) : 'https://via.placeholder.com/300x450?text=' . urlencode($item['title']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                        <div class="card-body">
                            <h4><?= htmlspecialchars($item['title']) ?></h4>
                            <p><?= $item['year'] ?? '—' ?></p>
                            <span class="card-status status-watching">▶️ Смотрю</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Просмотрено -->
    <div id="watched" class="tab-content">
        <div class="grid">
            <?php if (empty($watched)): ?>
                <div class="empty" style="grid-column: 1/-1;">
                    <div class="icon">📭</div>
                    <p>Нет просмотренных фильмов</p>
                    <a href="catalog.php">Перейти в каталог</a>
                </div>
            <?php else: ?>
                <?php foreach ($watched as $item): ?>
                    <div class="card" onclick="location.href='movie.php?id=<?= $item['id'] ?>'">
                        <img src="<?= !empty($item['poster']) ? htmlspecialchars($item['poster']) : 'https://via.placeholder.com/300x450?text=' . urlencode($item['title']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                        <div class="card-body">
                            <h4><?= htmlspecialchars($item['title']) ?></h4>
                            <p><?= $item['year'] ?? '—' ?></p>
                            <span class="card-status status-watched">✅ Просмотрено</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- ===== МОИ РЕЦЕНЗИИ ===== -->
    <div class="section-title">
        📝 Мои рецензии
        <span class="count">(всего: <?= count($reviews) ?>)</span>
    </div>

    <?php if (empty($reviews)): ?>
        <div class="empty">
            <div class="icon">📝</div>
            <p>Вы ещё не написали ни одной рецензии</p>
            <a href="catalog.php">Перейти в каталог и оценить фильм</a>
        </div>
    <?php else: ?>
        <?php foreach ($reviews as $review): ?>
            <div class="review-item" onclick="location.href='movie.php?id=<?= $review['movie_id'] ?>'" style="cursor: pointer;">
                <div class="review-header">
                    <span class="review-movie">🎬 <?= htmlspecialchars($review['movie_title']) ?></span>
                    <span class="review-rating">⭐ <?= $review['rating'] ?>/10</span>
                </div>
                <div class="review-text"><?= nl2br(htmlspecialchars($review['review_text'] ?? 'Без текста')) ?></div>
                <div class="review-date">📅 <?= date('d.m.Y H:i', strtotime($review['created_at'])) ?></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <footer style="margin-top: 50px; padding: 20px; border-top: 1px solid #252836; text-align: center; color: #555; font-size: 13px;">
        © 2026 CineMate • support@cinemate.ru
    </footer>
</div>

<script>
// ==========================================
// ПЕРЕКЛЮЧЕНИЕ ВКЛАДОК
// ==========================================
function showTab(tabId) {
    // Скрываем все вкладки
    document.querySelectorAll('.tab-content').forEach(el => {
        el.classList.remove('active');
    });
    document.querySelectorAll('.tab').forEach(el => {
        el.classList.remove('active');
    });
    
    // Показываем выбранную
    document.getElementById(tabId).classList.add('active');
    document.querySelector(`.tab[onclick*="${tabId}"]`).classList.add('active');
}

// ==========================================
// ФОРМА РЕДАКТИРОВАНИЯ
// ==========================================
function toggleEditForm() {
    const form = document.getElementById('editForm');
    form.classList.toggle('visible');
}
</script>

</body>
</html>