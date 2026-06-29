<?php
// php/check_session.php
require_once 'config.php';

echo "<h2>📋 Проверка сессии</h2>";

if (isset($_SESSION['user_id'])) {
    echo "✅ Вы авторизованы!<br>";
    echo "👤 ID: " . $_SESSION['user_id'] . "<br>";
    echo "👤 Имя: " . ($_SESSION['username'] ?? 'Не указано') . "<br>";
    echo "👑 Роль: " . ($_SESSION['role'] ?? 'user') . "<br>";
    echo "<a href='../movie.php?id=1'>Вернуться к фильму</a>";
} else {
    echo "❌ Вы НЕ авторизованы<br>";
    echo "<a href='../login.php'>Войти</a>";
}
?>