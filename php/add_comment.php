<?php
// php/add_comment.php - Добавление комментария к рецензии
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    die(json_encode(['success' => false, 'message' => 'Авторизуйтесь']));
}

$user_id = $_SESSION['user_id'];
$review_id = isset($_POST['review_id']) ? intval($_POST['review_id']) : 0;
$comment = trim($_POST['comment'] ?? '');

if (!$review_id) {
    die(json_encode(['success' => false, 'message' => 'Не указана рецензия']));
}

if (empty($comment)) {
    die(json_encode(['success' => false, 'message' => 'Введите текст комментария']));
}

try {
    $stmt = $pdo->prepare("INSERT INTO review_comments (review_id, user_id, comment) VALUES (?, ?, ?)");
    $result = $stmt->execute([$review_id, $user_id, $comment]);
    
    if ($result) {
        // Получаем данные пользователя
        $stmt = $pdo->prepare("SELECT username, full_name FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        
        echo json_encode([
            'success' => true,
            'message' => 'Комментарий добавлен',
            'comment' => [
                'id' => $pdo->lastInsertId(),
                'comment' => $comment,
                'created_at' => date('Y-m-d H:i:s'),
                'username' => $user['username'],
                'full_name' => $user['full_name']
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ошибка при сохранении']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка БД: ' . $e->getMessage()]);
}
?>