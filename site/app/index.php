<?php

declare(strict_types=1);

$config = require __DIR__ . '/config.php';
require __DIR__ . '/db.php';

function render_error(int $status, string $title, string $message): void
{
    http_response_code($status);
    header('Content-Type: text/html; charset=utf-8');
    ?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
<main class="container">
    <h1><?= htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <p><a href="/index.php?page=home">На главную</a></p>
</main>
</body>
</html>
    <?php
}

$slug = $_GET['page'] ?? 'home';
if (!is_string($slug) || !preg_match('/^[a-z0-9-]+$/', $slug)) {
    render_error(400, 'Неверный запрос', 'Некорректный параметр страницы.');
    exit;
}

try {
    $pdo = db_connect($config['db']);
    $page = db_find_page($pdo, $slug);
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    render_error(503, 'Сервис временно недоступен', 'Не удалось подключиться к базе данных.');
    exit;
}

if ($page === null) {
    render_error(404, 'Страница не найдена', 'Запрошенная страница не существует.');
    exit;
}

header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($page['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
<header class="container">
    <nav>
        <a href="/index.php?page=home">Главная</a>
        <a href="/index.php?page=about">О курсе</a>
        <a href="/index.php?page=contacts">Контакты</a>
    </nav>
</header>
<main class="container">
    <h1><?= htmlspecialchars($page['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
    <div><?= nl2br(htmlspecialchars($page['content'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?></div>
</main>
</body>
</html>
