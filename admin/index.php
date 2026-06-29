<?php
// admin/index.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../php/config.php';

if (!isset($pdo)) {
    die('❌ Ошибка: $pdo не определена');
}

// Проверка прав администратора
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель CineMate</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #0a0a1a; color: #fff; }
        .container { max-width: 1400px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; border-bottom: 1px solid #252836; flex-wrap: wrap; gap: 15px; }
        .logo { font-size: 28px; font-weight: 800; color: #ffc107; }
        .user-info { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
        .btn { padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-block; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-danger:hover { background: #c82333; }
        .btn-gold { background: #ffc107; color: #111; }
        .btn-gold:hover { background: #e0a800; }
        .btn-sm { padding: 4px 10px; font-size: 12px; }
        .dashboard { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin: 30px 0; }
        .stat-card { background: #0f111a; padding: 20px; border-radius: 12px; border: 1px solid #252836; }
        .stat-value { font-size: 32px; font-weight: 700; color: #ffc107; }
        .stat-label { color: #888; margin-top: 5px; }
        .admin-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .admin-card { background: #0f111a; padding: 24px; border-radius: 12px; border: 1px solid #252836; }
        .admin-card h3 { margin-bottom: 15px; color: #ffc107; }
        .admin-card ul { list-style: none; }
        .admin-card li { padding: 10px 0; border-bottom: 1px solid #1a1a2e; }
        .admin-card li:last-child { border-bottom: none; }
        .admin-card a { color: #fff; text-decoration: none; transition: 0.2s; }
        .admin-card a:hover { color: #ffc107; }
        
        .omdb-card { 
            grid-column: 1 / -1; 
            margin-bottom: 30px; 
            background: #0f111a; 
            padding: 24px; 
            border-radius: 12px; 
            border: 1px solid #252836; 
        }
        .omdb-card h3 { 
            margin-bottom: 15px; 
            color: #ffc107; 
        }
        .omdb-card .search-row { 
            display: flex; 
            gap: 15px; 
            margin-top: 15px; 
        }
        .omdb-card .search-row input { 
            flex: 1; 
            padding: 12px; 
            background: #1a1a2e; 
            border: 1px solid #252836; 
            border-radius: 8px; 
            color: #fff; 
        }
        .omdb-card .search-row input:focus { 
            outline: none; 
            border-color: #ffc107; 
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
            border-color: #ffc107; 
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
        }
        .omdb-item p { 
            color: #888; 
        }
        .import-btn { 
            margin-top: 10px; 
            padding: 5px 15px; 
            background: #ffc107; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-weight: 600; 
            color: #111; 
        }
        .import-btn:hover { 
            background: #e0a800; 
        }
        
        .error-box { background: #dc3545; padding: 20px; border-radius: 12px; margin: 20px 0; color: #fff; }
        
        @media(max-width: 768px) {
            .dashboard { grid-template-columns: repeat(2, 1fr); }
            .admin-grid { grid-template-columns: 1fr; }
            .header { flex-direction: column; align-items: center; text-align: center; }
            .omdb-results { grid-template-columns: repeat(2, 1fr); }
            .omdb-card .search-row { flex-direction: column; }
        }
        @media(max-width: 480px) {
            .omdb-results { grid-template-columns: 1fr; }
            .dashboard { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🎬 CineMate Admin</div>
            <div class="user-info">
                <span>👤 <?= htmlspecialchars($_SESSION['username'] ?? 'Гость') ?></span>
                <a href="../php/logout.php" class="btn btn-danger">🚪 Выйти</a>
            </div>
        </div>

        <?php
        try {
            $stats = [
                'users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
                'movies' => $pdo->query("SELECT COUNT(*) FROM movies")->fetchColumn(),
                'reviews' => $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn(),
                'genres' => $pdo->query("SELECT COUNT(*) FROM genres")->fetchColumn()
            ];
        } catch (PDOException $e) {
            echo '<div class="error-box">';
            echo '<strong>❌ Ошибка базы данных:</strong> ' . $e->getMessage() . '<br>';
            echo '<strong>Решение:</strong> Проверьте, что база данных ' . $dbname . ' существует и таблицы созданы.';
            echo '</div>';
            $stats = ['users' => 0, 'movies' => 0, 'reviews' => 0, 'genres' => 0];
        }
        ?>

        <div class="dashboard">
            <div class="stat-card"><div class="stat-value"><?= $stats['users'] ?? 0 ?></div><div class="stat-label">👥 Пользователи</div></div>
            <div class="stat-card"><div class="stat-value"><?= $stats['movies'] ?? 0 ?></div><div class="stat-label">🎬 Фильмы</div></div>
            <div class="stat-card"><div class="stat-value"><?= $stats['reviews'] ?? 0 ?></div><div class="stat-label">📝 Рецензии</div></div>
            <div class="stat-card"><div class="stat-value"><?= $stats['genres'] ?? 0 ?></div><div class="stat-label">🎭 Жанры</div></div>
        </div>

        <!-- ========================================= -->
        <!-- БЛОК ИМПОРТА ИЗ OMDB -->
        <!-- ========================================= -->
        <div class="omdb-card">
            <h3>🔍 Импорт из OMDB</h3>
            <div class="search-row">
                <input type="text" id="omdbAdminSearch" placeholder="Введите название фильма..." onkeypress="if(event.key==='Enter') searchOMDBAdmin()">
                <button onclick="searchOMDBAdmin()" class="btn-gold">🔍 Найти</button>
            </div>
            <div id="omdbAdminResults" class="omdb-results">
                <p style="color: #888; grid-column: 1/-1; text-align: center;">Введите название фильма для поиска</p>
            </div>
        </div>
        <!-- ========================================= -->

        <h2 style="margin: 30px 0 20px;">📋 Управление данными</h2>
        <div class="admin-grid">
            <div class="admin-card">
                <h3>🎬 Фильмы</h3>
                <ul>
                    <li><a href="movies.php">📋 Список фильмов</a></li>
                </ul>
            </div>
            <div class="admin-card">
                <h3>👥 Пользователи</h3>
                <ul>
                    <li><a href="users.php">📋 Список пользователей</a></li>
                </ul>
            </div>
            <div class="admin-card">
                <h3>📝 Рецензии</h3>
                <ul>
                    <li><a href="reviews.php">📋 Список рецензий</a></li>
                </ul>
            </div>
            <div class="admin-card">
                <h3>🎭 Жанры</h3>
                <ul>
                    <li><a href="genres.php">📋 Список жанров</a></li>
                </ul>
            </div>
            <div class="admin-card">
                <h3>📊 Представления (Views)</h3>
                <ul>
                    <li><a href="views.php?view=v_movies_with_genres">🎬 Фильмы с жанрами</a></li>
                    <li><a href="views.php?view=v_reviews_with_users">📝 Рецензии с пользователями</a></li>
                    <li><a href="views.php?view=v_movie_stats">📊 Статистика фильмов</a></li>
                    <li><a href="views.php?view=v_user_activity">📊 Активность пользователей</a></li>
                    <li><a href="views.php?view=v_recent_reviews">🆕 Последние рецензии</a></li>
                </ul>
            </div>
            <div class="admin-card">
                <h3>⚙️ Действия</h3>
                <ul>
                    <li><a href="?refresh=1">🔄 Обновить статистику</a></li>
                    <li><a href="../php/logout.php">🚪 Выйти</a></li>
                </ul>
            </div>
        </div>
    </div>

    <script>
    // ===================================================
    // ПОИСК В OMDB
    // ===================================================
    async function searchOMDBAdmin() {
        const query = document.getElementById('omdbAdminSearch').value.trim();
        const container = document.getElementById('omdbAdminResults');
        
        if (!query) {
            container.innerHTML = '<p style="color: #888; grid-column: 1/-1; text-align: center;">⚠️ Введите название фильма</p>';
            return;
        }
        
        container.innerHTML = '<p style="color: #888; grid-column: 1/-1; text-align: center;">⏳ Поиск фильмов...</p>';
        
        try {
            // ===== ИСПРАВЛЕННЫЙ ПУТЬ! =====
            const url = '../php/api/omdb.php?action=search&query=' + encodeURIComponent(query);
            console.log('🔍 Запрос:', url);
            
            const response = await fetch(url);
            const data = await response.json();
            
            console.log('📦 Ответ:', data);
            
            if (data.error) {
                container.innerHTML = '<p style="color: #dc3545; grid-column: 1/-1; text-align: center;">❌ ' + data.error + '</p>';
                return;
            }
            
            if (data.Response === 'False') {
                container.innerHTML = '<p style="color: #dc3545; grid-column: 1/-1; text-align: center;">❌ ' + (data.Error || 'Фильмы не найдены') + '</p>';
                return;
            }
            
            if (!data.Search || data.Search.length === 0) {
                container.innerHTML = '<p style="color: #888; grid-column: 1/-1; text-align: center;">🎞️ Фильмы не найдены</p>';
                return;
            }
            
            container.innerHTML = data.Search.map(movie => `
                <div class="omdb-item">
                    <img src="${movie.Poster !== 'N/A' ? movie.Poster : 'https://via.placeholder.com/300x450'}" 
                         alt="${movie.Title}"
                         onerror="this.src='https://via.placeholder.com/300x450'">
                    <h4>${movie.Title}</h4>
                    <p>${movie.Year}</p>
                    <button onclick="importMovieAdmin('${movie.imdbID}')" class="import-btn">📥 Импорт</button>
                </div>
            `).join('');
            
        } catch (error) {
            console.error('❌ Ошибка:', error);
            container.innerHTML = '<p style="color: #dc3545; grid-column: 1/-1; text-align: center;">❌ Ошибка: ' + error.message + '</p>';
        }
    }

    // ===================================================
    // ИМПОРТ ФИЛЬМА
    // ===================================================
    async function importMovieAdmin(imdbId) {
        if (!confirm('Импортировать фильм?')) return;
        
        const formData = new FormData();
        formData.append('action', 'import');
        formData.append('imdb_id', imdbId);
        
        try {
            const response = await fetch('../php/api/omdb.php', {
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
            console.error('❌ Ошибка импорта:', error);
            alert('❌ Ошибка при импорте фильма');
        }
    }
    </script>
</body>
</html>