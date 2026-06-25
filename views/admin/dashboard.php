<div class="page-header">
    <h1>Панель администратора</h1>
</div>

<div class="stats-grid">
    <div class="stat-card stat-card-blue">
        <h3 class="stat-number"><?= $clients_count ?? 0 ?></h3>
        <p class="stat-label">Клиентов</p>
        <a href="<?= $app->settings->getRootPath() ?>/admin/clients" class="stat-link">Управление →</a>
    </div>

    <div class="stat-card stat-card-green">
        <h3 class="stat-number"><?= $phones_count ?? 0 ?></h3>
        <p class="stat-label">Телефонов</p>
        <a href="<?= $app->settings->getRootPath() ?>/admin/phones" class="stat-link">Управление →</a>
    </div>
</div>
