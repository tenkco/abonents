<div class="form-container">
    <h2>Регистрация нового пользователя</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <form method="post" class="form">
        <div class="form-group">
            <label for="fio">ФИО:</label>
            <input type="text" name="fio" id="fio" class="form-control"
                   value="<?= htmlspecialchars($_POST['fio'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="passport">Паспортные данные:</label>
            <input type="text" name="passport" id="passport" class="form-control"
                   value="<?= htmlspecialchars($_POST['passport'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="address">Адрес:</label>
            <textarea name="address" id="address" rows="3" class="form-control"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label for="contact_phone">Контактный телефон:</label>
            <input type="text" name="contact_phone" id="contact_phone" class="form-control"
                   value="<?= htmlspecialchars($_POST['contact_phone'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="login">Логин:</label>
            <input type="text" name="login" id="login" class="form-control"
                   value="<?= htmlspecialchars($_POST['login'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="password">Пароль:</label>
            <input type="password" name="password" id="password" class="form-control">
        </div>

        <div class="form-group">
            <label for="password_confirm">Подтвердите пароль:</label>
            <input type="password" name="password_confirm" id="password_confirm" class="form-control">
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-success">Зарегистрироваться</button>
        </div>
    </form>
</div>