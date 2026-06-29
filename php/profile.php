<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    die(json_encode(['success' => false, 'message' => 'Не авторизован']));
}

$user_id = $_SESSION['user_id'];

// Получение данных пользователя
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Статистика
$stats = $pdo->prepare("
    SELECT 
        (SELECT COUNT(*) FROM reviews WHERE user_id = ?) as reviews_count,
        (SELECT COUNT(*) FROM watchlist WHERE user_id = ?) as watchlist_count,
        (SELECT ROUND(AVG(rating), 1) FROM reviews WHERE user_id = ?) as avg_rating
");
$stats->execute([$user_id, $user_id, $user_id]);
$stats_data = $stats->fetch();

// Последние рецензии
$reviews = $pdo->prepare("
    SELECT r.*, m.title as movie_title 
    FROM reviews r 
    JOIN movies m ON r.movie_id = m.id 
    WHERE r.user_id = ? 
    ORDER BY r.created_at DESC 
    LIMIT 5
");
$reviews->execute([$user_id]);
$reviews_list = $reviews->fetchAll();

echo json_encode([
    'success' => true,
    'user' => $user,
    'stats' => $stats_data,
    'reviews' => $reviews_list
]);
?>