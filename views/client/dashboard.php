<div class="page-header">
    <h1>Личный кабинет</h1>
</div>

<div class="card">
    <h2>Информация о клиенте</h2>
    <p><strong>ФИО:</strong> <?= htmlspecialchars($client['fio'] ?? 'Не указано') ?></p>
    <p><strong>Паспорт:</strong> <?= htmlspecialchars($client['passport'] ?? 'Не указано') ?></p>
    <p><strong>Адрес:</strong> <?= htmlspecialchars($client['address'] ?? 'Не указано') ?></p>
    <p><strong>Контактный телефон:</strong> <?= htmlspecialchars($client['contact_phone'] ?? 'Не указано') ?></p>
</div>

<?php if (empty($data)): ?>
    <div class="card">
        <p class="text-muted">У вас нет подключенных телефонов</p>
    </div>
<?php else: ?>
    <?php foreach ($data as $row): ?>
        <?php
        $phone = $row['phone'] ?? null;
        if (!$phone) continue;
        ?>

        <div class="card client-card">
            <h3>Телефон <?= htmlspecialchars($phone['number'] ?? 'Неизвестно') ?></h3>
            <p><strong>Текущий баланс:</strong>
                <span style="font-size: 1.2em; font-weight: bold;">
                    <?= number_format((float)($phone['balance'] ?? 0), 2) ?> ₽
                </span>
            </p>
            <p><strong>Статус:</strong>
                <span class="status-<?= htmlspecialchars($phone['status'] ?? 'active') ?>">
                    <?php
                    $statusTexts = [
                            'active'  => 'Активен',
                            'blocked' => 'Заблокирован',
                            'closed'  => 'Закрыт'
                    ];
                    echo htmlspecialchars($statusTexts[$phone['status'] ?? 'active'] ?? 'Неизвестно');
                    ?>
                </span>
            </p>

            <h4>Подключённые услуги</h4>
            <?php
            $services = $row['services'] ?? [];
            if (empty($services)):
                ?>
                <p class="text-muted">Услуги не подключены</p>
            <?php else: ?>
                <ul class="styled-list">
                    <?php foreach ($services as $s): ?>
                        <li><?= htmlspecialchars($s['name'] ?? '') ?> — <?= number_format((float)($s['price'] ?? 0), 2) ?> ₽/мес</li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <h4>История операций</h4>
            <?php
            $history = $row['history'] ?? [];
            $balanceAfter = $row['balanceAfter'] ?? [];

            if (empty($history)):
                ?>
                <p class="text-muted">Операций нет</p>
            <?php else: ?>
                <table class="table">
                    <thead>
                    <tr>
                        <th>Дата</th>
                        <th>Сумма</th>
                        <th>Баланс после операции</th>
                        <th>Тип</th>
                        <th>Описание</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($history as $t): ?>
                        <tr>
                            <td>
                                <?php
                                $date = $t['created_at'] ?? '';
                                echo htmlspecialchars(substr($date, 0, 10));
                                ?>
                            </td>
                            <td>
                                <?php
                                $amount = (float)($t['amount'] ?? 0);
                                $sign = $amount > 0 ? '+' : '';
                                ?>
                                <span style="color: <?= $color ?>; font-weight: bold;">
                                        <?= $sign ?><?= number_format($amount, 2) ?> ₽
                                    </span>
                            </td>
                            <td>
                                <?= number_format($balanceAfter[$t['id']] ?? 0, 2) ?> ₽
                            </td>
                            <td><?= htmlspecialchars($t['type'] ?? '') ?></td>
                            <td><?= htmlspecialchars($t['description'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>