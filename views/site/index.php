<div class="page-header">
    <h1>Картотека абонентов</h1>
</div>

<div class="card card-gray">
    <h2>Добро пожаловать в систему учёта абонентов</h2>

    <?php if (!\Src\Session::get('user_id')): ?>
        <div class="section-divider">
            <h3>Вход в систему</h3>
            <div class="button-group">
                <a href="<?= $app->settings->getRootPath() ?>/login" class="btn btn-primary">Войти</a>
                <a href="<?= $app->settings->getRootPath() ?>/signup" class="btn btn-success">Регистрация</a>
            </div>
        </div>
    <?php else: ?>
        <div class="section-divider">
            <h3>Переход в личный кабинет</h3>
            <div class="button-group">
                <?php if (\Src\Session::get('role') === 'admin'): ?>
                    <a href="<?= $app->settings->getRootPath() ?>/admin" class="btn btn-danger">Панель администратора</a>
                <?php else: ?>
                    <a href="<?= $app->settings->getRootPath() ?>/client" class="btn btn-info">Личный кабинет клиента</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
