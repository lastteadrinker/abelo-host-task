<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$pageTitle} — Blogy.</title>
</head>
<body>
    <header>
        <a href="/">Blogy.</a>
    </header>
    <main>
        {block name="content"}{/block}
    </main>
    <footer>© {$smarty.now|date_format:"%Y"} Blogy.</footer>
</body>
</html>
