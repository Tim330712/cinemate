<?php
// php/api/omdb.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Включаем отображение ошибок
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Подключаем конфигурацию БД
require_once __DIR__ . '/../config.php';

$api_key = '1640cfa';

// Получаем параметры
$action = isset($_GET['action']) ? $_GET['action'] : (isset($_POST['action']) ? $_POST['action'] : '');
$query = isset($_GET['query']) ? $_GET['query'] : '';
$imdb_id = isset($_POST['imdb_id']) ? $_POST['imdb_id'] : (isset($_GET['id']) ? $_GET['id'] : '');

// Логирование для отладки
error_log("OMDB API called with action: " . $action . ", query: " . $query . ", id: " . $imdb_id);

// Если action не передан, но есть query - автоматически определяем action=search
if (empty($action) && !empty($query)) {
    $action = 'search';
}

// Если action не передан и нет query - показываем справку
if (empty($action)) {
    echo json_encode([
        'error' => 'Action required. Используйте: ?action=search&query=matrix',
        'examples' => [
            'search' => '?action=search&query=matrix',
            'details' => '?action=details&id=tt0133093',
            'import' => 'POST with imdb_id'
        ]
    ]);
    exit;
}

// ============================================
// 1. ПОИСК ФИЛЬМОВ ПО НАЗВАНИЮ
// ============================================
if ($action === 'search') {
    if (empty($query)) {
        echo json_encode(['error' => 'Введите название фильма']);
        exit;
    }
    
    $url = "http://www.omdbapi.com/?apikey=" . $api_key . "&s=" . urlencode($query);
    
    // Пробуем file_get_contents
    $response = @file_get_contents($url);
    
    // Если не работает, пробуем curl
    if ($response === false && function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $response = curl_exec($ch);
        curl_close($ch);
    }
    
    if ($response === false) {
        echo json_encode(['error' => 'Не удалось подключиться к OMDB API']);
        exit;
    }
    
    echo $response;
    exit;
}

// ============================================
// 2. ПОЛУЧЕНИЕ ДЕТАЛЕЙ ФИЛЬМА ПО ID
// ============================================
if ($action === 'details') {
    if (empty($imdb_id)) {
        echo json_encode(['error' => 'ID required. Use ?action=details&id=tt0133093']);
        exit;
    }
    
    $url = "http://www.omdbapi.com/?apikey=" . $api_key . "&i=" . urlencode($imdb_id) . "&plot=full";
    
    $response = @file_get_contents($url);
    
    if ($response === false && function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $response = curl_exec($ch);
        curl_close($ch);
    }
    
    if ($response === false) {
        echo json_encode(['error' => 'Не удалось получить данные о фильме']);
        exit;
    }
    
    echo $response;
    exit;
}

// ============================================
// 3. ИМПОРТ ФИЛЬМА В БАЗУ ДАННЫХ
// ============================================
if ($action === 'import') {
    if (empty($imdb_id)) {
        echo json_encode(['error' => 'Укажите ID фильма']);
        exit;
    }
    
    // Проверяем подключение к БД
    if (!$pdo) {
        echo json_encode(['error' => 'Ошибка подключения к базе данных']);
        exit;
    }
    
    // Получаем данные из OMDB
    $url = "http://www.omdbapi.com/?apikey=" . $api_key . "&i=" . urlencode($imdb_id) . "&plot=full";
    
    $response = @file_get_contents($url);
    if ($response === false && function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $response = curl_exec($ch);
        curl_close($ch);
    }
    
    if ($response === false) {
        echo json_encode(['error' => 'Не удалось получить данные о фильме']);
        exit;
    }
    
    $data = json_decode($response, true);
    
    if (!$data || $data['Response'] === 'False') {
        echo json_encode(['error' => $data['Error'] ?? 'Фильм не найден']);
        exit;
    }
    
    try {
        // Проверяем существование фильма
        $stmt = $pdo->prepare("SELECT id FROM movies WHERE title = ? AND year = ?");
        $stmt->execute([$data['Title'], intval($data['Year'])]);
        if ($stmt->fetch()) {
            echo json_encode(['error' => 'Фильм "' . $data['Title'] . '" уже существует в базе']);
            exit;
        }
        
        // Поиск или создание жанра
        $genre_name = !empty($data['Genre']) ? explode(',', $data['Genre'])[0] : '';
        $genre_id = null;
        if ($genre_name) {
            $stmt = $pdo->prepare("SELECT id FROM genres WHERE name LIKE ?");
            $stmt->execute(["%" . trim($genre_name) . "%"]);
            $genre = $stmt->fetch();
            if ($genre) {
                $genre_id = $genre['id'];
            } else {
                $stmt = $pdo->prepare("INSERT INTO genres (name, description) VALUES (?, ?)");
                $stmt->execute([trim($genre_name), '']);
                $genre_id = $pdo->lastInsertId();
            }
        }
        
        // Подготовка данных
        $title = $data['Title'] ?? '';
        $year = !empty($data['Year']) ? intval($data['Year']) : 0;
        $rating = !empty($data['imdbRating']) ? floatval($data['imdbRating']) : 0;
        $description = $data['Plot'] ?? '';
        $poster = ($data['Poster'] !== 'N/A') ? $data['Poster'] : '';
        $director = $data['Director'] ?? '';
        $actors = $data['Actors'] ?? '';
        $duration = !empty($data['Runtime']) ? intval($data['Runtime']) : 0;
        $imdb_id_db = $data['imdbID'] ?? '';
        
        // Сохраняем в БД
        $stmt = $pdo->prepare("
            INSERT INTO movies (title, year, rating, description, poster, director, actors, duration, imdb_id, genre_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $result = $stmt->execute([
            $title,
            $year,
            $rating,
            $description,
            $poster,
            $director,
            $actors,
            $duration,
            $imdb_id_db,
            $genre_id
        ]);
        
        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Фильм "' . $title . '" успешно импортирован!',
                'movie_id' => $pdo->lastInsertId(),
                'movie' => $data
            ]);
        } else {
            echo json_encode(['error' => 'Ошибка при сохранении в базу данных']);
        }
        
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Ошибка БД: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['error' => 'Неверное действие. Используйте: action=search, action=details или action=import']);
?>