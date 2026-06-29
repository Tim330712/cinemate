<?php
// php/logout.php - ВЫХОД ИЗ СИСТЕМЫ

// Запускаем сессию
session_start();

// Очищаем все данные сессии
session_destroy();

// Перенаправляем на главную страницу
header("Location: ../index.php");
exit;
?>