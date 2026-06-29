<?php
// admin/users.php
require_once '../php/config.php';
// ... остальной код

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.html");
    exit;
}

// Добавление/Редактирование/Удаление
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    
    if ($action === 'add') {
        $hashed = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$_POST['username'], $_POST['email'], $hashed, $_POST['full_name'], $_POST['role'] ?? 'user']);
        header("Location: users.php?success=added");
        exit;
    }
    
    if ($action === 'edit') {
        $sql = "UPDATE users SET username=?, email=?, full_name=?, role=? WHERE id=?";
        $params = [$_POST['username'], $_POST['email'], $_POST['full_name'], $_POST['role'], $_POST['id']];
        if (!empty($_POST['password'])) {
            $sql = "UPDATE users SET username=?, email=?, password=?, full_name=?, role=? WHERE id=?";
            $params = [$_POST['username'], $_POST['email'], password_hash($_POST['password'], PASSWORD_DEFAULT), $_POST['full_name'], $_POST['role'], $_POST['id']];
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        header("Location: users.php?success=edited");
        exit;
    }
    
    if ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        header("Location: users.php?success=deleted");
        exit;
    }
}

$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление пользователями</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #0a0a1a; color: #fff; padding: 20px; }
        .container { max-width: 1400px; margin: 0 auto; }
        h1 { color: #ffc107; margin-bottom: 20px; }
        .back-link { color: #ffc107; text-decoration: none; margin-bottom: 20px; display: inline-block; }
        .btn { padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; font-weight: 600; }
        .btn-success { background: #198754; color: #fff; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-warning { background: #ffc107; color: #111; }
        .btn-sm { padding: 4px 10px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; background: #0f111a; border-radius: 12px; overflow: hidden; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #252836; }
        th { background: #1a1a2e; color: #ffc107; }
        .form-container { background: #0f111a; padding: 20px; border-radius: 12px; margin: 20px 0; border: 1px solid #252836; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #ddd; }
        .form-group input, .form-group select { width: 100%; padding: 10px; background: #1a1a2e; border: 1px solid #252836; border-radius: 8px; color: #fff; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .success { background: #198754; padding: 10px; border-radius: 8px; margin-bottom: 20px; }
        .badge { padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-admin { background: #ffc107; color: #111; }
        .badge-user { background: #0d6efd; color: #fff; }
        @media(max-width: 768px) {
            .form-row { grid-template-columns: 1fr; }
            table { font-size: 12px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">← Назад в админ-панель</a>
        <h1>👥 Управление пользователями</h1>
        
        <?php if(isset($_GET['success'])): ?>
            <div class="success">
                <?php if($_GET['success'] === 'added') echo '✅ Пользователь добавлен!'; ?>
                <?php if($_GET['success'] === 'edited') echo '✅ Пользователь обновлён!'; ?>
                <?php if($_GET['success'] === 'deleted') echo '✅ Пользователь удалён!'; ?>
            </div>
        <?php endif; ?>
        
        <!-- Форма добавления -->
        <div class="form-container">
            <h3 style="color: #ffc107; margin-bottom: 15px;">
                <?= isset($_GET['edit']) ? '✏️ Редактировать пользователя' : '➕ Добавить пользователя' ?>
            </h3>
            <form method="POST">
                <input type="hidden" name="action" value="<?= isset($_GET['edit']) ? 'edit' : 'add' ?>">
                <?php if(isset($_GET['edit'])): ?>
                    <input type="hidden" name="id" value="<?= $_GET['edit'] ?>">
                <?php endif; ?>
                <div class="form-row">
                    <div class="form-group">
                        <label>Логин *</label>
                        <input type="text" name="username" required>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Пароль <?= isset($_GET['edit']) ? '(оставьте пустым для сохранения)' : '*' ?></label>
                        <input type="password" name="password" <?= isset($_GET['edit']) ? '' : 'required' ?>>
                    </div>
                    <div class="form-group">
                        <label>ФИО</label>
                        <input type="text" name="full_name">
                    </div>
                </div>
                <div class="form-group">
                    <label>Роль</label>
                    <select name="role">
                        <option value="user">Пользователь</option>
                        <option value="admin">Администратор</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Сохранить</button>
            </form>
        </div>
        
        <!-- Таблица -->
        <table>
            <thead>
                <tr><th>ID</th><th>Логин</th><th>Email</th><th>ФИО</th><th>Роль</th><th>Действия</th></tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['full_name'] ?? '—') ?></td>
                        <td><span class="badge badge-<?= $user['role'] === 'admin' ? 'admin' : 'user' ?>"><?= $user['role'] ?></span></td>
                        <td>
                            <a href="users.php?edit=<?= $user['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $user['id'] ?>">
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