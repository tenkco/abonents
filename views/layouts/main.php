<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Картотека абонентов</title>
    <link rel="stylesheet" href="<?= $app->settings->getRootPath() ?>/css/style.css">
</head>
<body>
<header>
    <nav class="navbar">
        <a href="<?= $app->settings->getRootPath() ?>/" class="nav-link">Главная</a>
        <?php if (!\Src\Session::get('user_id')): ?>
            <a href="<?= $app->settings->getRootPath() ?>/login" class="nav-link">Вход</a>
            <a href="<?= $app->settings->getRootPath() ?>/signup" class="nav-link">Регистрация</a>
        <?php else: ?>
            <span class="user-info">Вы вошли как <?= \Src\Session::get('role') ?></span>
            <a href="<?= $app->settings->getRootPath() ?>/logout" class="nav-link">Выход</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">
    <?= $content ?? '' ?>
</main>

</body>
</html>