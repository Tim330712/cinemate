<?php
// php/watchlist.php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    die(json_encode(['success' => false, 'message' => 'Авторизуйтесь']));
}

$action = $_GET['action'] ?? '';
$movie_id = isset($_GET['movie_id']) ? intval($_GET['movie_id']) : 0;
$user_id = $_SESSION['user_id'];

if (!$movie_id) {
    die(json_encode(['success' => false, 'message' => 'Не указан фильм']));
}

// Добавление в список
if ($action === 'add') {
    // Проверяем, есть ли уже
    $stmt = $pdo->prepare("SELECT id FROM watchlist WHERE user_id = ? AND movie_id = ?");
    $stmt->execute([$user_id, $movie_id]);
    if ($stmt->fetch()) {
        // Если есть - обновляем статус
        $status = $_GET['status'] ?? 'plan_to_watch';
        $stmt = $pdo->prepare("UPDATE watchlist SET status = ? WHERE user_id = ? AND movie_id = ?");
        $result = $stmt->execute([$status, $user_id, $movie_id]);
    } else {
        // Если нет - добавляем
        $status = $_GET['status'] ?? 'plan_to_watch';
        $stmt = $pdo->prepare("INSERT INTO watchlist (user_id, movie_id, status) VALUES (?, ?, ?)");
        $result = $stmt->execute([$user_id, $movie_id, $status]);
    }
    echo json_encode(['success' => $result]);
    exit;
}

// Удаление из списка
if ($action === 'remove') {
    $stmt = $pdo->prepare("DELETE FROM watchlist WHERE user_id = ? AND movie_id = ?");
    $result = $stmt->execute([$user_id, $movie_id]);
    echo json_encode(['success' => $result]);
    exit;
}

// Обновление статуса
if ($action === 'update_status') {
    $status = $_GET['status'] ?? 'plan_to_watch';
    $stmt = $pdo->prepare("UPDATE watchlist SET status = ? WHERE user_id = ? AND movie_id = ?");
    $result = $stmt->execute([$status, $user_id, $movie_id]);
    echo json_encode(['success' => $result]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Неверное действие']);
?>