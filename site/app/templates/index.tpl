<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ site-name }}: {{ title }}</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
<header class="container">
    <div>
        <h1>{{ site-name }}</h1>
        <h2>{{ title }}</h2>
    </div>
    <nav>
        <a href="/index.php?page=home">Главная</a>
        <a href="/index.php?page=about">О курсе</a>
        <a href="/index.php?page=contacts">Контакты</a>
    </nav>
</header>
<main class="container">
    <div>{{ content }}</div>
</main>
</body>
</html>
