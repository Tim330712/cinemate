<?php
// admin/views.php
require_once '../php/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$view = $_GET['view'] ?? '';

$available_views = [
    'v_movies_with_genres' => '🎬 Фильмы с жанрами',
    'v_reviews_with_users' => '📝 Рецензии с пользователями',
    'v_movie_stats' => '📊 Статистика фильмов'
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Представления</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #0a0a1a; color: #fff; padding: 20px; }
        .container { max-width: 1400px; margin: 0 auto; }
        h1 { color: #ffc107; margin-bottom: 20px; }
        .back-link { color: #ffc107; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: #0f111a; border-radius: 12px; overflow: hidden; margin-top: 20px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #252836; }
        th { background: #1a1a2e; color: #ffc107; }
        .views-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin: 20px 0; }
        .view-btn { display: block; padding: 12px; background: #0f111a; border: 1px solid #252836; border-radius: 8px; color: #fff; text-decoration: none; text-align: center; transition: 0.2s; }
        .view-btn:hover { border-color: #ffc107; color: #ffc107; }
        .view-btn.active { border-color: #ffc107; background: rgba(255, 193, 7, 0.1); }
        .empty { text-align: center; padding: 40px; color: #888; }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">← Назад в админ-панель</a>
        <h1>📊 Представления</h1>
        
        <div class="views-grid">
            <?php foreach($available_views as $key => $name): ?>
                <a href="views.php?view=<?= $key ?>" class="view-btn <?= $view === $key ? 'active' : '' ?>"><?= $name ?></a>
            <?php endforeach; ?>
        </div>
        
        <?php if($view && array_key_exists($view, $available_views)): ?>
            <h2 style="color: #ffc107; margin: 20px 0;"><?= $available_views[$view] ?></h2>
            <?php
            try {
                $data = $pdo->query("SELECT * FROM $view")->fetchAll();
                if(empty($data)) {
                    echo '<div class="empty">Нет данных</div>';
                } else {
                    $columns = array_keys($data[0]);
                    echo '<table><thead><tr>';
                    foreach($columns as $col) echo "<th>" . htmlspecialchars($col) . "</th>";
                    echo '</tr></thead><tbody>';
                    foreach($data as $row) {
                        echo '<tr>';
                        foreach($row as $value) {
                            echo '<td>' . htmlspecialchars($value ?? '—') . '</td>';
                        }
                        echo '</tr>';
                    }
                    echo '</tbody></table>';
                }
            } catch(PDOException $e) {
                echo '<div class="empty">Ошибка: ' . $e->getMessage() . '</div>';
            }
            ?>
        <?php else: ?>
            <div class="empty">Выберите представление для просмотра</div>
        <?php endif; ?>
    </div>
</body>
</html>