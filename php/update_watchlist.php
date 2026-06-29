<?php
// php/update_watchlist.php - Обновление статуса в списке просмотра
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    die(json_encode(['success' => false, 'message' => 'Авторизуйтесь']));
}

$user_id = $_SESSION['user_id'];
$movie_id = isset($_POST['movie_id']) ? intval($_POST['movie_id']) : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';

if (!$movie_id) {
    die(json_encode(['success' => false, 'message' => 'Не указан фильм']));
}

try {
    if ($action === 'add') {
        $status = isset($_POST['status']) ? $_POST['status'] : 'plan_to_watch';
        
        // Проверяем, есть ли уже в списке
        $stmt = $pdo->prepare("SELECT id, status FROM watchlist WHERE user_id = ? AND movie_id = ?");
        $stmt->execute([$user_id, $movie_id]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Обновляем статус
            $stmt = $pdo->prepare("UPDATE watchlist SET status = ? WHERE user_id = ? AND movie_id = ?");
            $result = $stmt->execute([$status, $user_id, $movie_id]);
            $message = 'Статус обновлён';
        } else {
            // Добавляем в список
            $stmt = $pdo->prepare("INSERT INTO watchlist (user_id, movie_id, status) VALUES (?, ?, ?)");
            $result = $stmt->execute([$user_id, $movie_id, $status]);
            $message = 'Фильм добавлен в список';
        }
        
        // Получаем обновлённую статистику
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'plan_to_watch' THEN 1 ELSE 0 END) as plan,
                SUM(CASE WHEN status = 'watching' THEN 1 ELSE 0 END) as watching,
                SUM(CASE WHEN status = 'watched' THEN 1 ELSE 0 END) as watched
            FROM watchlist 
            WHERE user_id = ?
        ");
        $stmt->execute([$user_id]);
        $stats = $stmt->fetch();
        
        echo json_encode([
            'success' => true,
            'message' => $message,
            'stats' => $stats
        ]);
        
    } elseif ($action === 'remove') {
        $stmt = $pdo->prepare("DELETE FROM watchlist WHERE user_id = ? AND movie_id = ?");
        $result = $stmt->execute([$user_id, $movie_id]);
        
        echo json_encode([
            'success' => $result,
            'message' => $result ? 'Фильм удалён из списка' : 'Ошибка удаления'
        ]);
        
    } elseif ($action === 'get_status') {
        $stmt = $pdo->prepare("SELECT status FROM watchlist WHERE user_id = ? AND movie_id = ?");
        $stmt->execute([$user_id, $movie_id]);
        $status = $stmt->fetch();
        
        echo json_encode([
            'success' => true,
            'in_list' => $status ? true : false,
            'status' => $status ? $status['status'] : null
        ]);
        
    } else {
        echo json_encode(['success' => false, 'message' => 'Неверное действие']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка БД: ' . $e->getMessage()]);
}
?>