<section class="page-head compact">
    <span class="eyebrow">Profile</span>
    <h1>Личный кабинет</h1>
    <p><?= e(currentUser()['name']) ?>, здесь отображаются ваши заявки на аренду.</p>
</section>

<?php if ($bookings): ?>
    <section class="panel">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Автомобиль</th><th>Даты</th><th>Стоимость</th><th>Статус</th><th>Создано</th></tr></thead>
                <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?= e($booking['brand'] . ' ' . $booking['model']) ?></td>
                        <td><?= e($booking['start_date']) ?> - <?= e($booking['end_date']) ?></td>
                        <td>€<?= e($booking['total_price']) ?></td>
                        <td><span class="status status-<?= e($booking['status']) ?>"><?= e($booking['status']) ?></span></td>
                        <td><?= e($booking['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php else: ?>
    <section class="empty-state">
        <h2>Заявок пока нет</h2>
        <p>Выберите автомобиль из каталога и отправьте первую заявку.</p>
        <a class="btn primary" href="<?= url('cars') ?>">Открыть каталог</a>
    </section>
<?php endif; ?>
