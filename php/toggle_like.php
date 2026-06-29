<?php
// php/toggle_like.php - Лайк/дизлайк рецензии
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    die(json_encode(['success' => false, 'message' => 'Авторизуйтесь']));
}

$user_id = $_SESSION['user_id'];
$review_id = isset($_POST['review_id']) ? intval($_POST['review_id']) : 0;

if (!$review_id) {
    die(json_encode(['success' => false, 'message' => 'Не указана рецензия']));
}

// Проверяем, есть ли уже лайк
$stmt = $pdo->prepare("SELECT id FROM review_likes WHERE review_id = ? AND user_id = ?");
$stmt->execute([$review_id, $user_id]);
$like = $stmt->fetch();

if ($like) {
    // Удаляем лайк
    $stmt = $pdo->prepare("DELETE FROM review_likes WHERE review_id = ? AND user_id = ?");
    $stmt->execute([$review_id, $user_id]);
    $liked = false;
} else {
    // Добавляем лайк
    $stmt = $pdo->prepare("INSERT INTO review_likes (review_id, user_id) VALUES (?, ?)");
    $stmt->execute([$review_id, $user_id]);
    $liked = true;
}

// Обновляем общее количество лайков
$stmt = $pdo->prepare("SELECT COUNT(*) FROM review_likes WHERE review_id = ?");
$stmt->execute([$review_id]);
$total_likes = $stmt->fetchColumn();

// Обновляем поле likes в таблице reviews (для обратной совместимости)
$stmt = $pdo->prepare("UPDATE reviews SET likes = ? WHERE id = ?");
$stmt->execute([$total_likes, $review_id]);

echo json_encode([
    'success' => true,
    'liked' => $liked,
    'total_likes' => $total_likes
]);
?>