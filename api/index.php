<?php
// Перенаправляем запросы на оригинальный index.php
$request_uri = $_SERVER['REQUEST_URI'];

// Определяем, какой файл нужно загрузить
if ($request_uri === '/' || $request_uri === '/index.php') {
    require __DIR__ . '/../index.php';
} elseif (strpos($request_uri, '.php') !== false) {
    // Извлекаем имя файла из URI
    $file = basename($request_uri);
    $file_path = __DIR__ . '/../' . $file;
    
    if (file_exists($file_path)) {
        require $file_path;
    } else {
        http_response_code(404);
        require __DIR__ . '/../404.php';
    }
} else {
    // Для других маршрутов можно добавить логику
    // или перенаправлять на index.php
    require __DIR__ . '/../index.php';
}
?>