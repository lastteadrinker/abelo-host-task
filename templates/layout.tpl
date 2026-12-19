<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$pageTitle} — Blogy.</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="/" aria-label="Blogy. — главная">Blogy<span>.</span></a>
            <nav aria-label="Основная навигация"><a href="/">Главная</a></nav>
        </div>
    </header>
    <main class="container main-content">
        {block name="content"}{/block}
    </main>
    <footer class="site-footer">
        <div class="container footer-inner">
            <a class="brand" href="/">Blogy<span>.</span></a>
            <small>© {$smarty.now|date_format:"%Y"} Blogy. Все права защищены.</small>
        </div>
    </footer>
</body>
</html>
