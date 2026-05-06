<section class="page-head compact">
    <span class="eyebrow">Admin</span>
    <h1>Dashboard</h1>
    <p>Статистика автопарка, заявок и пользователей DrivePulse Rent.</p>
</section>
<?php require __DIR__ . '/_nav.php'; ?>

<section class="stats-grid">
    <article><span>Автомобили</span><strong><?= e($stats['cars']) ?></strong></article>
    <article><span>Доступны</span><strong><?= e($stats['available']) ?></strong></article>
    <article><span>Новые заявки</span><strong><?= e($stats['newBookings']) ?></strong></article>
    <article><span>Пользователи</span><strong><?= e($stats['users']) ?></strong></article>
    <article><span>Категории</span><strong><?= e($stats['categories']) ?></strong></article>
</section>

<section class="panel">
    <h2>Последние заявки</h2>
    <?php if ($latestBookings): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Клиент</th><th>Автомобиль</th><th>Даты</th><th>Сумма</th><th>Статус</th></tr></thead>
                <tbody>
                <?php foreach ($latestBookings as $booking): ?>
                    <tr>
                        <td><?= e($booking['user_name']) ?></td>
                        <td><?= e($booking['brand'] . ' ' . $booking['model']) ?></td>
                        <td><?= e($booking['start_date']) ?> - <?= e($booking['end_date']) ?></td>
                        <td>€<?= e($booking['total_price']) ?></td>
                        <td><span class="status status-<?= e($booking['status']) ?>"><?= e($booking['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="muted">Новых заявок пока нет.</p>
    <?php endif; ?>
</section>

