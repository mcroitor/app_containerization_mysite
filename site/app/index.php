<?php

declare(strict_types=1);

require_once __DIR__ . '/modules/database.php';
require_once __DIR__ . '/modules/page.php';

$page = new Page(__DIR__ . '/templates/index.tpl');
$siteName = 'mysite';

function render_page(Page $page, int $status, string $siteName, string $title, string $content): void
{
    http_response_code($status);
    header('Content-Type: text/html; charset=utf-8');

    echo $page->Render([
        'site-name' => htmlspecialchars($siteName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
        'title' => htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
        'content' => $content,
    ]);
}

$slug = $_GET['page'] ?? 'home';
if (!is_string($slug) || !preg_match('/^[a-z0-9-]+$/', $slug)) {
    render_page(
        $page,
        400,
        $siteName,
        'Неверный запрос',
        '<p>Некорректный параметр страницы.</p>'
    );
    exit;
}

try {
    $config = require __DIR__ . '/config.php';
    $siteName = $config['site']['name'];

    $db = new Database(
        $config['db']['dsn'],
        $config['db']['username'],
        $config['db']['password']
    );

    $rows = $db->Fetch(
        'SELECT title, content FROM pages WHERE slug = :slug LIMIT 1',
        ['slug' => $slug]
    );
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    render_page(
        $page,
        503,
        $siteName,
        'Сервис временно недоступен',
        '<p>Не удалось подключиться к базе данных.</p>'
    );
    exit;
}

if ($rows === []) {
    render_page(
        $page,
        404,
        $siteName,
        'Страница не найдена',
        '<p>Запрошенная страница не существует.</p><p><a href="/index.php?page=home">На главную</a></p>'
    );
    exit;
}

$data = $rows[0];
render_page(
    $page,
    200,
    $siteName,
    (string) $data['title'],
    nl2br(htmlspecialchars((string) $data['content'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'))
);
