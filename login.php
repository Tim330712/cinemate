<?php
// login.php - СТРАНИЦА ВХОДА

// Подключаем конфигурацию
require_once 'php/config.php';

// Если уже авторизован — перенаправляем в профиль
if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineMate — Вход</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #05060f; color: #fff; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .container { background: #0f111a; padding: 40px; border-radius: 20px; border: 1px solid #252836; max-width: 420px; width: 100%; }
        h1 { text-align: center; color: #ffc107; font-size: 32px; margin-bottom: 10px; }
        .sub { text-align: center; color: #888; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; color: #ddd; font-weight: 500; }
        .form-group input { width: 100%; padding: 12px; background: #1a1a2e; border: 1px solid #252836; border-radius: 10px; color: #fff; font-size: 16px; transition: 0.2s; }
        .form-group input:focus { outline: none; border-color: #ffc107; }
        .btn { width: 100%; padding: 14px; background: #ffc107; border: none; border-radius: 10px; font-weight: 700; font-size: 16px; cursor: pointer; color: #111; transition: 0.2s; }
        .btn:hover { background: #e0a800; }
        .error { background: #dc3545; color: #fff; padding: 10px; border-radius: 8px; margin-bottom: 20px; display: none; }
        .success { background: #198754; color: #fff; padding: 10px; border-radius: 8px; margin-bottom: 20px; display: none; }
        .switch { text-align: center; margin-top: 20px; color: #888; }
        .switch a { color: #ffc107; text-decoration: none; }
        .switch a:hover { text-decoration: underline; }
        .loader { display: none; text-align: center; margin: 10px 0; }
        .loader span { display: inline-block; animation: spin 1s linear infinite; font-size: 24px; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Вход</h1>
        <div class="sub">Войдите в свой аккаунт</div>
        <div class="error" id="errorMsg"></div>
        <div class="success" id="successMsg"></div>
        <div class="loader" id="loader"><span>⏳</span> Загрузка...</div>
        <form id="loginForm">
            <div class="form-group">
                <label>Email</label>
                <input type="email" id="email" placeholder="name@example.com" required>
            </div>
            <div class="form-group">
                <label>Пароль</label>
                <input type="password" id="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn">Войти</button>
        </form>
        <div class="switch">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></div>
    </div>

    <script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const errorMsg = document.getElementById('errorMsg');
        const successMsg = document.getElementById('successMsg');
        const loader = document.getElementById('loader');
        
        errorMsg.style.display = 'none';
        successMsg.style.display = 'none';
        loader.style.display = 'block';
        
        fetch('php/auth.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'email=' + encodeURIComponent(email) + '&password=' + encodeURIComponent(password)
        })
        .then(response => response.json())
        .then(data => {
            loader.style.display = 'none';
            console.log('Ответ сервера:', data);
            
            if (data.success) {
                successMsg.textContent = data.message || 'Вход выполнен!';
                successMsg.style.display = 'block';
                setTimeout(() => {
                    window.location.href = data.redirect || 'profile.php';
                }, 1000);
            } else {
                errorMsg.textContent = data.message || 'Ошибка входа';
                errorMsg.style.display = 'block';
            }
        })
        .catch(error => {
            loader.style.display = 'none';
            errorMsg.textContent = '❌ Ошибка: ' + error.message;
            errorMsg.style.display = 'block';
            console.error('Ошибка:', error);
        });
    });
    </script>
</body>
</html>