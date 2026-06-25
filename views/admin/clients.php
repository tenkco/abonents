<div class="page-header">
    <h1>Управление клиентами</h1>
</div>

<div class="card">
    <h2>Список клиентов</h2>

    <?php if (empty($clients)): ?>
        <p class="text-muted">Клиенты не найдены</p>
    <?php else: ?>
        <table class="table">
            <thead>
            <tr>
                <th>ID</th>
                <th>ФИО</th>
                <th>Паспорт</th>
                <th>Адрес</th>
                <th>Контактный телефон</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($clients as $client): ?>
                <tr>
                    <td><?= htmlspecialchars($client['id']) ?></td>
                    <td><?= htmlspecialchars($client['fio']) ?></td>
                    <td><?= htmlspecialchars($client['passport']) ?></td>
                    <td><?= htmlspecialchars($client['address'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($client['contact_phone'] ?? '-') ?></td>
                    <td>
                        <a href="<?= $app->settings->getRootPath() ?>/admin/clients/delete?id=<?= $client['id'] ?>"
                           class="link-danger"
                           onclick="return confirm('Удалить клиента?');">Удалить</a>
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