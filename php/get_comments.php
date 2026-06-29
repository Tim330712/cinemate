<?php
// php/get_comments.php - Получение комментариев к рецензии
require_once 'config.php';

$review_id = isset($_GET['review_id']) ? intval($_GET['review_id']) : 0;

if (!$review_id) {
    die(json_encode(['success' => false, 'message' => 'Не указана рецензия']));
}

try {
    $stmt = $pdo->prepare("
        SELECT c.*, u.username, u.full_name 
        FROM review_comments c 
        JOIN users u ON c.user_id = u.id 
        WHERE c.review_id = ? 
        ORDER BY c.created_at ASC
    ");
    $stmt->execute([$review_id]);
    $comments = $stmt->fetchAll();
    
    foreach ($comments as &$comment) {
        $comment['created_at'] = date('d.m.Y H:i', strtotime($comment['created_at']));
    }
    
    echo json_encode([
        'success' => true,
        'comments' => $comments
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>