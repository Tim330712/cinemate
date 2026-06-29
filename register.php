<?php
// php/register.php - ОБРАБОТЧИК РЕГИСТРАЦИИ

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
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$full_name = trim($_POST['full_name'] ?? '');
$password = $_POST['password'] ?? '';

// ============================================
// ВАЛИДАЦИЯ
// ============================================
$errors = [];

if (empty($username) || strlen($username) < 3) {
    $errors[] = 'Имя пользователя должно содержать минимум 3 символа';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Введите корректный email';
}

if (strlen($password) < 6) {
    $errors[] = 'Пароль должен содержать минимум 6 символов';
}

if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'message' => implode('<br>', $errors)
    ]);
    exit;
}

// ============================================
// РЕГИСТРАЦИЯ
// ============================================
try {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Пользователь с таким именем или email уже существует'
        ]);
        exit;
    }
    
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("
        INSERT INTO users (username, email, password_hash, full_name, role) 
        VALUES (?, ?, ?, ?, 'user')
    ");
    
    $result = $stmt->execute([$username, $email, $password_hash, $full_name]);
    
    if ($result) {
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['username'] = $username;
        $_SESSION['full_name'] = $full_name;
        $_SESSION['role'] = 'user';
        
        echo json_encode([
            'success' => true,
            'message' => 'Регистрация успешна!',
            'redirect' => 'profile.php'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Ошибка при сохранении'
        ]);
    }
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка БД: ' . $e->getMessage()
    ]);
}
?>