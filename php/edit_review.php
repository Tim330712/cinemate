<?php
// php/edit_review.php - Редактирование рецензии
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    die(json_encode(['success' => false, 'message' => 'Авторизуйтесь']));
}

$user_id = $_SESSION['user_id'];
$review_id = isset($_POST['review_id']) ? intval($_POST['review_id']) : 0;
$rating = isset($_POST['rating']) ? floatval($_POST['rating']) : 0;
$review_text = trim($_POST['review_text'] ?? '');

if (!$review_id) {
    die(json_encode(['success' => false, 'message' => 'Не указана рецензия']));
}

if ($rating < 0 || $rating > 10) {
    die(json_encode(['success' => false, 'message' => 'Оценка должна быть от 0 до 10']));
}

if (empty($review_text)) {
    die(json_encode(['success' => false, 'message' => 'Введите текст рецензии']));
}

// Проверяем, принадлежит ли рецензия пользователю
$stmt = $pdo->prepare("SELECT user_id FROM reviews WHERE id = ?");
$stmt->execute([$review_id]);
$review = $stmt->fetch();

if (!$review) {
    die(json_encode(['success' => false, 'message' => 'Рецензия не найдена']));
}

if ($review['user_id'] != $user_id) {
    die(json_encode(['success' => false, 'message' => 'Нет прав на редактирование']));
}

$stmt = $pdo->prepare("UPDATE reviews SET rating = ?, review_text = ? WHERE id = ?");
$result = $stmt->execute([$rating, $review_text, $review_id]);

echo json_encode([
    'success' => $result,
    'message' => $result ? 'Рецензия обновлена' : 'Ошибка обновления'
]);
?>