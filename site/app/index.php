<?php

declare(strict_types=1);

$pages = require __DIR__ . '/pages.php';

$slug = $_GET['page'] ?? 'home';
if (!is_string($slug) || !preg_match('/^[a-z0-9-]+$/', $slug) || !isset($pages[$slug])) {
    http_response_code(404);
    header('Content-Type: text/html; charset=utf-8');
    ?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Страница не найдена</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
<main class="container">
    <h1>Страница не найдена</h1>
    <p>Запрошенная страница не существует.</p>
    <p><a href="/index.php?page=home">На главную</a></p>
</main>
</body>
</html>
    <?php
    exit;
}

$page = $pages[$slug];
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
