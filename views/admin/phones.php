<div class="page-header">
    <h1>Управление телефонами</h1>
</div>

<div class="card card-light">
    <h2>Добавить новый телефон</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="post" class="form">
        <div class="form-group">
            <label for="number">Номер телефона:</label>
            <input type="text" name="number" id="number" class="form-control" required
                   placeholder="+79001234567"
                   value="<?= htmlspecialchars($_POST['number'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="client_id">Клиент:</label>
            <select name="client_id" id="client_id" class="form-control" required>
                <option value="">Выберите клиента</option>
                <?php foreach ($clients as $client): ?>
                    <option value="<?= $client['id'] ?>"
                            <?= (isset($_POST['client_id']) && $_POST['client_id'] == $client['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($client['fio']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="balance">Начальный баланс:</label>
            <input type="number" name="balance" id="balance" step="0.01"
                   value="0.00" class="form-control">
        </div>

        <div class="form-group">
            <label for="status">Статус:</label>
            <select name="status" id="status" class="form-control">
                <option value="active" <?= (isset($_POST['status']) && $_POST['status'] === 'active') ? 'selected' : '' ?>>Активен</option>
                <option value="blocked" <?= (isset($_POST['status']) && $_POST['status'] === 'blocked') ? 'selected' : '' ?>>Заблокирован</option>
                <option value="closed" <?= (isset($_POST['status']) && $_POST['status'] === 'closed') ? 'selected' : '' ?>>Закрыт</option>
            </select>
        </div>

        <div class="form-group">
            <button type="submit" name="action" value="add" class="btn btn-success">Добавить телефон</button>
        </div>
    </form>
</div>

<div class="card card-blue">
    <h2>Пополнить баланс</h2>

    <form method="post" class="form">
        <div class="form-group">
            <label for="phone_id_topup">Телефон:</label>
            <select name="phone_id" id="phone_id_topup" class="form-control" required>
                <option value="">Выберите телефон</option>
                <?php foreach ($phones as $phone): ?>
                    <option value="<?= $phone['id'] ?>">
                        <?= htmlspecialchars($phone['number']) ?>
                        (Баланс: <?= $phone['balance'] ?> Р)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="amount">Сумма пополнения:</label>
            <input type="number" name="amount" id="amount" step="0.01" min="0.01"
                   required class="form-control">
        </div>

        <div class="form-group">
            <button type="submit" name="action" value="topup" class="btn btn-primary">Пополнить баланс</button>
        </div>
    </form>
</div>

<div class="card card-yellow">
    <h2>Подключить услугу</h2>

    <form method="post" class="form">
        <div class="form-group">
            <label for="phone_id_service">Телефон:</label>
            <select name="phone_id" id="phone_id_service" class="form-control" required>
                <option value="">Выберите телефон</option>
                <?php foreach ($phones as $phone): ?>
                    <option value="<?= $phone['id'] ?>">
                        <?= htmlspecialchars($phone['number']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="service_id">Услуга:</label>
            <select name="service_id" id="service_id" class="form-control" required>
                <option value="">Выберите услугу</option>
                <?php foreach ($services as $service): ?>
                    <option value="<?= $service['id'] ?>">
                        <?= htmlspecialchars($service['name']) ?>
                        (<?= $service['price'] ?> Р/мес)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <button type="submit" name="action" value="attach" class="btn btn-warning">Подключить услугу</button>
        </div>
    </form>
</div>

<div class="card">
    <h2>Список телефонов (<?= count($phones) ?> шт.)</h2>

    <?php if (empty($phones)): ?>
        <p class="text-muted">Телефоны не найдены</p>
    <?php else: ?>
        <table class="table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Номер</th>
                <th>Клиент</th>
                <th>Баланс</th>
                <th>Статус</th>
                <th>Дата активации</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($phones as $phone): ?>
                <tr>
                    <td><?= htmlspecialchars($phone['id']) ?></td>
                    <td><?= htmlspecialchars($phone['number']) ?></td>
                    <td><?= htmlspecialchars($phone['fio'] ?? '-') ?></td>
                    <td><?= number_format((float)$phone['balance'], 2) ?> Р</td>
                    <td>
                        <?php
                        $status = $phone['status'] ?? 'active';
                        $statusClass = 'status-' . $status;
                        $statusTexts = [
                                'active' => 'Активен',
                                'blocked' => 'Заблокирован',
                                'closed' => 'Закрыт'
                        ];
                        ?>
                        <span class="<?= $statusClass ?>">
                                <?= htmlspecialchars($statusTexts[$status] ?? $status) ?>
                            </span>
                    </td>
                    <td>
                        <?php
                        $date = $phone['activated_at'] ?? '';
                        echo htmlspecialchars(substr($date, 0, 10));
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="button-group">
    <a href="<?= $app->settings->getRootPath() ?>/admin" class="btn btn-secondary">Назад в панель администратора</a>
</div>