<?php
// php/auth.php - ОБРАБОТЧИК ВХОДА

// Подключаем конфигурацию
require_once 'config.php';

// Включаем отображение ошибок
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Отправляем JSON-ответ
header('Content-Type: application/json');

// Проверяем, что это POST-запрос
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Метод не разрешён'
    ]);
    exit;
}

// Получаем данные из формы
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// ============================================
// ВАЛИДАЦИЯ
// ============================================
if (empty($email) || empty($password)) {
    echo json_encode([
        'success' => false,
        'message' => 'Заполните все поля'
    ]);
    exit;
}

// ============================================
// АВТОРИЗАЦИЯ
// ============================================
try {
    // Ищем пользователя по email
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo json_encode([
            'success' => false,
            'message' => 'Пользователь не найден'
        ]);
        exit;
    }
    
    // Проверяем пароль
    if (!password_verify($password, $user['password_hash'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Неверный пароль'
        ]);
        exit;
    }
    
    // Создаём сессию
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['full_name'] = $user['full_name'] ?? $user['username'];
    $_SESSION['role'] = $user['role'] ?? 'user';
    
    // Определяем редирект
    $redirect = ($user['role'] ?? 'user') === 'admin' 
        ? 'admin/index.php' 
        : 'profile.php';
    
    echo json_encode([
        'success' => true,
        'message' => 'Вход выполнен!',
        'redirect' => $redirect
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка БД: ' . $e->getMessage()
    ]);
}
?>