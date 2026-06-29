<?php
// php/add_review.php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    die(json_encode(['success' => false, 'message' => 'Авторизуйтесь']));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die(json_encode(['success' => false, 'message' => 'Метод не разрешён']));
}

$user_id = $_SESSION['user_id'];
$movie_id = isset($_POST['movie_id']) ? intval($_POST['movie_id']) : 0;
$rating = isset($_POST['rating']) ? floatval($_POST['rating']) : 0;
$review_text = trim($_POST['review_text'] ?? '');

if (!$movie_id) {
    die(json_encode(['success' => false, 'message' => 'Не указан фильм']));
}

if ($rating < 0 || $rating > 10) {
    die(json_encode(['success' => false, 'message' => 'Оценка должна быть от 0 до 10']));
}

if (empty($review_text)) {
    die(json_encode(['success' => false, 'message' => 'Введите текст рецензии']));
}

// Проверка на дубликат
$stmt = $pdo->prepare("SELECT id FROM reviews WHERE user_id = ? AND movie_id = ?");
$stmt->execute([$user_id, $movie_id]);
if ($stmt->fetch()) {
    die(json_encode(['success' => false, 'message' => 'Вы уже оценили этот фильм']));
}

// Сохраняем рецензию
$stmt = $pdo->prepare("INSERT INTO reviews (user_id, movie_id, rating, review_text) VALUES (?, ?, ?, ?)");
$result = $stmt->execute([$user_id, $movie_id, $rating, $review_text]);

if ($result) {
    echo json_encode(['success' => true, 'message' => 'Рецензия добавлена!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка при сохранении']);
}
?>