<?php
require_once '../php/config.php';  // ← ПРАВИЛЬНЫЙ ПУТЬ!

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.html");
    exit;
}

// Добавление
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'add') {
        $stmt = $pdo->prepare("INSERT INTO reviews (user_id, movie_id, rating, review_text) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_POST['user_id'], $_POST['movie_id'], $_POST['rating'], $_POST['review_text']]);
        header("Location: reviews.php?success=added");
        exit;
    }
    
    if ($action === 'edit') {
        $stmt = $pdo->prepare("UPDATE reviews SET user_id=?, movie_id=?, rating=?, review_text=? WHERE id=?");
        $stmt->execute([$_POST['user_id'], $_POST['movie_id'], $_POST['rating'], $_POST['review_text'], $_POST['id']]);
        header("Location: reviews.php?success=edited");
        exit;
    }
    
    if ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        header("Location: reviews.php?success=deleted");
        exit;
    }
}

$reviews = $pdo->query("
    SELECT r.*, u.username, m.title as movie_title 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    JOIN movies m ON r.movie_id = m.id 
    ORDER BY r.id DESC
")->fetchAll();

$users = $pdo->query("SELECT id, username FROM users ORDER BY username")->fetchAll();
$movies = $pdo->query("SELECT id, title FROM movies ORDER BY title")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление рецензиями</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #0a0a1a; color: #fff; padding: 20px; }
        .container { max-width: 1400px; margin: 0 auto; }
        h1 { color: #ffc107; margin-bottom: 20px; }
        .back-link { color: #ffc107; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: #0f111a; border-radius: 12px; overflow: hidden; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #252836; }
        th { background: #1a1a2e; color: #ffc107; }
        .btn { padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; font-weight: 600; }
        .btn-success { background: #198754; color: #fff; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-warning { background: #ffc107; color: #111; }
        .btn-sm { padding: 4px 10px; font-size: 12px; }
        .form-container { background: #0f111a; padding: 20px; border-radius: 12px; margin: 20px 0; border: 1px solid #252836; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #ddd; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; background: #1a1a2e; border: 1px solid #252836; border-radius: 8px; color: #fff; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .success { background: #198754; padding: 10px; border-radius: 8px; margin-bottom: 20px; }
        @media(max-width: 768px) {
            .form-row { grid-template-columns: 1fr; }
            table { font-size: 12px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">← Назад в админ-панель</a>
        <h1>📝 Управление рецензиями</h1>
        
        <?php if(isset($_GET['success'])): ?>
            <div class="success">
                <?php if($_GET['success'] === 'added') echo '✅ Рецензия добавлена!'; ?>
                <?php if($_GET['success'] === 'edited') echo '✅ Рецензия обновлена!'; ?>
                <?php if($_GET['success'] === 'deleted') echo '✅ Рецензия удалена!'; ?>
            </div>
        <?php endif; ?>
        
        <div class="form-container">
            <h3 style="color: #ffc107; margin-bottom: 15px;">
                <?= isset($_GET['edit']) ? '✏️ Редактировать рецензию' : '➕ Добавить рецензию' ?>
            </h3>
            <form method="POST">
                <input type="hidden" name="action" value="<?= isset($_GET['edit']) ? 'edit' : 'add' ?>">
                <?php if(isset($_GET['edit'])): ?>
                    <input type="hidden" name="id" value="<?= $_GET['edit'] ?>">
                <?php endif; ?>
                <div class="form-row">
                    <div class="form-group">
                        <label>Пользователь</label>
                        <select name="user_id" required>
                            <option value="">Выберите пользователя</option>
                            <?php foreach($users as $user): ?>
                                <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['username']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Фильм</label>
                        <select name="movie_id" required>
                            <option value="">Выберите фильм</option>
                            <?php foreach($movies as $movie): ?>
                                <option value="<?= $movie['id'] ?>"><?= htmlspecialchars($movie['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Рейтинг (0-10)</label>
                    <input type="number" name="rating" step="0.1" min="0" max="10" required>
                </div>
                <div class="form-group">
                    <label>Текст рецензии</label>
                    <textarea name="review_text" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-success">Сохранить</button>
            </form>
        </div>
        
        <table>
            <thead>
                <tr><th>ID</th><th>Пользователь</th><th>Фильм</th><th>Рейтинг</th><th>Текст</th><th>Действия</th></tr>
            </thead>
            <tbody>
                <?php foreach($reviews as $review): ?>
                    <tr>
                        <td><?= $review['id'] ?></td>
                        <td><?= htmlspecialchars($review['username']) ?></td>
                        <td><?= htmlspecialchars($review['movie_title']) ?></td>
                        <td><?= $review['rating'] ?></td>
                        <td><?= htmlspecialchars(substr($review['review_text'], 0, 50)) ?>...</td>
                        <td>
                            <a href="reviews.php?edit=<?= $review['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $review['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Удалить?')">🗑️</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>