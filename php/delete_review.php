<?php
// php/delete_review.php - Удаление рецензии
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

// Проверяем, принадлежит ли рецензия пользователю или он админ
$stmt = $pdo->prepare("SELECT user_id FROM reviews WHERE id = ?");
$stmt->execute([$review_id]);
$review = $stmt->fetch();

if (!$review) {
    die(json_encode(['success' => false, 'message' => 'Рецензия не найдена']));
}

$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

if ($review['user_id'] != $user_id && !$is_admin) {
    die(json_encode(['success' => false, 'message' => 'Нет прав на удаление']));
}

// Удаляем рецензию (каскадно удалятся лайки и комментарии)
$stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
$result = $stmt->execute([$review_id]);

echo json_encode(['success' => $result, 'message' => $result ? 'Рецензия удалена' : 'Ошибка удаления']);
?>